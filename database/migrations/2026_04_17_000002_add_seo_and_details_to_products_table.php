<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'long_description')) {
                $table->longText('long_description')->nullable()->after('description');
            }
            if (! Schema::hasColumn('products', 'colors')) {
                $table->json('colors')->nullable()->after('long_description');
            }
            if (! Schema::hasColumn('products', 'sizes')) {
                $table->json('sizes')->nullable()->after('colors');
            }
            if (! Schema::hasColumn('products', 'weight')) {
                $table->decimal('weight', 8, 3)->nullable()->after('sizes');
            }
            if (! Schema::hasColumn('products', 'sku')) {
                $table->string('sku', 100)->nullable()->unique()->after('weight');
            }
            if (! Schema::hasColumn('products', 'meta_title')) {
                $table->string('meta_title', 255)->nullable()->after('sku');
            }
            if (! Schema::hasColumn('products', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('meta_title');
            }
            if (! Schema::hasColumn('products', 'meta_keywords')) {
                $table->string('meta_keywords', 500)->nullable()->after('meta_description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = ['long_description', 'colors', 'sizes', 'weight', 'sku', 'meta_title', 'meta_description', 'meta_keywords'];
            $existingColumns = array_filter($columns, fn ($col) => Schema::hasColumn('products', $col));
            if (! empty($existingColumns)) {
                $table->dropColumn($existingColumns);
            }
        });
    }
};
