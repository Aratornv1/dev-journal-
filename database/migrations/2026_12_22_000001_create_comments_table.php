<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->string('author_name', 60);
            $table->string('body', 2000);
            // Empty until an admin approves the comment
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            // An article page asks for its approved comments; the admin asks for the ones that wait
            $table->index(['article_id', 'approved_at']);
            $table->index('approved_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
