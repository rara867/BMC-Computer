<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    // Dipakai bila nilai di database masih kosong (juga untuk mengisi awal form admin).
    public const DEFAULTS = [
        'step1_title' => 'Pilih Produk / Konsultasi',
        'step1_body' => 'Telusuri katalog produk di website kami untuk melihat spesifikasi dan estimasi harga, atau konsultasikan kebutuhan spesifikasi Anda dengan tim kami.',
        'step2_title' => 'Hubungi Admin via WhatsApp',
        'step2_body' => 'Klik tombol Pesan WA pada produk pilihan Anda untuk memastikan ketersediaan stok terbaru, opsi upgrade RAM/SSD, dan total biaya.',
        'step3_title' => 'Konfirmasi & Pembayaran',
        'step3_body' => 'Lakukan pembayaran melalui transfer bank resmi BMC Computer atau bayar langsung di toko (tunai/debit/QRIS) setelah unit selesai dicek bersama.',
        'step4_title' => 'Pengambilan / Pengiriman Unit',
        'step4_body' => 'Unit dapat langsung diambil di toko Sukawati atau dikirim menggunakan kurir instan wilayah Bali serta ekspedisi berasuransi ke seluruh Indonesia.',
    ];

    public static function all_(): array
    {
        $db = array_filter(static::pluck('value', 'key')->all(), fn ($v) => $v !== null && $v !== '');

        return array_merge(self::DEFAULTS, $db);
    }
}
