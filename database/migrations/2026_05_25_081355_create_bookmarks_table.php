<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // polymorphic-like simple approach for MVP: store type + id
            $table->enum('bookmark_type', ['lost', 'found'])->index();
            $table->unsignedBigInteger('bookmark_item_id')->index();

            $table->timestamps();

            $table->unique(['user_id', 'bookmark_type', 'bookmark_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};

