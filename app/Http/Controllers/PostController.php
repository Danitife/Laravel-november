<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    //
    public function index()
    {
        // $post = Post::latest()->get();
        $post = Post::all();
        return response()->json(["posts" => $post]);
        // return view('post.index', compact('post'));
    }

    public function create()
    {
        return view('post.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'author' => 'required|min:5|max:20',
            'title' => 'required',
            'content' => 'required'
        ]);

        // Post::create($request->all());
        try {
            Post::create($request->only('author', 'title', 'content'));
        } catch (\Exception $e) {
            Log::error('Error creating post: ' . $e->getMessage());
            return redirect()->route('post.index')->with('error', 'Something went wrong: ' . $e->getMessage());
        }
        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }
}
