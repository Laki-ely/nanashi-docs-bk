<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DeleteController extends Controller
{
    /**
     * 投稿を削除
     */
    public function __invoke(Request $request, Post $post)
    {
        // パスワード認証済みかチェック
        if (!session('post_authenticated_' . $post->hash)) {
            return redirect()->route('posts.password', $post->hash)
                ->with('error', '削除するにはパスワードの入力が必要です。');
        }

        $post->delete();

        // 削除後、認証セッションをクリア
        session()->forget('post_authenticated_' . $post->hash);

        return redirect()->route('posts.index')
            ->with('success', '投稿が削除されました。');
    }
}