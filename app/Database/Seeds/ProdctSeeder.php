<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdctSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Pulpen',
                'category' => 'ATK',
                'type_formula' => 'unit',
                'unit' => 'pcs',
                'price' => 2500,
                'deskripsi' => 'Pulpen tinta hitam'
            ],
            [
                'name' => 'Banner',
                'category' => 'Percetakan',
                'type_formula' => 'area',
                'unit' => 'm2',
                'price' => 50000,
                'deskripsi' => 'Cetak banner per meter persegi'
            ],
        ];

        $this->db->table('products')->insertBatch($data);
    }

}
