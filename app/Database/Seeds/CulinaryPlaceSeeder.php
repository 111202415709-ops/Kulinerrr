<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class CulinaryPlaceSeeder extends Seeder
{
    public function run()
    {
        // Bersihkan data lama
        $this->db->query('SET FOREIGN_KEY_CHECKS=0;');
        $this->db->table('culinary_places')->truncate();
        $this->db->table('photos')->truncate();
        $this->db->query('SET FOREIGN_KEY_CHECKS=1;');

        $places = [
            [
                'name' => 'Nasi Kapau Padangju Mulawarman', 'cat' => 1, 'addr' => 'Jl. Mulawarman Raya No.25, Tembalang', 
                'lat' => -7.0528, 'lng' => 110.4398, 'price' => 'Rp 15.000 - Rp 40.000'
            ],
            [
                'name' => 'Butter Hub Tembalang', 'cat' => 5, 'addr' => 'Jl. Sirojudin No.18, Tembalang', 
                'lat' => -7.0521, 'lng' => 110.4367, 'price' => 'Rp 25.000 - Rp 60.000'
            ],
            [
                'name' => 'Antara Kata Coffee', 'cat' => 5, 'addr' => 'Jl. Durian Raya No.65, Tembalang', 
                'lat' => -7.0450, 'lng' => 110.4350, 'price' => 'Rp 20.000 - Rp 55.000'
            ],
            [
                'name' => 'Penyetan Kuah Mas Mono', 'cat' => 6, 'addr' => 'Jl. Sirojudin No.12, Tembalang', 
                'lat' => -7.0520, 'lng' => 110.4370, 'price' => 'Rp 12.000 - Rp 25.000'
            ],
            [
                'name' => 'Burjo Level Up Banjarsari', 'cat' => 4, 'addr' => 'Jl. Banjarsari No.21, Tembalang', 
                'lat' => -7.0501, 'lng' => 110.4389, 'price' => 'Rp 8.000 - Rp 20.000'
            ],
            [
                'name' => 'Mie Gacoan Tembalang', 'cat' => 1, 'addr' => 'Jl. Prof. Soedarto No.121, Tembalang', 
                'lat' => -7.0490, 'lng' => 110.4410, 'price' => 'Rp 10.000 - Rp 25.000'
            ],
            [
                'name' => 'Tower Coffee', 'cat' => 5, 'addr' => 'Jl. Banjarsari Selatan No.8, Tembalang', 
                'lat' => -7.0535, 'lng' => 110.4365, 'price' => 'Rp 15.000 - Rp 45.000'
            ],
            [
                'name' => 'Special Sambal (SS) Tembalang', 'cat' => 1, 'addr' => 'Jl. Prof. Soedarto, Tembalang', 
                'lat' => -7.0480, 'lng' => 110.4420, 'price' => 'Rp 15.000 - Rp 50.000'
            ],
            [
                'name' => 'Ayam Goreng Ninit', 'cat' => 1, 'addr' => 'Jl. Prof. Soedarto No.10, Tembalang', 
                'lat' => -7.0470, 'lng' => 110.4380, 'price' => 'Rp 20.000 - Rp 40.000'
            ],
            [
                'name' => 'Warmindo Baskoro', 'cat' => 6, 'addr' => 'Jl. Baskoro, Tembalang', 
                'lat' => -7.0545, 'lng' => 110.4400, 'price' => 'Rp 8.000 - Rp 15.000'
            ],
        ];

        foreach ($places as $p) {
            $placeId = $this->db->table('culinary_places')->insert([
                'user_id'       => 1,
                'category_id'   => $p['cat'],
                'name'          => $p['name'],
                'slug'          => url_title($p['name'], '-', true),
                'address'       => $p['addr'],
                'latitude'      => $p['lat'],
                'longitude'     => $p['lng'],
                'price_range'   => $p['price'],
                'description'   => $p['name'] . ' adalah spot kuliner favorit di area Undip Tembalang.',
                'status'        => 'approved',
                'average_rating'=> rand(4, 5) . '.' . rand(0, 9),
                'total_reviews' => rand(10, 100),
                'created_at'    => new Time('now'),
                'updated_at'    => new Time('now'),
            ]);
        }
    }
}
