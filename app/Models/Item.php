<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    public const TYPES = [
        'mission' => 'Misi',
        'service' => 'Layanan Inti',
        'value' => 'Nilai Perusahaan',
        'advantage' => 'Keunggulan',
    ];

    protected $fillable = ['type', 'title', 'body'];
}
