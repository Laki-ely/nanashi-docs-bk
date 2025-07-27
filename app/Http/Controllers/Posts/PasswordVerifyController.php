<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PasswordVerifyController extends Controller
{
    public function __invoke(Request $request, Post $post)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        // パスワード確認
        if (!$post->checkPassword($request->password)) {
            return redirect()->back()
                ->withErrors(['password' => 'パスワードが正しくありません。'])
                ->withInput();
        }

        // セッションにパスワード認証済みフラグを保存（30分間有効）
        $sessionKey = 'post_authenticated_' . $post->hash;
        session([
            $sessionKey => true,
            $sessionKey . '_expires' => now()->addMinutes(30)->timestamp
        ]);

        return redirect()->route('posts.edit', $post->hash)
            ->with('success', '認証が完了しました。');
    }
}

// セッション有効期限チェック用のヘルパーメソッド
class PostAuthHelper
{
    public static function isAuthenticated(string $hash): bool
    {
        $sessionKey = 'post_authenticated_' . $hash;
        $expiresKey = $sessionKey . '_expires';

        if (!session($sessionKey)) {
            return false;
        }

        $expires = session($expiresKey, 0);
        if (now()->timestamp > $expires) {
            // セッションが期限切れの場合はクリア
            session()->forget([$sessionKey, $expiresKey]);
            return false;
        }

        return true;
    }

    public static function clearAuthentication(string $hash): void
    {
        $sessionKey = 'post_authenticated_' . $hash;
        $expiresKey = $sessionKey . '_expires';

        session()->forget([$sessionKey, $expiresKey]);
    }
}
