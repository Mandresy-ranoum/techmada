<?php

namespace App\Models;

use CodeIgniter\Model;

class CongeModel extends Model
{
    protected $table = 'conges';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['employe_id', 'type_conge_id', 'date_debut', 'date_fin', 'nb_jours', 'motif', 'statut', 'commentaire_rh', 'traite_par'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getCongesEmploye($employe_id)
    {
        return $this->where('employe_id', $employe_id)
                    ->orderBy('date_debut', 'DESC')
                    ->findAll();
    }

    public function getCongesEnAttente()
    {
        return $this->where('statut', 'en_attente')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function getCongesEnAttenteParDept($dept_id)
    {
        return $this->select('conges.*')
                    ->join('employes', 'employes.id = conges.employe_id')
                    ->where('employes.departement_id', $dept_id)
                    ->where('conges.statut', 'en_attente')
                    ->orderBy('conges.created_at', 'DESC')
                    ->findAll();
    }

    public function getAllConges()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    public function calculerNbJours($date_debut, $date_fin)
    {
        $begin = new \DateTime($date_debut);
        $end = new \DateTime($date_fin);
        $end->modify('+1 day');
        $interval = $begin->diff($end);
        return $interval->days;
    }
}
