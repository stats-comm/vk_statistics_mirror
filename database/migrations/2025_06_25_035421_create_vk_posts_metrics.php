<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('vk_posts_metrics')) {
            Schema::create('vk_posts_metrics', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger("group_id")->index()->comment('Внешний ключ на группу'); 
                $table->datetime("datetime_recording")->comment('Дата время записи');
                $table->datetime("datetime_post")->comment('Дата время поста'); 
                
                $table->integer("likes");
                $table->integer("reposts");
                $table->integer("views");
                $table->integer("comments");
                $table->integer("subscribers");
                $table->integer("audience_engagement")->comment('Отзывчивость аудитории');
                $table->integer("audience_response")->comment('Вовлеченность аудитории');

                $table->foreign("group_id")
                    ->references("id")
                    ->on("groups")
                    ->onDelete("cascade")
                    ->onUpdate("cascade");
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('vk_posts_metrics');
    }
};
