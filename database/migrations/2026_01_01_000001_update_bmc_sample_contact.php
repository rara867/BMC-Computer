<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('settings')->updateOrInsert(['key' => 'address'], ['value' => 'Jl. Pantai Purnama, Sukawati, Kec. Sukawati, Kabupaten Gianyar, Bali']);
        DB::table('settings')->updateOrInsert(['key' => 'phone'], ['value' => '+62 819-3306-1616']);
        DB::table('settings')->updateOrInsert(['key' => 'whatsapp'], ['value' => '6281933061616']);
    }

    public function down(): void {}
};
