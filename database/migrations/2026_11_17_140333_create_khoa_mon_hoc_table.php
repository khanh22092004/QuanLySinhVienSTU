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
        Schema::create('khoa_mon_hoc', function (Blueprint $table) {
            $table->id();
            $table->string('ma_khoa');
            $table->foreign('ma_khoa')->references('ma_khoa')->on('khoa')->onDelete('cascade');
            $table->string('ma_mon_hoc');
            $table->foreign('ma_mon_hoc')->references('ma_mon_hoc')->on('mon_hoc')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khoa_mon_hoc');
    }
};
