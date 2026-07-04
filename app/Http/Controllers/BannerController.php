<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    public function index()
{
    $banners = Banner::latest()->get();

    return view('settings.banners.index', compact('banners'));
}

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
        ]);

        $path = $request->file('image')->store('banners', 'public');

        Banner::create([
            'title' => $request->title,
            'image' => $path,
            'is_active' => true
        ]);

        return back();
    }

    public function destroy($id)
    {
        Banner::findOrFail($id)->delete();
        return back();
    }

    public function toggle($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->is_active = !$banner->is_active;
        $banner->save();

        return back();
    }
}