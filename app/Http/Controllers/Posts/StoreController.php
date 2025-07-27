<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StoreController extends Controller
{
    /**
     * 投稿を保存
     */
    public function __invoke(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tag' => 'nullable|string',
            'detail' => 'required|string|max:100000',
            'is_open' => 'boolean',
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
            'is_open' => $request->has('is_open') ? true : false,
            'password' => $request->password,
        ]);

        return redirect()->route('posts.show', $post->hash)
            ->with('success', '投稿が作成されました。');
    }
}