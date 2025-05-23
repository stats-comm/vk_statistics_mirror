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
        //переименовывание таблицы
        if (!Schema::hasTable('most_popular_posts')) {
            Schema::rename('posts', 'most_popular_posts');
        }

        //удаление столбцов
        Schema::table('most_popular_posts', function (Blueprint $table) {
            if (Schema::hasColumn('most_popular_posts', 'time_interval')) {
                $table->dropColumn(['time_interval']);
            }
            
            if (Schema::hasColumn('most_popular_posts', 'subscribers')) {
                $table->dropColumn(['subscribers']);
            }
        });   
    
        //создание столбцов 
        Schema::table("most_popular_posts", function (Blueprint $table) {
            if (!Schema::hasColumn('most_popular_posts', 'date_post')) {
                $table->addColumn('date', 'date_post')->nullable();
            }
        });

        //переименовывание столбцов 
        Schema::table("most_popular_posts", function (Blueprint $table) {
            if (!Schema::hasColumn('most_popular_posts', 'comments')) {
                $table->renameColumn('cnt_comments', 'comments');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Откат переименования таблицы
        if (Schema::hasTable('most_popular_posts')) {
            Schema::rename('most_popular_posts', 'posts');
        }

        // Откат удаления колонок
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'time_interval')) {
                $table->addColumn('integer', 'time_interval')->nullable();
            }
            
            if (!Schema::hasColumn('posts', 'subscribers')) {
                $table->addColumn('integer', 'subscribers')->nullable();
            }
        });

        //откат создания колонок 
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'date_post')) {
                $table->dropColumn(['date_post']);
            }
        });  

        //откат переименовывания колонок 
        Schema::table("most_popular_posts", function (Blueprint $table) {
            if (Schema::hasColumn('most_popular_posts', 'comments')) {
                $table->renameColumn('comments', 'cnt_comments');
            }
        });
    }
};
