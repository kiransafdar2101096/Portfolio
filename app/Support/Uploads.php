<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class Uploads
{
    /** Saves a validated file under a random name and returns its public path. */
    public static function save(UploadedFile $file, string $field): string
    {
        $name = $file->store('', 'uploads');

        if (! $name) {
            throw ValidationException::withMessages([$field => 'The file could not be saved. Check that public/uploads exists.']);
        }

        return 'uploads/'.$name;
    }

    /** Deletes a file added from the dashboard; the original site files are left alone. */
    public static function delete(?string $path): void
    {
        if (str_starts_with((string) $path, 'uploads/')) {
            Storage::disk('uploads')->delete(basename($path));
        }
    }
}
