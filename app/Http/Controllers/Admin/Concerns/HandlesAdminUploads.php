<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait HandlesAdminUploads
{
    protected function imagePath(Request $request, string $field, string $folder, ?string $existing = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $existing;
        }

        return $request->file($field)->store($folder, 'public');
    }

    protected function galleryPaths(Request $request, string $field, string $folder, array $existing = []): array
    {
        if (! $request->hasFile($field)) {
            return $existing;
        }

        return collect($request->file($field))
            ->map(fn ($file) => $file->store($folder, 'public'))
            ->merge($existing)
            ->values()
            ->all();
    }

    protected function slugFrom(Request $request, string $source, ?int $ignoreId = null, string $table = ''): string
    {
        $slug = Str::slug($request->input('slug') ?: $request->input($source));
        $base = $slug ?: Str::random(8);
        $count = 1;

        while (\DB::table($table)->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$count++;
        }

        return $slug;
    }
}
