<?php

namespace App\Services;

use Parsedown;

class MarkdownService
{
    private $parsedown;

    public function __construct()
    {
        $this->parsedown = new Parsedown();

        // 改行コードひとつで改行判定を有効化
        $this->parsedown->setBreaksEnabled(true);

        // マークアップのエスケープを有効化（セキュリティ対策）
        $this->parsedown->setMarkupEscaped(true);

        // URLの自動リンク化を有効化
        $this->parsedown->setUrlsLinked(true);
    }

    /**
     * マークダウンをHTMLに変換
     */
    public function toHtml(string $markdown): string
    {
        return $this->parsedown->text($markdown);
    }

    /**
     * インラインマークダウンをHTMLに変換
     */
    public function toInlineHtml(string $markdown): string
    {
        return $this->parsedown->line($markdown);
    }
}