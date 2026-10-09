<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Google reviews are not pulled from the Google API, so these placeholder columns are removed.
    // google_maps_url stays: it is a plain map link.
    public function up(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn(['google_place_id', 'google_review_url', 'google_rating', 'google_review_count']);
        });
    }

    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->string('google_place_id')->nullable();
            $table->text('google_review_url')->nullable();
            $table->decimal('google_rating', 3, 2)->nullable();
            $table->unsignedInteger('google_review_count')->default(0);
        });
    }
};
