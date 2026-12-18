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
        Schema::create('dang_ky_hoc_phan', function (Blueprint $table) {
            $table->id();
            $table->string('ma_dang_ky')->unique()->nullable();
            $table->string('ma_sinh_vien');
            $table->foreign('ma_sinh_vien')->references('ma_sinh_vien')->on('sinh_vien')->onDelete('cascade');
            $table->string('ma_lop_hoc_phan');
            $table->foreign('ma_lop_hoc_phan')->references('ma_lop_hoc_phan')->on('lop_hoc_phan')->onDelete('cascade');
            $table->timestamp('thoi_gian_dang_ky')->nullable();
            $table->string('trang_thai')->default('Đã đăng ký');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dang_ky_hoc_phan');
    }
};
