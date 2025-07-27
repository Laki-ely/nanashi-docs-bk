<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UpdateController extends Controller
{
    /**
     * 投稿を更新
     */
    public function __invoke(Request $request, Post $post)
    {
        // パスワード認証済みかチェック
        if (!session('post_authenticated_' . $post->hash)) {
            return redirect()->route('posts.password', $post->hash)
                ->with('error', '編集するにはパスワードの入力が必要です。');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tag' => 'nullable|string',
            'detail' => 'required|string|max:100000',
            'is_open' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $post->update([
            'title' => $request->title,
            'description' => $request->description,
            'tag' => $request->tag,
            'detail' => $request->detail,
            'is_open' => $request->has('is_open') ? true : false,
        ]);

        // 更新完了後、認証セッションをクリア
        session()->forget('post_authenticated_' . $post->hash);

        return redirect()->route('posts.show', $post->hash)
            ->with('success', '投稿が更新されました。');
    }
}