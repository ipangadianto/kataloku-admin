<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    // ==========================================================
    // HALAMAN PENGATURAN
    // ==========================================================

    public function index()
    {
        $setting = Setting::first();

        if (!$setting) {

            $setting = Setting::create([

                'app_name' => 'Kataloku',

            ]);

        }

         return view(
         'settings.general',
           compact('setting')
        );
    }

    // ==========================================================
    // UPDATE
    // ==========================================================

    public function update(Request $request)
    {
        $setting = Setting::first();

        $data = $request->validate([

            'app_name' => 'required|max:100',

            'email' => 'nullable|email',

            'phone' => 'nullable|max:30',

            'address' => 'nullable',

            'about' => 'nullable',

            'logo' => 'nullable|image|max:2048',

        ]);

        if ($request->hasFile('logo')) {

            $data['logo'] = $request
                ->file('logo')
                ->store('settings', 'public');

        }

        $setting->update($data);

        return back()->with(

            'success',

            'Pengaturan berhasil disimpan.'

        );
    }
}