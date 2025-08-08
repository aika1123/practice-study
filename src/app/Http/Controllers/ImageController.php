<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function test()
    {
        return view('test');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|mimes:jpg,png,gif|max:2048',
        ]);

        $path = $request->file('image')->store('images', 'public');

        $url = Storage::url($path);

        return back()->with('success', '画像をアップロードしました')->with('image_url', $url);
    }
}
