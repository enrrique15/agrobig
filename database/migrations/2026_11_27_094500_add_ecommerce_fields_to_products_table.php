<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->string('sku')->nullable()->unique()->after('slug');
            $table->string('brand')->nullable()->after('sku');
            $table->longText('long_description')->nullable()->after('description');
            $table->json('gallery')->nullable()->after('image');
            $table->string('technical_sheet')->nullable()->after('gallery');
            $table->boolean('is_active')->default(true)->after('sort_order')->index();
            $table->boolean('is_featured')->default(false)->after('is_active')->index();
            $table->string('meta_title')->nullable()->after('is_featured');
            $table->text('meta_description')->nullable()->after('meta_title');
        });

        // Generar slugs únicos para los productos existentes
        $products = DB::table('products')->select('id', 'name')->orderBy('id')->get();
        foreach ($products as $product) {
            $baseSlug = Str::slug($product->name ?: 'producto-' . $product->id);
            $slug = $baseSlug;
            $counter = 1;

            while (
                DB::table('products')
                    ->where('slug', $slug)
                    ->where('id', '!=', $product->id)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter++;
            }

            DB::table('products')
                ->where('id', $product->id)
                ->update(['slug' => $slug]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropUnique(['sku']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['is_featured']);

            $table->dropColumn([
                'slug',
                'sku',
                'brand',
                'long_description',
                'gallery',
                'technical_sheet',
                'is_active',
                'is_featured',
                'meta_title',
                'meta_description',
            ]);
        });
    }
};
