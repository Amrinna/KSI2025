<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function create()
    {
        return view('post.create');
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|min:5|max:100',
            'content' => 'required|min:10',
        ]);
        return back()->with('success', 'Post berhasil disimpan!');
    }
}
