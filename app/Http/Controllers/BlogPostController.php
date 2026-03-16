<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Repositories\Interfaces\PostRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogPostController extends Controller
{

    public function __construct(
        private PostRepositoryInterface $posts
    ){}

    public function index(Request $request): View {
        
        $posts = $this->posts->getPublishedPaginated($request->input('q'), 6);
        return view('posts.index', compact('posts'));
    }

    public function show(string $slug): View {
        
        $post = $this->posts->findPublishedBySlugOrFail($slug);
        return view('posts.show', compact('post'));
    }
}
