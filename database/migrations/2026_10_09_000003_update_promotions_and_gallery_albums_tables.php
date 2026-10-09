<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            if (! Schema::hasColumn('promotions', 'location_id')) {
                $table->foreignId('location_id')->nullable()->after('id')->constrained('locations')->nullOnDelete();
            }
            if (! Schema::hasColumn('promotions', 'slug')) {
                $table->string('slug')->nullable()->after('title');
            }
            if (! Schema::hasColumn('promotions', 'terms_and_conditions')) {
                $table->text('terms_and_conditions')->nullable()->after('description');
            }
            if (! Schema::hasColumn('promotions', 'audience')) {
                $table->string('audience')->default('public')->after('terms_and_conditions');
            }
            if (! Schema::hasColumn('promotions', 'badge_text')) {
                $table->string('badge_text')->nullable()->after('audience');
            }
            if (! Schema::hasColumn('promotions', 'status')) {
                $table->string('status')->default('published')->after('active');
            }
        });

        if (! Schema::hasTable('gallery_albums')) {
            Schema::create('gallery_albums', function (Blueprint $table) {
                $table->id();
                $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
                $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category')->default('courts');
                $table->text('description')->nullable();
                $table->string('cover_image')->nullable();
                $table->boolean('is_featured')->default(false);
                $table->unsignedInteger('display_order')->default(0);
                $table->timestamps();
            });
        }

        Schema::table('gallery_items', function (Blueprint $table) {
            if (! Schema::hasColumn('gallery_items', 'album_id')) {
                $table->foreignId('album_id')->nullable()->after('id')->constrained('gallery_albums')->cascadeOnDelete();
            }
            if (! Schema::hasColumn('gallery_items', 'location_id')) {
                $table->foreignId('location_id')->nullable()->after('album_id')->constrained('locations')->nullOnDelete();
            }
            if (! Schema::hasColumn('gallery_items', 'category')) {
                $table->string('category')->default('courts')->after('location_id');
            }
            if (! Schema::hasColumn('gallery_items', 'video_url')) {
                $table->string('video_url')->nullable()->after('caption');
            }
            if (! Schema::hasColumn('gallery_items', 'alt_text')) {
                $table->string('alt_text')->nullable()->after('video_url');
            }
            if (! Schema::hasColumn('gallery_items', 'is_featured_home')) {
                $table->boolean('is_featured_home')->default(false)->after('alt_text');
            }
            if (! Schema::hasColumn('gallery_items', 'is_featured_cafe')) {
                $table->boolean('is_featured_cafe')->default(false)->after('is_featured_home');
            }
            if (! Schema::hasColumn('gallery_items', 'is_private')) {
                $table->boolean('is_private')->default(false)->after('is_featured_cafe');
            }
        });
    }

    public function down(): void
    {
        Schema::table('gallery_items', function (Blueprint $table) {
            $colsToDrop = [];
            foreach ([
                'album_id', 'location_id', 'category', 'video_url',
                'alt_text', 'is_featured_home', 'is_featured_cafe', 'is_private',
            ] as $col) {
                if (Schema::hasColumn('gallery_items', $col)) {
                    $colsToDrop[] = $col;
                }
            }
            if ($colsToDrop !== []) {
                if (in_array('album_id', $colsToDrop)) {
                    $table->dropForeign(['album_id']);
                }
                if (in_array('location_id', $colsToDrop)) {
                    $table->dropForeign(['location_id']);
                }
                $table->dropColumn($colsToDrop);
            }
        });

        Schema::dropIfExists('gallery_albums');

        Schema::table('promotions', function (Blueprint $table) {
            $colsToDrop = [];
            foreach (['location_id', 'slug', 'terms_and_conditions', 'audience', 'badge_text', 'status'] as $col) {
                if (Schema::hasColumn('promotions', $col)) {
                    $colsToDrop[] = $col;
                }
            }
            if ($colsToDrop !== []) {
                if (in_array('location_id', $colsToDrop)) {
                    $table->dropForeign(['location_id']);
                }
                $table->dropColumn($colsToDrop);
            }
        });
    }
};
