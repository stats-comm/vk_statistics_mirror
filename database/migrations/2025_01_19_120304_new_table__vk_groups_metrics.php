<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vk_groups_metrics', function (Blueprint $table) {
            $table->id();
            
            $table->integer('likes')       -> nullabele();
            $table->integer('reposts')     -> nullabele();
            $table->integer('views')       -> nullabele();
            $table->integer('cnt_comments')-> nullabele();
            $table->integer('subscribers') -> nullabele();
            $table->integer('cnt_posts')   -> nullabele();

            $table->timestamp('timestamp');
            $table->integer('time_interval_days');

            $table->foreignId('group_id')->references('id')->on('groups'); 
            $table->foreignId('user_id')->references('id')->on('users');
            

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vk_groups_metrics');
    }
};
