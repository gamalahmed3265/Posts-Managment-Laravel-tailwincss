<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')->paginate(10);
        return view('posts.index', ['posts' => $posts]);
    }
    public function dashboard()
    {
        return view('posts.dashboard', ['posts' => Post::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        // $request->validate([
        //     'title' => 'required|string|max:255',
        //     'body' => 'required|string',
        // ]);

        $post=new Post();
        $post->title=$request->title;
        $post->body=$request->body;
        $post->save();
        return redirect()->route("posts.dashboard");
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
  public function edit($id)
{
    $post = Post::find($id);

    if (!$post) {
        return redirect()->route('posts.dashboard')
            ->with('error', 'Post not found');
    }

    return view('posts.edit', compact('post'));
}

    /**
     * Update the specified resource in  storage.
     */
    public function update(Request $request, Post $post)
    {
        $post->title=$request->title;
        $post->body=$request->body;
        $post->save();
        return redirect()->route("posts.dashboard");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route("posts.dashboard");
    }
    public function destroyAll()
    {
        Post::truncate();
        return redirect()->route("posts.dashboard");
    }
    public function trashed()
    {
        $trashedPosts = Post::onlyTrashed()->get();
        return view('posts.trash', ['posts' => $trashedPosts]);
    }
    public function restore($id)
    {
        Post::onlyTrashed()->where('id', $id)->restore();
        return redirect()->route("posts.trashed");
    }
    public function forceDestroy($id)
    {
        Post::onlyTrashed()->where('id', $id)->forceDelete();
        return redirect()->route("posts.trashed");
    }
}
