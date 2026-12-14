<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class SlugHelper
{
    public static function generate(
        string $title,
        string $modelClass,
        string $column = 'slug'
    ): string {

        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while ($modelClass::where($column, $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}