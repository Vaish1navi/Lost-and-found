<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('lost_items', function (Blueprint $table) {
            $table->string('found_location')->nullable()->after('location_name');
            $table->text('return_message')->nullable()->after('found_location');
            $table->timestamp('returned_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('lost_items', function (Blueprint $table) {
            $table->dropColumn(['found_location', 'return_message', 'returned_at']);
        });
    }
};
