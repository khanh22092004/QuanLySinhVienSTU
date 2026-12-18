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
        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->id();
            $table->string('ma_tai_khoan')->unique()->nullable();
            $table->string('ten_dang_nhap')->unique(); // MSSV hoặc tên đăng nhập Admin
            $table->string('mat_khau');
            $table->string('email')->nullable();
            $table->string('ma_loai_tai_khoan');
            $table->foreign('ma_loai_tai_khoan')->references('ma_loai_tai_khoan')->on('loai_tai_khoan')->onDelete('cascade');
            $table->string('trang_thai')->default('Đang hoạt động');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tai_khoan');
    }
};
