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
        Schema::create('lop_hoc_phan', function (Blueprint $table) {
            $table->id();
            $table->string('ma_lop_hoc_phan')->unique();
            $table->string('ma_mon_hoc');
            $table->foreign('ma_mon_hoc')->references('ma_mon_hoc')->on('mon_hoc')->onDelete('cascade');
            $table->integer('si_so_toi_da')->default(50);
            $table->integer('si_so_hien_tai')->default(0);
            $table->string('ma_giang_vien')->nullable();
            $table->foreign('ma_giang_vien')->references('ma_giang_vien')->on('giang_vien')->onDelete('set null');
            $table->string('ma_hoc_ky');
            $table->foreign('ma_hoc_ky')->references('ma_hoc_ky')->on('hoc_ky')->onDelete('cascade');
            $table->string('ma_khoa_hoc');
            $table->foreign('ma_khoa_hoc')->references('ma_khoa_hoc')->on('khoa_hoc')->onDelete('cascade');
    $table->string('thu')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lop_hoc_phan');
    }
};
