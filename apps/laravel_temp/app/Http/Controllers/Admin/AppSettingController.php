<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;

class AppSettingController extends Controller
{
    public function index()
    {
        $grouped = AppSetting::orderBy('group')->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('admin.settings.index', compact('grouped'));
    }

    public function update(Request $request)
    {
        $data = $request->input('settings', []);

        foreach ($data as $key => $value) {
            $setting = AppSetting::where('key', $key)->first();
            if (! $setting) continue;

            // Checkboxes send nothing when unchecked
            if ($setting->type === 'boolean') {
                $value = $request->has("settings.{$key}") ? '1' : '0';
            }

            $setting->update(['value' => $value ?? '']);
        }

        // Handle unchecked booleans (not sent by browser)
        AppSetting::where('type', 'boolean')->each(function ($s) use ($data) {
            if (! array_key_exists($s->key, $data)) {
                $s->update(['value' => '0']);
            }
        });

        return back()->with('success', 'Impostazioni salvate.');
    }
}
