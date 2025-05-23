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
        Schema::table('vk_groups_metrics', function (Blueprint $table) {
            if (!Schema::hasColumn('vk_groups_metrics', 'audience_engagement')) {
                $table->float('audience_engagement', 12, 10)->nullable();
            }
            
            if (!Schema::hasColumn('vk_groups_metrics', 'audience_response')) {
                $table->float('audience_response', 12, 10)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasColumn('vk_groups_metrics','audience_engagement')) {
            Schema::table("vk_groups_metrics", function (Blueprint $table) {
                $table->dropColumn("audience_engagement");
            });
        }
        
        if(Schema::hasColumn('vk_groups_metrics','audience_response')) {
            Schema::table("vk_groups_metrics", function (Blueprint $table) {
                $table->dropColumn("audience_response");
            });
        }

    }
};
