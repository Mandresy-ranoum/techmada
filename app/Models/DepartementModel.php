<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartementModel extends Model
{
    protected $table = 'departements';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['nom', 'description'];
    protected $useTimestamps = false;

    public function getDepartements()
    {
        return $this->findAll();
    }

    public function getDepartement($id)
    {
        return $this->find($id);
    }
}
