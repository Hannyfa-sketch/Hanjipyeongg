<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        // Data dummy berita utama
        $featuredArticle = $this->createArticle(
            1,
            'Pertumbuhan Ekonomi Digital Indonesia Capai Rekor Tertinggi di Asia Tenggara',
            'pertumbuhan-ekonomi-digital-indonesia',
            'Jakarta - Indonesia mencatat pencapaian luar biasa dalam sektor ekonomi digital dengan pertumbuhan mencapai 35% di tahun 2024. Menurut data Kementerian Komunikasi dan Informatika, transaksi e-commerce nasional mencapai Rp 500 triliun, naik signifikan dari tahun sebelumnya. Pertumbuhan ini didorong oleh meningkatnya penetrasi internet hingga 80% populasi dan adopsi teknologi fintech yang masif. Para pelaku UMKM menjadi kontributor utama dengan 65% dari total transaksi digital berasal dari sektor ini. Pemerintah optimis tren positif ini akan terus berlanjut hingga 2025.',
            'https://via.placeholder.com/800x400/0066cc/ffffff?text=Ekonomi+Digital',
            'Ekonomi',
            'ekonomi',
            'Ahmad Rizki',
            '2 jam yang lalu'
        );

        // Data dummy artikel terbaru
        $latestArticles = [
            $this->createArticle(
                2,
                'Teknologi AI Generatif Mulai Diterapkan di Sektor Pendidikan Nasional',
                'ai-generatif-pendidikan',
                'Kementerian Pendidikan meluncurkan program percontohan penggunaan AI untuk personalisasi pembelajaran. Program ini akan diujicoba di 100 sekolah di seluruh Indonesia dengan tujuan meningkatkan kualitas pembelajaran yang lebih adaptif sesuai kebutuhan siswa.',
                'https://via.placeholder.com/400x200/9c27b0/ffffff?text=AI+Pendidikan',
                'Teknologi',
                'teknologi',
                'Siti Nurhaliza',
                '3 jam yang lalu'
            ),
            $this->createArticle(
                3,
                'Timnas Indonesia Lolos ke Putaran Final Piala Asia 2025',
                'timnas-lolos-piala-asia',
                'Prestasi membanggakan ditorehkan Timnas Indonesia setelah berhasil mengalahkan Thailand 2-1 dalam laga kualifikasi. Gol kemenangan dicetak oleh pemain muda berbakat di menit akhir pertandingan yang membuat stadion bergemuruh.',
                'https://via.placeholder.com/400x200/f44336/ffffff?text=Timnas+Indonesia',
                'Olahraga',
                'olahraga',
                'Budi Santoso',
                '5 jam yang lalu'
            ),
            $this->createArticle(
                4,
                'Kebijakan Baru Pemerintah: Subsidi Listrik untuk UMKM Diperluas',
                'subsidi-listrik-umkm',
                'Pemerintah mengumumkan perluasan program subsidi listrik yang kini mencakup lebih dari 5 juta pelaku UMKM. Kebijakan ini diharapkan dapat mendorong pertumbuhan sektor riil dan membantu pemulihan ekonomi pasca pandemi.',
                'https://via.placeholder.com/400x200/ff9800/ffffff?text=Subsidi+UMKM',
                'Politik',
                'politik',
                'Dewi Lestari',
                '6 jam yang lalu'
            ),
            $this->createArticle(
                5,
                'Peluncuran Satelit Telekomunikasi Generasi Terbaru Indonesia',
                'peluncuran-satelit-indonesia',
                'Indonesia berhasil meluncurkan satelit telekomunikasi generasi terbaru yang akan meningkatkan konektivitas internet di wilayah 3T. Satelit ini diluncurkan dari Cape Canaveral dan diharapkan beroperasi penuh dalam 3 bulan ke depan.',
                'https://via.placeholder.com/400x200/00bcd4/ffffff?text=Satelit+Indonesia',
                'Teknologi',
                'teknologi',
                'Andi Wijaya',
                '8 jam yang lalu'
            ),
            $this->createArticle(
                6,
                'Festival Budaya Nusantara 2025 Dihadiri Ribuan Wisatawan',
                'festival-budaya-nusantara',
                'Festival Budaya Nusantara yang digelar di Jakarta International Expo berhasil menarik lebih dari 50 ribu pengunjung dalam 3 hari pertama. Acara ini menampilkan ragam kesenian tradisional dari 34 provinsi di Indonesia.',
                'https://via.placeholder.com/400x200/4caf50/ffffff?text=Festival+Budaya',
                'Budaya',
                'budaya',
                'Rina Kusuma',
                '10 jam yang lalu'
            ),
            $this->createArticle(
                7,
                'Breakthrough: Peneliti Indonesia Temukan Metode Baru Pengobatan Kanker',
                'penelitian-kanker-indonesia',
                'Tim peneliti dari Universitas Indonesia menemukan metode terapi gen yang terbukti efektif menghambat pertumbuhan sel kanker. Penelitian ini telah dipublikasikan di jurnal internasional bergengsi dan mendapat apresiasi dari komunitas ilmiah global.',
                'https://via.placeholder.com/400x200/e91e63/ffffff?text=Penelitian+Kesehatan',
                'Kesehatan',
                'kesehatan',
                'Dr. Putri Handayani',
                '12 jam yang lalu'
            )
        ];

        // Data kategori dengan 9 kategori total
        $categories = [
            (object)['name' => 'Politik', 'slug' => 'politik', 'articles_count' => 45],
            (object)['name' => 'Ekonomi', 'slug' => 'ekonomi', 'articles_count' => 38],
            (object)['name' => 'Teknologi', 'slug' => 'teknologi', 'articles_count' => 52],
            (object)['name' => 'Olahraga', 'slug' => 'olahraga', 'articles_count' => 41],
            (object)['name' => 'Budaya', 'slug' => 'budaya', 'articles_count' => 28],
            (object)['name' => 'Kesehatan', 'slug' => 'kesehatan', 'articles_count' => 33],
            (object)['name' => 'Hiburan', 'slug' => 'hiburan', 'articles_count' => 56],
            (object)['name' => 'Pendidikan', 'slug' => 'pendidikan', 'articles_count' => 29],
            (object)['name' => 'Lingkungan', 'slug' => 'lingkungan', 'articles_count' => 24]
        ];

        $popularArticles = $latestArticles;

        return view('home.index', compact(
            'featuredArticle',
            'latestArticles',
            'categories',
            'popularArticles'
        ));
    }

    /**
     * Helper function untuk create artikel object yang konsisten
     */
    private function createArticle($id, $title, $slug, $content, $image, $categoryName, $categorySlug, $authorName, $time)
    {
        $article = new \stdClass();
        $article->id = $id;
        $article->title = $title;
        $article->slug = $slug;
        $article->content = $content;
        $article->image = $image;

        // Published date object
        $article->published_at = new \stdClass();
        $article->published_at->diffForHumans = $time;

        // Category object
        $article->category = new \stdClass();
        $article->category->name = $categoryName;
        $article->category->slug = $categorySlug;

        // Author object
        $article->author = new \stdClass();
        $article->author->name = $authorName;

        return $article;
    }
}
