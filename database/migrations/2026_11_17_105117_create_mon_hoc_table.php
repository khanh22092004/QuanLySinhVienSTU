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
        Schema::create('mon_hoc', function (Blueprint $table) {
            $table->id();
            $table->string('ma_mon_hoc')->unique(); // TH101
            $table->string('ten_mon_hoc');
            $table->integer('so_tin_chi');
            $table->integer('so_tin_chi_hp')->nullable();
            $table->integer('so_tiet')->nullable();
            $table->integer('hoc_ky_du_kien')->nullable();
            $table->string('ma_khoa');
            $table->foreign('ma_khoa')->references('ma_khoa')->on('khoa')->onDelete('cascade');
            $table->decimal('trong_so_QT', 5, 2)->default(30.00);
            $table->decimal('trong_so_GK', 5, 2)->default(0.00);
            $table->decimal('trong_so_CK', 5, 2)->default(70.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mon_hoc');
    }
};
