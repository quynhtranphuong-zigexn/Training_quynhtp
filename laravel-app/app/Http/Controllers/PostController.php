<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    // GET /posts — Danh sách bài viết
    public function index()
    {
        $posts = DB::table('posts')
            ->orderByDesc('id')
            ->get();

        return view('posts.index', ['posts' => $posts]);
    }

    // GET /posts/{id} — Xem 1 bài viết
    public function show(string $id)
    {
        $post = DB::table('posts')->where('id', $id)->first();
        
        if (!$post) {
            abort(404);
        }

        return view('posts.show', ['post' => $post]);

    }
    
    // POST /posts — Tạo bài viết mới và lấy ID vừa sinh
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $now = now();
        $id = DB::table('posts')->insertGetId([
            'title'      => $validated['title'],
            'body'    => $validated['body'],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return redirect()->route('posts.show', ['post' => $id]);
    }

    // PUT /posts/{id} — Cập nhật bài viết
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $affected = DB::table('posts')
            ->where('id', $id)
            ->update([
                'title'      => $validated['title'],
                'body'    => $validated['body'],
                'updated_at' => now(),
            ]);

        if ($affected === 0) {
            abort(404);
        }

        return redirect()->route('posts.show', ['post' => $id]);
    }

    // DELETE /posts/{id} — Xóa bài viết
    public function destroy(string $id)
    {
        $deleted = DB::table('posts')->where('id', $id)->delete();

        if ($deleted === 0) {
            abort(404);
        }

        return redirect()->route('posts.index');
    }
}

