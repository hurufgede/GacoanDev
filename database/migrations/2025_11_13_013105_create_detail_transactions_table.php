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
        Schema::create('detail_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInyeger('id_transaction');
            $table->unsignedBigInteger('id_menu');
            $table->foreign('id_transaction')->references('id')->on('transaction')->onDelete('cascade');
            $table->foreign('id_menu')->references('id')->on('jenis_menu')->onDelete('cascade');
            $table->string('qty_menu');
            $table->string('harga_menu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transactions');
    }
};
