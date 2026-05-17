<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@beritanasional.id',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Editor
        User::create([
            'name' => 'Editor Utama',
            'username' => 'editor',
            'email' => 'editor@beritanasional.id',
            'password' => bcrypt('editor123'),
            'role' => 'editor',
            'is_active' => true,
        ]);

        // Categories
        $categories = [
            ['name' => 'Nasional',       'slug' => 'nasional',       'color' => '#1d4ed8'],
            ['name' => 'Internasional',  'slug' => 'internasional',  'color' => '#7c3aed'],
            ['name' => 'Politik',        'slug' => 'politik',        'color' => '#dc2626'],
            ['name' => 'Ekonomi',        'slug' => 'ekonomi',        'color' => '#059669'],
            ['name' => 'Hukum',          'slug' => 'hukum',          'color' => '#d97706'],
            ['name' => 'Olahraga',       'slug' => 'olahraga',       'color' => '#0891b2'],
            ['name' => 'Teknologi',      'slug' => 'teknologi',      'color' => '#9333ea'],
            ['name' => 'Hiburan',        'slug' => 'hiburan',        'color' => '#e11d48'],
            ['name' => 'Kesehatan',      'slug' => 'kesehatan',      'color' => '#16a34a'],
        ];
        foreach ($categories as $i => $cat) {
            Category::create(array_merge($cat, ['order' => $i, 'is_active' => true]));
        }

        // Tags
        $tags = [
            'Jakarta', 'Pemerintah', 'DPR', 'Presiden', 'Korupsi',
            'Banjir', 'Pilkada', 'APBN', 'Inflasi', 'Liga Champions',
            'Startup', 'Energi', 'Lingkungan', 'Pendidikan', 'UMKM',
        ];
        foreach ($tags as $tag) {
            Tag::create(['name' => $tag, 'slug' => Str::slug($tag)]);
        }

        // ===== ARTIKEL DUMMY =====
        // Format: [title, category_id, thumbnail_url, is_featured, is_breaking, tags_ids, hours_ago]
        $articles = [
            // --- NASIONAL (cat 1) ---
            [
                'title'     => 'Pemerintah Umumkan Kenaikan Anggaran Infrastruktur 2025',
                'cat'       => 1,
                'thumb'     => 'https://images.unsplash.com/photo-1486325212027-8081e485255e?w=800&q=80',
                'featured'  => true,
                'breaking'  => true,
                'tags'      => [1, 2, 8],
                'hours'     => 1,
            ],
            [
                'title'     => 'Presiden Resmikan Jalan Tol Trans Sumatera Tahap III',
                'cat'       => 1,
                'thumb'     => 'https://images.unsplash.com/photo-1519003722824-194d4455a60c?w=800&q=80',
                'featured'  => true,
                'breaking'  => false,
                'tags'      => [4, 2],
                'hours'     => 3,
            ],
            [
                'title'     => 'Menteri PUPR Targetkan 500 Km Jalan Baru Selesai Akhir Tahun',
                'cat'       => 1,
                'thumb'     => 'https://images.unsplash.com/photo-1545558014-8692077e9b5c?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [2],
                'hours'     => 8,
            ],
            [
                'title'     => 'Banjir Besar Landa Wilayah Kalsel, Ribuan Warga Mengungsi',
                'cat'       => 1,
                'thumb'     => 'https://images.unsplash.com/photo-1547683905-f686c993aae5?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [1, 6],
                'hours'     => 12,
            ],
            [
                'title'     => 'Pemerintah Luncurkan Program Beasiswa Nasional 2025 untuk 50.000 Pelajar',
                'cat'       => 1,
                'thumb'     => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [2, 14],
                'hours'     => 20,
            ],

            // --- INTERNASIONAL (cat 2) ---
            [
                'title'     => 'WHO Keluarkan Peringatan Wabah Baru di Afrika Barat',
                'cat'       => 2,
                'thumb'     => 'https://images.unsplash.com/photo-1584036561566-baf8f5f1b144?w=800&q=80',
                'featured'  => true,
                'breaking'  => false,
                'tags'      => [],
                'hours'     => 5,
            ],
            [
                'title'     => 'Perundingan Damai Rusia-Ukraina Kembali Buntu di Jenewa',
                'cat'       => 2,
                'thumb'     => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [],
                'hours'     => 14,
            ],
            [
                'title'     => 'G20 Sepakati Agenda Transisi Energi Hijau Global 2030',
                'cat'       => 2,
                'thumb'     => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [13],
                'hours'     => 30,
            ],

            // --- POLITIK (cat 3) ---
            [
                'title'     => 'DPR Sahkan RUU Keamanan Nasional dalam Sidang Paripurna',
                'cat'       => 3,
                'thumb'     => 'https://images.unsplash.com/photo-1555848962-6e79363ec58f?w=800&q=80',
                'featured'  => true,
                'breaking'  => false,
                'tags'      => [3, 2],
                'hours'     => 6,
            ],
            [
                'title'     => 'Hasil Survei: Elektabilitas Capres 2029 Mulai Terbentuk',
                'cat'       => 3,
                'thumb'     => 'https://images.unsplash.com/photo-1540910419892-4a36d2c3266c?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [7, 4],
                'hours'     => 18,
            ],
            [
                'title'     => 'Koalisi Oposisi Umumkan Calon Ketua Umum Baru',
                'cat'       => 3,
                'thumb'     => 'https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [3],
                'hours'     => 36,
            ],

            // --- EKONOMI (cat 4) ---
            [
                'title'     => 'Bank Indonesia Pertahankan Suku Bunga Acuan di 6 Persen',
                'cat'       => 4,
                'thumb'     => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [9, 8],
                'hours'     => 4,
            ],
            [
                'title'     => 'Rupiah Menguat ke Level Rp 15.800 per Dolar AS',
                'cat'       => 4,
                'thumb'     => 'https://images.unsplash.com/photo-1580519542036-c47de6196ba5?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [9],
                'hours'     => 10,
            ],
            [
                'title'     => 'Startup Unicorn Baru Indonesia Raih Pendanaan Seri C Rp 2 Triliun',
                'cat'       => 4,
                'thumb'     => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [11, 15],
                'hours'     => 24,
            ],
            [
                'title'     => 'Ekspor Produk UMKM Meningkat 35 Persen di Kuartal Pertama',
                'cat'       => 4,
                'thumb'     => 'https://images.unsplash.com/photo-1542744094-24638eff58bb?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [15],
                'hours'     => 48,
            ],

            // --- HUKUM (cat 5) ---
            [
                'title'     => 'KPK Tangkap Pejabat Daerah dalam Kasus Suap Proyek',
                'cat'       => 5,
                'thumb'     => 'https://images.unsplash.com/photo-1589994965851-a8f479c573a9?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [5, 2],
                'hours'     => 7,
            ],
            [
                'title'     => 'MA Vonis 15 Tahun Mantan Direktur BUMN atas Kasus Korupsi',
                'cat'       => 5,
                'thumb'     => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [5],
                'hours'     => 22,
            ],

            // --- OLAHRAGA (cat 6) ---
            [
                'title'     => 'Timnas Indonesia Lolos ke Semifinal Piala Asia U-23',
                'cat'       => 6,
                'thumb'     => 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=800&q=80',
                'featured'  => true,
                'breaking'  => false,
                'tags'      => [10],
                'hours'     => 2,
            ],
            [
                'title'     => 'Ganda Putra Indonesia Juara BWF World Tour Finals 2025',
                'cat'       => 6,
                'thumb'     => 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [],
                'hours'     => 15,
            ],
            [
                'title'     => 'Persija Jakarta Juarai Liga 1 Musim 2024/2025',
                'cat'       => 6,
                'thumb'     => 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [1],
                'hours'     => 40,
            ],

            // --- TEKNOLOGI (cat 7) ---
            [
                'title'     => 'Apple Umumkan iPhone 17 dengan Fitur AI Terbaru',
                'cat'       => 7,
                'thumb'     => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=800&q=80',
                'featured'  => true,
                'breaking'  => false,
                'tags'      => [11],
                'hours'     => 9,
            ],
            [
                'title'     => 'Pemerintah Luncurkan Pusat Data Nasional Generasi Kedua',
                'cat'       => 7,
                'thumb'     => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [2, 11],
                'hours'     => 26,
            ],
            [
                'title'     => 'Regulasi AI Indonesia Siap Diterbitkan Pertengahan 2025',
                'cat'       => 7,
                'thumb'     => 'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [11, 2],
                'hours'     => 50,
            ],

            // --- HIBURAN (cat 8) ---
            [
                'title'     => 'Film Indonesia "Merah Putih Abadi" Raup 5 Juta Penonton',
                'cat'       => 8,
                'thumb'     => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [],
                'hours'     => 16,
            ],
            [
                'title'     => 'Konser Musik Terbesar Se-Asia Tenggara Digelar di Jakarta',
                'cat'       => 8,
                'thumb'     => 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [1],
                'hours'     => 32,
            ],

            // --- KESEHATAN (cat 9) ---
            [
                'title'     => 'Kemenkes Targetkan Eliminasi TBC di Indonesia Tahun 2030',
                'cat'       => 9,
                'thumb'     => 'https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [2],
                'hours'     => 11,
            ],
            [
                'title'     => 'BPJS Kesehatan Perluas Layanan Telemedicine ke 500 Kota',
                'cat'       => 9,
                'thumb'     => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [2],
                'hours'     => 28,
            ],
            [
                'title'     => 'Riset: Konsumsi Tempe Rutin Turunkan Risiko Diabetes 30 Persen',
                'cat'       => 9,
                'thumb'     => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800&q=80',
                'featured'  => false,
                'breaking'  => false,
                'tags'      => [],
                'hours'     => 60,
            ],
        ];

        $contentTemplate = '<p>%s merupakan salah satu perkembangan penting yang menjadi perhatian publik dalam beberapa hari terakhir. Berbagai pihak memberikan respons beragam terhadap kabar ini.</p><p>Menurut sumber terpercaya, situasi ini sudah dipantau sejak beberapa waktu lalu dan diharapkan dapat memberikan dampak positif bagi masyarakat luas. Pemerintah dan pemangku kepentingan terkait terus berkoordinasi untuk memastikan langkah-langkah yang tepat diambil.</p><p>"Kami akan terus memantau perkembangan ini dan memberikan update secara berkala kepada masyarakat," ujar perwakilan resmi yang dikonfirmasi oleh redaksi BeritaNasional.</p><p>Di sisi lain, masyarakat juga diimbau untuk tetap tenang dan mengikuti informasi dari sumber yang terpercaya. Situasi masih dalam penanganan dan diperkirakan akan ada perkembangan lebih lanjut dalam waktu dekat.</p>';

        foreach ($articles as $idx => $data) {
            $slug = Str::slug($data['title']);
            // Pastikan slug unik
            $slugBase = $slug;
            $count = 1;
            while (Article::where('slug', $slug)->exists()) {
                $slug = $slugBase . '-' . $count++;
            }

            $article = Article::create([
                'user_id'      => 1,
                'category_id'  => $data['cat'],
                'title'        => $data['title'],
                'slug'         => $slug,
                'excerpt'      => 'Simak informasi terkini mengenai ' . strtolower($data['title']) . '. Berita lengkap hanya di BeritaNasional.',
                'content'      => sprintf($contentTemplate, $data['title']),
                'thumbnail'    => $data['thumb'],
                'status'       => 'published',
                'is_featured'  => $data['featured'],
                'is_breaking'  => $data['breaking'],
                'views'        => rand(150, 15000),
                'published_at' => now()->subHours($data['hours']),
            ]);

            if (!empty($data['tags'])) {
                $article->tags()->attach($data['tags']);
            }
        }
    }
}
