<?php

namespace App\Models;

use CodeIgniter\Model;

class TypeCongeModel extends Model
{
    protected $table = 'types_conge';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['libelle', 'jours_annuels', 'deductible'];
    protected $useTimestamps = false;

    public function getTypes()
    {
        return $this->findAll();
    }

    public function getType($id)
    {
        return $this->find($id);
    }
}
