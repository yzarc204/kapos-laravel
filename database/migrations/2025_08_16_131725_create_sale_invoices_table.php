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
        Schema::create('sale_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique(); // Mã hóa đơn
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('set null'); // Khách hàng (null cho khách lẻ)
            $table->foreignId('user_id')->constrained()->onDelete('restrict'); // Người tạo hóa đơn
            $table->decimal('total_amount', 15, 2); // Tổng tiền hóa đơn (sau chiết khấu)
            $table->decimal('discount', 15, 2)->default(0); // Chiết khấu
            $table->decimal('paid_amount', 15, 2)->default(0); // Số tiền đã thanh toán
            $table->decimal('debt_amount', 15, 2)->default(0); // Số tiền còn nợ
            $table->string('payment_method'); // Phương thức thanh toán (cash, card, mobile)
            $table->string('status')->default('pending'); // Trạng thái: pending, partial, paid
            $table->dateTime('sale_date'); // Ngày bán
            $table->text('notes')->nullable(); // Ghi chú
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_invoices');
    }
};
