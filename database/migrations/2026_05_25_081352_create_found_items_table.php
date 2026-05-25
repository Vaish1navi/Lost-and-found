<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('found_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->string('location_name')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->date('found_date')->nullable();

            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();

            $table->enum('status', ['open', 'claimed'])->default('open')->index();

            $table->string('cover_image_path')->nullable();

            $table->timestamps();

            $table->index(['category_id', 'status']);
            $table->index(['found_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('found_items');
    }
};

