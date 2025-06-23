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
        if (!Schema::hasColumn("users", "allowed_number_days")) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer("allowed_number_days")->default(14);
            });
        }
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn("users", "allowed_number_days")) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn("allowed_number_days");
            });
        }
    }
};
