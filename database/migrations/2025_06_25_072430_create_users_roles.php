<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable("users_roles")) {
            
            Schema::create('users_roles', function (Blueprint $table) {
            
                $table->id();
                $table->string("name")->comment("Имя роли");
                $table->integer("allowed_number_groups")->comment("разрешенное количество сбора групп");
                $table->integer("allowed_number_days")->comment("разрешенное количество дней сбора метрик");
                $table->integer("allowed_refresh_rate")->comment("разрешенное количество автономных обновлений метрик в сутки");
            
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('users_roles');
    }
};
