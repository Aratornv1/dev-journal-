<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Set on a translation and points to the original; the translation stays when the original is removed for good
            $table->foreignId('translation_of_id')->nullable()->index()->constrained('articles')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['translation_of_id']);
            $table->dropIndex(['translation_of_id']);
            $table->dropColumn('translation_of_id');
        });
    }
};
