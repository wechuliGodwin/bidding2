<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bid_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('bidder_name');
            $table->string('bidder_email');
            $table->string('bidder_phone')->nullable();
            $table->decimal('total_amount', 15, 2)->nullable(); // sum of items
            $table->string('reference')->unique(); // short external reference
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bid_sessions');
    }
};