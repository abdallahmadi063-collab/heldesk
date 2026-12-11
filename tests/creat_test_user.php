<?php

use App\Database\Database;

require_once __DIR__ . '/../app/Database/Database.php';

$envPath = __DIR__ . '/../.env';
if (is_file($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        putenv(trim($key) . '=' . trim($value, " \t\n\r\0\x0B\"'"));
    }
}

$password = 'MotDePasseTest123!';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Hash généré : $hash" . PHP_EOL;

$pdo = Database::getConnection();
$email = 'agent.test@helpdesk.local';

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
$stmt->execute(['email' => $email]);

if ($stmt->fetchColumn() === false) {
    $insert = $pdo->prepare('
        INSERT INTO users (firstname, lastname, email, password, role)
        VALUES (:firstname, :lastname, :email, :password, :role)
    ');
    $insert->execute([
        'firstname' => 'Jean',
        'lastname' => 'Dupont',
        'email' => $email,
        'password' => $hash,
        'role' => 'user',
    ]);
    echo "Utilisateur inséré avec ID : " . $pdo->lastInsertId() . PHP_EOL;
} else {
    echo "Utilisateur déjà présent en base." . PHP_EOL;
}