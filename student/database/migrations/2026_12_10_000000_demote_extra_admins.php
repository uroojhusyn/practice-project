<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Find all admins ordered by id (oldest first)
        $admins = User::where('user_type', User::TYPE_ADMIN)
                      ->orderBy('id')
                      ->get();

        // Keep the first one, demote the rest to user
        foreach ($admins->skip(1) as $user) {
            $user->user_type = User::TYPE_USER;
            $user->save();
        }
    }

    public function down(): void
    {
        // Not reversible — we don't know who was admin before
    }
};
