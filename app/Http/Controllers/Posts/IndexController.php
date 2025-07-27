<?php

namespace App\Http\Controllers\Posts;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class IndexController extends Controller
{
    public function __invoke(Request $request)
    {
        // バリデーション
        $validated = $request->validate([
            'search' => 'nullable|string|max:100|min:1',
        ], [
            'search.string' => '検索キーワードは文字列で入力してください。',
            'search.max' => '検索キーワードは100文字以内で入力してください。',
            'search.min' => '検索キーワードは1文字以上で入力してください。',
        ]);

        $query = Post::select('id', 'hash', 'title', 'description', 'tag', 'created_at')
            ->orderBy('created_at', 'desc')
            ->where('is_open', true);

        // 検索機能
        if (!empty($validated['search'])) {
            $searchTerm = trim($validated['search']);

            // XSS対策のためにエスケープ
            $searchTerm = htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8');

            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('tag', 'LIKE', "%{$searchTerm}%");
            });
        }

        $posts = $query->paginate(30);

        // 検索パラメータをページネーションに保持
        $posts->appends($request->query());

        return view('pages.posts.index', compact('posts'));
    }
}