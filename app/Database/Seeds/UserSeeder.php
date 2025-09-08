<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{public function run()
    {
        $data = [
            'username' => 'dofan',
            'password' => password_hash('dofan', PASSWORD_DEFAULT),
            'role'     => 'kasir'
        ];

        $this->db->table('users')->insert($data);
    }
}

