<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename("monthly_aggregated_hourly_metrics", "monthly_metrics");

        Schema::table('monthly_metrics', function (Blueprint $table) {
            if (!Schema::hasColumn('monthly_metrics', 'metric_hour')) {
                $table->smallInteger("metric_hour")->comment('Час сбора 0-23');
            };
        });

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

            $table->integer("total_posts")->nullable()->comment("Количество постов за месяц");

            $table->integer("total_likes")->nullable()->comment("Общие лайки");
            $table->integer("total_reposts")->nullable()->comment("Общие репосты");
            $table->integer("total_views")->nullable()->comment("Общие просмотры");
            $table->integer("total_comments")->nullable()->comment("Общие комментарии");
            
            $table->float('engagement', 10)->nullable()->comment('Общая вовлеченность аудитории');
            $table->float('response', 10)->nullable()->comment('Общий отклик аудитории');

            $table->index(['group_id']);
            $table->unique(['group_id']);

            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
        });

    }

    public function down(): void
    {
        Schema::table('monthly_metrics', function (Blueprint $table) {
            if (Schema::hasColumn('monthly_metrics', 'metric_hour')) {
                $table->dropColumn("metric_hour");
            };
        });

        Schema::rename("monthly_metrics", "monthly_aggregated_hourly_metrics");

        Schema::dropIfExists("weekly_metrics");

    }
};
