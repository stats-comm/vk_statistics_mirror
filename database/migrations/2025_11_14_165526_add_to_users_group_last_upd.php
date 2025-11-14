<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users_groups', callback: function (Blueprint $table) {
            if (!Schema::hasColumn('users_groups', 'last_update')) {
                $table->dateTime('last_update')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users_groups', function (Blueprint $table) {
            if (Schema::hasColumn('users_groups', 'last_update')) {
                $table->dropColumn('last_update'); 
            }});
    }
};
