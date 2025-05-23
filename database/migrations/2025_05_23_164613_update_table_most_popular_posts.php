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
        //создание столбцов 
        Schema::table("most_popular_posts", function (Blueprint $table) {
            if (!Schema::hasColumn('most_popular_posts', 'audience_engagement')) {
                $table->float('audience_engagement', 12, 10)->nullable();
            }
            
            if (!Schema::hasColumn('most_popular_posts', 'audience_response')) {
                $table->float('audience_response', 12, 10)->nullable();
            }

            if (!Schema::hasColumn('most_popular_posts', 'vk_post')) {
                $table->string('vk_post', length: 100)->nullable();
            }
            
            if (!Schema::hasColumn('most_popular_posts', 'hash')) {
                $table->string('hash', length: 100)->nullable();
            }
            
            if (!Schema::hasColumn('most_popular_posts', 'name_metric')) {
                $table->string('name_metric', length: 100)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasColumn('most_popular_posts','audience_engagement')) {
            Schema::table("most_popular_posts", function (Blueprint $table) {
                $table->dropColumn("audience_engagement");
            });
        }
        
        if(Schema::hasColumn('most_popular_posts','audience_response')) {
            Schema::table("most_popular_posts", function (Blueprint $table) {
                $table->dropColumn("audience_response");
            });
        }
        
        if(Schema::hasColumn('most_popular_posts','vk_post')) {
            Schema::table("most_popular_posts", function (Blueprint $table) {
                $table->dropColumn("vk_post");
            });
        }
        
        if(Schema::hasColumn('most_popular_posts', 'hash')) {
            Schema::table("most_popular_posts", function (Blueprint $table) {
                $table->dropColumn("hash");
            });
        }
        
        if(Schema::hasColumn('most_popular_posts', 'name_metric')) {
            Schema::table("most_popular_posts", function (Blueprint $table) {
                $table->dropColumn("name_metric");
            });
        }
        
    }
};
