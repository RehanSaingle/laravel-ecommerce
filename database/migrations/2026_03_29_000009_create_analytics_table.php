<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->integer('page_views')->default(0);
            $table->integer('unique_visitors')->default(0);
            $table->integer('sessions')->default(0);
            $table->integer('bounce_rate')->default(0);
            $table->decimal('avg_session_duration', 10, 2)->default(0);
            $table->integer('new_users')->default(0);
            $table->integer('orders_count')->default(0);
            $table->decimal('revenue', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('analytics_pages', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('page_url');
            $table->string('page_title')->nullable();
            $table->integer('views')->default(0);
            $table->integer('unique_views')->default(0);
            $table->decimal('avg_time', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_pages');
        Schema::dropIfExists('analytics');
    }
};
