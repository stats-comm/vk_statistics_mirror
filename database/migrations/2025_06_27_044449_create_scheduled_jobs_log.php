<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('scheduled_jobs_log', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("group_id")->index()->comment('Внешний ключ на группу.'); 
            $table->unsignedBigInteger("user_id")->index()->comment('Внешний ключ на пользователя.');
            $table->string("task_type"); 

            $table->datetime("shedule_for")->comment("Дата и время обновления.");
            $table->datetime("executed_at")->comment("Время постановки обновления.");
            $table->string("status")->comment("Статус задания: 'pending', 'completed', 'failed', 'skipped'.");
            $table->string("comment")->comment("Комментарий к заданию.");
            $table->string("updated_at")->comment("Дата смены статуса.");

            $table->foreign("group_id")
                ->references("id")
                ->on("groups")
                ->onDelete("cascade")
                ->onUpdate("cascade");
            
            $table->foreign("user_id")
                ->references("id")
                ->on("users")
                ->onDelete("cascade")
                ->onUpdate("cascade");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scheduled_jobs_log');
    }
};
