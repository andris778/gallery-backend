<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return Post::latest()->get()->map(fn ($p) => $this->format($p));
    }

    public function show(Post $post)
    {
        return $this->format($post);
    }

    private function format(Post $p): array
    {
        return [
            'id' => $p->id,
            'title' => $p->title,
            'description' => $p->description,
            'image_url' => $p->image_url,
            'created_at' => $p->created_at,
        ];
    }
}
