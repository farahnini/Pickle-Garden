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
        Schema::table('members', function (Blueprint $table) {
            $table->string('ic_number')->nullable()->after('phone');
            $table->foreignId('tier_id')->nullable()->constrained('membership_tiers')->nullOnDelete()->after('phone');
            $table->date('join_date')->nullable()->after('tier_id');
            $table->date('expiry_date')->nullable()->after('join_date');
            $table->string('status')->default('active')->after('expiry_date');
            $table->text('notes')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['ic_number', 'tier_id', 'join_date', 'expiry_date', 'status', 'notes']);
        });
    }
};
