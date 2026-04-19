<?php

namespace App\Http\Controllers;

use App\Models\PostModel;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index()
    {
        $posts = PostModel::all();
        return view('posts.index', compact('posts'));
    }

   
    public function create()
    {
        return view('posts.create');
    }


    public function store(Request $request)
    {
        $data = $request->all();

        if($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
            $data['gambar'] = $namaFile;
        }

        PostModel::create($data);

        return redirect()->route('posts.index');
    }

    
    public function show(string $id)
    {
        $post = PostModel::findOrFail($id);
        return view('posts.show', compact('post'));
    }

    
    public function edit(string $id)
    {
        $post = PostModel::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    
    public function update(Request $request, string $id)
    {
        $post = PostModel::findOrFail($id);
        $data = $request->all();

        if($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
            $data['gambar'] = $namaFile;
        }

        $post->update($data);

        return redirect()->route('posts.index');
    }

    
    public function destroy(string $id)
    {
        $post = PostModel::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index');
    }
}
