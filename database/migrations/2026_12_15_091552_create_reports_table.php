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
    Schema::create('reports', function (Blueprint $table) {
        $table->id();
        $table->string('report_code')->unique(); // Contoh: CRN-2026-0001
        $table->enum('type', ['hilang', 'temuan']);
        $table->string('category'); // KTM, Elektronik, Dokumen, Kunci Kendaraan
        $table->string('item_name');
        $table->string('location'); // Gedung A, Kantin, Perpustakaan, dll
        $table->string('location_detail')->nullable(); // Misal: Meja baris 3
        $table->date('incident_date');
        $table->text('description');
        $table->string('reporter_name');
        $table->string('reporter_nim')->nullable();
        $table->string('photo_path')->nullable();
        $table->enum('status', ['Pending', 'Diproses', 'Selesai'])->default('Pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
