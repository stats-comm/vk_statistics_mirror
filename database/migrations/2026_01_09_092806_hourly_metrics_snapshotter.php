<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('hourly_metrics_snapshotter', function (Blueprint $table) {
            $table->id();

            $table->timestamp('created_at')->nullable()->comment('Когда создана запись');
            $table->timestamp('updated_at')->nullable()->comment('Когда обновлена запись');

            $table->unsignedBigInteger("group_id")->index()->comment('Внешний ключ на группу');

            $table->timestamp("snapshot_at")->comment('DateTime снимка метрик');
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
            
            // $table->unique(['group_id', 'metric_date', 'metric_hour'], "unique_group_date_hour_new"); отличие от обычного NewDetailedHourlyMetrics
            $table->index(['group_id', 'metric_date']);
            $table->index(['group_id', 'snapshot_at']);
            $table->index(['metric_date', 'metric_hour']);

            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('hourly_metrics_snapshotter');
    }
};
