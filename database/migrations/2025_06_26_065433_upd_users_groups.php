<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if(! Schema::hasColumn("users_groups", "update_shedule")) {
            Schema::table('users_groups', function (Blueprint $table) {
                $table->json("update_shedule")->nullable()->comment('График обновления метрик');
            });
        
            // Проставляем значение по умолчанию после создания колонки
            DB::table('users_groups')->update([
                'update_shedule' => json_encode(["22:00"])
            ]);
        }
        
    }

    public function down(): void
    {
        if(Schema::hasColumn("users_groups", "update_shedule")) {
            Schema::table('users_groups', function (Blueprint $table) {
                $table->dropColumn("update_shedule");
            });
        }
    }
};
