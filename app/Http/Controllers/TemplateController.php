<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TemplateController extends Controller
{
    /**
     * Daftar semua template (public).
     * Route: GET /templates
     */
    public function index()
    {
        $templates = [
            [
                'name'       => 'Floral Romance',
                'slug'       => 'floral-romance',
                'theme'      => 'floral',
                'badge'      => 'Best Seller',
                'badge_class'=> '',
                'ornament'   => '✿',
                'deco'       => '✦ ✦ ✦',
                'groom'      => 'Rania',
                'bride'      => 'Farhan',
                'date'       => '14 · 02 · 2025',
                'style'      => 'Romantic · Feminine · Floral',
                'price'      => '149K',
                'category'   => 'floral',
            ],
            [
                'name'       => 'Dark Elegance',
                'slug'       => 'dark-elegance',
                'theme'      => 'dark',
                'badge'      => 'Premium',
                'badge_class'=> '',
                'ornament'   => '◈',
                'deco'       => '— ◆ —',
                'groom'      => 'Dinda',
                'bride'      => 'Aryan',
                'date'       => '21 · 06 · 2025',
                'style'      => 'Luxury · Formal · Timeless',
                'price'      => '199K',
                'category'   => 'elegant',
            ],
            [
                'name'       => 'Garden Party',
                'slug'       => 'garden-party',
                'theme'      => 'sage',
                'badge'      => 'Baru',
                'badge_class'=> 'new',
                'ornament'   => '❧',
                'deco'       => '🌿',
                'groom'      => 'Lestari',
                'bride'      => 'Bagas',
                'date'       => '07 · 09 · 2025',
                'style'      => 'Natural · Fresh · Greenery',
                'price'      => '149K',
                'category'   => 'floral',
            ],
            [
                'name'       => 'Gold Luxe',
                'slug'       => 'gold-luxe',
                'theme'      => 'gold',
                'badge'      => 'Hot',
                'badge_class'=> 'hot',
                'ornament'   => '❦',
                'deco'       => '✦ ✦',
                'groom'      => 'Sekar',
                'bride'      => 'Rizal',
                'date'       => '12 · 12 · 2025',
                'style'      => 'Opulent · Golden · Glamorous',
                'price'      => '179K',
                'category'   => 'elegant',
            ],
            [
                'name'       => 'Midnight Navy',
                'slug'       => 'midnight-navy',
                'theme'      => 'navy',
                'badge'      => null,
                'badge_class'=> '',
                'ornament'   => '✦',
                'deco'       => '· · ✦ · ·',
                'groom'      => 'Aulia',
                'bride'      => 'Hendra',
                'date'       => '03 · 05 · 2025',
                'style'      => 'Bold · Celestial · Dramatic',
                'price'      => '179K',
                'category'   => 'modern',
            ],
            [
                'name'       => 'Blush & Rose',
                'slug'       => 'blush-rose',
                'theme'      => 'blush',
                'badge'      => null,
                'badge_class'=> '',
                'ornament'   => '❀',
                'deco'       => '✿ ✿ ✿',
                'groom'      => 'Tasya',
                'bride'      => 'Faisal',
                'date'       => '28 · 03 · 2025',
                'style'      => 'Sweet · Pastel · Feminine',
                'price'      => '149K',
                'category'   => 'floral',
            ],
            [
                'name'       => 'Minimal Serif',
                'slug'       => 'minimal-serif',
                'theme'      => 'minimal',
                'badge'      => 'Populer',
                'badge_class'=> '',
                'ornament'   => null,
                'deco'       => '—',
                'groom'      => 'Nadia',
                'bride'      => 'Galih',
                'date'       => '19 · 07 · 2025',
                'style'      => 'Clean · Modern · Minimalist',
                'price'      => '129K',
                'category'   => 'modern',
            ],
            [
                'name'       => 'Rustic Warmth',
                'slug'       => 'rustic-warmth',
                'theme'      => 'rustic',
                'badge'      => 'Baru',
                'badge_class'=> 'new',
                'ornament'   => null,
                'deco'       => '✦ ✦',
                'groom'      => 'Maya',
                'bride'      => 'Dodi',
                'date'       => '15 · 10 · 2025',
                'style'      => 'Earthy · Warm · Bohemian',
                'price'      => '149K',
                'category'   => 'rustic',
            ],
        ];

        // Ambil filter kategori dari query string (opsional)
        $category = request('category');
        $filtered = $category
            ? array_values(array_filter($templates, fn($t) => $t['category'] === $category))
            : $templates;

        return view('templates.index', [
            'templates' => $filtered,
            'activeCategory' => $category,
            'categories' => [
                ''        => 'Semua',
                'floral'  => 'Floral',
                'elegant' => 'Elegant',
                'modern'  => 'Modern',
                'rustic'  => 'Rustic',
            ],
        ]);
    }

    /**
     * Preview satu template berdasarkan slug.
     * Route: GET /templates/{slug}
     */
    public function preview(string $slug)
    {
        // Kumpulan data template — idealnya nanti dari DB
        $allTemplates = [
            'floral-romance' => [
                'name'    => 'Floral Romance',
                'slug'    => 'floral-romance',
                'theme'   => 'floral',
                'badge'   => 'Best Seller',
                'ornament'=> '✿',
                'deco'    => '✦ ✦ ✦',
                'groom'   => 'Rania',
                'bride'   => 'Farhan',
                'date'    => '14 · 02 · 2025',
                'style'   => 'Romantic · Feminine · Floral',
                'price'   => '149K',
                'desc'    => 'Template floral yang penuh pesona dengan sentuhan bunga-bunga lembut dan palet warna hangat yang romantis.',
                'features'=> ['RSVP Digital', 'Google Maps', 'Musik Latar', 'Galeri Foto', 'Countdown Timer'],
            ],
            'dark-elegance' => [
                'name'    => 'Dark Elegance',
                'slug'    => 'dark-elegance',
                'theme'   => 'dark',
                'badge'   => 'Premium',
                'ornament'=> '◈',
                'deco'    => '— ◆ —',
                'groom'   => 'Dinda',
                'bride'   => 'Aryan',
                'date'    => '21 · 06 · 2025',
                'style'   => 'Luxury · Formal · Timeless',
                'price'   => '199K',
                'desc'    => 'Keanggunan tanpa batas dalam balutan warna gelap bertekstur — untuk pasangan yang menginginkan kesan mewah dan tak terlupakan.',
                'features'=> ['RSVP Digital', 'Google Maps', 'Musik Latar', 'Galeri Foto & Video', 'Countdown Timer', 'Amplop Digital'],
            ],
            'garden-party' => [
                'name'    => 'Garden Party',
                'slug'    => 'garden-party',
                'theme'   => 'sage',
                'badge'   => 'Baru',
                'ornament'=> '❧',
                'deco'    => '🌿',
                'groom'   => 'Lestari',
                'bride'   => 'Bagas',
                'date'    => '07 · 09 · 2025',
                'style'   => 'Natural · Fresh · Greenery',
                'price'   => '149K',
                'desc'    => 'Nuansa taman yang segar dengan hijau alami — sempurna untuk pasangan yang mencintai alam dan kesederhanaan yang elegan.',
                'features'=> ['RSVP Digital', 'Google Maps', 'Musik Latar', 'Galeri Foto', 'Countdown Timer'],
            ],
            'gold-luxe' => [
                'name'    => 'Gold Luxe',
                'slug'    => 'gold-luxe',
                'theme'   => 'gold',
                'badge'   => 'Hot',
                'ornament'=> '❦',
                'deco'    => '✦ ✦',
                'groom'   => 'Sekar',
                'bride'   => 'Rizal',
                'date'    => '12 · 12 · 2025',
                'style'   => 'Opulent · Golden · Glamorous',
                'price'   => '179K',
                'desc'    => 'Kemewahan dalam setiap piksel. Aksen emas yang bersinar dengan latar krem premium — hadirkan pernikahan berkelas dunia.',
                'features'=> ['RSVP Digital', 'Google Maps', 'Musik Latar', 'Galeri Foto & Video', 'Countdown Timer', 'Amplop Digital', 'Tamu VIP'],
            ],
            'midnight-navy' => [
                'name'    => 'Midnight Navy',
                'slug'    => 'midnight-navy',
                'theme'   => 'navy',
                'badge'   => null,
                'ornament'=> '✦',
                'deco'    => '· · ✦ · ·',
                'groom'   => 'Aulia',
                'bride'   => 'Hendra',
                'date'    => '03 · 05 · 2025',
                'style'   => 'Bold · Celestial · Dramatic',
                'price'   => '179K',
                'desc'    => 'Kedalaman biru tengah malam berpadu bintang-bintang tipis — dramatic, misterius, dan tak terlupakan.',
                'features'=> ['RSVP Digital', 'Google Maps', 'Musik Latar', 'Galeri Foto', 'Countdown Timer', 'Amplop Digital'],
            ],
            'blush-rose' => [
                'name'    => 'Blush & Rose',
                'slug'    => 'blush-rose',
                'theme'   => 'blush',
                'badge'   => null,
                'ornament'=> '❀',
                'deco'    => '✿ ✿ ✿',
                'groom'   => 'Tasya',
                'bride'   => 'Faisal',
                'date'    => '28 · 03 · 2025',
                'style'   => 'Sweet · Pastel · Feminine',
                'price'   => '149K',
                'desc'    => 'Pastel mawar yang lembut dan manis — mewujudkan impian undangan feminin yang anggun untuk hari paling bersejarah.',
                'features'=> ['RSVP Digital', 'Google Maps', 'Galeri Foto', 'Countdown Timer'],
            ],
            'minimal-serif' => [
                'name'    => 'Minimal Serif',
                'slug'    => 'minimal-serif',
                'theme'   => 'minimal',
                'badge'   => 'Populer',
                'ornament'=> null,
                'deco'    => '—',
                'groom'   => 'Nadia',
                'bride'   => 'Galih',
                'date'    => '19 · 07 · 2025',
                'style'   => 'Clean · Modern · Minimalist',
                'price'   => '129K',
                'desc'    => 'Tipografi serif yang kuat dengan ruang putih yang lega — kesederhanaan yang berbicara lebih keras dari kemewahan apapun.',
                'features'=> ['RSVP Digital', 'Google Maps', 'Countdown Timer'],
            ],
            'rustic-warmth' => [
                'name'    => 'Rustic Warmth',
                'slug'    => 'rustic-warmth',
                'theme'   => 'rustic',
                'badge'   => 'Baru',
                'ornament'=> null,
                'deco'    => '✦ ✦',
                'groom'   => 'Maya',
                'bride'   => 'Dodi',
                'date'    => '15 · 10 · 2025',
                'style'   => 'Earthy · Warm · Bohemian',
                'price'   => '149K',
                'desc'    => 'Kehangatan tanah dan kayu dalam desain bohemian yang autentik — untuk pasangan yang suka nuansa alam dan vintage.',
                'features'=> ['RSVP Digital', 'Google Maps', 'Galeri Foto', 'Countdown Timer', 'Musik Latar'],
            ],
        ];

        if (! array_key_exists($slug, $allTemplates)) {
            abort(404, 'Template tidak ditemukan.');
        }

        $template = $allTemplates[$slug];

        return view('templates.preview', compact('template'));
    }
}