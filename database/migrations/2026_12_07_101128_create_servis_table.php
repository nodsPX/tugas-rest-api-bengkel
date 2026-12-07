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
    Schema::create('servis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kendaraan_id')->constrained('kendaraans')->cascadeOnDelete();
        $table->date('tanggal_servis');
        $table->string('jenis_servis');
        $table->text('keluhan')->nullable();
        $table->decimal('biaya', 12, 2)->default(0);
        $table->enum('status', ['menunggu', 'proses', 'selesai'])->default('menunggu');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servis');
    }
};
