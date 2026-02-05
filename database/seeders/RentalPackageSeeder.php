<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RentalPackage;
use App\Models\RentalPackageItem;
use App\Models\Toy;
use Illuminate\Support\Str;

class RentalPackageSeeder extends Seeder
{
    public function run(): void
    {
        // Paket Edukasi Balita
        $package1 = RentalPackage::create([
            'name' => 'Paket Edukasi Balita',
            'slug' => 'paket-edukasi-balita',
            'description' => 'Paket lengkap mainan edukasi untuk balita 2-5 tahun',
            'duration_type' => 'weekly',
            'duration_value' => 1,
            'price' => 50000,
            'discount_percentage' => 10,
            'is_active' => true,
        ]);
        
        $toys1 = Toy::whereIn('code', ['TOY001', 'TOY002', 'TOY004'])->get();
        foreach ($toys1 as $toy) {
            RentalPackageItem::create([
                'rental_package_id' => $package1->id,
                'toy_id' => $toy->id,
                'quantity' => 1,
            ]);
        }

        // Paket Kreatif Builder
        $package2 = RentalPackage::create([
            'name' => 'Paket Kreatif Builder',
            'slug' => 'paket-kreatif-builder',
            'description' => 'Paket mainan building & konstruksi untuk anak kreatif',
            'duration_type' => 'monthly',
            'duration_value' => 1,
            'price' => 80000,
            'discount_percentage' => 15,
            'is_active' => true,
        ]);
        
        $toys2 = Toy::whereIn('code', ['TOY003', 'TOY004'])->get();
        foreach ($toys2 as $toy) {
            RentalPackageItem::create([
                'rental_package_id' => $package2->id,
                'toy_id' => $toy->id,
                'quantity' => 1,
            ]);
        }

        // Paket Outdoor Fun
        $package3 = RentalPackage::create([
            'name' => 'Paket Outdoor Fun',
            'slug' => 'paket-outdoor-fun',
            'description' => 'Mainan outdoor untuk aktivitas fisik anak',
            'duration_type' => 'daily',
            'duration_value' => 3,
            'price' => 35000,
            'discount_percentage' => 5,
            'is_active' => true,
        ]);
        
        $toys3 = Toy::whereIn('code', ['TOY005', 'TOY006'])->get();
        foreach ($toys3 as $toy) {
            RentalPackageItem::create([
                'rental_package_id' => $package3->id,
                'toy_id' => $toy->id,
                'quantity' => 1,
            ]);
        }
    }
}
