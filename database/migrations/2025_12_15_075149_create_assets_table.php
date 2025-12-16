<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');                  // e.g. WOODEN DOOR
            $table->string('size')->nullable();      // e.g. 80.5 BY 34
            $table->unsignedInteger('quantity');     // total quantity
            $table->string('category')->nullable();  // e.g. WOOD, METAL, IT, etc
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};