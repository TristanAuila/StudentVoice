<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return response()->json(Post::paginate(5));
    }

    public function store(Request $request)
    {
        $post = Post::create($request->all());

        return response()->json($post);
    }

    public function show($id)
    {
        $post = Post::find($id);

        if (! $post) {
            return response()->json([
                'pesan' => 'Kiriman tidak ditemukan',
            ], 404);
        }

        return response()->json($post);
    }

    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        if (! $post) {
            return response()->json(['pesan' => 'Kiriman tidak ditemukan'], 404);
        }

        $post->update($request->all());

        return response()->json($post);
    }

    public function destroy($id)
    {
        $post = Post::find($id);

        if (! $post) {
            return response()->json(['pesan' => 'Kiriman tidak ditemukan'], 404);
        }

        $post->delete();

        return response()->json(['pesan' => 'Berhasil dihapus']);
    }
}
