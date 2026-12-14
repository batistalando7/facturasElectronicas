<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UploadHelper
{
    public static function handleUpload(Request $request, string $field, string $folder, string $employeeName): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }
        $file = $request->file($field);
        $name = Str::slug($employeeName) . '-' . time() . '.' . $file->extension();
        return $file->storeAs($folder, $name, 'public');
    }
}
