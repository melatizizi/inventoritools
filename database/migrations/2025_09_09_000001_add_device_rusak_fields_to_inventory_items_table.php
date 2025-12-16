<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->enum('condition', ['baru', 'bekas', 'rusak', 'hilang'])->default('baru')->after('type');
            $table->boolean('returned')->default(false)->after('condition');
            $table->string('owner_name')->nullable()->after('returned');
            $table->string('ticket_no')->nullable()->after('owner_name');
            $table->string('department')->nullable()->after('ticket_no');
        });
    }

    public function down(): void
    {
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->dropColumn(['condition', 'returned', 'owner_name', 'ticket_no', 'department']);
        });
    }
};
