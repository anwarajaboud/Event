<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class RehashPasswords extends Command
{
    protected $signature = 'users:rehash-passwords';
    protected $description = 'Rehash all user passwords that are not using bcrypt';

    public function handle()
    {
        $users = User::all();
        $count = 0;

        foreach ($users as $user) {
            if (strlen($user->password) < 60) {
                $plainPassword = $user->password;
                $user->password = $plainPassword; 
                $user->save();
                $count++;
            }
        }

        $this->info("Rehashed passwords for {$count} users.");
    }
}