<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(): View {
        $posts = Post::where(
                'is_published',
                1
            )->orderBy(
                'created_at',
                'desc'
            )->paginate(6);

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post): View {
        abort_unless($post->is_published, 404);
        return view('posts.show', compact('post'));
    }
}
