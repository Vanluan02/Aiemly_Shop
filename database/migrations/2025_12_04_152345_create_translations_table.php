<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->string('locale'); // e.g., en, vi
            $table->morphs('translatable'); // Liên kết với model (product, category)
            $table->string('key'); // e.g., name, description
            $table->text('value');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('translations');
    }
};