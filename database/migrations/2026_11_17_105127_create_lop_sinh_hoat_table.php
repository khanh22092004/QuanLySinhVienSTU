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
        Schema::create('lop_sinh_hoat', function (Blueprint $table) {
            $table->id();
            $table->string('ma_lop')->unique(); // D20_TH01
            $table->string('ten_lop');
            $table->string('ma_khoa');
            $table->foreign('ma_khoa')->references('ma_khoa')->on('khoa')->onDelete('cascade');
            $table->string('ma_khoa_hoc');
            $table->foreign('ma_khoa_hoc')->references('ma_khoa_hoc')->on('khoa_hoc')->onDelete('cascade');
            $table->string('ma_giang_vien')->nullable(); // Cố vấn học tập
            $table->foreign('ma_giang_vien')->references('ma_giang_vien')->on('giang_vien')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lop_sinh_hoat');
    }
};
