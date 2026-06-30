<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'booking_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'payment_method' => ['type' => 'ENUM', 'constraint' => ['transfer', 'qris', 'cash'], 'default' => 'transfer'],
            'amount'         => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'proof_image'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'bank_name'      => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'account_number' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'status'         => ['type' => 'ENUM', 'constraint' => ['pending', 'verified', 'rejected'], 'default' => 'pending'],
            'verified_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'verified_at'    => ['type' => 'DATETIME', 'null' => true],
            'notes'          => ['type' => 'TEXT', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments');
    }

    public function down()
    {
        $this->forge->dropTable('payments');
    }
}
