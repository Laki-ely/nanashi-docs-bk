<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::factory(3)->withTags(['Laravel', 'PHP', 'チュートリアル'])->create();
        Post::factory(3)->withTags(['Vue.js', 'JavaScript', 'フロントエンド'])->create();
        Post::factory(3)->withTags(['React', 'TypeScript', 'Web開発'])->create();
        Post::factory(2)->withTags(['料理', 'レシピ', '簡単'])->create();
        Post::factory(2)->withTags(['レビュー', 'ガジェット', 'Apple'])->create();
    }
}