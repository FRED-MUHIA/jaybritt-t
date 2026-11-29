<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $keys = ['phone', 'whatsapp', 'address'];
        $settings = collect($keys)->mapWithKeys(fn ($key) => [$key => Setting::get($key)]);
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'phone' => ['nullable', 'max:80'],
            'whatsapp' => ['nullable', 'max:80'],
            'address' => ['nullable', 'max:500'],
        ]);

        foreach ($data as $key => $value) {
            Setting::put($key, $value);
        }

        return back()->with('success', 'Safari contact details updated.');
    }
}
