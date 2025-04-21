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
        Schema::create('members_groups', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('ID связи');
            
            $table->unsignedBigInteger('group_id')->index()->comment('Внешний ключ на группы');
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
            
            $table->unsignedBigInteger('user_vk_id')->index()->comment('Внешний ключ на пользователей');
            $table->foreign('user_vk_id')->references('id')->on('users_vk')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members_groups');
    }
};
