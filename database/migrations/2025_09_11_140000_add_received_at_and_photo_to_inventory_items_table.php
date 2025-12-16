<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('inventory_items', function (Blueprint $table) {
            // Tanggal masuk barang untuk device rusak
            $table->date('received_at')->nullable()->after('department');
            // Lokasi file foto (disimpan di storage/app/public/...)
            $table->string('photo_path')->nullable()->after('received_at');
        });
    }

    public function down(): void
    {
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->dropColumn(['received_at', 'photo_path']);
        });
    }
};
