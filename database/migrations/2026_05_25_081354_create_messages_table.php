<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sender_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('receiver_user_id')->constrained('users')->cascadeOnDelete();

            // Link messages to a claim if one exists, otherwise allow null for generic chat
            $table->foreignId('claim_id')->nullable()->constrained()->nullOnDelete();

            $table->text('body');
            $table->string('attachment_path')->nullable();

            $table->timestamps();

            $table->index(['sender_user_id', 'receiver_user_id']);
            $table->index(['claim_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};

