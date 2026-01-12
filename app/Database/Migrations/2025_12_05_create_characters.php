<?php
// app/Database/Migrations/2025_12_05_create_characters.php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCharacters extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'unique'     => true,
            ],
            'japanese_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'dormitory' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'school_year' => [
                'type'       => 'INT',
                'constraint' => 1,
            ],
            'birthday' => [
                'type'       => 'DATE',
                'null'       => true,
            ],
            'magic_type' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'unique_magic' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'personality' => [
                'type'       => 'TEXT',
            ],
            'image_url' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('characters');
    }

    public function down()
    {
        $this->forge->dropTable('characters');
    }
}