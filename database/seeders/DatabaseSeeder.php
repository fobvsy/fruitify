<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\EducationArticle;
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

        $seededProducts = [];
        foreach ($products as $data) {
            $product = Product::firstOrCreate(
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
                'excerpt' => 'Pisang, apel, dan jeruk mengandung gula alami, serat, serta vitamin yang membantu energi tetap stabil tanpa mudah mengantuk di kelas.',
                'fruit_guide' => 'Buah kaya serat larut dan indeks glikemik sedang seperti Apel Malang, Pisang Cavendish, dan Jeruk Medan merupakan pilihan ideal bagi mahasiswa. Kombinasi karbohidrat kompleks alami dan mikronutriennya melepaskan energi secara bertahap dibanding camilan tinggi gula rafinasi.',
                'nutrition_info' => "Kalium (358 mg/100g pada pisang): Mendukung fungsi saraf dan mencegah rasa lelah saat kuliah panjang\nVitamin C (53 mg/100g pada jeruk): Menjaga daya tahan tubuh saat jadwal tugas padat\nSerat Pektin (2,4 g/100g pada apel): Menjaga rasa kenyang lebih lama dan menstabilkan gula darah\nAntioksidan Polifenol: Membantu melindungi sel otak dari stres oksidatif",
                'selection_tips' => "Pilih pisang berkulit kuning cerah dengan ujung sedikit hijau agar awet 2–3 hari di kos\nPilih apel yang terasa padat, berat di tangan, dan tidak ada bercak lunak pada kulitnya\nPilih jeruk dengan kulit kencang, pori-pori halus, dan terasa berat karena kandungan airnya melimpah",
                'content' => "Jadwal kuliah pagi hingga lembur mengerjakan tugas sering membuat mahasiswa memilih camilan instan yang tinggi gula. Akibatnya, energi melonjak cepat lalu turun drastis sehingga muncul rasa kantuk.\n\nMengganti camilan dengan buah segar seperti Apel Malang, Pisang Cavendish, dan Jeruk Medan memberi pasokan glukosa alami yang diikat oleh serat pangan. Pelepasan energi menjadi jauh lebih stabil selama 2 sampai 3 jam ke depan.\n\nAgar praktis di kos, siapkan 1 buah pisang sebelum berangkat kelas pagi dan simpan 1–2 apel utuh di tas sebagai camilan siang. Semua buah tersebut tidak perlu dipotong dengan alat khusus dan tetap segar tanpa kulkas selama beberapa hari.",
                'published_at' => now()->subDays(1),
                'products' => [
                    'Apel Malang Segar (1 kg)',
                    'Pisang Cavendish (1 sisir)',
                    'Jeruk Medan Manis (1 kg)',
                ],
            ],
            [
                'slug' => 'cara-memilih-apel-malang-dan-mangga-segar',
                'title' => 'Cara Memilih Apel Malang & Mangga yang Manis dan Segar',
                'topic' => 'Tips Pemilihan Buah',
                'excerpt' => 'Kenali ciri kulit buah, aroma di bagian pangkal, dan tingkat kepadatan daging buah sebelum membelinya agar selalu dapat panen terbaik.',
                'fruit_guide' => 'Apel Malang unggul karena tekstur renyah dan keseimbangan rasa manis-asam yang menyegarkan. Sementara itu, Mangga Harum Manis matang pohon memiliki daging tebal berserat halus dengan aroma wangi khas yang kuat di pangkal tangkai.',
                'nutrition_info' => "Vitamin A & Beta-Karoten (Mangga): Menjaga kesehatan mata mahasiswa yang sering menatap layar laptop\nVitamin C & Quercetin (Apel): Mendukung imun dan mempercepat pemulihan saat kurang tidur\nSerat Alami: Melancarkan pencernaan dan mengurangi rasa begah",
                'selection_tips' => "Cium bagian pangkal tangkai mangga — mangga matang pohon selalu memancarkan aroma manis yang lembut\nTekan perlahan badan mangga dengan ibu jari; matang ideal terasa sedikit empuk namun tetap kenyal, bukan lembek\nUntuk Apel Malang, cari kulit berwarna hijau kemerahan cerah yang licin dan hindari kerutan di dekat tangkai\nHindari buah dengan bekas tusukan serangga atau memar kehitaman karena lebih cepat membusuk",
                'content' => "Memilih buah berkualitas tidak cukup hanya melihat ukuran yang besar. Dua indikator paling akurat justru datang dari aroma alami dan kepadatan buah saat disentuh ringan.\n\nPada Mangga Harum Manis, warna kulit hijau tua tetap bisa berarti sangat manis asalkan pangkal buahnya sudah membulat penuh dan mengeluarkan aroma harum. Jangan tertipu kulit yang terlalu mengilap tetapi belum beraroma karena sering kali dipetik terlalu muda.\n\nSedangkan pada Apel Malang, ketuk ringan kulitnya — apel segar menghasilkan bunyi nyaring dan terasa padat. Simpan di wadah terbuka yang sejuk dan jauhkan dari sinar matahari langsung agar kerenyahannya bertahan hingga sepekan.",
                'published_at' => now()->subDays(3),
                'products' => [
                    'Apel Malang Segar (1 kg)',
                    'Mangga Harum Manis (1 kg)',
                ],
            ],
            [
                'slug' => 'panduan-buah-tinggi-air-dan-antioksidan',
                'title' => 'Panduan Buah Tinggi Air & Antioksidan untuk Cuaca Panas Kampus',
                'topic' => 'Panduan Jenis Buah',
                'excerpt' => 'Semangka tanpa biji dan buah naga merah membantu mengembalikan cairan tubuh sekaligus mencukupi kebutuhan antioksidan harian.',
                'fruit_guide' => 'Semangka Merah Tanpa Biji mengandung lebih dari 90% air alami dengan rasa manis ringan yang langsung menyegarkan. Buah Naga Merah melengkapi hidrasi dengan pigmen betalain kaya antioksidan dan prebiotik alami untuk kesehatan pencernaan.',
                'nutrition_info' => "Kadar Air >90% (Semangka): Membantu rehidrasi cepat setelah beraktivitas di luar ruangan\nLikopen & L-Sitrulin: Membantu meredakan pegal otot ringan dan menangkal radikal bebas\nBetalain & Prebiotik (Buah Naga Merah): Menunjang keseimbangan mikrobiota usus\nMagnesium & Zat Besi: Membantu menjaga stamina tubuh sepanjang hari",
                'selection_tips' => "Pilih semangka yang memiliki bercak kuning krem di salah satu sisinya (tanda matang alami di tanah)\nKetuk kulit semangka — semangka matang penuh berbunyi agak berat dan bergema\nPilih buah naga dengan kulit merah merata, sisik masih segar kehijauan, dan tidak kering kecokelatan",
                'content' => "Aktivitas berpindah gedung kuliah di siang hari yang terik sering memicu dehidrasi ringan yang membuat kepala terasa berat. Selain air putih, buah berkadar air tinggi membantu mengganti cairan sekaligus elektrolit alami.\n\nSemangka Merah Tanpa Biji sangat praktis dipotong dadu sebagai bekal dingin setelah kelas, sedangkan Buah Naga Merah bisa langsung disendok tanpa perlu dikupas rumit.\n\nKombinasikan keduanya sebagai salad buah sederhana tanpa tambahan susu kental manis berlebih agar manfaat serat dan antioksidannya tetap optimal bagi tubuh.",
                'published_at' => now()->subDays(5),
                'products' => [
                    'Semangka Merah Tanpa Biji',
                    'Buah Naga Merah (1 kg)',
                ],
            ],
            [
                'slug' => 'menyimpan-buah-di-kos-tanpa-kulkas',
                'title' => 'Tips Menyimpan Buah di Kos Tanpa Kulkas Agar Tahan Lebih Lama',
                'topic' => 'Hemat Mahasiswa',
                'excerpt' => 'Strategi penyimpanan suhu ruang yang hemat biaya agar stok buah mingguan anak kos tidak cepat memar atau terbuang percuma.',
                'fruit_guide' => 'Tidak semua buah membutuhkan lemari es. Buah seperti Pisang Cavendish, Jeruk Medan, dan Apel Malang justru cukup tahan di suhu ruang apabila ditempatkan pada wadah kering berventilasi baik.',
                'nutrition_info' => "Vitamin C Tetap Terjaga: Penyimpanan teduh mencegah oksidasi vitamin akibat panas berlebih\nHemat Pengeluaran Mingguan: Mengurangi risiko buah busuk hingga 50% bagi anak kos",
                'selection_tips' => "Pisahkan pisang dari buah lain karena pisang melepaskan gas etilen yang mempercepat pematangan buah di sekitarnya\nBungkus pangkal tandan pisang dengan tisu kering atau plastik kecil untuk memperlambat bercak cokelat\nCuci buah hanya tepat sebelum dimakan agar kelembapan tidak memicu jamur\nGunakan keranjang berlubang atau alas kertas kering agar sirkulasi udara tetap lancar",
                'content' => "Banyak mahasiswa ragu membeli buah dalam jumlah 1 kilogram karena tidak memiliki kulkas di kamar kos. Padahal, dengan teknik penyimpanan yang tepat, buah segar tetap awet selama 4 hingga 7 hari di suhu ruang.\n\nKunci utamanya adalah menjaga permukaan buah tetap kering dan memisahkan buah penghasil gas etilen tinggi (seperti pisang dan mangga matang) dari jeruk atau apel.\n\nDengan belanja buah secukupnya untuk 4–5 hari dan menyimpannya di tempat teduh berventilasi, kamu bisa menikmati camilan sehat setiap hari dengan anggaran yang jauh lebih hemat.",
                'published_at' => now()->subDays(7),
                'products' => [
                    'Pisang Cavendish (1 sisir)',
                    'Jeruk Medan Manis (1 kg)',
                    'Apel Malang Segar (1 kg)',
                ],
            ],
        ];

        foreach ($articles as $articleData) {
            $productNames = $articleData['products'];
            unset($articleData['products']);

            $article = EducationArticle::updateOrCreate(
                ['slug' => $articleData['slug']],
                array_merge($articleData, [
                    'user_id' => $admin->id,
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
}
