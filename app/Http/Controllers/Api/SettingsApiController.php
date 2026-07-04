<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class SettingsApiController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        if (!$setting) {

            return response()->json([

                'app_name' => 'Kataloku',

                'logo' => null,

                'email' => null,

                'phone' => null,

                'address' => null,

                'about' => null,

            ]);

        }

        return response()->json([

            'app_name' => $setting->app_name,

            'logo' => $setting->logo
                ? asset('storage/'.$setting->logo)
                : null,

            'email' => $setting->email,

            'phone' => $setting->phone,

            'address' => $setting->address,

            'about' => $setting->about,

        ]);
    }
}