<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Database\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (isset($_SESSION['user'])) {
    header('Location: /index.php');
    exit;
}

require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Repositories/UserRepository.php';
require_once __DIR__ . '/../app/Services/AuthService.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';

// Chargement de .env si présent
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

// Génération du jeton CSRF lors de l'affichage du formulaire
if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = null;
$emailInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    if (
        !is_string($submittedToken)
        || !is_string($sessionToken)
        || !hash_equals($sessionToken, $submittedToken)
    ) {
        http_response_code(403);
        exit('Requête non autorisée.');
    }

    $emailInput = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $pdo = Database::getConnection();
    $authController = new AuthController(
        new AuthService(new UserRepository($pdo))
    );

    $result = $authController->login($emailInput, $password);

    if (!$result['success']) {
        $error = $result['error'];
    } else {
        session_regenerate_id(true);
        // Nouveau jeton CSRF après régénération de session
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['user'] = $result['user'];

        header('Location: /index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Helpdesk</title>
</head>
<body>
    <h1>Connexion au Helpdesk</h1>

    <?php if ($error !== null): ?>
        <p style="color: #b91c1c; font-weight: bold;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="post" action="/login.php">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <div>
            <label for="email">Adresse e-mail</label><br>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($emailInput, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>
        <br>

        <div>
            <label for="password">Mot de passe</label><br>
            <input type="password" id="password" name="password" required>
        </div>
        <br>

        <button type="submit">Se connecter</button>
    </form>
</body>
</html>