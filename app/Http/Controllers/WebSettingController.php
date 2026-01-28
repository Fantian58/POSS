<?php

namespace App\Http\Controllers;

use App\Models\WebSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebSettingController extends Controller
{
    public function edit()
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isSuperadmin())) {
            abort(403);
        }

        $setting = WebSetting::first();

        return view('settings.web', [
            'setting' => $setting,
        ]);
    }

    public function update(Request $request)
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isSuperadmin())) {
            abort(403);
        }

        $data = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_address' => 'nullable|string|max:500',
            'store_phone' => 'nullable|string|max:100',
            'receipt_footer' => 'nullable|string|max:1000',
            'store_logo' => 'nullable|image|max:2048',
        ]);

        $setting = WebSetting::first() ?? new WebSetting();

        if ($request->hasFile('store_logo')) {
            if ($setting->store_logo) {
                Storage::disk('public')->delete($setting->store_logo);
            }
            $path = $request->file('store_logo')->store('logos', 'public');
            $data['store_logo'] = $path;
        }

        $setting->fill($data);
        $setting->save();

        cache()->forget('web_settings_singleton');

        return redirect()->route('settings.web.edit')
            ->with('success', 'Pengaturan web berhasil disimpan.');
    }
}

