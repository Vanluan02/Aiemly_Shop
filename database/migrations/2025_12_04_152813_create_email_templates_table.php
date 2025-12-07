<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');                    // Tên mẫu: "Order Confirmation", "Welcome Email"
            $table->string('slug')->unique();          // Slug cố định: order-confirmation, password-reset
            $table->string('subject');                 // Tiêu đề email
            $table->longText('html_content');          // Nội dung HTML (có thể dùng Blade variables)
            $table->longText('text_content')->nullable(); // Nội dung text thuần (fallback)
            $table->json('variables')->nullable();    // Gợi ý biến: ["{{user_name}}", "{{order_number}}"]
            $table->boolean('is_active')->default(true);
            $table->boolean('is_system')->default(false); // true = không cho xóa/sửa slug
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_templates');
    }
};