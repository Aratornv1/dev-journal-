<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->string('slug', 170)->nullable()->after('title');
        });

        // Projects that already exist get a slug made from their title.
        $used = [];

        foreach (DB::table('projects')->orderBy('id')->get(['id', 'title']) as $project) {
            $base = Str::slug($project->title) ?: 'project';
            $slug = $base;

            for ($number = 2; in_array($slug, $used, true); $number++) {
                $slug = $base.'-'.$number;
            }

            $used[] = $slug;
            DB::table('projects')->where('id', $project->id)->update(['slug' => $slug]);
        }

        Schema::table('projects', function (Blueprint $table): void {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
