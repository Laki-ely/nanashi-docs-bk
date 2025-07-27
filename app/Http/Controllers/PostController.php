<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Parsedown;

class PostController extends Controller
{
    /**
     * 投稿一覧を表示
     */
    public function index()
    {
        $posts = Post::select('id', 'hash', 'title', 'description', 'tag', 'created_at')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    /**
     * 投稿作成フォームを表示
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * 投稿を保存
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tag' => 'nullable|string',
            'detail' => 'required|string|max:100000',
            'password' => 'required|string|min:4|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $post = Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'tag' => $request->tag,
            'detail' => $request->detail,
            'password' => $request->password,
        ]);

        return redirect()->route('posts.show', $post->hash)
            ->with('success', '投稿が作成されました。');
    }

    /**
     * 投稿を表示
     */
    public function show($hash)
    {
        $post = Post::where('hash', $hash)->firstOrFail();

        // マークダウンをHTMLに変換
        $parsedown = new Parsedown();
        $post->detail_html = $parsedown->text($post->detail);

        return view('posts.show', compact('post'));
    }

    /**
     * 投稿編集フォームを表示
     */
    public function edit($hash)
    {
        $post = Post::where('hash', $hash)->firstOrFail();
        return view('posts.edit', compact('post'));
    }

    /**
     * 投稿を更新
     */
    public function update(Request $request, $hash)
    {
        $post = Post::where('hash', $hash)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tag' => 'nullable|string',
            'detail' => 'required|string|max:100000',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // パスワード確認
        if (!$post->checkPassword($request->password)) {
            return redirect()->back()
                ->withErrors(['password' => 'パスワードが正しくありません。'])
                ->withInput();
        }

        $post->update([
            'title' => $request->title,
            'description' => $request->description,
            'tag' => $request->tag,
            'detail' => $request->detail,
        ]);

        return redirect()->route('posts.show', $post->hash)
            ->with('success', '投稿が更新されました。');
    }

    /**
     * 投稿削除フォームを表示
     */
    public function delete($hash)
    {
        $post = Post::where('hash', $hash)->firstOrFail();
        return view('posts.delete', compact('post'));
    }

    /**
     * 投稿を削除
     */
    public function destroy(Request $request, $hash)
    {
        $post = Post::where('hash', $hash)->firstOrFail();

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
                ->withErrors(['password' => 'パスワードが正しくありません。']);
        }

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', '投稿が削除されました。');
    }
}