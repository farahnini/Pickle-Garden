<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_tiers', function (Blueprint $table) {
            if (! Schema::hasColumn('membership_tiers', 'slug')) {
                $table->string('slug')->nullable()->after('name');
            }
            if (! Schema::hasColumn('membership_tiers', 'court_discount_percent')) {
                $table->unsignedInteger('court_discount_percent')->default(10)->after('price');
            }
            if (! Schema::hasColumn('membership_tiers', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('benefits');
            }
            if (! Schema::hasColumn('membership_tiers', 'display_order')) {
                $table->unsignedInteger('display_order')->default(0)->after('is_active');
            }
        });

        Schema::table('members', function (Blueprint $table) {
            if (! Schema::hasColumn('members', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('members', 'location_id')) {
                $table->foreignId('location_id')->nullable()->after('user_id')->constrained('locations')->nullOnDelete();
            }
            if (! Schema::hasColumn('members', 'member_no')) {
                $table->string('member_no')->nullable()->unique()->after('location_id');
            }
            if (! Schema::hasColumn('members', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('ic_number');
            }
            if (! Schema::hasColumn('members', 'gender')) {
                $table->string('gender')->nullable()->after('date_of_birth');
            }
            if (! Schema::hasColumn('members', 'skill_level')) {
                $table->string('skill_level')->default('beginner')->after('gender');
            }
            if (! Schema::hasColumn('members', 'emergency_contact_name')) {
                $table->string('emergency_contact_name')->nullable()->after('skill_level');
            }
            if (! Schema::hasColumn('members', 'emergency_contact_phone')) {
                $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            }
            if (! Schema::hasColumn('members', 'consent_waiver')) {
                $table->boolean('consent_waiver')->default(true)->after('status');
            }
            if (! Schema::hasColumn('members', 'consent_pdpa')) {
                $table->boolean('consent_pdpa')->default(true)->after('consent_waiver');
            }
            if (! Schema::hasColumn('members', 'qr_code_token')) {
                $table->string('qr_code_token')->nullable()->unique()->after('consent_pdpa');
            }
            if (Schema::hasColumn('members', 'preferred_times')) {
                $table->text('preferred_times')->nullable()->change();
            }
        });

        if (! Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->decimal('amount', 8, 2);
                $table->string('method')->default('duitnow_qr');
                $table->string('reference_number')->nullable();
                $table->string('proof_file')->nullable();
                $table->string('status')->default('pending');
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->string('rejection_reason')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');

        Schema::table('members', function (Blueprint $table) {
            $colsToDrop = [];
            foreach ([
                'user_id', 'location_id', 'member_no', 'date_of_birth',
                'gender', 'skill_level', 'emergency_contact_name',
                'emergency_contact_phone', 'consent_waiver', 'consent_pdpa', 'qr_code_token',
            ] as $col) {
                if (Schema::hasColumn('members', $col)) {
                    $colsToDrop[] = $col;
                }
            }
            if ($colsToDrop !== []) {
                if (in_array('user_id', $colsToDrop)) {
                    $table->dropForeign(['user_id']);
                }
                if (in_array('location_id', $colsToDrop)) {
                    $table->dropForeign(['location_id']);
                }
                $table->dropColumn($colsToDrop);
            }
        });

        Schema::table('membership_tiers', function (Blueprint $table) {
            $colsToDrop = [];
            foreach (['slug', 'court_discount_percent', 'is_active', 'display_order'] as $col) {
                if (Schema::hasColumn('membership_tiers', $col)) {
                    $colsToDrop[] = $col;
                }
            }
            if ($colsToDrop !== []) {
                $table->dropColumn($colsToDrop);
            }
        });
    }
};
