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
        Schema::table('users', function (Blueprint $table) {
            $table->text("vk_access_token")->nullable()->change();   // can be null
            $table->string("login")->nullable(false)->change();      // can't be null
            $table->string("email")->nullable(false)->change();      // can't be null

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('vk_access_token')->nullable(false)->change();
            $table->string("login")->nullable()->change();
            $table->string("email")->nullable()->change();

        });
    }
};
