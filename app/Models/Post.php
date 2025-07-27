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
}