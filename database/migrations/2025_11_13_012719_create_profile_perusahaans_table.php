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
        Schema::create('profile_perusahaans', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('nama_perusahaan');
            $table->string('alamat_perusahaan');
            $table->string('cabang');
            $table->string('wa_perusahaan');
            $table->string('email_perusahaan');
            $table->string('ig_perusahaan');
            $table->string('ucapan_perusahaan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_perusahaans');
    }
};
