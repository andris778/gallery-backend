<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return view('admin.posts', ['posts' => Post::latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        Post::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'image_path' => $request->file('image')->store('posts', 'public'),
        ]);

        return back()->with('status', 'Ieraksts pievienots!');
    }

    public function destroy(Post $post)
    {
        if (! str_starts_with($post->image_path, 'http')) {
            Storage::disk('public')->delete($post->image_path);
        }
        $post->delete();

        return back();
    }
}