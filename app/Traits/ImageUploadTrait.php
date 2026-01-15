<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait ImageUploadTrait
{
    public function uploadImage(
        UploadedFile $file,
        string $folder = 'uploads',
        string $disk = 'public'
    ): string {
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

        return $file->storeAs($folder, $fileName, $disk);
    }
}
