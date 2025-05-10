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
        Schema::table('vk_groups_metrics', function (Blueprint $table) {
            // Удаляем старый внешний ключ, если он существует
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $foreignKeys = $sm->listTableForeignKeys('vk_groups_metrics');

            foreach ($foreignKeys as $foreignKey) {
                if ($foreignKey->getName() === 'vk_groups_metrics_group_id_foreign') {
                    $table->dropForeign('vk_groups_metrics_group_id_foreign');
                    break;
                }
            }

            // Проверяем, существует ли столбец, прежде чем добавлять его
            if (!Schema::hasColumn('vk_groups_metrics', 'group_id')) {
                $table->foreignId('group_id')->references('id')->on('groups');
            } else {
                // Если столбец уже существует, просто добавляем внешний ключ с уникальным именем
                $table->foreign('group_id', 'unique_foreign_key_name')->references('id')->on('groups');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vk_groups_metrics', function (Blueprint $table) {
            $table->dropForeign(['group_id']);
            $table->dropColumn('group_id');
        });
    }
};
