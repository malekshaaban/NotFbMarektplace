<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('category')->nullable()->after('price');
            $table->boolean('in_stock')->default(true)->after('category');
            $table->json('additional_images')->nullable()->after('image');
            $table->string('tags')->nullable()->after('description');
            $table->float('rating', 2, 1)->default(0)->after('tags');
            $table->boolean('is_digital')->default(false)->after('in_stock');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'in_stock',
                'additional_images',
                'tags',
                'rating',
                'is_digital',
            ]);
        });
    }
};
