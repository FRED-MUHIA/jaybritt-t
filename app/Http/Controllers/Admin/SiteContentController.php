<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\SiteContent;
use Illuminate\Http\Request;

class SiteContentController extends Controller
{
    public function edit()
    {
        $groups = SiteContent::fields();
        $values = SiteContent::values();
        $packages = collect(SiteContent::packages())->map(function ($package) {
            $package['highlights_text'] = implode("\n", $package['highlights'] ?? []);
            $package['itinerary_text'] = collect($package['itinerary'] ?? [])->map(fn ($day) => implode(' | ', $day))->implode("\n");
            $package['gallery_text'] = collect($package['gallery'] ?? [])->map(fn ($photo) => ($photo['image'] ?? '').' | '.($photo['caption'] ?? ''))->implode("\n");

            return $package;
        })->values();
        $transferPackages = collect(SiteContent::transferPackages())->values();

        return view('admin.content.edit', compact('groups', 'values', 'packages', 'transferPackages'));
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (SiteContent::fields() as $fields) {
            foreach ($fields as $key => $field) {
                $rules["content.$key"] = ($field['type'] ?? '') === 'url'
                    ? ['nullable', 'url', 'max:2000']
                    : ['nullable', 'string', 'max:'.(($field['type'] ?? '') === 'textarea' ? 8000 : 2000)];
                if (($field['type'] ?? '') === 'image') {
                    $rules["content_images.$key"] = ['nullable', 'image', 'max:8192'];
                }
            }
        }
        $rules += [
            'packages' => ['required', 'array', 'min:1', 'max:12'],
            'packages.*.slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9-]+$/'],
            'packages.*.title' => ['required', 'string', 'max:255'],
            'packages.*.region' => ['required', 'string', 'max:255'],
            'packages.*.duration' => ['required', 'string', 'max:120'],
            'packages.*.tag' => ['required', 'string', 'max:120'],
            'packages.*.group' => ['required', 'string', 'max:120'],
            'packages.*.availability' => ['required', 'string', 'max:180'],
            'packages.*.price' => ['required', 'string', 'max:120'],
            'packages.*.image' => ['nullable', 'string', 'max:2000'],
            'packages.*.card_image' => ['nullable', 'image', 'max:8192'],
            'packages.*.excerpt' => ['required', 'string', 'max:1000'],
            'packages.*.highlights_text' => ['nullable', 'string', 'max:5000'],
            'packages.*.itinerary_text' => ['nullable', 'string', 'max:20000'],
            'packages.*.gallery_text' => ['nullable', 'string', 'max:5000'],
            'packages.*.gallery_images' => ['nullable', 'array', 'max:10'],
            'packages.*.gallery_images.*' => ['image', 'max:8192'],
            'transfer_packages' => ['required', 'array', 'min:1', 'max:12'],
            'transfer_packages.*.slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9-]+$/'],
            'transfer_packages.*.title' => ['required', 'string', 'max:255'],
            'transfer_packages.*.route_label' => ['required', 'string', 'max:255'],
            'transfer_packages.*.vehicle' => ['required', 'string', 'max:160'],
            'transfer_packages.*.capacity' => ['required', 'string', 'max:120'],
            'transfer_packages.*.duration' => ['nullable', 'string', 'max:120'],
            'transfer_packages.*.price' => ['required', 'string', 'max:120'],
            'transfer_packages.*.excerpt' => ['required', 'string', 'max:1000'],
            'transfer_packages.*.image' => ['nullable', 'string', 'max:2000'],
            'transfer_packages.*.card_image' => ['nullable', 'image', 'max:8192'],
        ];

        $data = $request->validate($rules);
        if (collect($data['packages'])->pluck('slug')->unique()->count() !== count($data['packages'])) {
            return back()->withInput()->withErrors(['packages' => 'Each safari package needs a unique URL slug.']);
        }
        if (collect($data['transfer_packages'])->pluck('slug')->unique()->count() !== count($data['transfer_packages'])) {
            return back()->withInput()->withErrors(['transfer_packages' => 'Each airport transfer package needs a unique URL slug.']);
        }

        foreach ($data['transfer_packages'] as $index => $package) {
            if (blank($package['image'] ?? null) && ! $request->file("transfer_packages.$index.card_image")) {
                return back()->withInput()->withErrors(["transfer_packages.$index.image" => 'Add a card image URL or upload an image.']);
            }
        }

        foreach ($data['packages'] as $index => $package) {
            if (blank($package['image'] ?? null) && ! $request->file("packages.$index.card_image")) {
                return back()->withInput()->withErrors(["packages.$index.image" => 'Add a card image URL or upload an image.']);
            }

            $galleryRows = collect(preg_split('/\r\n|\r|\n/', $package['gallery_text'] ?? ''))
                ->filter(function ($line) {
                    $parts = array_map('trim', explode('|', $line, 2));
                    return count($parts) === 2 && $parts[0] !== '';
                })->count();
            $galleryUploads = count($request->file("packages.$index.gallery_images", []));
            if ($galleryRows + $galleryUploads < 2) {
                return back()->withInput()->withErrors(["packages.$index.gallery_text" => 'Add at least two destination images by URL or upload.']);
            }
        }

        $packages = collect($data['packages'])->map(function ($package, $index) use ($request) {
            if ($cardImage = $request->file("packages.$index.card_image")) {
                $package['image'] = '/storage/'.$cardImage->store('safari-packages/cards', 'public');
            }

            $package['highlights'] = collect(preg_split('/\r\n|\r|\n/', $package['highlights_text'] ?? ''))
                ->map(fn ($line) => trim($line))->filter()->values()->all();
            $package['itinerary'] = collect(preg_split('/\r\n|\r|\n/', $package['itinerary_text'] ?? ''))
                ->map(function ($line) {
                    $parts = array_map('trim', explode('|', $line, 3));
                    return count($parts) === 3 && $parts[0] !== '' && $parts[1] !== '' ? $parts : null;
                })->filter()->values()->all();
            $package['gallery'] = collect(preg_split('/\r\n|\r|\n/', $package['gallery_text'] ?? ''))
                ->map(function ($line) {
                    $parts = array_map('trim', explode('|', $line, 2));
                    return count($parts) === 2 && $parts[0] !== '' ? ['image' => $parts[0], 'caption' => $parts[1]] : null;
                })->filter()->values()->all();

            foreach ($request->file("packages.$index.gallery_images", []) as $galleryImage) {
                $package['gallery'][] = [
                    'image' => '/storage/'.$galleryImage->store('safari-packages/gallery', 'public'),
                    'caption' => $package['region'],
                ];
            }

            unset($package['highlights_text'], $package['itinerary_text'], $package['gallery_text'], $package['card_image'], $package['gallery_images']);

            return $package;
        })->values()->all();

        $transferPackages = collect($data['transfer_packages'])->map(function ($package, $index) use ($request) {
            if ($cardImage = $request->file("transfer_packages.$index.card_image")) {
                $package['image'] = '/storage/'.$cardImage->store('airport-transfers/packages', 'public');
            }

            unset($package['card_image']);

            return $package;
        })->values()->all();

        $contentFields = collect(SiteContent::fields())->reduce(fn ($all, $fields) => $all + $fields, []);
        foreach ($data['content'] ?? [] as $key => $value) {
            $image = $request->file("content_images.$key");
            if ($image) {
                $value = '/storage/'.$image->store('site-content', 'public');
            }
            $field = $contentFields[$key] ?? [];
            $settingKey = $field['setting_key'] ?? 'site_'.$key;
            Setting::put($settingKey, $value ?? '', ($field['type'] ?? '') === 'image' ? 'image' : 'text');
        }

        Setting::put('site_safari_packages', json_encode($packages, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        Setting::put('site_transfer_packages', json_encode($transferPackages, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return back()->with('success', 'Website content, safari packages and airport transfers updated.');
    }
}
