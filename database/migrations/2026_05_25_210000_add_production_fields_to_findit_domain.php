<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('icon')->default('box')->after('slug');
            $table->string('color')->default('indigo')->after('icon');
        });

        Schema::table('lost_items', function (Blueprint $table) {
            $table->json('image_paths')->nullable()->after('cover_image_path');
            $table->json('search_vector')->nullable()->after('image_paths');
            $table->json('ai_image_signature')->nullable()->after('search_vector');
            $table->text('ocr_text')->nullable()->after('ai_image_signature');
            $table->string('qr_code_token')->nullable()->unique()->after('ocr_text');
            $table->boolean('is_featured')->default(false)->index()->after('qr_code_token');
            $table->timestamp('moderated_at')->nullable()->after('is_featured');
            $table->string('moderation_status')->default('pending')->index()->after('moderated_at');

            $table->index(['location_name', 'status']);
        });

        Schema::table('found_items', function (Blueprint $table) {
            $table->json('image_paths')->nullable()->after('cover_image_path');
            $table->json('search_vector')->nullable()->after('image_paths');
            $table->json('ai_image_signature')->nullable()->after('search_vector');
            $table->text('ocr_text')->nullable()->after('ai_image_signature');
            $table->string('qr_code_token')->nullable()->unique()->after('ocr_text');
            $table->boolean('is_featured')->default(false)->index()->after('qr_code_token');
            $table->timestamp('moderated_at')->nullable()->after('is_featured');
            $table->string('moderation_status')->default('pending')->index()->after('moderated_at');

            $table->index(['location_name', 'status']);
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->timestamp('read_at')->nullable()->after('attachment_path');
            $table->index(['receiver_user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex(['receiver_user_id', 'read_at']);
            $table->dropColumn('read_at');
        });

        foreach (['lost_items', 'found_items'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropIndex(['location_name', 'status']);
                $table->dropColumn([
                    'image_paths',
                    'search_vector',
                    'ai_image_signature',
                    'ocr_text',
                    'qr_code_token',
                    'is_featured',
                    'moderated_at',
                    'moderation_status',
                ]);
            });
        }

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['icon', 'color']);
        });
    }
};
