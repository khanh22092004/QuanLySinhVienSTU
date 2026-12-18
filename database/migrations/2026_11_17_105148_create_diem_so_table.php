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
        Schema::create('diem_so', function (Blueprint $table) {
            $table->id();
            $table->string('ma_diem')->unique()->nullable();
            $table->string('ma_sinh_vien');
            $table->foreign('ma_sinh_vien')->references('ma_sinh_vien')->on('sinh_vien')->onDelete('cascade');
            $table->string('ma_lop_hoc_phan');
            $table->foreign('ma_lop_hoc_phan')->references('ma_lop_hoc_phan')->on('lop_hoc_phan')->onDelete('cascade');
            $table->decimal('diem_qua_trinh', 4, 2)->nullable();
            $table->decimal('diem_giua_ky', 4, 2)->nullable();
            $table->decimal('diem_cuoi_ky', 4, 2)->nullable();
            $table->decimal('diem_tong_ket', 4, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diem_so');
    }
};
