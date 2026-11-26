<?php

namespace App\Modules\OrderTracking\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HasMedia
{
    public function addMedia(
        string $column,
        UploadedFile $file,
        string $directory
    ): string {
        $path = $file->store($directory, 'public');

        $files = $this->{$column} ?? [];
        $files[] = $path;

        $this->{$column} = $files;
        $this->save();

        return $path;
    }

    public function removeMedia(
        string $column,
        string $path
    ): void {
        $files = $this->{$column} ?? [];

        if (! in_array($path, $files, true)) {
            return;
        }

        $files = array_values(
            array_filter(
                $files,
                fn ($item) => $item !== $path
            )
        );

        Storage::disk('public')->delete($path);

        $this->{$column} = $files;
        $this->save();
    }

    protected function getPhotoUrls(?array $photos): array
    {
        return collect($photos ?? [])
            ->map(
                fn ($path) => Storage::disk('public')->url($path)
            )
            ->values()
            ->all();
    }
}
