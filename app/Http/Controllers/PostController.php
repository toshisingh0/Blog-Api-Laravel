<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // GET /posts
    public function index()
    {
        return response()->json(Post::all());
    }

    // POST /posts
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'content' => 'required',
            'author' => 'nullable|string'
        ]);

        $post = Post::create($validated);

        return response()->json($post, 201);
    }

    // GET /posts/{id}
    public function show($id)
    {
        return response()->json(Post::findOrFail($id));
    }

    // PUT /posts/{id}
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $post->update($request->all());

        return response()->json($post);
    }

    // DELETE /posts/{id}
    public function destroy($id)
    {
        Post::findOrFail($id)->delete();

        return response()->json(['message' => 'Post deleted successfully']);
    }
}
