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
        Schema::create('special_rates', function (Blueprint $table) {
            $table->id();
            $table->string('flag', 40);
            $table->string('title', 100);
            $table->date('starts_on');
            $table->date('ends_on');
            $table->text('prices');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('special_rates');
    }
};
