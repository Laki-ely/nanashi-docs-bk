<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PostAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $post = $request->route('post');

        if (!$post) {
            return redirect()->route('posts.index');
        }

        // パスワード認証済みかチェック
        if (!session('post_authenticated_' . $post->hash)) {
            return redirect()->route('posts.password', $post->hash)
                ->with('error', 'この操作にはパスワードの入力が必要です。');
        }

        return $next($request);
    }
}