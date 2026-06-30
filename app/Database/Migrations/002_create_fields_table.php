<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFieldsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'TEXT', 'null' => true],
            'type'        => ['type' => 'ENUM', 'constraint' => ['indoor', 'outdoor'], 'default' => 'indoor'],
            'price_per_hour' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'open_time'   => ['type' => 'TIME', 'default' => '08:00:00'],
            'close_time'  => ['type' => 'TIME', 'default' => '22:00:00'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('fields');
    }

    public function down()
    {
        $this->forge->dropTable('fields');
    }
}
