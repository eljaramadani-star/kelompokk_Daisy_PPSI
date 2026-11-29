<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReportsTables extends Migration
{
    public function up()
    {
        // 1. reports
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nomor_laporan' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'user_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'rth_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
                'null'     => true,
            ],
            'lokasi_umum' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
            ],
            'kategori' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'Fasilitas rusak',
                    'Sampah atau kebersihan',
                    'Tanaman rusak atau kurang terawat',
                    'Penerangan atau keamanan',
                    'Drainase atau genangan',
                    'Kerusakan area/jalur taman',
                    'Lainnya',
                ],
            ],
            'deskripsi' => [
                'type' => 'TEXT',
            ],
            'latitude' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,7',
            ],
            'longitude' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,7',
            ],
            'prioritas' => [
                'type'       => 'ENUM',
                'constraint' => ['Rendah', 'Sedang', 'Tinggi'],
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'Menunggu Verifikasi',
                    'Dalam Verifikasi',
                    'Ditolak',
                    'Terverifikasi',
                    'Ditugaskan',
                    'Dalam Penanganan',
                    'Menunggu Pemeriksaan Hasil',
                    'Selesai',
                ],
                'default' => 'Menunggu Verifikasi',
            ],
            'alasan_penolakan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'catatan_penyelesaian' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'verified_by' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
                'null'     => true,
            ],
            'verified_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'completed_at' => [
                'type' => 'DATETIME',
                'null' => true,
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
        $this->forge->addUniqueKey('nomor_laporan');
        $this->forge->addKey('status');
        $this->forge->addKey('prioritas');
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('rth_id', 'rth', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('verified_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('reports', true);

        // 2. report_attachments
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'report_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'uploaded_by' => [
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
            'original_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'mime_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
            ],
            'file_size' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'jenis_bukti' => [
                'type'       => 'ENUM',
                'constraint' => ['awal', 'progres', 'tindak_lanjut'],
                'default'    => 'awal',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('report_id', 'reports', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('uploaded_by', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('report_attachments', true);

        // 3. report_assignments
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'report_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'officer_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'assigned_by' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'assigned_at' => [
                'type' => 'DATETIME',
            ],
            'due_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'catatan_penugasan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['report_id', 'is_active']);
        $this->forge->addForeignKey('report_id', 'reports', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('assigned_by', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('report_assignments', true);

        // 4. work_updates
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'report_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'officer_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'catatan' => [
                'type' => 'TEXT',
            ],
            'status_pekerjaan' => [
                'type'       => 'ENUM',
                'constraint' => ['Dalam Penanganan', 'Menunggu Pemeriksaan Hasil'],
            ],
            'attachment_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
                'null'     => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('report_id', 'reports', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('attachment_id', 'report_attachments', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('work_updates', true);

        // 5. report_status_history (Audit Log)
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'report_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
                'null'     => true,
            ],
            'changed_by' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'aksi' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
            ],
            'status_sebelum' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
                'null'       => true,
            ],
            'status_sesudah' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
                'null'       => true,
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'metadata_json' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'changed_at' => [
                'type' => 'DATETIME',
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('aksi');
        $this->forge->addKey('changed_at');
        $this->forge->addForeignKey('report_id', 'reports', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('changed_by', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('report_status_history', true);
    }

    public function down()
    {
        $this->forge->dropTable('report_status_history', true);
        $this->forge->dropTable('work_updates', true);
        $this->forge->dropTable('report_assignments', true);
        $this->forge->dropTable('report_attachments', true);
        $this->forge->dropTable('reports', true);
    }
}

