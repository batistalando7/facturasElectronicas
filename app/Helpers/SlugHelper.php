
<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class SlugHelper
{
    public static function generate(
        string $title,
        string $modelClass,
        string $column = 'slug',
        bool $withTrashed = false
    ): string {

        $slug = Str::slug($title);

        if ($slug === '') {
            $slug = 'registo';
        }

        $originalSlug = $slug;
        $counter = 1;

        do {
            $query = $withTrashed
                ? $modelClass::withTrashed()
                : $modelClass::query();

            $exists = $query->where($column, $slug)->exists();

            if ($exists) {
                $slug = "{$originalSlug}-{$counter}";
                $counter++;
            }
        } while ($exists);

        return $slug;
    }
}
