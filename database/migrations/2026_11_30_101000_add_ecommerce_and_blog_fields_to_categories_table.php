<?php

use App\Enums\CategoryType;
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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('type', 20)->default(CategoryType::PRODUCT->value)->after('id')->index();
            $table->foreignId('parent_id')->nullable()->after('type')->constrained('categories')->nullOnDelete();
            $table->string('slug')->nullable()->after('name');
            $table->string('image')->nullable()->after('description');
            $table->integer('sort_order')->default(0)->after('image')->index();
            $table->boolean('is_active')->default(true)->after('sort_order')->index();
            $table->boolean('is_featured')->default(false)->after('is_active')->index();
            $table->string('meta_title')->nullable()->after('is_featured');
            $table->string('meta_description', 500)->nullable()->after('meta_title');
        });

        // Generar slugs únicos por tipo y orden inicial para categorías existentes
        $categories = DB::table('categories')->select('id', 'type', 'name')->orderBy('id')->get();
        $order = 1;

        foreach ($categories as $category) {
            $type = $category->type ?: CategoryType::PRODUCT->value;
            $baseSlug = Str::slug($category->name ?: 'categoria-' . $category->id);
            $slug = $baseSlug ?: 'categoria-' . $category->id;
            $counter = 1;

            while (
                DB::table('categories')
                    ->where('type', $type)
                    ->where('slug', $slug)
                    ->where('id', '!=', $category->id)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter++;
            }

            DB::table('categories')
                ->where('id', $category->id)
                ->update([
                    'type' => $type,
                    'slug' => $slug,
                    'sort_order' => $order++,
                ]);
        }

        Schema::table('categories', function (Blueprint $table) {
            $table->unique(['type', 'slug']);
            $table->index(['type', 'is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['type', 'slug']);
            $table->dropIndex(['type', 'is_active', 'sort_order']);
            $table->dropIndex(['type']);
            $table->dropIndex(['sort_order']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['is_featured']);
            $table->dropConstrainedForeignId('parent_id');

            $table->dropColumn([
                'type',
                'slug',
                'image',
                'sort_order',
                'is_active',
                'is_featured',
                'meta_title',
                'meta_description',
            ]);
        });
    }
};
