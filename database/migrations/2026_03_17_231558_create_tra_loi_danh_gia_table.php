<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tra_loi_danh_gia', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('danh_gia_id');
            $table->unsignedBigInteger('user_id'); // người trả lời
            $table->text('noi_dung');
            $table->timestamps();

            $table->foreign('danh_gia_id')
                ->references('id')
                ->on('danh_gia_san_pham')
                ->onDelete('cascade');

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->unique('danh_gia_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tra_loi_danh_gia');
    }
};
