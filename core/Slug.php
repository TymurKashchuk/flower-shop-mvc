<?php

namespace core;

class Slug
{
    private const TRANSLIT_MAP = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'h', 'ґ' => 'g',
        'д' => 'd', 'е' => 'e', 'є' => 'ie', 'ж' => 'zh', 'з' => 'z',
        'и' => 'y', 'і' => 'i', 'ї' => 'i', 'й' => 'i', 'к' => 'k',
        'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p',
        'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f',
        'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'shch',
        'ь' => '', 'ю' => 'iu', 'я' => 'ia',
    ];

    public static function make(string $text, string $fallbackPrefix = 'item'): string
    {
        $slug = mb_strtolower(trim($text));
        $slug = strtr($slug, self::TRANSLIT_MAP);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        $slug = trim($slug, '-');

        return $slug !== '' ? $slug : $fallbackPrefix . '-' . time();
    }

    public static function unique(string $text, callable $existsCheck, string $fallbackPrefix = 'item'): string
    {
        $base = self::make($text, $fallbackPrefix);
        $slug = $base;
        $suffix = 2;

        while ($existsCheck($slug)) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }
}
