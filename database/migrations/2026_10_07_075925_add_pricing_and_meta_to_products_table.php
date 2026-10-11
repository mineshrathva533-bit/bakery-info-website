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
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price', 8, 2)->default(450.00)->after('description');
            $table->decimal('mrp', 8, 2)->default(500.00)->after('price');
            $table->string('weight')->default('500g')->after('mrp');
            $table->string('badge')->default('Pure Desi Ghee')->nullable()->after('weight');
            $table->boolean('is_veg')->default(true)->after('badge');
            $table->decimal('rating', 2, 1)->default(4.9)->after('is_veg');
            $table->integer('reviews_count')->default(140)->after('rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['price', 'mrp', 'weight', 'badge', 'is_veg', 'rating', 'reviews_count']);
        });
    }
};
