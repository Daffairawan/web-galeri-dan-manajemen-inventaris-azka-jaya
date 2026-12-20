<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = StoreSetting::allMap();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:100'],
            'store_tagline' => ['required', 'string', 'max:150'],
            'store_description' => ['required', 'string', 'max:500'],
            'address' => ['required', 'string', 'max:300'],
            'whatsapp' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:100'],
            'opening_hours' => ['required', 'string', 'max:120'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'tiktok' => ['nullable', 'string', 'max:100'],
            'maps_note' => ['nullable', 'string', 'max:200'],
            'store_logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);

        if ($request->hasFile('store_logo')) {
            $oldLogo = StoreSetting::getValue('store_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $file = $request->file('store_logo');
            $filename = 'logo-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $logoPath = $file->storeAs('settings', $filename, 'public');
            StoreSetting::setValue('store_logo', $logoPath);
        }

        unset($validated['store_logo']);

        foreach ($validated as $key => $value) {
            StoreSetting::setValue($key, $value);
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan informasi toko berhasil diperbarui.');
    }
}
