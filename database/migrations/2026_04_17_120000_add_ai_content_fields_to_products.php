<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'marketing_copy')) {
                $table->text('marketing_copy')->nullable()->after('meta_description');
            }

            if (! Schema::hasColumn('products', 'cta')) {
                $table->string('cta', 255)->nullable()->after('marketing_copy');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'cta')) {
                $table->dropColumn('cta');
            }

            if (Schema::hasColumn('products', 'marketing_copy')) {
                $table->dropColumn('marketing_copy');
            }
        });
    }
};
