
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
        Schema::create('support_tickets', function (Blueprint $table) {
            // Khóa chính tự tăng
            $table->id();

            // Mã phiếu hỗ trợ, không được trùng
            $table->string('ticket_code', 20)->unique();

            // Tiêu đề và mô tả sự cố
            $table->string('title', 150);
            $table->text('description');

            // Phân loại sự cố
            $table->string('category', 50);

            // Mức độ ưu tiên
            $table->string('priority', 20)->default('Medium');

            // Trạng thái xử lý
            $table->string('status', 30)->default('New');

            // Người gửi yêu cầu
            $table->string('requester_name', 100);

            // Ngày tạo và ngày cập nhật
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};
