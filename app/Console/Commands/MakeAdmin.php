<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'app:make-admin {email : Email of a registered user}';

    protected $description = 'Give a registered user access to the admin pages';

    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if ($user === null) {
            $this->error('No user has this email. Register on the site first.');

            return self::FAILURE;
        }

        $user->forceFill(['is_admin' => true, 'email_verified_at' => $user->email_verified_at ?? now()])->save();
        $this->info("{$user->email} is now an admin.");

        return self::SUCCESS;
    }
}
