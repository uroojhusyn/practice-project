<?php

// Load Laravel bootstrap
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

// Find all admins
$admins = User::where('user_type', User::TYPE_ADMIN)->orderBy('id')->get();

echo "Total admins found: " . $admins->count() . PHP_EOL;
foreach ($admins as $a) {
    echo "  ID:{$a->id} | {$a->name} | {$a->email}" . PHP_EOL;
}

if ($admins->count() <= 1) {
    echo "Nothing to fix." . PHP_EOL;
    exit;
}

// Keep the first admin, demote the rest to user
$keep = $admins->first();
echo PHP_EOL . "Keeping admin: ID:{$keep->id} | {$keep->name}" . PHP_EOL;

$demoted = 0;
foreach ($admins->skip(1) as $u) {
    $u->user_type = User::TYPE_USER;
    $u->save();
    echo "Demoted to user: ID:{$u->id} | {$u->name} | {$u->email}" . PHP_EOL;
    $demoted++;
}

echo PHP_EOL . "Done. {$demoted} account(s) changed to User." . PHP_EOL;
