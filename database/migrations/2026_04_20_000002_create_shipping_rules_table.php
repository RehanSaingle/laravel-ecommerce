<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('condition_type'); // order_total, weight, quantity
            $table->string('operator'); // greater_than, less_than, equals
            $table->decimal('condition_value', 10, 2)->default(0);
            $table->string('action_type'); // free_shipping, fixed_rate, percentage_discount
            $table->decimal('action_value', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->integer('priority')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_rules');
    }
};