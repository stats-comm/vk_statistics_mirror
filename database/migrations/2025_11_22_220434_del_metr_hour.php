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
        Schema::table('weekly_metrics', function (Blueprint $table) {
            if (Schema::hasColumn('weekly_metrics', 'metric_hour')) $table->dropColumn("metric_hour");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('weekly_metrics', function (Blueprint $table) {
            if (!Schema::hasColumn('weekly_metrics', 'metric_hour')) {
                $table->smallInteger("metric_hour")->nullable()->comment('Час сбора 0-23');
            }
        });
    }
};
