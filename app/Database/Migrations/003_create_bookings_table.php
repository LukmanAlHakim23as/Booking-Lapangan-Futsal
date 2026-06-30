<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'booking_code'   => ['type' => 'VARCHAR', 'constraint' => 30],
            'user_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'field_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'customer_name'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'customer_phone' => ['type' => 'VARCHAR', 'constraint' => 20],
            'booking_date'   => ['type' => 'DATE'],
            'start_time'     => ['type' => 'TIME'],
            'end_time'       => ['type' => 'TIME'],
            'duration'       => ['type' => 'INT', 'constraint' => 3, 'comment' => 'in hours'],
            'total_price'    => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'booking_type'   => ['type' => 'ENUM', 'constraint' => ['online', 'walkin'], 'default' => 'online'],
            'status'         => ['type' => 'ENUM', 'constraint' => ['pending', 'confirmed', 'checkin', 'checkout', 'noshow', 'cancelled', 'expired'], 'default' => 'pending'],
            'notes'          => ['type' => 'TEXT', 'null' => true],
            'checkin_at'     => ['type' => 'DATETIME', 'null' => true],
            'checkout_at'    => ['type' => 'DATETIME', 'null' => true],
            'expired_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('booking_code');
        $this->forge->addForeignKey('field_id', 'fields', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bookings');
    }

    public function down()
    {
        $this->forge->dropTable('bookings');
    }
}
