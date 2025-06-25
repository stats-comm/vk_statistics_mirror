<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn("users_groups", "given_number_days")) {
            Schema::table('users_groups', function (Blueprint $table) {
                $table->integer("given_number_days")->defaullt(0);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn("users_groups", "given_number_days")) {
            Schema::table('users_groups', function (Blueprint $table) {
                $table->dropColumn("given_number_days");
            });
        }
    }
};
