<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesans', function (Blueprint $table) {
            $table->foreignId('pelanggan_id')->nullable()->constrained('pelanggan')->nullOnDelete();
            $table->text('balasan')->nullable();
            $table->timestamp('dibalas_pada')->nullable();
            $table->boolean('dibaca')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('pesans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pelanggan_id');
            $table->dropColumn(['balasan', 'dibalas_pada', 'dibaca']);
        });
    }
};
