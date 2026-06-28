<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('thanh_toan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('don_hang_id')
                ->constrained('don_hang')
                ->onDelete('cascade');

            $table->enum('phuong_thuc', ['tien_mat', 'chuyen_khoan'])
                ->default('tien_mat');

            $table->decimal('so_tien', 12, 2);

            $table->enum('trang_thai', [
                'cho_thanh_toan',
                'da_thanh_toan',
                'that_bai',
                'cho_hoan_tien',
                'da_hoan_tien',
                'tu_choi_hoan'
            ])->default('cho_thanh_toan');

            $table->string('ma_giao_dich', 100)->nullable();

            $table->timestamp('ngay_thanh_toan')->nullable()->useCurrent();

            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();

            $table->string('ngan_hang_hoan', 100)->nullable();
            $table->string('so_tai_khoan_hoan', 50)->nullable();
            $table->string('chu_tai_khoan_hoan', 100)->nullable();
            $table->string('refund_note')->nullable();

            $table->unsignedBigInteger('refunded_by')->nullable();
            $table->timestamp('refunded_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thanh_toan');
    }
};
