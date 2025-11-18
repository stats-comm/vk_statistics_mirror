<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('monthly_metrics', function (Blueprint $table) {
            if (Schema::hasColumn('monthly_metrics', 'total_posts')) $table->renameColumn('total_posts', 'posts');
            if (Schema::hasColumn('monthly_metrics', 'total_likes')) $table->renameColumn('total_likes', 'likes');
            if (Schema::hasColumn('monthly_metrics', 'total_reposts')) $table->renameColumn('total_reposts', 'reposts');
            if (Schema::hasColumn('monthly_metrics', 'total_views')) $table->renameColumn('total_views', 'views');
            if (Schema::hasColumn('monthly_metrics', 'total_comments')) $table->renameColumn('total_comments', 'comments');
        });
    }

    public function down(): void
    {
        Schema::table('monthly_metrics', function (Blueprint $table) {
            if (Schema::hasColumn('monthly_metrics', 'posts')) $table->renameColumn('posts', 'total_posts');
            if (Schema::hasColumn('monthly_metrics', 'likes')) $table->renameColumn('likes', 'total_likes');
            if (Schema::hasColumn('monthly_metrics', 'reposts')) $table->renameColumn('reposts', 'total_reposts');
            if (Schema::hasColumn('monthly_metrics', 'views')) $table->renameColumn('views', 'total_views');
            if (Schema::hasColumn('monthly_metrics', 'comments')) $table->renameColumn('comments', 'total_comments');
        });
    }
};
