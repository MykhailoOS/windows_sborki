<?php

declare(strict_types=1);

namespace App\Services;

final class UploadService
{
    private const ALLOWED_EXTENSIONS = ['exe', 'msi', 'zip', 'rar', '7z', 'pkg', 'dmg', 'iso'];
    private const MAX_FILE_SIZE = 2147483648; // 2GB

    public function validate(array $file): void
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('File upload error.');
        }

        if ($file['size'] > self::MAX_FILE_SIZE) {
            throw new \RuntimeException('File exceeds allowed size.');
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw new \RuntimeException('File extension not permitted.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!str_starts_with((string) $mime, 'application/') && !str_starts_with((string) $mime, 'application/x-')) {
            throw new \RuntimeException('Invalid MIME type.');
        }
    }

    public function store(array $file, string $targetDirectory): array
    {
        $this->validate($file);

        $hash = bin2hex(random_bytes(20));
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = $hash.'.'.$extension;
        $destination = rtrim($targetDirectory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.$filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new \RuntimeException('Failed to move uploaded file.');
        }

        $checksum = hash_file('sha256', $destination);

        return [
            'file_name' => $file['name'],
            'file_path' => $filename,
            'file_size' => $file['size'],
            'checksum' => $checksum,
        ];
    }
}
