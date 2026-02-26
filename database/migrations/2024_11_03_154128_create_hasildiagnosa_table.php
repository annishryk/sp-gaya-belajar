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
        Schema::create('hasildiagnosa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('gaya_belajar_dominan');
            $table->float('nilai_cf_visual');
            $table->float('nilai_cf_auditory');
            $table->float('nilai_cf_read_write');
            $table->float('nilai_cf_kinesthetic');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasildiagnosa');
    }
};
