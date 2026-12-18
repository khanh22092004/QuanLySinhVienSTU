<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sinh_vien', function (Blueprint $table) {
            $table->id();
            $table->string('ma_sinh_vien')->unique(); // MSSV
            $table->string('ho_ten');
            $table->string('gioi_tinh')->nullable();
            $table->date('ngay_sinh')->nullable();
            $table->string('so_dien_thoai', 15)->nullable();
            $table->string('que_quan')->nullable();
            $table->string('ma_lop');
            $table->foreign('ma_lop')->references('ma_lop')->on('lop_sinh_hoat')->onDelete('cascade');
            $table->string('ma_tai_khoan')->nullable();
            $table->foreign('ma_tai_khoan')->references('ma_tai_khoan')->on('tai_khoan')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sinh_vien');
    }
};