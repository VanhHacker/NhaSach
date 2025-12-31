<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();

            // Thông tin sách
            $table->string('title');
            $table->string('author')->nullable();

            // Phân loại
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            // Giá & số lượng
            $table->decimal('import_price', 12, 2);
            $table->integer('quantity');

            // Trạng thái kho
            $table->enum('status', ['draft', 'approved', 'rejected'])
                ->default('draft');

            // Ghi chú
            $table->text('note')->nullable();

            // Người nhập kho (admin)
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('admins')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
