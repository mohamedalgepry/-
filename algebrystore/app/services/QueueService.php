<?php

declare(strict_types=1);

namespace App\Services;

final class QueueService
{
    public function __construct(private readonly string $path)
    {
        if (!is_dir($path)) {
            mkdir($path, 0775, true);
        }
    }

    public function push(string $job, array $payload): string
    {
        $id = uniqid('job_', true);
        $message = [
            'id' => $id,
            'job' => $job,
            'payload' => $payload,
            'created_at' => date(DATE_ATOM),
            'status' => 'pending',
        ];
        file_put_contents($this->path . '/' . $id . '.json', json_encode($message, JSON_PRETTY_PRINT), LOCK_EX);
        return $id;
    }

    public function pop(): ?array
    {
        $files = glob($this->path . '/*.json') ?: [];
        sort($files);
        $first = $files[0] ?? null;
        if ($first === null) {
            return null;
        }

        $data = json_decode((string) file_get_contents($first), true);
        @unlink($first);
        return $data;
    }
}
