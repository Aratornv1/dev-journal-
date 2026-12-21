<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Public lists filter by status and sort by publication time; this also replaces the index on status alone
            $table->index(['status', 'published_at']);
            $table->dropIndex(['status']);
            // PostgreSQL does not index a foreign key by itself
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->index('status');
            $table->dropIndex(['status', 'published_at']);
            $table->dropIndex(['user_id']);
        });
    }
};
