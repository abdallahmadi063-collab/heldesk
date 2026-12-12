<?php

namespace App\Controllers;

use App\Services\AuthService;

class AuthController
{
    public function __construct(
        private AuthService $authService
    ) {
    }

    public function login(string $email, string $password): array
    {
        $email = trim($email);

        if ($email === '' || $password === '') {
            return [
                'success' => false,
                'error' => 'Veuillez renseigner votre adresse e-mail et votre mot de passe.',
            ];
        }

        $user = $this->authService->authenticate($email, $password);
        if ($user === null) {
            return [
                'success' => false,
                'error' => 'Identifiants invalides.',
            ];
        }

        return [
            'success' => true,
            'user' => $user,
        ];
    }

    public function logout(): void
    {
        $this->authService->logout();
    }
}