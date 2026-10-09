<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (! Schema::hasColumn('events', 'location_id')) {
                $table->foreignId('location_id')->nullable()->after('id')->constrained('locations')->nullOnDelete();
            }
            if (! Schema::hasColumn('events', 'slug')) {
                $table->string('slug')->nullable()->after('title');
            }
            if (! Schema::hasColumn('events', 'recurrence_days')) {
                $table->json('recurrence_days')->nullable()->after('recurrence_rule');
            }
            if (! Schema::hasColumn('events', 'audience')) {
                $table->string('audience')->default('all')->after('recurrence_days');
            }
            if (! Schema::hasColumn('events', 'age_range')) {
                $table->string('age_range')->nullable()->after('audience');
            }
            if (! Schema::hasColumn('events', 'skill_level')) {
                $table->string('skill_level')->default('all_levels')->after('age_range');
            }
            if (! Schema::hasColumn('events', 'coach')) {
                $table->string('coach')->nullable()->after('skill_level');
            }
            if (! Schema::hasColumn('events', 'venue_court')) {
                $table->string('venue_court')->nullable()->after('coach');
            }
            if (! Schema::hasColumn('events', 'fee')) {
                $table->decimal('fee', 8, 2)->default(0.00)->after('venue_court');
            }
            if (! Schema::hasColumn('events', 'member_fee')) {
                $table->decimal('member_fee', 8, 2)->nullable()->after('fee');
            }
            if (! Schema::hasColumn('events', 'capacity')) {
                $table->unsignedInteger('capacity')->nullable()->after('member_fee');
            }
            if (! Schema::hasColumn('events', 'registration_type')) {
                $table->string('registration_type')->default('whatsapp')->after('capacity');
            }
            if (! Schema::hasColumn('events', 'registration_link')) {
                $table->string('registration_link')->nullable()->after('registration_type');
            }
        });

        if (! Schema::hasTable('event_sessions')) {
            Schema::create('event_sessions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
                $table->date('session_date');
                $table->time('start_time');
                $table->time('end_time');
                $table->string('coach')->nullable();
                $table->string('court')->nullable();
                $table->unsignedInteger('max_slots')->nullable();
                $table->unsignedInteger('booked_slots')->default(0);
                $table->string('status')->default('scheduled');
                $table->string('notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('event_prices')) {
            Schema::create('event_prices', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
                $table->string('label');
                $table->decimal('amount', 8, 2);
                $table->string('applies_to')->default('public');
                $table->unsignedInteger('sessions_count')->default(1);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('participants')) {
            Schema::create('participants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('guardian_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('child_name');
                $table->unsignedInteger('child_age')->nullable();
                $table->string('emergency_contact_name');
                $table->string('emergency_contact_phone');
                $table->boolean('consent_waiver')->default(true);
                $table->boolean('consent_pdpa')->default(true);
                $table->text('medical_notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('event_registrations')) {
            Schema::create('event_registrations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
                $table->foreignId('event_session_id')->nullable()->constrained('event_sessions')->nullOnDelete();
                $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
                $table->foreignId('participant_id')->nullable()->constrained('participants')->nullOnDelete();
                $table->string('name');
                $table->string('email');
                $table->string('phone');
                $table->decimal('price_paid', 8, 2)->nullable();
                $table->string('payment_status')->default('pending');
                $table->string('status')->default('confirmed');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
        Schema::dropIfExists('participants');
        Schema::dropIfExists('event_prices');
        Schema::dropIfExists('event_sessions');

        Schema::table('events', function (Blueprint $table) {
            $colsToDrop = [];
            foreach ([
                'location_id', 'slug', 'recurrence_days', 'audience',
                'age_range', 'skill_level', 'coach', 'venue_court',
                'member_fee', 'registration_type', 'registration_link',
            ] as $col) {
                if (Schema::hasColumn('events', $col)) {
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
