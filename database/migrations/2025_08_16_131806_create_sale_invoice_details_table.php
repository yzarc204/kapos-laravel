<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sale_invoice_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_invoice_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('restrict');
            $table->integer('quantity'); // Số lượng bán
            $table->decimal('sale_price', 15, 2); // Giá bán thực tế (tùy chỉnh)
            $table->foreignId('purchase_invoice_detail_id')->nullable()->constrained('purchase_invoice_details')->onDelete('set null'); // Liên kết với lô nhập
            $table->decimal('discount', 15, 2)->default(0); // Chiết khấu cho sản phẩm
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_invoice_details');
    }
};
