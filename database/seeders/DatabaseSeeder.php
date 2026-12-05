<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@bmc.test'], ['name' => 'Admin BMC', 'password' => 'admin12345']);

        // ponytail: placeholder content, replace via admin panel
        foreach ([
            'about' => 'BMC Computer adalah penyedia perangkat komputer, laptop, dan aksesoris terpercaya yang melayani kebutuhan pelanggan pribadi, sekolah, UMKM, hingga perusahaan. Kami menyediakan beragam produk berkualitas dengan harga bersaing, didukung layanan profesional untuk membantu Anda memilih perangkat yang sesuai kebutuhan.',
        'hero_badge' => 'BMC Computer • Sukawati, Gianyar, Bali',
        'hero_title' => 'BMC Computer',
        'hero_tagline' => 'Tangguh, Lengkap, Performa Tinggi',
        'solusi_title' => 'Solusi Teknologi untuk Kebutuhan Anda',
        'solusi_body' => 'BMC Computer menyediakan komputer, laptop, dan aksesoris berkualitas dengan harga bersaing, didukung layanan profesional untuk membantu Anda memilih perangkat yang tepat.',
            'motto' => 'Solusi Teknologi Terpercaya',
            'journey' => 'Berawal dari toko kecil, BMC Computer terus tumbuh melayani pelanggan perorangan hingga instansi.',
            'address' => 'Jl. Contoh No. 1, Kota Anda',
            'phone' => '0812-3456-7890',
            'whatsapp' => '6281234567890',
            'how_to_buy' => "Pilih produk di katalog.\nHubungi kami via WhatsApp dengan menyebut nama produk.\nKonfirmasi ketersediaan dan harga.\nLakukan pembayaran.\nProduk diambil atau dikirim ke alamat Anda.",
        ] as $k => $v) Setting::firstOrCreate(['key' => $k], ['value' => $v]);

        if (Item::count() === 0) {
            foreach ([
                ['mission', 'Menyediakan produk teknologi berkualitas', null],
                ['mission', 'Memberikan pelayanan cepat dan ramah', null],
                ['service', 'Penjualan Laptop & PC', 'Berbagai merek dan spesifikasi.'],
                ['service', 'Servis & Perbaikan', 'Teknisi berpengalaman.'],
                ['service', 'Aksesoris & Periferal', 'Lengkap untuk kebutuhan Anda.'],
                ['value', 'Integritas', 'Jujur dalam setiap transaksi.'],
                ['value', 'Profesional', 'Bekerja dengan standar tinggi.'],
                ['advantage', 'Harga Bersaing', 'Harga kompetitif dan transparan.'],
                ['advantage', 'Produk Bergaransi', 'Garansi resmi untuk produk.'],
                ['advantage', 'Konsultasi Gratis', 'Bantu pilih perangkat yang tepat.'],
            ] as [$t, $title, $body]) Item::create(['type' => $t, 'title' => $title, 'body' => $body ?? null]);
        }

        if (Category::count() === 0) {
            foreach (['Laptop', 'PC & Komponen', 'Aksesoris'] as $n) Category::create(['name' => $n]);
            $c = Category::pluck('id', 'name');
            Product::create(['category_id' => $c['Laptop'], 'name' => 'Laptop Contoh 14"', 'description' => "Prosesor: Core i5\nRAM: 8 GB\nSSD: 512 GB"]);
            Product::create(['category_id' => $c['Aksesoris'], 'name' => 'Mouse Wireless', 'description' => 'Mouse nirkabel 2.4 GHz.']);
        }
    }
}
