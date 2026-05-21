<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username'   => 'Super Admin',
                'email'      => 'admin@kuliner.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'is_active'  => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            // Opsional: Tambahkan kontributor demo
            [
                'username'   => 'contributor_demo',
                'email'      => 'demo@kuliner.com',
                'password'   => password_hash('demo123', PASSWORD_DEFAULT),
                'role'       => 'contributor',
                'is_active'  => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'user_demo',
                'email'      => 'user@kuliner.com',
                'password'   => password_hash('user123', PASSWORD_DEFAULT),
                'role'       => 'contributor', // or 'user' if role exists
                'is_active'  => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Using Query Builder
        $this->db->table('users')->insertBatch($data);
    }
}
