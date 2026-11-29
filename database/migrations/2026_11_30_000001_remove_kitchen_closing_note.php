<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** The venue does not want the café's kitchen closing time shown. */
    public function up(): void
    {
        DB::table('operating_hours')
            ->where('notes', 'Kitchen closes at 10:30 PM')
            ->update(['notes' => null]);
    }

    public function down(): void
    {
        // The removed note is not restored.
    }
};
