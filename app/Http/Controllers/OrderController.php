<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Tampilkan form pembuatan pesanan.
     * Route: GET /order
     * Middleware: auth
     */
    public function create()
    {
        // Data paket yang tersedia
        $packages = [
            [
                'slug'    => 'basic',
                'name'    => 'Paket Basic',
                'price'   => 129000,
                'label'   => '129K',
                'popular' => false,
                'features'=> [
                    '1 Template Pilihan',
                    'Kustomisasi Nama & Tanggal',
                    'RSVP Digital Dasar',
                    'Google Maps Terintegrasi',
                    'Aktif 6 Bulan',
                    'Support via Email',
                ],
            ],
            [
                'slug'    => 'premium',
                'name'    => 'Paket Premium',
                'price'   => 199000,
                'label'   => '199K',
                'popular' => true,
                'features'=> [
                    'Semua Template Tersedia',
                    'Kustomisasi Penuh (warna, font)',
                    'RSVP + Data Management',
                    'Galeri Foto & Video',
                    'Musik Latar Personal',
                    'Amplop Digital',
                    'Countdown Timer',
                    'Aktif 12 Bulan',
                    'Support Prioritas 24/7',
                ],
            ],
            [
                'slug'    => 'platinum',
                'name'    => 'Paket Platinum',
                'price'   => 349000,
                'label'   => '349K',
                'popular' => false,
                'features'=> [
                    'Semua di Premium',
                    'Desain Custom by Tim Kami',
                    'Domain Custom (.com)',
                    'Unlimited Revisi',
                    'Cerita Cinta (Story Section)',
                    'Tamu VIP & Dress Code Section',
                    'Aktif Selamanya',
                    'Dedicated Support Manager',
                ],
            ],
        ];

        // Template yang tersedia untuk dipilih
        $templates = [
            ['slug' => 'floral-romance',  'name' => 'Floral Romance',  'theme' => 'floral',   'price' => '149K'],
            ['slug' => 'dark-elegance',   'name' => 'Dark Elegance',   'theme' => 'dark',     'price' => '199K'],
            ['slug' => 'garden-party',    'name' => 'Garden Party',    'theme' => 'sage',     'price' => '149K'],
            ['slug' => 'gold-luxe',       'name' => 'Gold Luxe',       'theme' => 'gold',     'price' => '179K'],
            ['slug' => 'midnight-navy',   'name' => 'Midnight Navy',   'theme' => 'navy',     'price' => '179K'],
            ['slug' => 'blush-rose',      'name' => 'Blush & Rose',    'theme' => 'blush',    'price' => '149K'],
            ['slug' => 'minimal-serif',   'name' => 'Minimal Serif',   'theme' => 'minimal',  'price' => '129K'],
            ['slug' => 'rustic-warmth',   'name' => 'Rustic Warmth',   'theme' => 'rustic',   'price' => '149K'],
        ];

        // Pre-fill template dari query string jika datang dari halaman template
        $selectedTemplate = request('template');
        $selectedPackage  = request('package', 'premium');

        return view('order.create', compact(
            'packages',
            'templates',
            'selectedTemplate',
            'selectedPackage'
        ));
    }

    /**
     * Simpan pesanan baru.
     * Route: POST /order
     * Middleware: auth
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'package'         => ['required', 'in:basic,premium,platinum'],
            'template_slug'   => ['required', 'string'],

            // Data mempelai
            'groom_name'      => ['required', 'string', 'max:100'],
            'bride_name'      => ['required', 'string', 'max:100'],
            'wedding_date'    => ['required', 'date', 'after:today'],
            'wedding_time'    => ['nullable', 'string', 'max:20'],
            'venue_name'      => ['required', 'string', 'max:200'],
            'venue_address'   => ['required', 'string', 'max:500'],
            'venue_maps_url'  => ['nullable', 'url', 'max:500'],

            // Informasi tambahan
            'groom_parents'   => ['nullable', 'string', 'max:200'],
            'bride_parents'   => ['nullable', 'string', 'max:200'],
            'music_url'       => ['nullable', 'url', 'max:500'],
            'bank_name'       => ['nullable', 'string', 'max:100'],
            'bank_account'    => ['nullable', 'string', 'max:50'],
            'bank_holder'     => ['nullable', 'string', 'max:100'],
            'notes'           => ['nullable', 'string', 'max:1000'],
        ], [
            'package.required'       => 'Pilih paket terlebih dahulu.',
            'template_slug.required' => 'Pilih template terlebih dahulu.',
            'groom_name.required'    => 'Nama mempelai pria wajib diisi.',
            'bride_name.required'    => 'Nama mempelai wanita wajib diisi.',
            'wedding_date.required'  => 'Tanggal pernikahan wajib diisi.',
            'wedding_date.after'     => 'Tanggal pernikahan harus di masa mendatang.',
            'venue_name.required'    => 'Nama venue wajib diisi.',
            'venue_address.required' => 'Alamat venue wajib diisi.',
        ]);

        /*
        |----------------------------------------------------------------
        | TODO: Simpan ke database saat model Order sudah dibuat.
        |
        | Contoh:
        |   $order = Order::create([
        |       'user_id'       => auth()->id(),
        |       'package'       => $validated['package'],
        |       'template_slug' => $validated['template_slug'],
        |       'status'        => 'pending',
        |       'groom_name'    => $validated['groom_name'],
        |       'bride_name'    => $validated['bride_name'],
        |       'wedding_date'  => $validated['wedding_date'],
        |       ...
        |   ]);
        |
        | Lalu redirect ke halaman konfirmasi / pembayaran:
        |   return redirect()->route('order.show', $order);
        |----------------------------------------------------------------
        */

        return redirect()->route('dashboard')
            ->with('success', 'Pesanan kamu berhasil dikirim! Tim kami akan menghubungi kamu segera untuk proses selanjutnya. 🎉');
    }
}