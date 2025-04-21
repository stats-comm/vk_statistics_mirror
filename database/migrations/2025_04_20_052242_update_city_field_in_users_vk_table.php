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
        Schema::table('users_vk', function (Blueprint $table) {
            // Удаляем существующее поле 'city'
            $table->dropColumn('city');

            // Добавляем новое поле 'city_id', ссылающееся на таблицу 'cities'
            $table->unsignedBigInteger('city_id')->nullable()->after('bdate')->comment('ID города в базе городов');
            $table->foreign('city_id')->references('id')->on('cities')->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users_vk', function (Blueprint $table) {
            // Восстанавливаем предыдущее поле 'city'
            $table->string('city')->nullable()->after('bdate')->comment('Город проживания пользователя');

            // Удаляем внешний ключ и само поле 'city_id'
            $table->dropForeign(['city_id']);
            $table->dropColumn('city_id');
        });
    }
};
