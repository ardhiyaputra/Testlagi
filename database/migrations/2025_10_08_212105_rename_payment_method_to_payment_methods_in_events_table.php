<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Rename kolom dari payment_method ke payment_methods
        DB::statement('ALTER TABLE events CHANGE payment_method payment_methods VARCHAR(255) DEFAULT "Transfer Bank"');
    }

    public function down(): void
    {
        // Kembalikan ke payment_method
        DB::statement('ALTER TABLE events CHANGE payment_methods payment_method VARCHAR(255) DEFAULT "Transfer Bank"');
    }
};