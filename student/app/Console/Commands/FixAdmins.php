<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class FixAdmins extends Command
{
    protected $signature = 'fix:admins';
    protected $description = 'Keep only the first admin, demote all others to user';

    public function handle(): void
    {
        $admins = User::where('user_type', User::TYPE_ADMIN)->orderBy('id')->get();

        $this->info("Total admins found: " . $admins->count());

        foreach ($admins as $a) {
            $this->line("  ID:{$a->id} | {$a->name} | {$a->email}");
        }

        if ($admins->count() <= 1) {
            $this->info("Nothing to fix — only one admin exists.");
            return;
        }

        $keep = $admins->first();
        $this->info("\nKeeping admin: ID:{$keep->id} | {$keep->name}");

        foreach ($admins->skip(1) as $u) {
            $u->user_type = User::TYPE_USER;
            $u->save();
            $this->warn("Demoted to user: ID:{$u->id} | {$u->name} | {$u->email}");
        }

        $this->info("\nDone. " . ($admins->count() - 1) . " account(s) changed to User.");
    }
}
