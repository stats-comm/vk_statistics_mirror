<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn("vk_posts_metrics", "vk_post")) {
            Schema::table('vk_posts_metrics', function (Blueprint $table) {
                $table->string("vk_post")->comment("адрес поста (ид его группы и его собств.)");
            });
        }
        if (!Schema::hasColumn("vk_posts_metrics", "hash")) {
            Schema::table('vk_posts_metrics', function (Blueprint $table) {
                $table->string("hash")->comment("хеш поста");
            });
        }
        if (!Schema::hasColumn("vk_posts_metrics", "text")) {
            Schema::table('vk_posts_metrics', function (Blueprint $table) {
                $table->text("text")->comment("текст поста");
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn("vk_posts_metrics", "vk_post")) {
            Schema::table('vk_posts_metrics', function (Blueprint $table) {
                $table->dropColumn("vk_post");
            });
        }
        if (Schema::hasColumn("vk_posts_metrics", "hash")) {
            Schema::table('vk_posts_metrics', function (Blueprint $table) {
                $table->dropColumn("hash");
            });
        }
        if (Schema::hasColumn("vk_posts_metrics", "text")) {
            Schema::table('vk_posts_metrics', function (Blueprint $table) {
                $table->dropColumn("text");
            });
        }

    }
};
