<?php
/**
 * One-time API setup script.
 * 1. Creates personal_access_tokens table (Laravel Sanctum)
 * 2. Run: composer require laravel/sanctum  (in terminal)
 *
 * DELETE this file after running.
 */

$host = '127.0.0.1';
$port = '3306';
$db   = 'student-db';
$user = 'root';
$pass = '';

$steps = [];

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ── 1. articles table ───────────────────────────────────────────────────
    $exists = $pdo->query("SHOW TABLES LIKE 'articles'")->fetchAll();
    if (empty($exists)) {
        $pdo->exec("
            CREATE TABLE `articles` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                `user_id` BIGINT UNSIGNED NOT NULL,
                `title` VARCHAR(255) NOT NULL,
                `body` TEXT NOT NULL,
                `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
                `admin_note` TEXT NULL,
                `created_at` TIMESTAMP NULL DEFAULT NULL,
                `updated_at` TIMESTAMP NULL DEFAULT NULL,
                CONSTRAINT `articles_user_id_foreign`
                    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        $steps[] = ['ok', 'articles table created.'];
    } else {
        $steps[] = ['skip', 'articles table already exists.'];
    }

    // ── 2. personal_access_tokens table (Sanctum) ──────────────────────────
    $exists = $pdo->query("SHOW TABLES LIKE 'personal_access_tokens'")->fetchAll();
    if (empty($exists)) {
        $pdo->exec("
            CREATE TABLE `personal_access_tokens` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                `tokenable_type` VARCHAR(255) NOT NULL,
                `tokenable_id` BIGINT UNSIGNED NOT NULL,
                `name` VARCHAR(255) NOT NULL,
                `token` VARCHAR(64) NOT NULL UNIQUE,
                `abilities` TEXT NULL,
                `last_used_at` TIMESTAMP NULL DEFAULT NULL,
                `expires_at` TIMESTAMP NULL DEFAULT NULL,
                `created_at` TIMESTAMP NULL DEFAULT NULL,
                `updated_at` TIMESTAMP NULL DEFAULT NULL,
                INDEX `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`, `tokenable_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        $steps[] = ['ok', 'personal_access_tokens table created (Sanctum).'];
    } else {
        $steps[] = ['skip', 'personal_access_tokens table already exists.'];
    }

} catch (Exception $e) {
    $steps[] = ['error', $e->getMessage()];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>API Setup</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 640px; margin: 3rem auto; padding: 1rem; background: #f8fafc; color: #0f172a; }
        h1 { font-size: 1.4rem; margin-bottom: 1.5rem; }
        .step { padding: .6rem 1rem; border-radius: 8px; margin-bottom: .5rem; font-size: .9rem; }
        .ok   { background: #d1fae5; color: #065f46; }
        .skip { background: #f1f5f9; color: #64748b; }
        .error{ background: #fee2e2; color: #991b1b; }
        .next { margin-top: 2rem; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1.25rem; }
        .next h2 { font-size: 1rem; margin-bottom: .75rem; }
        code { background: #f1f5f9; padding: .2rem .5rem; border-radius: 5px; font-size: .88rem; }
        pre  { background: #0f172a; color: #e2e8f0; padding: 1rem; border-radius: 8px; font-size: .82rem; overflow-x: auto; margin-top: .5rem; }
    </style>
</head>
<body>
    <h1>🛠️ API Setup</h1>

    <?php foreach ($steps as [$type, $msg]): ?>
        <div class="step <?= $type ?>">
            <?= $type === 'ok' ? '✅' : ($type === 'skip' ? '⏭️' : '❌') ?> <?= htmlspecialchars($msg) ?>
        </div>
    <?php endforeach; ?>

    <div class="next">
        <h2>⚠️ Next Steps (run in terminal)</h2>
        <p>Open your project terminal and run:</p>
        <pre>cd student
composer require laravel/sanctum</pre>
        <p style="margin-top:1rem">Then delete this file: <code>public/setup_api.php</code></p>
    </div>

    <div class="next" style="margin-top:1rem">
        <h2>📡 API Endpoints</h2>
        <pre>POST   /api/register              — Register (User only)
POST   /api/login                 — Login → returns token
POST   /api/logout                — Logout (auth required)
GET    /api/me                    — My profile

GET    /api/articles/approved     — Public approved articles

GET    /api/articles              — My articles (User)
POST   /api/articles              — Submit article (User)
GET    /api/articles/{id}         — View my article (User)
PUT    /api/articles/{id}         — Edit pending article (User)
DELETE /api/articles/{id}         — Delete article (User)

GET    /api/admin/users           — All users (Admin)
POST   /api/admin/users           — Create user (Admin)
GET    /api/admin/users/{id}      — View user (Admin)
PUT    /api/admin/users/{id}      — Update user (Admin)
DELETE /api/admin/users/{id}      — Delete user (Admin)

GET    /api/admin/articles        — All articles (Admin)
GET    /api/admin/articles/{id}   — View article (Admin)
POST   /api/admin/articles/{id}/approve — Approve (Admin)
POST   /api/admin/articles/{id}/reject  — Reject (Admin)</pre>
    </div>
</body>
</html>
