<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('featured_image')->index();
            $table->boolean('is_featured')->default(false)->after('is_active')->index();
        });

        DB::table('pages')->update([
            'is_active' => DB::raw("CASE WHEN status = 'published' THEN 1 ELSE 0 END"),
        ]);

        Schema::table('pages', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at', 'order']);
            $table->dropIndex(['show_in_menu', 'status', 'order']);
            $table->dropIndex(['show_in_footer', 'status', 'order']);
            $table->dropIndex(['template']);
            $table->dropIndex(['status']);
            $table->dropIndex(['published_at']);
            $table->dropIndex(['show_in_menu']);
            $table->dropIndex(['show_in_footer']);
            $table->dropConstrainedForeignId('author_id');

            $table->dropColumn([
                'template',
                'sections',
                'status',
                'published_at',
                'show_in_menu',
                'show_in_footer',
                'meta_keywords',
                'og_image',
                'is_indexable',
            ]);
        });

        Schema::rename('pages', 'services');

        Schema::table('services', function (Blueprint $table) {
            $table->index(['is_active', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'order']);
        });

        Schema::rename('services', 'pages');

        Schema::table('pages', function (Blueprint $table) {
            $table->foreignId('author_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();

            $table->string('template', 50)->default('default')->after('content')->index();
            $table->json('sections')->nullable()->after('template');
            $table->string('status', 20)->default('draft')->after('featured_image')->index();
            $table->timestamp('published_at')->nullable()->after('status')->index();
            $table->boolean('show_in_menu')->default(false)->after('order')->index();
            $table->boolean('show_in_footer')->default(false)->after('show_in_menu')->index();
            $table->string('meta_keywords')->nullable()->after('meta_description');
            $table->string('og_image')->nullable()->after('meta_keywords');
            $table->boolean('is_indexable')->default(true)->after('og_image');

            $table->index(['status', 'published_at', 'order']);
            $table->index(['show_in_menu', 'status', 'order']);
            $table->index(['show_in_footer', 'status', 'order']);
        });

        DB::table('pages')->update([
            'status' => DB::raw("CASE WHEN is_active = 1 THEN 'published' ELSE 'draft' END"),
        ]);

        Schema::table('pages', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['is_featured']);
            $table->dropColumn(['is_active', 'is_featured']);
        });
    }
};
