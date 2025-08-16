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
    Schema::create('products', function (Blueprint $table) {
      $table->id();
      $table->string('code')->unique()->nullable(); // Mã sản phẩm (nếu có)
      $table->string('name'); // Tên dược liệu
      $table->string('unit'); // Đơn vị tính (gram, lạng, kg, gói, thang thuốc)
      $table->decimal('price', 15, 2); // Giá bán mặc định (có thể chỉnh khi bán)
      $table->decimal('purchase_price', 15, 2)->nullable(); // Giá nhập mặc định
      $table->string('category')->nullable(); // Danh mục (thuốc nam, thuốc bắc, v.v.)
      $table->string('image')->nullable(); // Đường dẫn ảnh sản phẩm
      $table->integer('stock')->default(0); // Số lượng tồn kho
      $table->integer('min_stock')->default(0); // Ngưỡng tồn kho tối thiểu
      $table->text('description')->nullable(); // Mô tả sản phẩm
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('products');
  }
};
