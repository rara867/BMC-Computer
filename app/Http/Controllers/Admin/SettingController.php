<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    // group => [title, key => [label, textarea?]]
    private const GROUPS = [
        'contact' => ['Alamat & Kontak', [
            'address' => ['Alamat', true],
            'phone' => ['Telepon', false],
        ]],
        'about' => ['Tentang Kami', [
            'about' => ['Tentang BMC Computer', true],
            'motto' => ['Motto', false],
            'journey' => ['Perjalanan Perusahaan', true],
        ]],
        'home' => ['Beranda', [
            'hero_tagline' => ['Tagline', false],
            'home_intro' => ['Teks pengantar', true],
            'solusi_title' => ['Judul section Solusi', false],
            'solusi_body' => ['Paragraf section Solusi', true],
        ]],
        'support' => ['Cara Pembelian & WhatsApp', [
            'whatsapp' => ['Nomor WhatsApp (contoh 6281234567890)', false],
            'step1_title' => ['Langkah 1 — Judul', false],
            'step1_body' => ['Langkah 1 — Isi', true],
            'step2_title' => ['Langkah 2 — Judul', false],
            'step2_body' => ['Langkah 2 — Isi', true],
            'step3_title' => ['Langkah 3 — Judul', false],
            'step3_body' => ['Langkah 3 — Isi', true],
            'step4_title' => ['Langkah 4 — Judul', false],
            'step4_body' => ['Langkah 4 — Isi', true],
        ]],
        'site' => ['Teks Umum Website', [
            'topbar' => ['Teks bar merah paling atas', false],
            'brand_sub' => ['Teks kecil di bawah logo (header)', false],
            'footer_sub' => ['Teks kecil di bawah logo (footer)', false],
        ]],
    ];

    private function group(string $g) { return self::GROUPS[$g] ?? abort(404); }

    public function edit(string $group)
    {
        [$title, $fields] = $this->group($group);

        return view('admin.settings.edit', ['group' => $group, 'title' => $title, 'fields' => $fields, 'values' => Setting::all_()]);
    }

    public function update(Request $r, string $group)
    {
        $fields = $this->group($group)[1];
        $d = $r->validate(array_map(fn ($f) => 'nullable|max:5000', $fields));
        if ($group === 'support' && ! empty($d['whatsapp']) && ! preg_match('/^\+?[0-9 \-]{8,20}$/', $d['whatsapp'])) {
            return back()->withErrors(['whatsapp' => 'Nomor WhatsApp tidak valid.'])->withInput();
        }
        foreach (array_keys($fields) as $k) Setting::updateOrCreate(['key' => $k], ['value' => $d[$k] ?? null]);

        return back()->with('ok', 'Tersimpan.');
    }
}
