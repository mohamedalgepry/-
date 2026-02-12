<?php

declare(strict_types=1);

namespace App\Services;

final class AuthService
{
    public function __construct(private readonly array $security)
    {
    }

    public function issueJwt(array $claims, int $ttl = 3600): string
    {
        $header = $this->b64(['alg' => 'HS256', 'typ' => 'JWT']);
        $payload = $this->b64($claims + ['exp' => time() + $ttl]);
        $signature = hash_hmac('sha256', "$header.$payload", $this->security['jwt_secret'], true);
        return $header . '.' . $payload . '.' . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
    }

    public function verifyJwt(string $jwt): ?array
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            return null;
        }

        [$header, $payload, $signature] = $parts;
        $expected = rtrim(strtr(base64_encode(hash_hmac('sha256', "$header.$payload", $this->security['jwt_secret'], true)), '+/', '-_'), '=');
        if (!hash_equals($expected, $signature)) {
            return null;
        }

        $data = json_decode(base64_decode(strtr($payload, '-_', '+/')), true);
        return is_array($data) && ($data['exp'] ?? 0) > time() ? $data : null;
    }

    private function b64(array $payload): string
    {
        return rtrim(strtr(base64_encode(json_encode($payload, JSON_UNESCAPED_UNICODE)), '+/', '-_'), '=');
    }
}
