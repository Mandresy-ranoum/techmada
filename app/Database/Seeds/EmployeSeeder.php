<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EmployeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nom' => 'Admin',
                'prenom' => 'Administrateur',
                'email' => 'admin@techmada.fr',
                'password' => password_hash('admin123', PASSWORD_BCRYPT),
                'role' => 'admin',
                'departement_id' => 1,
                'date_embauche' => '2020-01-01',
                'actif' => 1,
            ],
            [
                'nom' => 'Dupont',
                'prenom' => 'Marie',
                'email' => 'marie.dupont@techmada.fr',
                'password' => password_hash('rh123', PASSWORD_BCRYPT),
                'role' => 'rh',
                'departement_id' => 1,
                'date_embauche' => '2020-03-15',
                'actif' => 1,
            ],
            [
                'nom' => 'Martin',
                'prenom' => 'Jean',
                'email' => 'jean.martin@techmada.fr',
                'password' => password_hash('emp123', PASSWORD_BCRYPT),
                'role' => 'employe',
                'departement_id' => 2,
                'date_embauche' => '2021-06-01',
                'actif' => 1,
            ],
            [
                'nom' => 'Bernard',
                'prenom' => 'Paul',
                'email' => 'paul.bernard@techmada.fr',
                'password' => password_hash('emp123', PASSWORD_BCRYPT),
                'role' => 'employe',
                'departement_id' => 2,
                'date_embauche' => '2021-08-15',
                'actif' => 1,
            ],
            [
                'nom' => 'Durand',
                'prenom' => 'Sophie',
                'email' => 'sophie.durand@techmada.fr',
                'password' => password_hash('emp123', PASSWORD_BCRYPT),
                'role' => 'employe',
                'departement_id' => 3,
                'date_embauche' => '2022-01-10',
                'actif' => 1,
            ],
            [
                'nom' => 'Lemoine',
                'prenom' => 'Pierre',
                'email' => 'pierre.lemoine@techmada.fr',
                'password' => password_hash('emp123', PASSWORD_BCRYPT),
                'role' => 'employe',
                'departement_id' => 4,
                'date_embauche' => '2022-03-01',
                'actif' => 1,
            ],
        ];

        $this->db->table('employes')->insertBatch($data);
    }
}
