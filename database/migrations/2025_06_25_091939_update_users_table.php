<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Удаляем роли из пользователя
        if (Schema::hasColumn("users", "role")) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn("role");
            });
        }
        
        // Создаем новое поле роли
        if (! Schema::hasColumn("users", "role_id")) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger("role_id")->index()->default(3)->comment('Внешний ключ на роль (подписку) пользователя'); 
                // создаем внешний ключ
                $table->foreign("role_id")
                    ->references("id")
                    ->on("users_roles")
                    ->onDelete("cascade")
                    ->onUpdate("cascade");
            });
        
            
        }

        // Удаляем разрешенное количество групп из пользователя
        if (Schema::hasColumn("users", "allowed_count_groups")) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn("allowed_count_groups");
            });
        }
        
        // Удаляем разрешеннео количество дней из пользователя
        if (Schema::hasColumn("users", "allowed_number_days")) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn("allowed_number_days");
            });
        }
    }


    public function down(): void
    {
        // Удаляем поле role_id и его внешние ключи
        if (Schema::hasColumn("users", "role_id")) {
            Schema::table('users', function (Blueprint $table) {
                // Удаляем индекс, созданный явно через ->index()
                // $table->dropIndex(['role_id']);

                // Удаляем само поле
                $table->dropColumn("role_id");
            });
        }

        // Возвращаем поле role
        if (!Schema::hasColumn("users", "role")) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer("role")->nullable(false);
            });
        }

        // Возвращаем allowed_count_groups
        if (!Schema::hasColumn("users", "allowed_count_groups")) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer("allowed_count_groups")->nullable(false);
            });
        }

        // Возвращаем allowed_number_days
        if (!Schema::hasColumn("users", "allowed_number_days")) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer("allowed_number_days")->nullable(false);
            });
        }
    }

};
