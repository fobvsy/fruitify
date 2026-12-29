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
        $admin = User::updateOrCreate(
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
                'title' => '5 Buah Terbaik untuk Menjaga Fokus Saat Mengerjakan Tugas',
                'topic' => 'Kandungan Gizi',
                'excerpt' => 'Apel Malang, Alpukat Mentega, Jeruk Medan, dan Anggur Hijau memberi energi stabil serta nutrisi otak tanpa bikin cepat mengantuk.',
                'fruit_guide' => 'Buah kaya serat larut, lemak sehat, dan vitamin C seperti Apel Malang, Alpukat Mentega, Jeruk Medan, serta Anggur Hijau merupakan kombinasi ideal bagi mahasiswa. Energi dilepaskan secara bertahap sehingga fokus belajar lebih tahan lama.',
                'nutrition_info' => "Lemak Tak Jenuh Tunggal (Alpukat): Mendukung aliran darah ke otak dan menjaga kenyang lebih lama\nVitamin C (53 mg/100g pada jeruk): Menjaga daya tahan tubuh saat jadwal tugas padat\nSerat Pektin (2,4 g/100g pada apel): Menstabilkan gula darah agar tidak mudah mengantuk\nAntioksidan Polifenol (Anggur Hijau): Membantu melindungi sel tubuh dari stres oksidatif",
                'selection_tips' => "Pilih apel yang terasa padat, berat di tangan, dan tidak ada bercak lunak pada kulitnya\nPilih jeruk dengan kulit kencang, pori-pori halus, dan terasa berat karena kandungan airnya melimpah\nPilih alpukat mentega yang pangkal tangkainya mudah dilepas dan berwarna hijau kekuningan di bawahnya\nPilih anggur hijau dengan tangkai masih hijau lentur serta butiran yang menempel erat",
                'content' => "Jadwal kuliah pagi hingga lembur mengerjakan tugas sering membuat mahasiswa memilih camilan instan tinggi gula. Akibatnya, energi melonjak cepat lalu turun drastis sehingga muncul rasa kantuk.\n\nMengganti camilan dengan buah segar seperti Apel Malang, Jeruk Medan, Alpukat Mentega, dan Anggur Hijau memberi pasokan glukosa alami, lemak baik, serta serat pangan. Pelepasan energi menjadi jauh lebih stabil selama beberapa jam ke depan.\n\nAgar praktis di kos, siapkan potongan alpukat untuk sarapan atau bawa 1–2 apel utuh dan segenggam anggur hijau sebagai camilan di sela kelas.",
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
                'title' => 'Cara Memilih Alpukat Mentega, Apel & Duku yang Matang Sempurna',
                'topic' => 'Tips Pemilihan Buah',
                'excerpt' => 'Kenali ciri kulit buah, aroma di bagian pangkal, dan tingkat kepadatan daging buah sebelum membelinya agar selalu dapat panen terbaik.',
                'fruit_guide' => 'Alpukat Mentega berkualitas memiliki daging kuning pekat yang tidak berserat dan tidak pahit. Apel Malang unggul pada kerenyahannya, sementara Duku Palembang matang pohon berkulit kuning kecokelatan tipis dengan rasa manis segar.',
                'nutrition_info' => "Vitamin E & Asam Oleat (Alpukat): Menjaga kesehatan kulit dan konsentrasi belajar\nVitamin C & Quercetin (Apel): Mendukung imun dan mempercepat pemulihan saat kurang tidur\nSerat & Mineral Alami (Duku): Membantu pencernaan dan mengembalikan kesegaran tubuh",
                'selection_tips' => "Tekan perlahan alpukat dekat pangkal; matang pas terasa sedikit empuk merata tanpa cekungan lembek\nUntuk Apel Malang, cari kulit berwarna merah kekuningan cerah yang licin dan terasa padat saat diketuk\nPilih duku Palembang yang kulitnya kekuningan bersih, masih menempel kuat di tangkai, dan terasa kenyal\nHindari buah dengan bekas memar kehitaman atau retakan basah karena lebih cepat membusuk",
                'content' => "Memilih buah berkualitas tidak cukup hanya melihat ukuran yang besar. Indikator paling akurat justru datang dari aroma alami, warna pangkal tangkai, dan kepadatan buah saat disentuh ringan.\n\nPada Alpukat Mentega, bila kamu membeli untuk stok 2–3 hari ke depan, pilih yang masih sedikit keras lalu simpan di suhu ruang bersama apel agar matang merata tanpa busuk di bagian ujung.\n\nSedangkan pada Apel Malang dan Duku Palembang, simpan di wadah terbuka yang sejuk dan jauhkan dari sinar matahari langsung agar rasa manis serta kerenyahannya tetap terjaga.",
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
                'title' => 'Panduan Buah Tinggi Air & Antioksidan untuk Cuaca Panas Kampus',
                'topic' => 'Panduan Jenis Buah',
                'excerpt' => 'Buah naga merah, jambu air merah, dan belimbing madu membantu mengembalikan cairan tubuh sekaligus mencukupi kebutuhan antioksidan harian.',
                'fruit_guide' => 'Jambu Air Merah dan Belimbing Madu mengandung lebih dari 90% air alami dengan kalori rendah yang langsung menyegarkan. Buah Naga Merah melengkapi hidrasi dengan pigmen betalain kaya antioksidan dan prebiotik alami.',
                'nutrition_info' => "Kadar Air >90% (Jambu Air & Belimbing): Membantu rehidrasi cepat setelah beraktivitas di luar ruangan\nVitamin C Tinggi (Belimbing Madu): Membantu menangkal radikal bebas dan menjaga kesegaran kulit\nBetalain & Prebiotik (Buah Naga Merah): Menunjang keseimbangan mikrobiota usus\nMagnesium & Zat Besi: Membantu menjaga stamina tubuh sepanjang hari",
                'selection_tips' => "Pilih buah naga dengan kulit merah merata, sisik masih segar kehijauan, dan tidak kering kecokelatan\nPilih jambu air merah yang kulitnya mengilap kencang tanpa lubang kecil bekas ulat\nPilih belimbing madu berwarna kuning keemasan cerah dengan rusuk tebal dan ujung tidak kecokelatan",
                'content' => "Aktivitas berpindah gedung kuliah di siang hari yang terik sering memicu dehidrasi ringan yang membuat kepala terasa berat. Selain air putih, buah berkadar air tinggi membantu mengganti cairan sekaligus elektrolit alami.\n\nJambu Air Merah dan Belimbing Madu sangat praktis dicuci dan langsung dimakan tanpa perlu dikupas, sedangkan Buah Naga Merah cukup dibelah dua lalu disendok.\n\nKombinasikan ketiganya sebagai salad buah segar tanpa tambahan gula berlebih agar manfaat serat dan antioksidannya tetap optimal.",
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
                'title' => 'Tips Menyimpan Buah di Kos Tanpa Kulkas Agar Tahan Lebih Lama',
                'topic' => 'Hemat Mahasiswa',
                'excerpt' => 'Strategi penyimpanan suhu ruang yang hemat biaya agar stok buah mingguan seperti jeruk, duku, dan kelengkeng tidak cepat rusak.',
                'fruit_guide' => 'Buah berkulit pelindung seperti Jeruk Medan, Apel Malang, Duku Palembang, dan Kelengkeng dapat bertahan segar di suhu ruang asalkan ditempatkan pada wadah kering berventilasi baik dan tidak lembap.',
                'nutrition_info' => "Vitamin C Tetap Terjaga: Penyimpanan teduh mencegah oksidasi vitamin akibat panas berlebih\nHemat Pengeluaran Mingguan: Mengurangi risiko buah busuk hingga 50% bagi anak kos",
                'selection_tips' => "Cuci buah hanya tepat sebelum dimakan agar kelembapan tidak memicu jamur pada kulit buah\nGunakan keranjang berlubang atau alas kertas kering agar sirkulasi udara tetap lancar\nSimpan kelengkeng dan duku dalam tangkainya di tempat sejuk agar tidak cepat kering\nPisahkan buah yang sudah sangat matang dari buah yang masih keras supaya tidak mempercepat pembusukan",
                'content' => "Banyak mahasiswa ragu membeli buah dalam jumlah 1 kilogram karena tidak memiliki kulkas di kamar kos. Padahal, dengan teknik penyimpanan yang tepat, buah segar tetap awet selama 4 hingga 7 hari di suhu ruang.\n\nKunci utamanya adalah menjaga permukaan buah tetap kering, menghindari kantong plastik tertutup rapat yang memerangkap uap air, dan rutin mengecek bila ada satu buah yang memar.\n\nDengan belanja buah secukupnya untuk 4–5 hari dan menyimpannya di tempat teduh berventilasi, kamu bisa menikmati camilan sehat setiap hari dengan anggaran yang jauh lebih hemat.",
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
