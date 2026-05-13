<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DepartementSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nom' => 'Ressources Humaines',
                'description' => 'Département des ressources humaines',
            ],
            [
                'nom' => 'Informatique',
                'description' => 'Département informatique et développement',
            ],
            [
                'nom' => 'Finance',
                'description' => 'Département finance et comptabilité',
            ],
            [
                'nom' => 'Ventes',
                'description' => 'Département ventes et commercial',
            ],
            [
                'nom' => 'Logistique',
                'description' => 'Département logistique et approvisionnement',
            ],
        ];

        $this->db->table('departements')->insertBatch($data);
    }
}
