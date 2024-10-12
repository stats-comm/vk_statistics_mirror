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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->integer('likes');
            $table->integer('reposts');
            $table->integer('views');
            $table->integer('subscribers');
            //$table->foreignId('group_id');
            $table->timestamp('timestamp');

            $table->foreignId('group_id')->references('id')->on('groups'); 

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
