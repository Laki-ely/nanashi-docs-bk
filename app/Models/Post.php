<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'hash',
        'title',
        'description',
        'tag',
        'detail',
        'is_open',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * ルートモデル結合で使用するキーを指定
     */
    public function getRouteKeyName()
    {
        return 'hash';
    }

    /**
     * モデルの「起動」メソッド
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            // ハッシュ値を自動生成
            $post->hash = Str::random(32);

            // パスワードをハッシュ化
            if ($post->password) {
                $post->password = Hash::make($post->password);
            }
        });
    }

    /**
     * タグを配列として取得
     */
    public function getTagsAttribute()
    {
        return $this->tag ? explode(',', $this->tag) : [];
    }

    /**
     * タグを文字列として設定
     */
    public function setTagsAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['tag'] = implode(',', $value);
        } else {
            $this->attributes['tag'] = $value;
        }
    }

    /**
     * パスワードを検証
     */
    public function checkPassword($password)
    {
        return Hash::check($password, $this->password);
    }

    /**
     * マークダウンをHTMLに変換（ルビ対応）
     */
    public function getDetailHtmlAttribute()
    {
        $html = $this->detail;

        // 1. ルビ記法を変換（｜漢字《ルビ》 → <ruby>漢字<rt>ルビ</rt></ruby>）
        $html = $this->convertRubyNotation($html);

        // 2. 基本的なマークダウン変換
        $html = $this->convertMarkdownToHtml($html);

        return $html;
    }

    /**
     * 説明文のマークダウンをHTMLに変換（ルビ対応）
     */
    public function getDescriptionHtmlAttribute()
    {
        $html = $this->description;

        // ルビ記法を変換
        $html = $this->convertRubyNotation($html);

        // 基本的なマークダウン変換
        $html = $this->convertMarkdownToHtml($html);

        return $html;
    }

    /**
     * タグを配列として取得（互換性のため）
     */
    public function getTagArrayAttribute()
    {
        return $this->tags;
    }

    /**
     * ルビ記法をHTMLに変換
     * ｜漢字《ルビ》 → <ruby>漢字<rt>ルビ</rt></ruby>
     */
    private function convertRubyNotation($text)
    {
        if (empty($text)) {
            return '';
        }

        // ｜で始まって《》でルビを指定する記法
        // 例: ｜漢字《かんじ》 → <ruby>漢字<rt>かんじ</rt></ruby>
        $pattern = '/｜([^｜《》]+)《([^《》]+)》/u';
        $replacement = '<ruby>$1<rt>$2</rt></ruby>';

        return preg_replace($pattern, $replacement, $text);
    }

    /**
     * マークダウンをHTMLに変換するメソッド
     */
    private function convertMarkdownToHtml($markdown)
    {
        if (empty($markdown)) {
            return '';
        }

        $html = $markdown;

        // ヘッダー
        $html = preg_replace('/^### (.*$)/m', '<h3>$1</h3>', $html);
        $html = preg_replace('/^## (.*$)/m', '<h2>$1</h2>', $html);
        $html = preg_replace('/^# (.*$)/m', '<h1>$1</h1>', $html);

        // 太字
        $html = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $html);

        // 斜体
        $html = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $html);

        // コードブロック
        $html = preg_replace('/```(.*?)```/s', '<pre><code>$1</code></pre>', $html);

        // インラインコード
        $html = preg_replace('/`(.*?)`/', '<code>$1</code>', $html);

        // リンク
        $html = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2" target="_blank" rel="noopener">$1</a>', $html);

        // 改行を<br>に変換
        $html = nl2br($html);

        return $html;
    }
}