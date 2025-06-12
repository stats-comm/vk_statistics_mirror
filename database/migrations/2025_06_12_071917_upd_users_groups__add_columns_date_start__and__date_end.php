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
        if (!Schema::hasColumn("users_groups", "date_start")) {
            Schema::table('users_groups', function (Blueprint $table) {
                $table->date("date_start")->nullable();
            });
        }
        
        if (!Schema::hasColumn("users_groups", "date_end")) {
            Schema::table('users_groups', function (Blueprint $table) {
                $table->date("date_end")->nullable();
            });
        }
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn("users_groups", "date_start")) {
            Schema::table('users_groups', function (Blueprint $table) {
                $table->dropColumn("date_start");
            });
        }

        if (Schema::hasColumn("users_groups", "date_end")) {
            Schema::table('users_groups', function (Blueprint $table) {
                $table->dropColumn("date_end");
            });
        }
    }
};
