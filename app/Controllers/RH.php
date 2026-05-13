<?php

namespace App\Controllers;

use App\Models\CongeModel;
use App\Models\SoldeModel;
use App\Models\EmployeModel;
use App\Models\TypeCongeModel;
use App\Models\DepartementModel;

class RH extends BaseController
{
    protected CongeModel $congeModel;
    protected SoldeModel $soldeModel;
    protected EmployeModel $employeModel;
    protected TypeCongeModel $typeCongeModel;
    protected DepartementModel $departementModel;

    public function __construct()
    {
        $this->congeModel = new CongeModel();
        $this->soldeModel = new SoldeModel();
        $this->employeModel = new EmployeModel();
        $this->typeCongeModel = new TypeCongeModel();
        $this->departementModel = new DepartementModel();
    }

    public function dashboard()
    {
        $conges_en_attente = count($this->congeModel->getCongesEnAttente());
        $employes_total = count($this->employeModel->getActifs());
        $totalConge = count($this->congeModel->findAll());
        $approuvees = count($this->congeModel->where('statut', 'approuvee')->findAll());
        $refusees = count($this->congeModel->where('statut', 'refusee')->findAll());
        $conges = array_slice($this->congeModel->getAllConges(), 0, 8);

        foreach ($conges as &$conge) {
            $employe = $this->employeModel->getEmploye($conge['employe_id']);
            $type = $this->typeCongeModel->getType($conge['type_conge_id']);
            $annee = date('Y', strtotime($conge['date_debut']));
            $solde = $this->soldeModel->getSoldeEmploye($conge['employe_id'], $conge['type_conge_id'], $annee);
            $departement = $this->getDepartementNom($employe['departement_id'] ?? null);

            $conge['employe_nom'] = trim(($employe['prenom'] ?? '') . ' ' . ($employe['nom'] ?? ''));
            $conge['employe_initiales'] = strtoupper(substr($employe['prenom'] ?? '', 0, 1) . substr($employe['nom'] ?? '', 0, 1));
            $conge['type_libelle'] = $type['libelle'] ?? 'Congé';
            $conge['departement_nom'] = $departement;
            $conge['solde_dispo'] = $solde ? (int) ($solde['jours_attribues'] - $solde['jours_pris']) : null;
        }

        return view('rh/dashboard', [
            'conges_en_attente' => $conges_en_attente,
            'employes_total' => $employes_total,
            'totalConge' => $totalConge,
            'approuvees' => $approuvees,
            'refusees' => $refusees,
            'conges' => $conges,
        ]);
    }

    private function getDepartementNom($id): string
    {
        if (!$id) {
            return 'N/A';
        }

        $departement = $this->departementModel->getDepartement($id);

        if (is_array($departement) && isset($departement['nom'])) {
            return $departement['nom'];
        }

        return 'N/A';
    }

    public function gererConges()
    {
        $statut = $this->request->getGet('statut') ?? 'en_attente';
        $conges = $this->congeModel
            ->where('statut', $statut)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Enrich with employee and type info
        foreach ($conges as &$conge) {
            $employe = $this->employeModel->getEmploye($conge['employe_id']);
            $type = $this->typeCongeModel->getType($conge['type_conge_id']);
            $conge['employe_nom'] = $employe['prenom'] . ' ' . $employe['nom'];
            $conge['type_libelle'] = $type['libelle'];
        }

        return view('rh/gerer_conges', [
            'conges' => $conges,
            'statut_actuel' => $statut,
        ]);
    }

    public function approuverConge($id)
    {
        $conge = $this->congeModel->find($id);

        if (!$conge) {
            return redirect()->back()->with('error', 'Congé non trouvé');
        }

        // Update solde
        $annee = date('Y', strtotime($conge['date_debut']));
        $solde = $this->soldeModel->getSoldeEmploye(
            $conge['employe_id'],
            $conge['type_conge_id'],
            $annee
        );

        if ($solde) {
            $this->soldeModel->update($solde['id'], [
                'jours_pris' => $solde['jours_pris'] + $conge['nb_jours'],
            ]);
        }

        $commentaire_rh = $this->request->getPost('commentaire_rh') ?? '';
        $this->congeModel->update($id, [
            'statut' => 'approuvee',
            'commentaire_rh' => $commentaire_rh,
            'traite_par' => session()->get('employe_id'),
        ]);

        return redirect()->to('rh/conges')
            ->with('success', 'Congé approuvé');
    }

    public function refuserConge($id)
    {
        $conge = $this->congeModel->find($id);

        if (!$conge) {
            return redirect()->back()->with('error', 'Congé non trouvé');
        }

        $commentaire_rh = $this->request->getPost('commentaire_rh') ?? '';
        $this->congeModel->update($id, [
            'statut' => 'refusee',
            'commentaire_rh' => $commentaire_rh,
            'traite_par' => session()->get('employe_id'),
        ]);

        return redirect()->to('rh/conges')
            ->with('success', 'Congé refusé');
    }

    public function voirSoldes()
    {
        $employes = $this->employeModel->getActifs();
        $annee = date('Y');

        // Get solde summary for each employee
        foreach ($employes as &$employe) {
            $soldes = $this->soldeModel->getSoldesEmploye($employe['id'], $annee);
            $employe['soldes_summary'] = $soldes;
        }

        return view('rh/voir_soldes', [
            'employes' => $employes,
            'annee' => $annee,
        ]);
    }

    public function detailsSoldesEmploye($id)
    {
        $employe = $this->employeModel->getEmploye($id);
        $annee = date('Y');
        $soldes = $this->soldeModel->getSoldesEmploye($id, $annee);

        // Enrich with type info
        foreach ($soldes as &$solde) {
            $type = $this->typeCongeModel->getType($solde['type_conge_id']);
            $solde['libelle'] = $type['libelle'];
        }

        return view('rh/details_soldes_employe', [
            'employe' => $employe,
            'soldes' => $soldes,
        ]);
    }
}
