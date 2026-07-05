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
        if (! Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained(
                    table: 'order', indexName: 'payments_order_id'
                )->onUpdate('cascade')
                    ->onDelete('cascade');
                $table->foreignId('subscription_plan_id')->constrained(
                    table: 'subscription_plans', indexName: 'payments_subscription_plan_id'
                )->onUpdate('cascade')
                    ->onDelete('cascade');

                $table->string('provider');
                $table->string('provider_payment_id');
                $table->string('provider_invoice_id');
                $table->char('currency')->comment('обозначение валюты');
                $table->enum('status', ['CREATED', 'PROCESSING', 'PAID', 'FAILED', 'REFUNDED'])->default('DRAFT')->comment('создан/перешел в оплату/оплачен/ошибка оплаты/отменен/истек');
                $table->boolean('is_test');
                $table->string('signature')->comment('Подпись Robokassa.');
                $table->json('request_payload');
                $table->json('response_payload')->nullable();
                $table->timestamp('paid_at')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payments')) {
            Schema::dropIfExists('payments');
        }
    }
};
