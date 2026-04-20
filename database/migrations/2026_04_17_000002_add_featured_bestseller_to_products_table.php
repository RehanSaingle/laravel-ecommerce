<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFeaturedBestsellerToProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        // Add columns only if they don't already exist
        if (! Schema::hasColumn('products', 'is_featured') || ! Schema::hasColumn('products', 'is_bestseller')) {
            Schema::table('products', function (Blueprint $table) {
                if (! Schema::hasColumn('products', 'is_featured')) {
                    $table->boolean('is_featured')->default(false);
                }

                if (! Schema::hasColumn('products', 'is_bestseller')) {
                    $table->boolean('is_bestseller')->default(false);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'is_bestseller')) {
                $table->dropColumn('is_bestseller');
            }

            if (Schema::hasColumn('products', 'is_featured')) {
                $table->dropColumn('is_featured');
            }
        });
    }
}
