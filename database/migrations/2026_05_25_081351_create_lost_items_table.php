<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lost_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->decimal('reward_amount', 12, 2)->default(0);
            $table->string('reward_currency', 3)->default('USD');

            $table->string('location_name')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->date('lost_date')->nullable();

            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();

            $table->enum('status', ['open', 'returned'])->default('open')->index();

            // store primary image paths (additional images can be added later via separate table)
            $table->string('cover_image_path')->nullable();

            $table->timestamps();

            $table->index(['category_id', 'status']);
            $table->index(['lost_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lost_items');
    }
};

