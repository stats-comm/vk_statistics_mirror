<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('detailed_hourly_metrics', function (Blueprint $table) {
            $table->id();

            $table->timestamp('created_at')->nullable()->comment('Когда создана запись');
            $table->timestamp('updated_at')->nullable()->comment('Когда обновлена запись');

            $table->unsignedBigInteger("group_id")->index()->comment('Внешний ключ на группу');
            $table->date("metric_date")->comment('Дата метрик');
            $table->smallInteger("metric_hour")->comment('Час сбора 0-23');
            
            $table->integer("subscribers")->nullable()->comment("Количество подписчиков");
            $table->integer("posts")->nullable()->comment("Количество постов");

            $table->integer("likes")->nullable()->comment("Лайки");
            $table->integer("reposts")->nullable()->comment("Репосты");
            $table->integer("views")->nullable()->comment("Просмотры");
            $table->integer("comments")->nullable()->comment("Комментарии");
            $table->float('engagement', 10)->nullable()->comment('Вовлеченность аудитории');
            $table->float('response', 10)->nullable()->comment('Отклик аудитории');
            
            $table->index(['group_id', 'metric_date']);
            $table->unique(['group_id', 'metric_date', 'metric_hour']);
        
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
        });

        Schema::create('monthly_aggregated_hourly_metrics', function (Blueprint $table) {
            $table->id();
            $table->timestamp('aggregated_at')->nullable()->comment('Когда выполнена агрегация');
            $table->timestamp('updated_at')->nullable()->comment('Когда обновлена агрегация');

            $table->unsignedBigInteger("group_id")->index()->comment('Внешний ключ на группу');

            $table->date("month")->comment('Месяц метрик');

            $table->integer("subscribers")->nullable()->comment("Количество подписчиков");
            $table->integer("new_subscribers")->nullable()->comment("Прирост подписчиков");
            $table->integer("total_posts")->nullable()->comment("Количество постов за месяц");

            $table->integer("total_likes")->nullable()->comment("Общие лайки");
            $table->integer("total_reposts")->nullable()->comment("Общие репосты");
            $table->integer("total_views")->nullable()->comment("Общие просмотры");
            $table->integer("total_comments")->nullable()->comment("Общие комментарии");
            
            $table->float('engagement', 10)->nullable()->comment('Общая вовлеченность аудитории');
            $table->float('response', 10)->nullable()->comment('Общий отклик аудитории');

            $table->index(['group_id', 'month']);
            $table->unique(['group_id', 'month']);

            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('monthly_aggregated_hourly_metrics');
        Schema::dropIfExists('detailed_hourly_metrics');
    }
};
