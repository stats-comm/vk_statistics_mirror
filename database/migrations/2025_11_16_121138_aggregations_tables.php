<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('monthly_aggregated_hourly_metrics')) {
            Schema::rename( "monthly_aggregated_hourly_metrics", "monthly_metrics");
        };

        Schema::create("weekly_metrics", function(Blueprint $table) {
            $table->id();
            $table->timestamp('aggregated_at')->nullable()->comment('Когда выполнена агрегация');
            $table->timestamp('updated_at')->nullable()->comment('Когда обновлена агрегация');

            $table->unsignedBigInteger("group_id")->index()->comment('Внешний ключ на группу');

            $table->date("week_start")->comment('Начало недели');
            $table->date("week_end")->comment('Конец недели');

            $table->smallInteger("metric_hour")->comment('Час сбора 0-23');

            $table->integer("subscribers")->nullable()->comment("Количество подписчиков");
            $table->integer("new_subscribers")->nullable()->comment("Прирост подписчиков");

            $table->integer("posts")->nullable()->comment("Количество постов за неделю");

            $table->integer("likes")->nullable()->comment("Общие лайки");
            $table->integer("reposts")->nullable()->comment("Общие репосты");
            $table->integer("views")->nullable()->comment("Общие просмотры");
            $table->integer("comments")->nullable()->comment("Общие комментарии");
            
            $table->float('engagement', 10)->nullable()->comment('Общая вовлеченность аудитории');
            $table->float('response', 10)->nullable()->comment('Общий отклик аудитории');

                $table->unique(['group_id', 'week_start', 'week_end']);

            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
        });

    }

    public function down(): void
    {
        if (Schema::hasTable('monthly_metrics')) {
            Schema::rename("monthly_metrics", "monthly_aggregated_hourly_metrics");
        };

        Schema::dropIfExists("weekly_metrics");
    }
};
