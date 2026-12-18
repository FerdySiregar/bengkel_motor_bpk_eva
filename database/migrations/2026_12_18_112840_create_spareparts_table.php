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
    Schema::create('spareparts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
        $table->string('kode')->unique();
        $table->string('nama');
        $table->string('merek');
        $table->string('tipe_motor'); // Contoh: All, Mio - Jupiter MX, Yamaha - Honda
        $table->string('satuan');     // Contoh: Set, Pcs, Botol
        $table->integer('harga');
        $table->integer('stok')->default(0);
        $table->string('foto')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spareparts');
    }
};
