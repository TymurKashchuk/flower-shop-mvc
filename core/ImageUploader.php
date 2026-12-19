<?php

namespace core;

class ImageUploader
{
    private const MAX_SIZE = 5 * 1024 * 1024; // 5 MB
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    /**
     * Validate and store an uploaded image file.
     *
     * @return array{ok: bool, url?: string, error?: string, skipped?: bool}
     */
    public static function upload(?array $file, string $subdir = 'general'): array
    {
        if (!$file || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['ok' => true, 'skipped' => true];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Не вдалося завантажити файл. Спробуйте ще раз.'];
        }

        if (($file['size'] ?? 0) > self::MAX_SIZE) {
            return ['ok' => false, 'error' => 'Максимальний розмір зображення — 5 МБ.'];
        }

        $tmpName = $file['tmp_name'] ?? '';
        if (!is_string($tmpName) || !is_uploaded_file($tmpName)) {
            return ['ok' => false, 'error' => 'Некоректний завантажений файл.'];
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpName);

        if (!is_string($mime) || !isset(self::ALLOWED_MIMES[$mime])) {
            return ['ok' => false, 'error' => 'Дозволені лише зображення у форматах JPG, PNG, WebP або GIF.'];
        }

        $safeSubdir = preg_replace('/[^a-z0-9_-]/', '', strtolower($subdir)) ?: 'general';
        $uploadDir = ROOT_PATH . '/public/assets/img/uploads/' . $safeSubdir;

        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            return ['ok' => false, 'error' => 'Не вдалося створити папку для завантажень.'];
        }

        $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . self::ALLOWED_MIMES[$mime];
        $destination = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($tmpName, $destination)) {
            return ['ok' => false, 'error' => 'Помилка збереження файлу на сервері.'];
        }

        return [
            'ok' => true,
            'url' => BASE_URL . '/assets/img/uploads/' . $safeSubdir . '/' . $filename,
        ];
    }

    public static function isValidUrl(string $url): bool
    {
        if ($url === '') {
            return true;
        }

        if (str_starts_with($url, '/')) {
            return true;
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $scheme = strtolower((string)parse_url($url, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true);
    }
}
