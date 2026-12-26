<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $blogs = Blog::when($search, function ($query, $search) {
                        $query->where('title', 'like', "%{$search}%")
                              ->orWhere('description', 'like', "%{$search}%");
                    })
                    ->latest()
                    ->paginate(9);
        
        $recent_posts = Blog::latest()->take(5)->get();

        return view('patient.blog.index', compact('blogs', 'recent_posts', 'search'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        $recent_posts = Blog::latest()->take(5)->get();

        return view('patient.blog.show', compact('blog', 'recent_posts'));
    }
}
