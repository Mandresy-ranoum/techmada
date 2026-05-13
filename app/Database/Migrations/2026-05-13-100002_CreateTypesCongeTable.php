<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTypesCongeTable extends Migration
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
            'libelle' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'jours_annuels' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'deductible' => [
                'type' => 'TINYINT',
                'default' => 1,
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
        $this->forge->createTable('types_conge');
    }

    public function down()
    {
        $this->forge->dropTable('types_conge');
    }
}
