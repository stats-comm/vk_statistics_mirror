<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('subscriptions')) {
            Schema::create('subscriptions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained(
                    table: 'users', indexName: 'subscriptions_user_id'
                )->onUpdate('cascade')
                    ->onDelete('cascade');
                $table->foreignId('subscription_plan_id')->constrained(
                    table: 'subscription_plans', indexName: 'subscriptions_subscription_plan_id'
                )->onUpdate('cascade')
                    ->onDelete('cascade');
                $table->foreignId('order_id');

                $table->dateTime('started_at');
                $table->dateTime('expires_at');
                $table->enum('status', ['ACTIVE', 'EXPIRED', 'CANCALLED']);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('subscriptions')) {
            Schema::dropIfExists('subscriptions');
        }
    }
};
