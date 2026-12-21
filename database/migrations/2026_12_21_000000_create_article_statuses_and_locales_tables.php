<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('article_statuses', function (Blueprint $table) {
            $table->string('code', 20)->primary();
            $table->string('name', 50)->unique();
        });

        Schema::create('locales', function (Blueprint $table) {
            $table->string('code', 2)->primary();
            $table->string('name', 50)->unique();
        });

        // Reference data the application cannot work without, so it belongs to the migration, not to a seeder
        DB::table('article_statuses')->insert([
            ['code' => 'draft', 'name' => 'Draft'],
            ['code' => 'published', 'name' => 'Published'],
            ['code' => 'archived', 'name' => 'Archived'],
        ]);
        DB::table('locales')->insert([
            ['code' => 'en', 'name' => 'English'],
            ['code' => 'uk', 'name' => 'Ukrainian'],
        ]);

        Schema::table('articles', function (Blueprint $table) {
            $table->foreign('status')->references('code')->on('article_statuses')->restrictOnDelete();
            $table->foreign('locale')->references('code')->on('locales')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['status']);
            $table->dropForeign(['locale']);
        });

        Schema::dropIfExists('locales');
        Schema::dropIfExists('article_statuses');
    }
};
