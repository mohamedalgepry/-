<?php

declare(strict_types=1);

namespace App\Services;

use PDO;
use PDOException;

final class Database
{
    private ?PDO $pdo = null;

    public function __construct(private readonly array $config)
    {
        $this->connect();
    }

    private function connect(): void
    {
        try {
            $dsn = sprintf('%s:host=%s;port=%s;dbname=%s;charset=%s', $this->config['driver'], $this->config['host'], $this->config['port'], $this->config['database'], $this->config['charset']);
            $this->pdo = new PDO($dsn, $this->config['username'], $this->config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException) {
            $this->pdo = null;
        }
    }

    public function pdo(): ?PDO
    {
        return $this->pdo;
    }
}
