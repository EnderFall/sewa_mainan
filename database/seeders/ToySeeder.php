<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Toy;
use App\Models\Category;

class ToySeeder extends Seeder
{
    public function run(): void
    {
        $toys = [
            ['category' => 'Mainan Edukasi', 'code' => 'TOY001', 'name' => 'ABC Learning Board', 'age_min' => 2, 'age_max' => 5, 'price' => 15000, 'stock' => 5],
            ['category' => 'Mainan Edukasi', 'code' => 'TOY002', 'name' => 'Number Counting Set', 'age_min' => 3, 'age_max' => 6, 'price' => 12000, 'stock' => 8],
            ['category' => 'Puzzle & Building', 'code' => 'TOY003', 'name' => 'LEGO Classic Set', 'age_min' => 4, 'age_max' => 10, 'price' => 25000, 'stock' => 10],
            ['category' => 'Puzzle & Building', 'code' => 'TOY004', 'name' => 'Wooden Puzzle Animals', 'age_min' => 2, 'age_max' => 5, 'price' => 10000, 'stock' => 12],
            ['category' => 'Mainan Outdoor', 'code' => 'TOY005', 'name' => 'Kids Soccer Ball', 'age_min' => 5, 'age_max' => 12, 'price' => 8000, 'stock' => 15],
            ['category' => 'Mainan Outdoor', 'code' => 'TOY006', 'name' => 'Mini Basketball Hoop', 'age_min' => 4, 'age_max' => 10, 'price' => 20000, 'stock' => 6],
            ['category' => 'Boneka & Action Figure', 'code' => 'TOY007', 'name' => 'Teddy Bear Large', 'age_min' => 0, 'age_max' => 12, 'price' => 18000, 'stock' => 7],
            ['category' => 'Boneka & Action Figure', 'code' => 'TOY008', 'name' => 'Superhero Action Figure Set', 'age_min' => 4, 'age_max' => 10, 'price' => 15000, 'stock' => 10],
            ['category' => 'Mainan Musik', 'code' => 'TOY009', 'name' => 'Kids Xylophone', 'age_min' => 2, 'age_max' => 6, 'price' => 12000, 'stock' => 5],
            ['category' => 'Mainan Musik', 'code' => 'TOY010', 'name' => 'Mini Piano Keyboard', 'age_min' => 3, 'age_max' => 8, 'price' => 20000, 'stock' => 4],
            ['category' => 'Vehicle & Remote Control', 'code' => 'TOY011', 'name' => 'RC Racing Car', 'age_min' => 6, 'age_max' => 12, 'price' => 30000, 'stock' => 8],
            ['category' => 'Vehicle & Remote Control', 'code' => 'TOY012', 'name' => 'Die-cast Car Collection', 'age_min' => 3, 'age_max' => 10, 'price' => 10000, 'stock' => 20],
        ];

        foreach ($toys as $toyData) {
            $category = Category::where('name', $toyData['category'])->first();
            
            Toy::create([
                'code' => $toyData['code'],
                'name' => $toyData['name'],
                'description' => 'Mainan berkualitas untuk anak usia ' . $toyData['age_min'] . '-' . $toyData['age_max'] . ' tahun.',
                'category_id' => $category->id,
                'age_min' => $toyData['age_min'],
                'age_max' => $toyData['age_max'],
                'base_rental_price' => $toyData['price'],
                'stock_total' => $toyData['stock'],
                'stock_available' => $toyData['stock'],
                'default_condition' => 'good',
                'is_active' => true,
            ]);
        }
    }
}
