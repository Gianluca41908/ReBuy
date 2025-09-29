<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */

    public $categories = [
        'elettronica',
        'abbigliamento',
        'salute_e_bellezza',
        'casa_e_giardinaggio',
        'giocattoli',
        'sport',
        'animali_domestici',
        'libri_e_riviste',
        'accessori',
        'motori'
    ];

    public function run(): void {
        foreach ($this->categories as $category){
            Category::create([
                'name' => $category
            ]);
        }
    }
}
