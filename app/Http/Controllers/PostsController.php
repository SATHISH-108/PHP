<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Posts::all();
        return view('posts.index', compact('posts'));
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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            // 'name' => 'required|max:255',
            // 'email' => 'required|email',
            // 'password' => 'required|min:6',
            'body' => 'required',
            // 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            // 'status' => 'required|in:draft,published'
        ]);
        Posts::create($validated);
        return redirect()->route('posts.index')->with('success', 'Post created successfully!');
           } 

    /**
     * Display the specified resource.
     */
    public function show(Posts $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $post = Posts::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            // 'name' => 'required|max:255',
            // 'email' => 'required|email',
            // 'password' => 'required|min:6',
            'body' => 'required',
            // 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            // 'status' => 'required|in:draft,published'
        ]);
        $post = Posts:: findOrFail($id); //Find the post by its ID or fail if it doesn't exist
        $post->update($validated); //Update the post with new data
        return redirect()->route('posts.index')->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post = Posts::findOrFail($id); //Find the post by its ID or fail if it doesn't exist
        $post->delete(); //Delete the post from the database
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }
}
