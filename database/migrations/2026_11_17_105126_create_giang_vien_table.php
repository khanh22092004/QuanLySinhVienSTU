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
        Schema::create('giang_vien', function (Blueprint $table) {
            $table->id();
            $table->string('ma_giang_vien')->unique(); // GV0102
            $table->string('ho_ten');
            $table->string('hoc_vi')->nullable(); // Thạc sĩ, Tiến sĩ...
            $table->string('so_dien_thoai')->nullable();
            $table->string('email')->nullable();
            $table->string('ma_tai_khoan')->nullable();
            $table->foreign('ma_tai_khoan')->references('ma_tai_khoan')->on('tai_khoan')->onDelete('set null');
            $table->string('ma_khoa');
            $table->foreign('ma_khoa')->references('ma_khoa')->on('khoa')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('giang_vien');
    }
};
