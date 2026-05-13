<?php

namespace App\Controllers;

use App\Models\EmployeModel;
use App\Models\DepartementModel;
use App\Models\TypeCongeModel;
use App\Models\CongeModel;
use App\Models\SoldeModel;

class Admin extends BaseController
{
    protected EmployeModel $employeModel;
    protected DepartementModel $departementModel;
    protected TypeCongeModel $typeCongeModel;
    protected CongeModel $congeModel;
    protected SoldeModel $soldeModel;

    public function __construct()
    {
        $this->employeModel = new EmployeModel();
        $this->departementModel = new DepartementModel();
        $this->typeCongeModel = new TypeCongeModel();
        $this->congeModel = new CongeModel();
        $this->soldeModel = new SoldeModel();
    }

    public function dashboard()
    {
        $employes_total = count($this->employeModel->getActifs());
        $departements_total = count($this->departementModel->getDepartements());
        $conges_en_attente = count($this->congeModel->getCongesEnAttente());

        return view('admin/dashboard', [
            'employes_total' => $employes_total,
            'departements_total' => $departements_total,
            'conges_en_attente' => $conges_en_attente,
        ]);
    }

    // Employee management
    public function listeEmployes()
    {
        $employes = $this->employeModel->getEmployes();

        // Enrich with department info
        foreach ($employes as &$employe) {
            if ($employe['departement_id']) {
                $dept = $this->departementModel->getDepartement($employe['departement_id']);
                $employe['departement_nom'] = $dept['nom'] ?? 'N/A';
            }
        }

        return view('admin/liste_employes', [
            'employes' => $employes,
        ]);
    }

    public function formulaireEmploye()
    {
        $departements = $this->departementModel->getDepartements();

        return view('admin/formulaire_employe', [
            'departements' => $departements,
        ]);
    }

    public function creerEmploye()
    {
        $data = [
            'nom' => $this->request->getPost('nom'),
            'prenom' => $this->request->getPost('prenom'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role' => $this->request->getPost('role'),
            'departement_id' => $this->request->getPost('departement_id'),
            'date_embauche' => $this->request->getPost('date_embauche'),
            'actif' => 1,
        ];

        $this->employeModel->insert($data);

        return redirect()->to('admin/employes')
            ->with('success', 'Employé créé');
    }

    public function editerEmploye($id)
    {
        $employe = $this->employeModel->getEmploye($id);
        $departements = $this->departementModel->getDepartements();

        return view('admin/editer_employe', [
            'employe' => $employe,
            'departements' => $departements,
        ]);
    }

    public function mettreAJourEmploye($id)
    {
        $data = [
            'nom' => $this->request->getPost('nom'),
            'prenom' => $this->request->getPost('prenom'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'departement_id' => $this->request->getPost('departement_id'),
            'date_embauche' => $this->request->getPost('date_embauche'),
        ];

        $this->employeModel->update($id, $data);

        return redirect()->to('admin/employes')
            ->with('success', 'Employé mis à jour');
    }

    public function desactiverEmploye($id)
    {
        $this->employeModel->update($id, ['actif' => 0]);

        return redirect()->to('admin/employes')
            ->with('success', 'Employé désactivé');
    }

    // Department management
    public function listeDepartements()
    {
        $departements = $this->departementModel->getDepartements();

        return view('admin/liste_departements', [
            'departements' => $departements,
        ]);
    }

    public function formulaireDepartement()
    {
        return view('admin/formulaire_departement');
    }

    public function creerDepartement()
    {
        $data = [
            'nom' => $this->request->getPost('nom'),
            'description' => $this->request->getPost('description'),
        ];

        $this->departementModel->insert($data);

        return redirect()->to('admin/departements')
            ->with('success', 'Département créé');
    }

    public function editerDepartement($id)
    {
        $departement = $this->departementModel->getDepartement($id);

        return view('admin/editer_departement', [
            'departement' => $departement,
        ]);
    }

    public function mettreAJourDepartement($id)
    {
        $data = [
            'nom' => $this->request->getPost('nom'),
            'description' => $this->request->getPost('description'),
        ];

        $this->departementModel->update($id, $data);

        return redirect()->to('admin/departements')
            ->with('success', 'Département mis à jour');
    }

    // Leave type management
    public function listeTypes()
    {
        $types = $this->typeCongeModel->getTypes();

        return view('admin/liste_types', [
            'types' => $types,
        ]);
    }

    public function formulaireType()
    {
        return view('admin/formulaire_type');
    }

    public function creerType()
    {
        $data = [
            'libelle' => $this->request->getPost('libelle'),
            'jours_annuels' => $this->request->getPost('jours_annuels'),
            'deductible' => $this->request->getPost('deductible') ? 1 : 0,
        ];

        $this->typeCongeModel->insert($data);

        return redirect()->to('admin/types')
            ->with('success', 'Type créé');
    }

    public function editerType($id)
    {
        $type = $this->typeCongeModel->getType($id);

        return view('admin/editer_type', [
            'type' => $type,
        ]);
    }

    public function mettreAJourType($id)
    {
        $data = [
            'libelle' => $this->request->getPost('libelle'),
            'jours_annuels' => $this->request->getPost('jours_annuels'),
            'deductible' => $this->request->getPost('deductible') ? 1 : 0,
        ];

        $this->typeCongeModel->update($id, $data);

        return redirect()->to('admin/types')
            ->with('success', 'Type mis à jour');
    }

    // Balance management
    public function gererSoldes()
    {
        $employes = $this->employeModel->getActifs();
        $types = $this->typeCongeModel->getTypes();
        $annee = date('Y');

        return view('admin/gerer_soldes', [
            'employes' => $employes,
            'types' => $types,
            'annee' => $annee,
        ]);
    }

    public function initialiserSoldes()
    {
        $annee = $this->request->getPost('annee');
        $employes = $this->employeModel->getActifs();
        $types = $this->typeCongeModel->getTypes();

        foreach ($employes as $employe) {
            foreach ($types as $type) {
                // Check if solde already exists
                $solde = $this->soldeModel->getSoldeEmploye(
                    $employe['id'],
                    $type['id'],
                    $annee
                );

                if (!$solde) {
                    $this->soldeModel->insert([
                        'employe_id' => $employe['id'],
                        'type_conge_id' => $type['id'],
                        'annee' => $annee,
                        'jours_attribues' => $type['jours_annuels'],
                        'jours_pris' => 0,
                    ]);
                }
            }
        }

        return redirect()->to('admin/soldes')
            ->with('success', 'Soldes initialisés pour l\'année ' . $annee);
    }

    public function ajusterSolde()
    {
        $employe_id = $this->request->getPost('employe_id');
        $type_conge_id = $this->request->getPost('type_conge_id');
        $annee = $this->request->getPost('annee');
        $ajustement = $this->request->getPost('ajustement');

        $solde = $this->soldeModel->getSoldeEmploye($employe_id, $type_conge_id, $annee);

        if ($solde) {
            $nouveau_pris = max(0, $solde['jours_pris'] + floatval($ajustement));
            $this->soldeModel->update($solde['id'], [
                'jours_pris' => $nouveau_pris,
            ]);
        }

        return redirect()->to('admin/soldes')
            ->with('success', 'Solde ajusté');
    }

    public function historique()
    {
        $conges = $this->congeModel->getAllConges();

        // Enrich with employee and type info
        foreach ($conges as &$conge) {
            $employe = $this->employeModel->getEmploye($conge['employe_id']);
            $type = $this->typeCongeModel->getType($conge['type_conge_id']);
            $conge['employe_nom'] = $employe['prenom'] . ' ' . $employe['nom'];
            $conge['type_libelle'] = $type['libelle'];
        }

        return view('admin/historique', [
            'conges' => $conges,
        ]);
    }
}
