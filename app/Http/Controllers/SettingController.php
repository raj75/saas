<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::firstOrCreate([
            'tenant_id' => Auth::user()->shop_id,
        ], [
            'tax_rate' => 10.00,
            'low_stock_threshold' => 5,
        ]);

        return view('settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'tax_rate' => ['required', 'numeric', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
        ]);

        $setting = Setting::firstOrCreate([
            'tenant_id' => Auth::user()->shop_id,
        ]);

        $setting->update($request->only('tax_rate', 'low_stock_threshold'));

        return back()->with('success', 'Settings updated successfully.');
    }
}
