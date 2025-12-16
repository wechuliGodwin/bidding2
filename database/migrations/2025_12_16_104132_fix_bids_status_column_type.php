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
        // Change status column from ENUM to VARCHAR if it exists as ENUM
        DB::statement('ALTER TABLE bids MODIFY COLUMN status VARCHAR(191) NOT NULL DEFAULT "received"');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back if needed
        DB::statement('ALTER TABLE bids MODIFY COLUMN status ENUM("received","shortlisted","awarded","rejected") NOT NULL DEFAULT "received"');
    }
};
