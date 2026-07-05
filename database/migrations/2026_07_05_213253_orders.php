<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained(
                    table: 'users', indexName: 'orders_user_id'
                )->onUpdate('cascade')
                    ->onDelete('cascade');
                $table->foreignId('subscription_plan_id')->constrained(
                    table: 'subscription_plans', indexName: 'orders_subscription_plan_id'
                )->onUpdate('cascade')
                    ->onDelete('cascade')->comment('что купил');
                $table->foreignId('payment_provider_id')->constrained(
                    table: 'payment_providers', indexName: 'orders_payment_provider_id'
                )->onUpdate('cascade')
                    ->onDelete('cascade')->comment('у кого купил');

                $table->unsignedInteger('amount')->comment('стоимость');
                $table->char('currency')->comment('обозначение валюты');
                $table->enum('status', ['DRAFT', 'PENDING', 'PAID', 'FAILED', 'CANCELLED', 'EXPIRED'])->default('DRAFT')->comment('создан/перешел в оплату/оплачен/ошибка оплаты/отменен/истек');
                $table->timestamp('paid_at')->nullable();
                $table->timestamp('cancelled_at')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::dropIfExists('orders');
        }
    }
};
