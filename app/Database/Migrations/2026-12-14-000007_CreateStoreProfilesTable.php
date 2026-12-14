<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStoreProfilesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'store_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'owner_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'tagline' => [
                'type'       => 'VARCHAR',
                'constraint' => 160,
                'default'    => '1 Mesin 1 Pelanggan — Bersih, Wangi & Rapi',
            ],
            'address' => [
                'type' => 'TEXT',
            ],
            'maps_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'operating_hours' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'contact_whatsapp' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'contact_whatsapp_2' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],
            'bank_accounts_json' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'qris_image_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'qris_nmid' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
                'null'       => true,
            ],
            'rfm_config_json' => [
                'type' => 'TEXT',
            ],
            'history_text' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'vision_text' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'mission_text' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('store_profiles', true);
    }

    public function down()
    {
        $this->forge->dropTable('store_profiles', true);
    }
}
