<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('payment_providers')) {
            Schema::create('payment_providers', function (Blueprint $table) {
                $table->id();
                $table->string('code')->comment('Код обозначения'); 
                $table->string('title')->comment('Пользовательское обозначение');


                $table->boolean('is_active')->comment('активен/неактивен');
                $table->boolean('settings')->comment('параметры');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payment_providers')) {
            Schema::dropIfExists('payment_providers');
        }
    }
};
