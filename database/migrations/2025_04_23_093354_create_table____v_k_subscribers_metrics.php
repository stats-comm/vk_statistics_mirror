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
        Schema::create('VK_subscribers_metrics', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger("group_id")->index()->comment('Внешний ключ на группу');

            $table->decimal("percent_womens", total: 5, places: 2)->comment('Процент жекнщин в группе');
            $table->decimal("percent_mens", total: 5, places: 2)->comment('Процент мужчин в группе');
            $table->decimal("percent_inspecified", total: 5, places: 2)->comment('Процент пользователей с неуказанным полом');

            $table->json("demography")->comment("Демография");
            $table->json("age_distribution")->comment("Возраст");

            $table->timestamps();

            $table->foreign("group_id")
                ->references("id")
                ->on("groups")
                ->onDelete("cascade")
                ->onUpdate("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('VK_subscribers_metrics');
    }
};
