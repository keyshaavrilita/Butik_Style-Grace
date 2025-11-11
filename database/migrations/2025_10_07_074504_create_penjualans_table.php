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
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->date('tgl');
            $table->integer('total');
            $table->integer('bayar');
            $table->decimal('tunai', 15, 2)->nullable();
            $table->string('status');
            $table->decimal('diskon', 15, 2)->nullable();
            $table->enum('tipe_diskon', ['persen', 'nominal'])->default('persen');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
