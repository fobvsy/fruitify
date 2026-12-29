<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\EducationArticle;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@fruitify.test');
        $adminName = env('ADMIN_NAME', 'Admin Fruitify');
        $adminPassword = env('ADMIN_PASSWORD', 'password');

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => $adminName,
                'password' => Hash::make($adminPassword),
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
            ['description' => 'Aneka buah kaya vitamin C dan antioksidan untuk menjaga daya tahan tubuh selama kuliah.']
        );

        // Bersihkan produk dummy lama yang tidak digunakan jika belum pernah dipakai di pesanan/keranjang
        Product::whereIn('name', [
            'Pisang Cavendish (1 sisir)',
            'Mangga Harum Manis (1 kg)',
            'Semangka Merah Tanpa Biji',
            'Durian Lokal Montong (1 buah)',
        ])
            ->whereDoesntHave('orderItems')
            ->whereDoesntHave('carts')
            ->delete();

        $products = [
            [
                'category_id' => $lokal->id,
                'name' => 'Apel Malang Segar (1 kg)',
                'price' => 24000,
                'stock' => 25,
                'description' => 'Apel Malang renyah dengan perpaduan rasa manis dan sedikit asam, cocok untuk camilan belajar.',
                'asset' => 'apel-malang.webp',
            ],
            [
                'category_id' => $jeruk->id,
                'name' => 'Jeruk Medan Manis (1 kg)',
                'price' => 22000,
                'stock' => 24,
                'description' => 'Jeruk berair melimpah dengan kandungan vitamin C tinggi untuk menjaga daya tahan tubuh.',
                'asset' => 'jeruk-medan.webp',
            ],
            [
                'category_id' => $tropis->id,
                'name' => 'Alpukat Mentega (1 kg)',
                'price' => 32000,
                'stock' => 18,
                'description' => 'Daging buah kuning pulen, lembut, dan kaya lemak sehat untuk sarapan mahasiswa.',
                'asset' => 'alpukat-mentega.webp',
            ],
            [
                'category_id' => $tropis->id,
                'name' => 'Buah Naga Merah (1 kg)',
                'price' => 20000,
                'stock' => 16,
                'description' => 'Kaya antioksidan betalain dan serat alami untuk mendukung kesehatan pencernaan.',
                'asset' => 'buah-naga-merah.webp',
            ],
            [
                'category_id' => $jeruk->id,
                'name' => 'Anggur Hijau Segar (500 g)',
                'price' => 29000,
                'stock' => 14,
                'description' => 'Anggur hijau renyah tanpa rasa sepat, manis menyegarkan untuk camilan cepat di kos.',
                'asset' => 'anggur-hijau.webp',
            ],
            [
                'category_id' => $jeruk->id,
                'name' => 'Belimbing Madu (1 kg)',
                'price' => 18000,
                'stock' => 15,
                'description' => 'Belimbing kuning keemasan yang renyah, berair banyak, dan rendah kalori.',
                'asset' => 'belimbing-madu.webp',
            ],
            [
                'category_id' => $lokal->id,
                'name' => 'Jambu Air Merah (1 kg)',
                'price' => 17000,
                'stock' => 20,
                'description' => 'Jambu air merah segar dan renyah dengan kadar air tinggi, pas dinikmati siang hari.',
                'asset' => 'jambu-air.webp',
            ],
            [
                'category_id' => $lokal->id,
                'name' => 'Duku Palembang (1 kg)',
                'price' => 26000,
                'stock' => 9,
                'description' => 'Duku manis khas Palembang berdaging bening tebal dengan biji kecil.',
                'asset' => 'duku-palembang.webp',
            ],
            [
                'category_id' => $tropis->id,
                'name' => 'Kelengkeng Manis (500 g)',
                'price' => 23000,
                'stock' => 12,
                'description' => 'Kelengkeng segar beraroma harum dan rasa manis legit, praktis dinikmati kapan saja.',
                'asset' => 'kelengkeng.webp',
            ],
        ];

        $seededProducts = [];
        foreach ($products as $data) {
            $assetFile = $data['asset'];
            unset($data['asset']);

            $data['image'] = $this->publishSeedAsset($assetFile, 'products');

            $product = Product::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
            $seededProducts[$product->name] = $product;
        }

        $articles = [
            [
                'slug' => 'buah-terbaik-menjaga-fokus-kuliah',
                'title' => '4 Buah Segar untuk Menjaga Fokus Saat Mengerjakan Tugas',
                'topic' => 'Kandungan Gizi',
                'excerpt' => 'Apel Malang, Alpukat Mentega, Jeruk Medan, dan Anggur Hijau memberi energi bertahap tanpa bikin cepat mengantuk saat belajar.',
                'fruit_guide' => 'Apel Malang, Alpukat Mentega, Jeruk Medan, dan Anggur Hijau mengandung serat pangan, lemak sehat, dan vitamin C. Energi dari buah segar dilepaskan lebih stabil dibanding camilan manis kemasan.',
                'nutrition_info' => "Lemak Tak Jenuh Tunggal (Alpukat): Membantu rasa kenyang bertahan lebih lama saat kuliah pagi\nVitamin C (Jeruk Medan): Mendukung daya tahan tubuh ketika jadwal tugas padat\nSerat Pektin (Apel Malang): Memperlambat penyerapan gula agar energi tidak turun mendadak\nAntioksidan Polifenol (Anggur Hijau): Membantu menjaga kebugaran sel tubuh",
                'selection_tips' => "Pilih apel yang terasa padat, berat di tangan, dan bebas bercak lunak pada kulitnya\nPilih jeruk dengan kulit kencang, pori-pori halus, dan terasa berat karena banyak air\nPilih alpukat mentega yang pangkal tangkainya mudah dilepas dengan bagian dalam hijau kekuningan\nPilih anggur hijau dengan tangkai lentur serta butiran yang menempel erat",
                'content' => "Jadwal kuliah pagi sampai lembur mengerjakan tugas sering membuat mahasiswa memilih camilan tinggi gula. Energi memang naik cepat, lalu turun drastis sehingga mata cepat terasa berat.\n\nMengganti camilan dengan Apel Malang, Jeruk Medan, Alpukat Mentega, atau Anggur Hijau memberi glukosa alami yang diimbangi serat pangan dan lemak sehat. Tubuh mendapat asupan energi yang lebih stabil untuk belajar beberapa jam ke depan.\n\nSupaya praktis di kos, siapkan potongan alpukat untuk sarapan, atau bawa apel utuh dan segenggam anggur hijau di tas sebagai camilan di sela jam kuliah.",
                'asset' => 'apel-malang.webp',
                'published_at' => now()->subDays(1),
                'products' => [
                    'Apel Malang Segar (1 kg)',
                    'Alpukat Mentega (1 kg)',
                    'Jeruk Medan Manis (1 kg)',
                    'Anggur Hijau Segar (500 g)',
                ],
            ],
            [
                'slug' => 'cara-memilih-apel-malang-dan-mangga-segar',
                'title' => 'Cara Memilih Alpukat Mentega, Apel, dan Duku yang Matang Pas',
                'topic' => 'Tips Pemilihan Buah',
                'excerpt' => 'Cek kulit, aroma pangkal tangkai, dan kepadatan daging buah sebelum membeli agar mendapat buah yang manis dan segar.',
                'fruit_guide' => 'Alpukat Mentega yang baik berdaging kuning pekat, pulen, dan tidak berserat. Apel Malang terasa renyah dengan rasa manis sedikit asam, sedangkan Duku Palembang matang pohon berkulit kuning kecokelatan tipis dengan rasa manis segar.',
                'nutrition_info' => "Vitamin E dan Lemak Baik (Alpukat): Membantu menjaga fokus belajar dan rasa kenyang\nVitamin C dan Serat (Apel): Mendukung daya tahan tubuh dan pencernaan\nMineral Alami (Duku): Membantu menyegarkan tubuh setelah aktivitas kampus",
                'selection_tips' => "Tekan perlahan alpukat di dekat pangkal; buah yang matang pas terasa sedikit empuk merata tanpa bagian lembek\nPilih Apel Malang dengan kulit cerah licin dan terasa padat saat dipegang\nPilih Duku Palembang yang kulitnya kekuningan bersih, masih menempel di tangkai, dan terasa kenyal\nHindari buah dengan memar kehitaman atau retakan basah karena lebih cepat busuk",
                'content' => "Aroma di pangkal tangkai, warna kulit, dan kepadatan buah jauh lebih akurat untuk menilai kematangan daripada ukurannya.\n\nJika membeli Alpukat Mentega untuk stok beberapa hari, pilih yang masih agak keras lalu simpan di suhu ruang bersama apel agar matang merata tanpa busuk di bagian ujung.\n\nUntuk Apel Malang dan Duku Palembang, taruh di wadah terbuka di tempat sejuk dan jauh dari sinar matahari langsung agar rasa manis dan kerenyahannya lebih awet.",
                'asset' => 'alpukat-mentega.webp',
                'published_at' => now()->subDays(3),
                'products' => [
                    'Alpukat Mentega (1 kg)',
                    'Apel Malang Segar (1 kg)',
                    'Duku Palembang (1 kg)',
                ],
            ],
            [
                'slug' => 'panduan-buah-tinggi-air-dan-antioksidan',
                'title' => 'Buah Tinggi Air dan Antioksidan untuk Cuaca Panas di Kampus',
                'topic' => 'Panduan Jenis Buah',
                'excerpt' => 'Buah naga merah, jambu air merah, dan belimbing madu membantu mengganti cairan tubuh sekaligus menambah asupan antioksidan.',
                'fruit_guide' => 'Jambu Air Merah dan Belimbing Madu memiliki kadar air tinggi dengan rasa segar ringan. Buah Naga Merah melengkapinya dengan pigmen betalain kaya antioksidan dan serat prebiotik untuk pencernaan.',
                'nutrition_info' => "Kadar Air Tinggi (Jambu Air dan Belimbing): Membantu mengembalikan cairan tubuh setelah beraktivitas di luar ruangan\nVitamin C (Belimbing Madu): Mendukung daya tahan tubuh dan kesehatan kulit\nBetalain dan Serat (Buah Naga Merah): Membantu menjaga kesehatan pencernaan",
                'selection_tips' => "Pilih buah naga dengan kulit merah merata dan sisik masih segar kehijauan\nPilih jambu air merah yang kulitnya mengilap kencang tanpa lubang kecil bekas ulat\nPilih belimbing madu berwarna kuning keemasan cerah dengan rusuk tebal dan ujung tidak kecokelatan",
                'content' => "Berpindah gedung kuliah saat siang terik sering membuat tubuh cepat haus dan kepala terasa berat. Selain minum air putih, buah berkadar air tinggi ikut membantu mengganti cairan dan mineral alami.\n\nJambu Air Merah dan Belimbing Madu cukup dicuci lalu langsung dimakan tanpa dikupas, sementara Buah Naga Merah tinggal dibelah dua dan disendok.\n\nKamu bisa mencampurkan ketiganya menjadi salad buah sederhana tanpa tambahan kental manis agar serat dan rasa segarnya tetap terasa.",
                'asset' => 'buah-naga-merah.webp',
                'published_at' => now()->subDays(5),
                'products' => [
                    'Buah Naga Merah (1 kg)',
                    'Jambu Air Merah (1 kg)',
                    'Belimbing Madu (1 kg)',
                ],
            ],
            [
                'slug' => 'menyimpan-buah-di-kos-tanpa-kulkas',
                'title' => 'Cara Menyimpan Buah di Kos Tanpa Kulkas Agar Lebih Awet',
                'topic' => 'Hemat Mahasiswa',
                'excerpt' => 'Langkah sederhana menyimpan jeruk, apel, duku, dan kelengkeng di suhu ruang supaya tidak cepat lembek atau berjamur.',
                'fruit_guide' => 'Jeruk Medan, Apel Malang, Duku Palembang, dan Kelengkeng cukup tahan disimpan di suhu ruang asalkan wadahnya kering, punya aliran udara, dan diletakkan di tempat teduh.',
                'nutrition_info' => "Kesegaran Lebih Terjaga: Tempat teduh mencegah buah cepat layu akibat panas kamar\nBelanja Lebih Hemat: Buah tidak cepat terbuang busuk sehingga stok camilan kos lebih awet",
                'selection_tips' => "Cuci buah tepat sebelum dimakan agar kulitnya tidak lembap dan berjamur\nSimpan di keranjang berlubang atau wadah beralas kertas kering supaya udara tetap mengalir\nBiarkan kelengkeng dan duku tetap pada tangkainya di tempat teduh agar kulit tidak cepat kering\nPisahkan buah yang sudah sangat matang dari buah yang masih keras",
                'content' => "Banyak mahasiswa ragu membeli buah sekilo karena kamar kos tidak punya kulkas. Dengan cara simpan yang benar, buah berkulit tebal tetap bisa dinikmati beberapa hari di suhu ruang.\n\nKuncinya sederhana: jaga permukaan buah tetap kering, jangan dibiarkan terikat di kantong plastik tertutup, dan segera pisahkan buah yang mulai memar agar tidak menular ke buah lain.\n\nBelilah buah secukupnya untuk konsumsi beberapa hari lalu simpan di sudut kamar yang teduh agar kamu tetap punya stok buah segar tanpa boros.",
                'asset' => 'jeruk-medan.webp',
                'published_at' => now()->subDays(7),
                'products' => [
                    'Jeruk Medan Manis (1 kg)',
                    'Duku Palembang (1 kg)',
                    'Kelengkeng Manis (500 g)',
                ],
            ],
        ];

        foreach ($articles as $articleData) {
            $productNames = $articleData['products'];
            $assetFile = $articleData['asset'];
            unset($articleData['products'], $articleData['asset']);

            $article = EducationArticle::updateOrCreate(
                ['slug' => $articleData['slug']],
                array_merge($articleData, [
                    'user_id' => $admin->id,
                    'thumbnail' => $this->publishSeedAsset($assetFile, 'articles'),
                    'status' => EducationArticle::STATUS_PUBLISHED,
                ])
            );

            $productIds = collect($productNames)
                ->map(fn (string $name) => $seededProducts[$name]->id ?? null)
                ->filter()
                ->values()
                ->all();

            $article->products()->sync($productIds);
        }
    }

    private function publishSeedAsset(string $filename, string $folder): ?string
    {
        $source = database_path('seeders/assets/fruits/' . $filename);
        if (! is_file($source)) {
            return null;
        }

        $target = trim($folder, '/') . '/' . $filename;
        if (! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        return $target;
    }
}
