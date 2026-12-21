<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', ['s' => Setting::allValues()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hero_title' => 'required|string|max:60',
            'hero_title_em' => 'nullable|string|max:60',
            'hero_subtitle' => 'nullable|string|max:300',
            'hero_cta' => 'required|string|max:40',
            'marquee' => 'nullable|string|max:2000',
            'statement' => 'nullable|string|max:400',
            'free_shipping' => 'required|integer|min:0|max:1000000000',
            'shipping_reg' => 'required|integer|min:0|max:10000000',
            'shipping_exp' => 'required|integer|min:0|max:10000000',
        ]);
        Setting::store(array_map(fn ($v) => (string) $v, $data));

        return back()->with('ok', 'Settings saved.');
    }
}
