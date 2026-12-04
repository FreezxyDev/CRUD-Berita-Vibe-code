<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Cek apakah kolom slug sudah ada
        if (!Schema::hasColumn('categories', 'slug')) {
            // Tambahkan kolom slug tanpa constraint unique dulu
            Schema::table('categories', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('name');
            });
        }

        // Generate slug untuk semua kategori
        $categories = DB::table('categories')->get();
        
        foreach ($categories as $category) {
            $slug = Str::slug($category->name);
            
            // Pastikan slug unik
            $count = 1;
            $originalSlug = $slug;
            while (DB::table('categories')->where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            
            DB::table('categories')
                ->where('id', $category->id)
                ->update(['slug' => $slug]);
        }

        // Sekarang tambahkan constraint unique
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->unique()->change();
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};