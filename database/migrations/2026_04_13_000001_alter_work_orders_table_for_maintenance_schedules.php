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
        Schema::table('work_orders', function (Blueprint $table) {
            $table->foreignId('ticket_id')->nullable()->change();
            $table->foreignId('maintenance_schedule_id')->nullable()->constrained('maintenance_schedules')->cascadeOnDelete();
            $table->string('title')->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropForeign(['maintenance_schedule_id']);
            $table->dropColumn('maintenance_schedule_id');
            $table->dropColumn('title');
            $table->foreignId('ticket_id')->nullable(false)->change();
        });
    }
};
