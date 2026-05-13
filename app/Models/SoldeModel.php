<?php

namespace App\Models;

use CodeIgniter\Model;

class SoldeModel extends Model
{
    protected $table = 'soldes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['employe_id', 'type_conge_id', 'annee', 'jours_attribues', 'jours_pris'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getSoldeEmploye($employe_id, $type_conge_id, $annee)
    {
        return $this->where('employe_id', $employe_id)
                    ->where('type_conge_id', $type_conge_id)
                    ->where('annee', $annee)
                    ->first();
    }

    public function getSoldesEmploye($employe_id, $annee = null)
    {
        $query = $this->where('employe_id', $employe_id);
        if ($annee) {
            $query->where('annee', $annee);
        }
        return $query->findAll();
    }

    public function getJoursRestants($employe_id, $type_conge_id, $annee)
    {
        $solde = $this->getSoldeEmploye($employe_id, $type_conge_id, $annee);
        if ($solde) {
            return $solde['jours_attribues'] - $solde['jours_pris'];
        }
        return 0;
    }
}
