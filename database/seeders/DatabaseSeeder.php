<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Roles
        \Spatie\Permission\Models\Role::create(['name' => 'admin']);
        \Spatie\Permission\Models\Role::create(['name' => 'mitra']);

        // 2. Create Admin User
        $admin = User::create([
            'name' => 'Admin SGP',
            'email' => 'admin@sgp.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        // 3. Create Products
        $products = [
            [
                'name' => 'Buku Tulis Al-Khwarizmi',
                'slug' => 'buku-tulis-al-khwarizmi',
                'description' => 'Buku tulis edisi Al-Khwarizmi. Menyajikan inspirasi tokoh ilmuwan Muslim yang ahli dalam matematika dan algoritma.',
                'price' => 50000,
                'stock' => 120,
                'image' => '/images/BUKU1_clean.png',
            ],
            [
                'name' => 'Buku Tulis Al-Jazari',
                'slug' => 'buku-tulis-al-jazari',
                'description' => 'Buku tulis edisi Al-Jazari. Menginspirasi semangat belajar melalui tokoh perintis ilmu mekanik dan teknik mesin Islam.',
                'price' => 50000,
                'stock' => 85,
                'image' => '/images/BUKU2_clean.png',
            ],
            [
                'name' => 'Buku Tulis Ibnu Al-Haitham',
                'slug' => 'buku-tulis-ibnu-al-haitham',
                'description' => 'Buku tulis edisi Ibnu Al-Haitham. Mengenalkan bapak optik modern yang mengagumkan melalui desain cover inspiratif.',
                'price' => 50000,
                'stock' => 94,
                'image' => '/images/BUKU3_clean.png',
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
