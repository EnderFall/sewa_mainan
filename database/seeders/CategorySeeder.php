<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Mainan Edukasi',
                'slug' => 'mainan-edukasi',
                'description' => 'Mainan yang membantu perkembangan kognitif dan motorik anak',
                'icon' => '📚',
            ],
            [
                'name' => 'Puzzle & Building',
                'slug' => 'puzzle-building',
                'description' => 'Mainan puzzle, lego, dan building blocks',
                'icon' => '🧩',
            ],
            [
                'name' => 'Mainan Outdoor',
                'slug' => 'mainan-outdoor',
                'description' => 'Mainan untuk aktivitas luar ruangan',
                'icon' => '⚽',
            ],
            [
                'name' => 'Boneka & Action Figure',
                'slug' => 'boneka-action-figure',
                'description' => 'Boneka, action figure, dan mainan karakter',
                'icon' => '🧸',
            ],
            [
                'name' => 'Mainan Musik',
                'slug' => 'mainan-musik',
                'description' => 'Alat musik mainan untuk anak',
                'icon' => '🎵',
            ],
            [
                'name' => 'Vehicle & Remote Control',
                'slug' => 'vehicle-rc',
                'description' => 'Mobil-mobilan, RC, dan mainan kendaraan',
                'icon' => '🚗',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
