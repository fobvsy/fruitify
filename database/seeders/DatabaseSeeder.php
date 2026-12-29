<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@fruitify.test'],
            [
                'name' => 'Admin Fruitify',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'phone' => '081200000001',
                'address' => 'Kantor Fruitify Kampus',
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@fruitify.test'],
            [
                'name' => 'Farrel Mahasiswa',
                'password' => Hash::make('password'),
                'role' => User::ROLE_MAHASISWA,
                'phone' => '081200000002',
                'address' => 'Kos Melati No. 12, dekat Gedung Teknik',
            ]
        );

        $tropis = Category::firstOrCreate(
            ['name' => 'Buah Tropis'],
            ['description' => 'Buah segar khas iklim tropis dengan rasa manis alami dan kaya vitamin.']
        );

        $lokal = Category::firstOrCreate(
            ['name' => 'Buah Lokal'],
            ['description' => 'Buah pilihan langsung dari petani lokal dengan harga ramah mahasiswa.']
        );

        $jeruk = Category::firstOrCreate(
            ['name' => 'Citrus & Vitamin C'],
            ['description' => 'Aneka jeruk segar untuk menjaga daya tahan tubuh selama kuliah.']
        );

        $products = [
            [
                'category_id' => $lokal->id,
                'name' => 'Apel Malang Segar (1 kg)',
                'price' => 24000,
                'stock' => 25,
                'description' => 'Apel Malang renyah dengan perpaduan rasa manis dan sedikit asam, cocok untuk camilan belajar.',
            ],
            [
                'category_id' => $tropis->id,
                'name' => 'Pisang Cavendish (1 sisir)',
                'price' => 18000,
                'stock' => 30,
                'description' => 'Sumber energi praktis kaya kalium untuk sarapan cepat sebelum kelas pagi.',
            ],
            [
                'category_id' => $jeruk->id,
                'name' => 'Jeruk Medan Manis (1 kg)',
                'price' => 22000,
                'stock' => 20,
                'description' => 'Jeruk berair banyak dengan kandungan vitamin C tinggi untuk jaga imun.',
            ],
            [
                'category_id' => $tropis->id,
                'name' => 'Mangga Harum Manis (1 kg)',
                'price' => 28000,
                'stock' => 15,
                'description' => 'Daging buah tebal, lembut, wangi, dan manis alami langsung dari kebun.',
            ],
            [
                'category_id' => $lokal->id,
                'name' => 'Semangka Merah Tanpa Biji',
                'price' => 19000,
                'stock' => 8,
                'description' => 'Segar menghidrasi tubuh di siang hari yang panas.',
            ],
            [
                'category_id' => $tropis->id,
                'name' => 'Buah Naga Merah (1 kg)',
                'price' => 20000,
                'stock' => 12,
                'description' => 'Kaya antioksidan dan serat untuk mendukung kesehatan pencernaan.',
            ],
        ];

        foreach ($products as $data) {
            Product::firstOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
