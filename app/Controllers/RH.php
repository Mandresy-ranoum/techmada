<?php

namespace App\Controllers;

use App\Models\CongeModel;
use App\Models\SoldeModel;
use App\Models\EmployeModel;
use App\Models\TypeCongeModel;

class RH extends BaseController
{
    protected CongeModel $congeModel;
    protected SoldeModel $soldeModel;
    protected EmployeModel $employeModel;
    protected TypeCongeModel $typeCongeModel;

    public function __construct()
    {
        $this->congeModel = new CongeModel();
        $this->soldeModel = new SoldeModel();
        $this->employeModel = new EmployeModel();
        $this->typeCongeModel = new TypeCongeModel();
    }

    public function dashboard()
    {
        $conges_en_attente = count($this->congeModel->getCongesEnAttente());
        $employes_total = count($this->employeModel->getActifs());

        return view('rh/dashboard', [
            'conges_en_attente' => $conges_en_attente,
            'employes_total' => $employes_total,
        ]);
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
