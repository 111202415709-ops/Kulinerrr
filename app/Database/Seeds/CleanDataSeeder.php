<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CleanDataSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks to allow truncation
        $this->db->query('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate tables that contain food/store data
        $this->db->table('reviews')->truncate();
        $this->db->table('favorites')->truncate();
        $this->db->table('culinary_place_tags')->truncate();
        $this->db->table('photos')->truncate();
        $this->db->table('notifications')->truncate();
        $this->db->table('culinary_places')->truncate();

        // Re-enable foreign key checks
        $this->db->query('SET FOREIGN_KEY_CHECKS=1;');

        echo "All culinary places, reviews, photos, and related data have been cleared.\n";
    }
}
