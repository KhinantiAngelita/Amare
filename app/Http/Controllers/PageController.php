<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Tentang Kami
     * Route: GET /tentang-kami
     */
    public function about()
    {
        $team = [
            [
                'name'     => 'Arinda Kusuma',
                'role'     => 'Founder & Creative Director',
                'initials' => 'AK',
                'bio'      => 'Desainer dengan 8 tahun pengalaman di industri pernikahan. Bermimpi bahwa setiap pasangan berhak atas undangan yang indah.',
            ],
            [
                'name'     => 'Bagas Wicaksono',
                'role'     => 'Co-Founder & Tech Lead',
                'initials' => 'BW',
                'bio'      => 'Engineer yang percaya teknologi harus melayani keindahan. Membangun sistem agar undangan Amare selalu sempurna di semua perangkat.',
            ],
            [
                'name'     => 'Citra Maharani',
                'role'     => 'Head of Design',
                'initials' => 'CM',
                'bio'      => 'Lulusan Parsons School of Design. Setiap template adalah kanvas yang menceritakan kisah unik setiap pasangan.',
            ],
            [
                'name'     => 'Dimas Pratama',
                'role'     => 'Customer Success Manager',
                'initials' => 'DP',
                'bio'      => 'Memastikan setiap pasangan merasa didengar dan dibantu dari awal hingga hari H dengan sepenuh hati.',
            ],
        ];

        $milestones = [
            ['year' => '2021', 'title' => 'Amare Berdiri',       'desc' => 'Lahir dari garasi kecil di Jakarta Selatan dengan 3 template perdana.'],
            ['year' => '2022', 'title' => '500 Pasangan',        'desc' => 'Mencapai 500 undangan aktif dan meluncurkan fitur RSVP digital pertama.'],
            ['year' => '2023', 'title' => 'Ekspansi Nasional',   'desc' => 'Hadir di 30+ kota besar Indonesia. Meluncurkan Paket Platinum dengan desain custom.'],
            ['year' => '2024', 'title' => '2.000+ Pasangan',     'desc' => 'Melampaui 2.000 pasangan bahagia dan meraih penghargaan startup kreatif terbaik.'],
            ['year' => '2025', 'title' => 'Generasi Baru',       'desc' => 'Meluncurkan platform baru dengan 80+ template eksklusif dan fitur AI personalisasi.'],
        ];

        return view('pages.about', compact('team', 'milestones'));
    }

    /**
     * Blog & Inspirasi
     * Route: GET /blog
     */
    public function blog()
    {
        $posts = [
            [
                'slug'     => 'tren-undangan-digital-2025',
                'title'    => '7 Tren Undangan Digital yang Mendominasi 2025',
                'excerpt'  => 'Dari motion graphics minimalis hingga undangan berbasis AI — ini dia tren yang wajib kamu tahu sebelum memesan undangan pernikahanmu.',
                'category' => 'Tren',
                'date'     => '15 Maret 2025',
                'read_time'=> '5 menit',
                'author'   => 'Citra Maharani',
            ],
            [
                'slug'     => 'tips-rsvp-digital-efektif',
                'title'    => 'Cara Maksimalkan RSVP Digital agar Tidak Ada Tamu yang Terlewat',
                'excerpt'  => 'RSVP digital bukan hanya tentang konfirmasi hadir atau tidak. Pelajari cara menggunakannya untuk manajemen tamu yang lebih efisien.',
                'category' => 'Tips',
                'date'     => '8 Maret 2025',
                'read_time'=> '7 menit',
                'author'   => 'Dimas Pratama',
            ],
            [
                'slug'     => 'panduan-foto-prewedding',
                'title'    => 'Panduan Foto Pre-Wedding yang Siap Tampil di Undangan Digitalmu',
                'excerpt'  => 'Bukan sekadar cantik di Instagram — ini kriteria foto pre-wedding yang benar-benar optimal untuk ditampilkan dalam undangan digital.',
                'category' => 'Panduan',
                'date'     => '1 Maret 2025',
                'read_time'=> '6 menit',
                'author'   => 'Arinda Kusuma',
            ],
            [
                'slug'     => 'undangan-digital-vs-fisik',
                'title'    => 'Undangan Digital vs Fisik: Mana yang Lebih Berkesan di 2025?',
                'excerpt'  => 'Dilema klasik yang masih sering ditanyakan calon pengantin. Kami kupas tuntas kelebihan dan kekurangan keduanya secara jujur.',
                'category' => 'Opini',
                'date'     => '22 Februari 2025',
                'read_time'=> '8 menit',
                'author'   => 'Bagas Wicaksono',
            ],
            [
                'slug'     => 'musik-latar-undangan',
                'title'    => '20 Rekomendasi Lagu untuk Musik Latar Undangan Pernikahanmu',
                'excerpt'  => 'Dari lagu Indonesia klasik hingga hits internasional — pilih yang paling mewakili cerita cinta kalian berdua.',
                'category' => 'Inspirasi',
                'date'     => '14 Februari 2025',
                'read_time'=> '4 menit',
                'author'   => 'Citra Maharani',
            ],
            [
                'slug'     => 'checklist-persiapan-nikah',
                'title'    => 'Checklist Persiapan Nikah 6 Bulan Sebelum Hari H',
                'excerpt'  => 'Dari booking venue hingga cetak souvenir — panduan lengkap agar tidak ada yang terlewatkan di hari paling bahagiamu.',
                'category' => 'Panduan',
                'date'     => '5 Februari 2025',
                'read_time'=> '10 menit',
                'author'   => 'Dimas Pratama',
            ],
        ];

        $categories = ['Semua', 'Tren', 'Tips', 'Panduan', 'Inspirasi', 'Opini'];
        $activeCategory = request('category', 'Semua');

        $filtered = $activeCategory === 'Semua'
            ? $posts
            : array_values(array_filter($posts, fn($p) => $p['category'] === $activeCategory));

        return view('pages.blog', compact('filtered', 'categories', 'activeCategory'));
    }

    /**
     * Portofolio
     * Route: GET /portofolio
     */
    public function portfolio()
    {
        $works = [
            ['couple' => 'Rania & Farhan',   'template' => 'Floral Romance', 'date' => 'Februari 2025', 'city' => 'Surabaya', 'theme' => 'floral'],
            ['couple' => 'Dinda & Aryan',    'template' => 'Dark Elegance',  'date' => 'Juni 2025',     'city' => 'Jakarta',  'theme' => 'dark'],
            ['couple' => 'Lestari & Bagas',  'template' => 'Garden Party',   'date' => 'September 2025','city' => 'Bandung',  'theme' => 'sage'],
            ['couple' => 'Sekar & Rizal',    'template' => 'Gold Luxe',      'date' => 'Desember 2024', 'city' => 'Bali',     'theme' => 'gold'],
            ['couple' => 'Aulia & Hendra',   'template' => 'Midnight Navy',  'date' => 'Mei 2025',      'city' => 'Yogyakarta','theme' => 'navy'],
            ['couple' => 'Tasya & Faisal',   'template' => 'Blush & Rose',   'date' => 'Maret 2025',    'city' => 'Medan',    'theme' => 'blush'],
            ['couple' => 'Nadia & Galih',    'template' => 'Minimal Serif',  'date' => 'Juli 2025',     'city' => 'Semarang', 'theme' => 'minimal'],
            ['couple' => 'Maya & Dodi',      'template' => 'Rustic Warmth',  'date' => 'Oktober 2025',  'city' => 'Solo',     'theme' => 'rustic'],
        ];

        return view('pages.portfolio', compact('works'));
    }

    /**
     * Karir
     * Route: GET /karir
     */
    public function career()
    {
        $openings = [
            [
                'title'      => 'UI/UX Designer',
                'type'       => 'Full-time',
                'location'   => 'Jakarta (Hybrid)',
                'department' => 'Design',
                'desc'       => 'Kami mencari desainer kreatif yang obsesif terhadap detail dan memiliki passion di dunia pernikahan & lifestyle.',
                'requirements'=> [
                    'Pengalaman 2+ tahun di UI/UX design',
                    'Mahir Figma / Adobe XD',
                    'Portfolio yang kuat',
                    'Memahami prinsip mobile-first design',
                ],
            ],
            [
                'title'      => 'Frontend Developer',
                'type'       => 'Full-time',
                'location'   => 'Remote',
                'department' => 'Engineering',
                'desc'       => 'Bergabunglah dan bangun antarmuka yang indah dan performant untuk ribuan pasangan di seluruh Indonesia.',
                'requirements'=> [
                    'Menguasai HTML, CSS, JavaScript modern',
                    'Pengalaman dengan Laravel Blade / React',
                    'Perhatian tinggi terhadap cross-browser compatibility',
                    'Portofolio proyek web yang bisa ditunjukkan',
                ],
            ],
            [
                'title'      => 'Customer Success Specialist',
                'type'       => 'Full-time',
                'location'   => 'Jakarta',
                'department' => 'Operations',
                'desc'       => 'Jadi wajah Amare untuk para pelanggan — pastikan setiap pasangan mendapatkan pengalaman terbaik.',
                'requirements'=> [
                    'Komunikasi lisan & tulisan yang baik',
                    'Empati tinggi & problem-solving yang cepat',
                    'Familiar dengan WhatsApp Business & tools CRM',
                    'Bersedia kerja weekend (shift)',
                ],
            ],
        ];

        return view('pages.career', compact('openings'));
    }

    /**
     * Reseller / Mitra
     * Route: GET /reseller
     */
    public function reseller()
    {
        $benefits = [
            ['icon' => '💰', 'title' => 'Komisi Menarik',       'desc' => 'Dapatkan komisi hingga 30% dari setiap penjualan yang berhasil kamu referensikan.'],
            ['icon' => '🎓', 'title' => 'Training & Support',    'desc' => 'Kami berikan pelatihan lengkap, materi marketing, dan support dedikasi untuk reseller.'],
            ['icon' => '📊', 'title' => 'Dashboard Reseller',    'desc' => 'Pantau semua penjualan, komisi, dan performa mu secara real-time lewat dashboard khusus.'],
            ['icon' => '🏆', 'title' => 'Program Reward',        'desc' => 'Reseller terbaik tiap bulan mendapatkan bonus ekstra dan kesempatan jadi Official Partner.'],
        ];

        $tiers = [
            ['name' => 'Silver', 'commission' => '15%', 'min_sales' => '0',   'perks' => ['Materi marketing', 'Support via chat', 'Dashboard basic']],
            ['name' => 'Gold',   'commission' => '22%', 'min_sales' => '10',  'perks' => ['Semua Silver', 'Training online', 'Priority support', 'Bonus bulanan']],
            ['name' => 'Platinum','commission'=> '30%', 'min_sales' => '30',  'perks' => ['Semua Gold', 'Co-branding', 'Dedicated manager', 'Revenue sharing extra']],
        ];

        return view('pages.reseller', compact('benefits', 'tiers'));
    }

    /**
     * Kontak
     * Route: GET /kontak
     */
    public function contact()
    {
        $channels = [
            ['icon' => '💬', 'label' => 'WhatsApp',  'value' => '+62 812-3456-7890', 'href' => 'https://wa.me/6281234567890', 'note' => 'Senin–Minggu, 08.00–22.00 WIB'],
            ['icon' => '📧', 'label' => 'Email',      'value' => 'halo@amare.id',    'href' => 'mailto:halo@amare.id',        'note' => 'Dibalas dalam 1×24 jam'],
            ['icon' => '📍', 'label' => 'Kantor',     'value' => 'Jakarta Selatan',  'href' => '#',                           'note' => 'Jl. Kemang Raya No. 88, Jakarta 12730'],
        ];

        return view('pages.contact', compact('channels'));
    }

    /**
     * FAQ
     * Route: GET /faq
     */
    public function faq()
    {
        $faqs = [
            [
                'q' => 'Berapa lama proses pembuatan undangan?',
                'a' => 'Proses umumnya selesai dalam 24 jam kerja setelah semua data diterima. Untuk paket Platinum dengan desain custom, estimasinya 3–5 hari kerja.',
            ],
            [
                'q' => 'Apakah saya bisa revisi setelah undangan jadi?',
                'a' => 'Ya! Paket Basic & Premium mendapatkan 3x revisi. Paket Platinum mendapatkan unlimited revisi hingga kamu puas.',
            ],
            [
                'q' => 'Bagaimana cara kerja RSVP digital?',
                'a' => 'Tamu membuka link undangan, mengisi nama dan konfirmasi kehadiran. Data masuk langsung ke dashboard kamu secara real-time — bisa diexport ke Excel.',
            ],
            [
                'q' => 'Apakah undangan bisa dibuka di semua perangkat?',
                'a' => 'Tentu! Semua template kami dioptimasi untuk mobile, tablet, dan desktop. Bahkan sudah diuji di berbagai browser populer.',
            ],
            [
                'q' => 'Bagaimana cara berbagi undangan ke tamu?',
                'a' => 'Kamu mendapatkan satu link utama yang bisa disebarkan. Untuk pengalaman personal, kamu juga bisa generate link dengan nama tamu masing-masing.',
            ],
            [
                'q' => 'Apakah ada biaya tambahan setelah membeli?',
                'a' => 'Tidak ada biaya tersembunyi. Harga yang tertera sudah final termasuk semua fitur yang disebutkan pada paket yang dipilih.',
            ],
            [
                'q' => 'Bagaimana cara pembayaran?',
                'a' => 'Kami menerima transfer bank (BCA, Mandiri, BNI, BRI), dompet digital (GoPay, OVO, Dana, ShopeePay), dan QRIS.',
            ],
            [
                'q' => 'Apakah ada refund jika tidak puas?',
                'a' => 'Kami memberikan garansi uang kembali dalam 7 hari jika undangan belum mulai diproses. Setelah proses berjalan, berlaku kebijakan refund parsial. Cek halaman Kebijakan Refund untuk detail lengkap.',
            ],
            [
                'q' => 'Bisa pakai domain sendiri?',
                'a' => 'Paket Platinum sudah termasuk domain custom (mis: rania-farhan.com). Paket lain menggunakan subdomain Amare (mis: amare.id/rania-farhan).',
            ],
            [
                'q' => 'Apakah musik latar bisa diganti kapan saja?',
                'a' => 'Ya, kamu bisa mengganti musik latar kapan saja melalui dashboard selama masa aktif undangan.',
            ],
        ];

        return view('pages.faq', compact('faqs'));
    }

    /**
     * Kebijakan Privasi
     * Route: GET /kebijakan-privasi
     */
    public function privacy()
    {
        return view('pages.privacy', [
            'last_updated' => '1 Januari 2025',
        ]);
    }

    /**
     * Syarat & Ketentuan
     * Route: GET /syarat-ketentuan
     */
    public function terms()
    {
        return view('pages.terms', [
            'last_updated' => '1 Januari 2025',
        ]);
    }

    /**
     * Kebijakan Refund
     * Route: GET /kebijakan-refund
     */
    public function refund()
    {
        $policies = [
            [
                'title'  => 'Refund Penuh (100%)',
                'period' => 'Dalam 7 hari setelah pembayaran',
                'condition' => 'Proses desain belum dimulai dan tidak ada revisi yang diajukan.',
                'color'  => 'green',
            ],
            [
                'title'  => 'Refund Parsial (50%)',
                'period' => 'Dalam 14 hari setelah pembayaran',
                'condition' => 'Proses desain sudah dimulai namun belum selesai. Refund dikurangi biaya desain yang sudah dikerjakan.',
                'color'  => 'gold',
            ],
            [
                'title'  => 'Tidak Ada Refund',
                'period' => 'Setelah undangan live / lebih dari 14 hari',
                'condition' => 'Undangan sudah dipublikasikan dan bisa diakses oleh tamu, atau sudah melewati 14 hari sejak pembayaran.',
                'color'  => 'red',
            ],
        ];

        return view('pages.refund', compact('policies'));
    }
}