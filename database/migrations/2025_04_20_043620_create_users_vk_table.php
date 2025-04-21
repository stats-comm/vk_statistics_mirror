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
        Schema::create('users_vk', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('ID пользователя в нашей базе');
            $table->unsignedBigInteger('vk_id')->unique()->index()->comment('ID пользователя во ВКонтакте');
            $table->enum('sex', ['male', 'female'])->nullable()->comment('Пол пользователя');
            $table->string('bdate')->nullable()->comment('Дата рождения пользователя');
            $table->string('city')->nullable()->comment('Город проживания пользователя');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_vk');
    }
};
