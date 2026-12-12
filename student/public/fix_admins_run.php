<?php
// One-time script — delete after running

$host = '127.0.0.1';
$port = '3306';
$db   = 'student-db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Show all admins (user_type = 1)
    $admins = $pdo->query("SELECT id, name, email, user_type FROM users WHERE user_type = 1 ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Admins found: " . count($admins) . "</h2><pre>";
    foreach ($admins as $a) {
        echo "ID:{$a['id']} | {$a['name']} | {$a['email']}\n";
    }
    echo "</pre>";

    if (count($admins) <= 1) {
        echo "<p style='color:green'>Nothing to fix — only one admin.</p>";
        exit;
    }

    // Keep first (lowest id), demote the rest
    $keepId = $admins[0]['id'];
    $demoted = [];

    $stmt = $pdo->prepare("UPDATE users SET user_type = 2 WHERE id = :id");
    foreach (array_slice($admins, 1) as $a) {
        $stmt->execute([':id' => $a['id']]);
        $demoted[] = $a;
    }

    echo "<h3 style='color:green'>Kept admin: ID:{$admins[0]['id']} | {$admins[0]['name']}</h3>";
    echo "<h3 style='color:orange'>Demoted to User:</h3><pre>";
    foreach ($demoted as $d) {
        echo "ID:{$d['id']} | {$d['name']} | {$d['email']}\n";
    }
    echo "</pre><p style='color:green'><strong>Done! " . count($demoted) . " account(s) changed to User.</strong></p>";

} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
