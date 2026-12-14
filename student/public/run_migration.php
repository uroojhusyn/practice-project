<?php
// One-time migration runner — DELETE after use

$host = '127.0.0.1';
$port = '3306';
$db   = 'student-db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if articles table already exists
    $check = $pdo->query("SHOW TABLES LIKE 'articles'")->fetchAll();
    if (!empty($check)) {
        echo "<p style='color:green'><strong>✅ articles table already exists — nothing to do.</strong></p>";
        exit;
    }

    // Create articles table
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

    echo "<p style='color:green; font-size:1.2rem'><strong>✅ articles table created successfully!</strong></p>";
    echo "<p>You can now delete this file: <code>public/run_migration.php</code></p>";

} catch (Exception $e) {
    echo "<p style='color:red'><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
}
