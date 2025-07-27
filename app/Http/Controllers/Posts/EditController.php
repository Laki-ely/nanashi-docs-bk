<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Models\Post;

class EditController extends Controller
{
    /**
     * 投稿編集画面を表示
     */
    public function __invoke(Post $post)
    {
        // パスワード認証済みかチェック
        if (!session('post_authenticated_' . $post->hash)) {
            return redirect()->route('posts.password', $post->hash)
                ->with('error', '編集するにはパスワードの入力が必要です。');
        }

        return view('pages.posts.edit', compact('post'));
    }
}