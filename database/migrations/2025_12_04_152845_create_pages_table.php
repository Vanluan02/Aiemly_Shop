<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique()->index();     // URL: /pages/about-us
            $table->longText('content');                   // Nội dung HTML
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('featured_image')->nullable(); // Hình đại diện trang
            $table->boolean('is_published')->default(true);
            $table->boolean('show_in_footer')->default(false); // Hiển thị ở footer
            $table->boolean('show_in_header')->default(false); // Hiển thị ở header menu
            $table->integer('order')->default(0);         // Thứ tự hiển thị
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};