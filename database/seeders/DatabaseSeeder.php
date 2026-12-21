<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with development data.
     */
    public function run(): void
    {
        // The test account has a known password, so it must never exist outside development
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $admin = User::query()->where('email', 'test@example.com')->first()
            ?? User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);
        $admin->forceFill(['is_admin' => true])->save();

        $this->call([ArticleSeeder::class, ShowcaseArticleSeeder::class]);
    }
}
