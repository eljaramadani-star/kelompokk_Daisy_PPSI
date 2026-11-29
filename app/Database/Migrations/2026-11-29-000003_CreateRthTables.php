<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRthTables extends Migration
{
    public function up()
    {
        // 1. rth_categories
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('rth_categories', true);

        // 2. rth
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'category_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 160,
            ],
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 180,
            ],
            'alamat' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'kecamatan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'kelurahan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'deskripsi' => [
                'type' => 'TEXT',
            ],
            'latitude' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,7',
                'null'       => true,
            ],
            'longitude' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,7',
                'null'       => true,
            ],
            'luas_m2' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'kondisi' => [
                'type'       => 'ENUM',
                'constraint' => ['Baik', 'Sedang', 'Buruk'],
                'default'    => 'Baik',
            ],
            'status_data' => [
                'type'       => 'ENUM',
                'constraint' => ['terverifikasi', 'perlu_validasi', 'sementara', 'nonaktif'],
                'default'    => 'terverifikasi',
            ],
            'is_demo' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'cover_photo' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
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
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('kecamatan');
        $this->forge->addKey('kondisi');
        $this->forge->addKey('status_data');
        $this->forge->addForeignKey('category_id', 'rth_categories', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('rth', true);

        // 3. rth_photos
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'rth_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'file_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
            ],
            'storage_driver' => [
                'type'       => 'ENUM',
                'constraint' => ['local', 's3'],
                'default'    => 'local',
            ],
            'keterangan' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'is_cover' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('rth_id', 'rth', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('rth_photos', true);

        // 4. facilities
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_fasilitas' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'icon' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
                'default'    => 'check_circle',
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('nama_fasilitas');
        $this->forge->createTable('facilities', true);

        // 5. rth_facilities
        $this->forge->addField([
            'rth_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'facility_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
        ]);
        $this->forge->addPrimaryKey(['rth_id', 'facility_id']);
        $this->forge->addForeignKey('rth_id', 'rth', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('facility_id', 'facilities', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('rth_facilities', true);
    }

    public function down()
    {
        $this->forge->dropTable('rth_facilities', true);
        $this->forge->dropTable('facilities', true);
        $this->forge->dropTable('rth_photos', true);
        $this->forge->dropTable('rth', true);
        $this->forge->dropTable('rth_categories', true);
    }
}

