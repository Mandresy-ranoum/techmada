<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TypeCongeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'libelle' => 'Congé annuel',
                'jours_annuels' => 25,
                'deductible' => 1,
            ],
            [
                'libelle' => 'Congé maladie',
                'jours_annuels' => 10,
                'deductible' => 0,
            ],
            [
                'libelle' => 'Congé maternité',
                'jours_annuels' => 112,
                'deductible' => 0,
            ],
            [
                'libelle' => 'Permission',
                'jours_annuels' => 5,
                'deductible' => 1,
            ],
        ];

        $this->db->table('types_conge')->insertBatch($data);
    }
}
