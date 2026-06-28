<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loai_san_pham', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();

            $table->string('ten_loai', 100);
            $table->string('ten_loai_slug')->nullable();
            $table->text('mo_ta')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loai_san_pham');
    }
};
