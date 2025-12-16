<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->boolean('completeness_on_borrow')->default(true)->after('notes');
            $table->text('completeness_notes_on_borrow')->nullable()->after('completeness_on_borrow');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['completeness_on_borrow', 'completeness_notes_on_borrow']);
        });
    }
};
