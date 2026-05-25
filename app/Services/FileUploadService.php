<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * @return string relative path stored under storage/app/public
     */
    public function upload(UploadedFile $file, string $directory): string
    {
        $ext = $file->getClientOriginalExtension();
        $name = Str::uuid()->toString().".".$ext;

        // storeAs returns path relative to disk root
        return $file->storeAs($directory, $name, ['disk' => 'public']);
    }

    /**
     * @param  array<int, UploadedFile>  $files
     * @return array<int, string>
     */
    public function uploadMany(array $files, string $directory): array
    {
        return array_map(fn (UploadedFile $file) => $this->upload($file, $directory), $files);
    }
}

