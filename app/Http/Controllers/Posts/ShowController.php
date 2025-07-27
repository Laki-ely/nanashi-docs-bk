<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\MarkdownService;

class ShowController extends Controller
{
    /**
     * 投稿を表示
     */
    public function __invoke(MarkdownService $markdownService, Post $post)
    {
        // マークダウンをHTMLに変換
        $post->detail_html = $markdownService->toHtml($post->detail);

        return view('pages.posts.show', compact('post'));
    }
}