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
            if (! Schema::hasColumn('products', 'meta_title')) {
                $table->string('meta_title', 255)->nullable()->after('meta_keywords');
            }
            if (! Schema::hasColumn('products', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('meta_title');
            }
            if (Schema::hasColumn('products', 'meta_keywords')) {
                $table->text('meta_keywords')->nullable()->change();
            } elseif (! Schema::hasColumn('products', 'meta_keywords')) {
                $table->text('meta_keywords')->nullable();
            }
            if (! Schema::hasColumn('products', 'is_featured')) {
                $table->boolean('is_featured')->default(0)->after('status');
            }
            if (! Schema::hasColumn('products', 'is_bestseller')) {
                $table->boolean('is_bestseller')->default(0)->after('is_featured');
            }
            if (! Schema::hasColumn('products', 'view_count')) {
                $table->integer('view_count')->default(0)->after('is_bestseller');
            }
            if (! Schema::hasColumn('products', 'allow_backorder')) {
                $table->boolean('allow_backorder')->default(false)->after('view_count');
            }
            if (! Schema::hasColumn('products', 'brand')) {
                $table->string('brand')->nullable()->after('allow_backorder');
            }
            if (! Schema::hasColumn('products', 'length')) {
                $table->decimal('length', 8, 2)->nullable()->after('weight');
            }
            if (! Schema::hasColumn('products', 'width')) {
                $table->decimal('width', 8, 2)->nullable()->after('length');
            }
            if (! Schema::hasColumn('products', 'height')) {
                $table->decimal('height', 8, 2)->nullable()->after('width');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'long_description',
                'meta_title',
                'meta_description',
                'is_featured',
                'is_bestseller',
                'view_count',
                'allow_backorder',
                'brand',
                'length',
                'width',
                'height',
            ]);
        });
    }
};
