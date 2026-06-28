<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doanh_nghiep', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->string('ten_cua_hang');
            $table->string('ten_cua_hang_slug')->nullable();

            $table->text('mo_ta')->nullable();
            $table->string('logo')->nullable();
            $table->string('anh_bia')->nullable();
            $table->string('dia_chi')->nullable();
            $table->string('so_dien_thoai', 20)->nullable();

            $table->string('ngan_hang', 100)->nullable();
            $table->string('so_tai_khoan', 50)->nullable();
            $table->string('chu_tai_khoan', 100)->nullable();

            $table->enum('trang_thai', ['cho_duyet', 'hoat_dong', 'tu_choi'])
                ->default('cho_duyet');

            $table->timestamp('ngay_tao')->useCurrent();

            $table->timestamp('created_at')->useCurrent()->nullable();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate()->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doanh_nghiep');
    }
};
