<?php

declare(strict_types=1);

namespace App\Services;

final class BackupService
{
    public function __construct(private readonly string $backupPath)
    {
    }

    public function snapshot(string $name, string $content): string
    {
        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0775, true);
        }

        $file = $this->backupPath . '/' . date('Ymd_His') . '_' . $name;
        file_put_contents($file, $content, LOCK_EX);
        return $file;
    }
}
