<?php

namespace core;

use core\Response;
class Buffer
{
    private static string $cacheKey = '';

    public static function start(string $cacheKey): void
    {
        self::$cacheKey = $cacheKey;

        $cached = self::getFromCache($cacheKey);
        if($cached !==null){
            echo $cached;
            exit;
        }

        ob_start();
    }

    public static function end(): void
    {
        $content = ob_get_contents();
        $statusCode = Response::getStatus();

        if($statusCode === 200 && !empty(self::$cacheKey)){
            self::saveToCache(self::$cacheKey, $content);
        }

        ob_end_clean();
        echo $content;
    }

    public static function clearCache(string $key = ''): void{
        if($key){
            $file = CACHE_PATH . '/' .md5($key) . '.cache';
            if(file_exists($file)){
                unlink($file);
            }
        }else{
            $files = glob(CACHE_PATH . '/*.cache') ?: [];
            array_map('unlink', $files);
        }
    }

    public static function isActive(): bool
    {
        return self::$cacheKey !== '';
    }

    private static function getFromCache(string $key): ?string
    {
        $file = CACHE_PATH . '/' . md5($key) . '.cache';

        if (!file_exists($file)) {
            return null;
        }

        $raw = file_get_contents($file);
        if ($raw === false) {
            return null;
        }

        $data = json_decode($raw, true);

        if (!is_array($data) || !isset($data['expires'], $data['content']) || time() > $data['expires']) {
            @unlink($file);
            return null;
        }

        return (string)$data['content'];
    }

    private static function saveToCache(string $key, string $content): void
    {
        if (!is_dir(CACHE_PATH)) {
            mkdir(CACHE_PATH, 0755, true);
        }

        $file = CACHE_PATH . '/' . md5($key) . '.cache';

        file_put_contents($file, json_encode([
            'content' => $content,
            'expires' => time() + CACHE_TTL,
        ], JSON_UNESCAPED_UNICODE));
    }
}