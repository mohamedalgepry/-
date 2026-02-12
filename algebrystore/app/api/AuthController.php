<?php

declare(strict_types=1);

namespace App\Api;

use App\Core\BaseController;
use App\Services\AuthService;

final class AuthController extends BaseController
{
    public function login(): array
    {
        $body = json_decode((string) file_get_contents('php://input'), true) ?? [];
        $token = $this->container->get(AuthService::class)->issueJwt([
            'sub' => $body['email'] ?? 'guest@algebrystore.com',
            'role' => 'customer',
        ]);

        return $this->json(['token' => $token, 'refresh_token' => sha1($token)]);
    }

    public function register(): array
    {
        return $this->json(['message' => 'registered'], 201);
    }
}
