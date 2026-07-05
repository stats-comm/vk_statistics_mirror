<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('subscription_plans')) {
            Schema::create('subscription_plans', function (Blueprint $table) {
                $table->id();
                $table->string('code')->comment('Код обозначения подписки'); // month | year | vip | business
                $table->string('title')->comment('Пользовательское обозначения подписки');
                $table->text('description')->nullable()->comment('Описание тарифа');
                $table->unsignedInteger('price')->comment('Цена подписки');
                $table->char('currency')->comment('Обозначение валюты');
                $table->unsignedSmallInteger('duration_days')->comment('Количество дней доступа');
                $table->boolean('is_active')->comment('Статус тарифа активен/неактивен');
                $table->timestamps();
            });
        }

    }

    public function down(): void
    {
        if (Schema::hasTable('subscription_plans')) {
            Schema::dropIfExists('subscription_plans');
        }
    }
};
