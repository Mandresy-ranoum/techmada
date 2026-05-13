<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SoldeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Admin
            ['employe_id' => 1, 'type_conge_id' => 1, 'annee' => 2026, 'jours_attribues' => 25, 'jours_pris' => 0],
            ['employe_id' => 1, 'type_conge_id' => 2, 'annee' => 2026, 'jours_attribues' => 10, 'jours_pris' => 0],

            // RH
            ['employe_id' => 2, 'type_conge_id' => 1, 'annee' => 2026, 'jours_attribues' => 25, 'jours_pris' => 2],
            ['employe_id' => 2, 'type_conge_id' => 2, 'annee' => 2026, 'jours_attribues' => 10, 'jours_pris' => 0],

            // Employé 1
            ['employe_id' => 3, 'type_conge_id' => 1, 'annee' => 2026, 'jours_attribues' => 25, 'jours_pris' => 0],
            ['employe_id' => 3, 'type_conge_id' => 2, 'annee' => 2026, 'jours_attribues' => 10, 'jours_pris' => 0],

            // Employé 2
            ['employe_id' => 4, 'type_conge_id' => 1, 'annee' => 2026, 'jours_attribues' => 25, 'jours_pris' => 5],
            ['employe_id' => 4, 'type_conge_id' => 2, 'annee' => 2026, 'jours_attribues' => 10, 'jours_pris' => 0],

            // Employé 3
            ['employe_id' => 5, 'type_conge_id' => 1, 'annee' => 2026, 'jours_attribues' => 25, 'jours_pris' => 0],
            ['employe_id' => 5, 'type_conge_id' => 2, 'annee' => 2026, 'jours_attribues' => 10, 'jours_pris' => 1],

            // Employé 4
            ['employe_id' => 6, 'type_conge_id' => 1, 'annee' => 2026, 'jours_attribues' => 25, 'jours_pris' => 3],
            ['employe_id' => 6, 'type_conge_id' => 2, 'annee' => 2026, 'jours_attribues' => 10, 'jours_pris' => 0],
        ];

        $this->db->table('soldes')->insertBatch($data);
    }
}
