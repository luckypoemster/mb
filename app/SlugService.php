<?php

namespace App;

use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class SlugService {
    static function generate($model, Get $get, Set $set, ?string $old, ?string $state) {
        if (empty($state)) {
            return;
        }

        $current = $get('slug') ?? '';

        if ($current === '' || $current === self::base($old)) {
            $slug = $model->generateUniqueSlug(self::base($state));
            $set('slug', $slug);
        }
    }

    // Titles with no Latin letters (e.g. Chinese) would give an empty slug.
    private static function base(?string $text): string {
        if (empty($text)) {
            return '';
        }

        return Str::slug($text) ?: 'post-'.substr(md5($text), 0, 8);
    }
}
