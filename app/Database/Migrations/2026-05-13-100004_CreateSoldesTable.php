<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSoldesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'employe_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'type_conge_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'annee' => [
                'type' => 'INT',
                'constraint' => 4,
            ],
            'jours_attribues' => [
                'type' => 'DECIMAL',
                'constraint' => [5, 2],
            ],
            'jours_pris' => [
                'type' => 'DECIMAL',
                'constraint' => [5, 2],
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new \DateTime(),
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'default' => new \DateTime(),
            ],
        ]);

        $this->forge->addKey('id', false, true);
        $this->forge->addForeignKey('employe_id', 'employes', 'id', '', 'CASCADE');
        $this->forge->addForeignKey('type_conge_id', 'types_conge', 'id', '', 'CASCADE');
        $this->forge->createTable('soldes');
    }

    public function down()
    {
        $this->forge->dropTable('soldes');
    }
}
