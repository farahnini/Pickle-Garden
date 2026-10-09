<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('address');
            $table->string('city')->default('Petaling Jaya');
            $table->string('state')->default('Selangor');
            $table->string('postal_code')->default('46100');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('phone')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->text('whatsapp_default_message')->nullable();
            $table->string('booking_url')->nullable();
            $table->string('booking_button_label')->default('Book on Courtsite');
            $table->boolean('booking_enabled')->default(true);
            $table->string('google_place_id')->nullable();
            $table->text('google_maps_url')->nullable();
            $table->text('google_review_url')->nullable();
            $table->decimal('google_rating', 3, 2)->nullable();
            $table->unsignedInteger('google_review_count')->default(0);
            $table->unsignedInteger('court_count')->default(3);
            $table->json('amenities')->nullable();
            $table->string('status')->default('active'); // active, coming_soon, closed
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
            $table->string('type')->default('courts'); // courts, cafe, pro_shop, amenities
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::table('operating_hours', function (Blueprint $table) {
            $table->foreignId('location_id')->nullable()->after('id')->constrained('locations')->nullOnDelete();
            $table->foreignId('facility_id')->nullable()->after('location_id')->constrained('facilities')->nullOnDelete();
            $table->string('notes')->nullable()->after('is_closed');
        });

        Schema::create('hours_exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->nullable()->constrained('locations')->cascadeOnDelete();
            $table->foreignId('facility_id')->nullable()->constrained('facilities')->cascadeOnDelete();
            $table->date('exception_date');
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->boolean('is_closed')->default(true);
            $table->string('reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hours_exceptions');

        Schema::table('operating_hours', function (Blueprint $table) {
            $table->dropForeign(['location_id']);
            $table->dropForeign(['facility_id']);
            $table->dropColumn(['location_id', 'facility_id', 'notes']);
        });

        Schema::dropIfExists('facilities');
        Schema::dropIfExists('locations');
    }
};
