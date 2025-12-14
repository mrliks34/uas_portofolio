<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InisialisasiDatabase extends Migration
{
    public function up()
    {
        // 1. Tabel Users (Untuk Login Admin)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'username' => ['type' => 'VARCHAR', 'constraint' => 100],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users');

        // 2. Tabel Biodata 
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'nama_lengkap' => ['type' => 'VARCHAR', 'constraint' => 100],
            'alamat' => ['type' => 'TEXT'],
            'no_hp' => ['type' => 'VARCHAR', 'constraint' => 20],
            'email' => ['type' => 'VARCHAR', 'constraint' => 100],
            'deskripsi_diri' => ['type' => 'TEXT'],
            'foto_profil' => ['type' => 'VARCHAR', 'constraint' => 255],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('biodata');

        // 3. Tabel Pendidikan 
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'jenjang' => ['type' => 'VARCHAR', 'constraint' => 50],
            'nama_sekolah' => ['type' => 'VARCHAR', 'constraint' => 100],
            'tahun_masuk' => ['type' => 'YEAR'],
            'tahun_lulus' => ['type' => 'YEAR'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pendidikan');

        // 4. Tabel Aktivitas 
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'nama_aktivitas' => ['type' => 'VARCHAR', 'constraint' => 255],
            'tanggal' => ['type' => 'DATE'],
            'jam' => ['type' => 'TIME'],
            'deskripsi' => ['type' => 'TEXT'],
            'foto' => ['type' => 'VARCHAR', 'constraint' => 255], // Nama file foto
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('aktivitas');

        // 5. Tabel Tasks (Fitur Tambahan/Balsamiq - Task Management)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'task_name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'category' => ['type' => 'VARCHAR', 'constraint' => 50],
            'source' => ['type' => 'ENUM', 'constraint' => ['manual', 'api_kampus'], 'default' => 'manual'],
            'due_date' => ['type' => 'DATETIME', 'null' => true],
            'is_completed' => ['type' => 'BOOLEAN', 'default' => false],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tasks');
    }

    public function down()
    {
        // Urutan drop dibalik
        $this->forge->dropTable('tasks');
        $this->forge->dropTable('aktivitas');
        $this->forge->dropTable('pendidikan');
        $this->forge->dropTable('biodata');
        $this->forge->dropTable('users');
    }
}
