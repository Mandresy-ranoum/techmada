<?php

namespace App\Controllers;

use App\Models\EmployeModel;
use App\Models\CongeModel;
use App\Models\SoldeModel;
use App\Models\TypeCongeModel;

class Employe extends BaseController
{
    protected EmployeModel $employeModel;
    protected CongeModel $congeModel;
    protected SoldeModel $soldeModel;
    protected TypeCongeModel $typeCongeModel;

    public function __construct()
    {
        $this->employeModel = new EmployeModel();
        $this->congeModel = new CongeModel();
        $this->soldeModel = new SoldeModel();
        $this->typeCongeModel = new TypeCongeModel();
    }

    public function dashboard()
    {
        $employe_id = session()->get('employe_id');
        $annee = date('Y');

        $soldes = $this->soldeModel->getSoldesEmploye($employe_id, $annee);
        $conges_recents = $this->congeModel->getCongesEmploye($employe_id);

        foreach ($soldes as &$solde) {
            $type = $this->typeCongeModel->getType($solde['type_conge_id']);
            $solde['libelle'] = $type['libelle'] ?? 'Type inconnu';
            $solde['jours_restants'] = $solde['jours_attribues'] - $solde['jours_pris'];
        }

        foreach ($conges_recents as &$conge) {
            $type = $this->typeCongeModel->getType($conge['type_conge_id']);
            $conge['type_libelle'] = $type['libelle'] ?? 'Type inconnu';
        }

        return view('employe/dashboard', [
            'soldes' => $soldes,
            'conges_recents' => array_slice($conges_recents, 0, 5),
        ]);
    }

    public function mesConges()
    {
        $employe_id = session()->get('employe_id');
        $conges = $this->congeModel->getCongesEmploye($employe_id);

        return view('employe/mes_conges', [
            'conges' => $conges,
        ]);
    }

    public function formulaireConge()
    {
        $types = $this->typeCongeModel->getTypes();
        $employe_id = session()->get('employe_id');
        $annee = date('Y');
        $soldes = $this->soldeModel->getSoldesEmploye($employe_id, $annee);

        return view('employe/formulaire_conge', [
            'types' => $types,
            'soldes' => $soldes,
        ]);
    }

    public function creerConge()
    {
        $employe_id = session()->get('employe_id');
        $type_conge_id = $this->request->getPost('type_conge_id');
        $date_debut = $this->request->getPost('date_debut');
        $date_fin = $this->request->getPost('date_fin');
        $motif = $this->request->getPost('motif');

        // Validation
        if (empty($type_conge_id) || empty($date_debut) || empty($date_fin)) {
            return redirect()->back()
                ->with('error', 'Tous les champs sont requis');
        }

        if ($date_debut > $date_fin) {
            return redirect()->back()
                ->with('error', 'La date de fin doit être après la date de début');
        }

        // Calculate days
        $nb_jours = $this->congeModel->calculerNbJours($date_debut, $date_fin);

        // Check balance
        $annee = date('Y');
        $solde = $this->soldeModel->getSoldeEmploye($employe_id, $type_conge_id, $annee);

        if (!$solde || ($solde['jours_attribues'] - $solde['jours_pris']) < $nb_jours) {
            return redirect()->back()
                ->with('error', 'Solde insuffisant');
        }

        // Create request
        $this->congeModel->insert([
            'employe_id' => $employe_id,
            'type_conge_id' => $type_conge_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
            'nb_jours' => $nb_jours,
            'motif' => $motif,
            'statut' => 'en_attente',
        ]);

        return redirect()->to('employe/conges')
            ->with('success', 'Demande de congé créée');
    }

    public function annulerConge($id)
    {
        $employe_id = session()->get('employe_id');
        $conge = $this->congeModel->find($id);

        if (!$conge || $conge['employe_id'] != $employe_id) {
            return redirect()->back()
                ->with('error', 'Accès non autorisé');
        }

        if ($conge['statut'] != 'en_attente') {
            return redirect()->back()
                ->with('error', 'Seules les demandes en attente peuvent être annulées');
        }

        $this->congeModel->update($id, ['statut' => 'annulee']);

        return redirect()->to('employe/conges')
            ->with('success', 'Demande annulée');
    }

    public function mesSoldes()
    {
        $employe_id = session()->get('employe_id');
        $annee = date('Y');
        $soldes = $this->soldeModel->getSoldesEmploye($employe_id, $annee);

        // Get type names
        foreach ($soldes as &$solde) {
            $type = $this->typeCongeModel->getType($solde['type_conge_id']);
            $solde['libelle'] = $type['libelle'];
            $solde['jours_restants'] = $solde['jours_attribues'] - $solde['jours_pris'];
        }

        return view('employe/mes_soldes', [
            'soldes' => $soldes,
        ]);
    }

    public function profil()
    {
        $employe_id = session()->get('employe_id');
        $employe = $this->employeModel->getEmploye($employe_id);

        return view('employe/profil', [
            'employe' => $employe,
        ]);
    }

    public function mettreAJourProfil()
    {
        $employe_id = session()->get('employe_id');
        $nom = $this->request->getPost('nom');
        $prenom = $this->request->getPost('prenom');
        $password = $this->request->getPost('password');

        $data = [];
        if (!empty($nom)) $data['nom'] = $nom;
        if (!empty($prenom)) $data['prenom'] = $prenom;
        if (!empty($password)) {
            if (strlen($password) < 6) {
                return redirect()->back()
                    ->with('error', 'Le mot de passe doit contenir au moins 6 caractères');
            }
            $data['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        if (!empty($data)) {
            $this->employeModel->update($employe_id, $data);
        }

        return redirect()->to('employe/profil')
            ->with('success', 'Profil mis à jour');
    }
}
