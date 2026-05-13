<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeModel extends Model
{
    protected $table = 'employes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['nom', 'prenom', 'email', 'password', 'role', 'departement_id', 'date_embauche', 'actif'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getEmployes()
    {
        return $this->findAll();
    }

    public function getEmploye($id)
    {
        return $this->find($id);
    }

    public function getByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    public function getActifs()
    {
        return $this->where('actif', 1)->findAll();
    }

    public function getByRole($role)
    {
        return $this->where('role', $role)->findAll();
    }
}
