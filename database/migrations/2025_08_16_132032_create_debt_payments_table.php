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
        Schema::create('debt_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_invoice_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 15, 2); // Số tiền thanh toán
            $table->dateTime('payment_date'); // Ngày giờ thanh toán
            $table->string('proof_image')->nullable(); // Đường dẫn ảnh bằng chứng
            $table->string('payment_method'); // Phương thức thanh toán (cash, card, mobile)
            $table->text('notes')->nullable(); // Ghi chú
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debt_payments');
    }
};
