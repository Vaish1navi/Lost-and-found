<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lost_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('found_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('claimed_by_user_id')->constrained('users')->cascadeOnDelete();

            $table->enum('status', ['pending', 'approved', 'rejected', 'closed'])->default('pending')->index();

            $table->text('verification_questions_answers')->nullable();
            $table->string('proof_image_path')->nullable();

            $table->timestamps();

            $table->unique(['lost_item_id', 'found_item_id']);
            $table->index(['claimed_by_user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};

