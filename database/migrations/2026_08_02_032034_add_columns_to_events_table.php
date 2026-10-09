<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->time('start_time')->nullable()->after('event_date');
            $table->time('end_time')->nullable()->after('start_time');
            $table->boolean('is_recurring')->default(false)->after('end_time');
            $table->json('recurrence_rule')->nullable()->after('is_recurring');
            $table->json('gallery_images')->nullable()->after('image');
            $table->string('status')->default('published')->after('gallery_images');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time', 'is_recurring', 'recurrence_rule', 'gallery_images', 'status']);
        });
    }
};
