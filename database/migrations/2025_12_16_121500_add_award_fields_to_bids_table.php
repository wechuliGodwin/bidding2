<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bids', function (Blueprint $table) {
            if (!Schema::hasColumn('bids', 'status')) {
                $table->string('status')->default('received')->after('remarks'); // received|shortlisted|awarded|rejected
            }
            if (!Schema::hasColumn('bids', 'awarded_quantity')) {
                $table->unsignedInteger('awarded_quantity')->nullable()->after('status');
            }
            if (!Schema::hasColumn('bids', 'decided_at')) {
                $table->timestamp('decided_at')->nullable()->after('awarded_quantity');
            }
            if (!Schema::hasColumn('bids', 'decision_notes')) {
                $table->text('decision_notes')->nullable()->after('decided_at');
            }
            if (!Schema::hasColumn('bids', 'award_reference')) {
                $table->string('award_reference')->nullable()->after('decision_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bids', function (Blueprint $table) {
            $table->dropColumn(['status', 'awarded_quantity', 'decided_at', 'decision_notes', 'award_reference']);
        });
    }
};
