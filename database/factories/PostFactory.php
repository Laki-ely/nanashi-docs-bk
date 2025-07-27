<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Post::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $markdownSamples = [
            $this->generateTechnicalPost(),
            $this->generateTutorialPost(),
            $this->generateNewsPost(),
            $this->generatePersonalPost(),
            $this->generateRecipePost(),
            $this->generateReviewPost(),
        ];

        return [
            'hash' => Str::random(32),
            'title' => $this->faker->sentence(mt_rand(3, 8)),
            'description' => $this->faker->optional(0.8)->sentence(mt_rand(10, 20)),
            'tag' => $this->generateTags(),
            'detail' => $this->faker->randomElement($markdownSamples),
            'is_open' => 1,
            'password' => Hash::make('password123'), // 固定パスワード
        ];
    }

    /**
     * タグを生成
     */
    private function generateTags(): string
    {
        $tags = [
            'Laravel', 'PHP', 'JavaScript', 'Vue.js', 'React', 'Node.js',
            'Python', 'Django', 'Flask', 'Ruby', 'Rails', 'Java',
            'Spring', 'C#', '.NET', 'Go', 'Rust', 'TypeScript',
            'HTML', 'CSS', 'SCSS', 'Tailwind', 'Bootstrap', 'jQuery',
            'MySQL', 'PostgreSQL', 'MongoDB', 'Redis', 'Docker',
            'AWS', 'Azure', 'GCP', 'CI/CD', 'Git', 'GitHub',
            'テスト', 'リファクタリング', 'パフォーマンス', 'セキュリティ',
            'チュートリアル', 'ベストプラクティス', '初心者', '上級者',
            'フロントエンド', 'バックエンド', 'フルスタック', 'モバイル',
            'アーキテクチャ', 'デザインパターン', 'アルゴリズム',
            'レビュー', 'ニュース', '個人的', 'メモ', 'Tips',
            '料理', 'レシピ', '旅行', '読書', '映画', '音楽'
        ];

        $selectedTags = $this->faker->randomElements($tags, mt_rand(1, 5));
        return implode(',', $selectedTags);
    }

    /**
     * 技術系投稿を生成
     */
    private function generateTechnicalPost(): string
    {
        return <<<'MARKDOWN'
# Laravel 10の新機能について

Laravel 10がリリースされ、多くの新機能が追加されました。この記事では主要な変更点について解説します。

## 主要な新機能

### 1. Process インタラクション

新しい `Process` ファサードにより、外部プロセスとの連携が簡単になりました：

```php
use Illuminate\Support\Facades\Process;

$result = Process::run('ls -la');
echo $result->output();
```

### 2. Test プロファイリング

テストのパフォーマンスを監視できるようになりました：

```php
php artisan test --profile
```

### 3. Pennant フィーチャーフラグ

新しいフィーチャーフラグシステムが導入されました：

```php
use Laravel\Pennant\Feature;

if (Feature::active('new-dashboard')) {
    // 新しいダッシュボードを表示
}
```

## パフォーマンス改善

- **起動時間の短縮**: 20%の改善
- **メモリ使用量の削減**: 15%の削減
- **クエリビルダーの最適化**: 複雑なクエリが高速化

## 移行ガイド

Laravel 9からのアップグレード手順：

1. Composer でバージョンを更新
2. 設定ファイルを確認
3. 非推奨機能の置換
4. テストの実行

詳細な移行ガイドは[公式ドキュメント](https://laravel.com/docs/10.x/upgrade)を参照してください。

> **注意**: 本番環境での更新前には必ず開発環境での十分なテストを行ってください。

## まとめ

Laravel 10は安定性とパフォーマンスが大幅に向上しており、積極的な採用を検討する価値があります。特に新しいプロジェクトでは、これらの新機能を活用することでより効率的な開発が可能になるでしょう。
MARKDOWN;
    }

    /**
     * チュートリアル投稿を生成
     */
    private function generateTutorialPost(): string
    {
        return <<<'MARKDOWN'
# Vue.js 3 入門チュートリアル

Vue.js 3を使って簡単なTodoアプリを作成してみましょう。

## 環境構築

まず、Vue.js 3プロジェクトを作成します：

```bash
npm create vue@latest my-todo-app
cd my-todo-app
npm install
npm run dev
```

## 基本的なコンポーネント

### Todo.vue コンポーネント

```vue
<template>
  <div class="todo-app">
    <h1>Todo アプリ</h1>

    <form @submit.prevent="addTodo">
      <input
        v-model="newTodo"
        placeholder="新しいタスクを入力"
        required
      />
      <button type="submit">追加</button>
    </form>

    <ul>
      <li v-for="todo in todos" :key="todo.id">
        <input
          type="checkbox"
          v-model="todo.completed"
        />
        <span :class="{ completed: todo.completed }">
          {{ todo.text }}
        </span>
        <button @click="deleteTodo(todo.id)">削除</button>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'

const newTodo = ref('')
const todos = reactive([])
let nextId = 1

const addTodo = () => {
  todos.push({
    id: nextId++,
    text: newTodo.value,
    completed: false
  })
  newTodo.value = ''
}

const deleteTodo = (id) => {
  const index = todos.findIndex(todo => todo.id === id)
  todos.splice(index, 1)
}
</script>

<style scoped>
.completed {
  text-decoration: line-through;
  color: #666;
}
</style>
```

## 主要な概念

### 1. Composition API

Vue 3の新機能である Composition API を使用することで、より柔軟で再利用可能なコードが書けます。

### 2. リアクティブシステム

`ref` と `reactive` を使って、データの変更を自動的に画面に反映させます。

### 3. イベントハンドリング

`@click` や `@submit` を使って、ユーザーの操作に応答します。

## 次のステップ

- **ルーティング**: Vue Router を導入
- **状態管理**: Pinia を使用
- **コンポーネント分割**: 機能ごとに分離
- **スタイリング**: Tailwind CSS の導入

このチュートリアルで Vue.js 3 の基本的な使い方を学びました。より詳細な情報は[公式ドキュメント](https://vuejs.org/)を参照してください。
MARKDOWN;
    }

    /**
     * ニュース投稿を生成
     */
    private function generateNewsPost(): string
    {
        return <<<'MARKDOWN'
# 2024年 Web開発トレンドまとめ

今年のWeb開発界隈で話題になった技術やトレンドをまとめました。

## フロントエンド

### 🔥 注目の技術

1. **Astro 4.0**
   - 静的サイト生成の新星
   - 島アーキテクチャの採用
   - パフォーマンス重視の設計

2. **Svelte 5**
   - Runes システムの導入
   - より直感的な状態管理
   - バンドルサイズのさらなる削減

3. **React Server Components**
   - サーバーサイドレンダリングの進化
   - Next.js 14での本格採用
   - パフォーマンスの大幅改善

## バックエンド

### 🚀 新しい動き

- **Bun 1.0** のリリース
- **Deno 2.0** の発表
- **TypeScript 5.0** の新機能

### データベース

- **PostgreSQL 16** の新機能
- **SQLite** の再評価
- **ベクトルデータベース** の普及

## 開発ツール

### AI 支援ツール

- **GitHub Copilot** の進化
- **ChatGPT** のコード生成能力
- **Cursor** エディタの登場

### その他のツール

- **Vite 5.0** のリリース
- **Turbopack** の安定化
- **Biome** の台頭

## 予想される2025年のトレンド

1. **WebAssembly** のさらなる普及
2. **エッジコンピューティング** の発展
3. **AI駆動開発** の一般化
4. **サーバーレス** の成熟
5. **Web3** 技術の実用化

## まとめ

2024年は特にパフォーマンスと開発者体験の改善に焦点が当てられた年でした。来年はAI技術との統合がさらに進むことが予想されます。

皆さんはどの技術に注目していますか？コメントで教えてください！
MARKDOWN;
    }

    /**
     * 個人的な投稿を生成
     */
    private function generatePersonalPost(): string
    {
        return <<<'MARKDOWN'
# 初めてのハッカソン参加記

先週末、人生初のハッカソンに参加してきました。その体験記を書いてみます。

## 参加のきっかけ

普段は一人で開発していることが多く、他の人との協力開発に興味がありました。また、短期間で何かを作り上げる経験も積みたいと思っていました。

## チーム構成

4人チームで参加：
- **フロントエンド**: 2名（React, Vue.js）
- **バックエンド**: 1名（Node.js）
- **デザイン**: 1名（Figma, Photoshop）

## 開発した内容

### プロダクト名: "StudyBuddy"

大学生向けの学習支援アプリを開発しました。

#### 主な機能
- 📚 学習記録の管理
- 👥 学習仲間とのマッチング
- 📊 進捗の可視化
- 🏆 目標達成時の報酬システム

#### 技術スタック
- **フロントエンド**: React + TypeScript
- **バックエンド**: Node.js + Express
- **データベース**: MongoDB
- **認証**: Auth0
- **デプロイ**: Vercel + Heroku

## 学んだこと

### 1. コミュニケーションの重要性
チーム開発では、技術力よりもコミュニケーション能力が重要だと実感しました。

### 2. 時間管理の難しさ
48時間という限られた時間で、機能の取捨選択が重要でした。

### 3. 新しい技術の学習
チームメンバーから新しい技術を学ぶ機会が多くありました。

## 苦労したポイント

1. **API設計**: フロントエンドとバックエンドの連携
2. **Git管理**: 複数人での同時開発
3. **デザイン実装**: デザイナーの意図を正確に反映

## 結果

### 🎉 3位入賞！

思いがけず3位に入賞できました。審査員からは以下のフィードバックをいただきました：

> - UI/UXが洗練されている
> - 実際に使いたくなる機能
> - 技術選択が適切

## 次回に向けて

- **事前準備**: 開発環境の構築をもっと早く
- **役割分担**: 最初にしっかりと決める
- **MVP**: 最小限の機能から始める

## まとめ

ハッカソンは技術力だけでなく、チームワークや時間管理能力も鍛えられる素晴らしい経験でした。

次回も必ず参加したいと思います！同じような経験をした方がいれば、ぜひ感想を聞かせてください。

---

*この記事が役に立ったら、いいねボタンを押してください！*
MARKDOWN;
    }

    /**
     * レシピ投稿を生成
     */
    private function generateRecipePost(): string
    {
        return <<<'MARKDOWN'
# 簡単！濃厚カルボナーラのレシピ

忙しい平日でも15分で作れる本格的なカルボナーラのレシピをシェアします！

## 材料（2人分）

### パスタ
- スパゲッティ: 200g
- 卵黄: 2個
- 全卵: 1個
- パルミジャーノチーズ: 60g（粉チーズでも可）
- ベーコン: 100g
- 黒胡椒: 適量
- 塩: 適量

### ポイント
> 🔥 **重要**: 生クリームは使いません！本場イタリアのレシピです。

## 作り方

### 1. 準備
```
パスタを茹でるお湯を沸かす（塩を入れる）
ベーコンを1cm幅に切る
パルミジャーノチーズをすりおろす
```

### 2. 卵液の準備
1. ボウルに卵黄2個と全卵1個を入れる
2. パルミジャーノチーズを加える
3. 黒胡椒を多めに加える
4. よく混ぜ合わせる

### 3. ベーコンを炒める
```
フライパンを中火で熱する
ベーコンを入れて脂が出るまで炒める
パスタの茹で汁を大さじ2杯加える
```

### 4. パスタを茹でる
- 表示時間より1分短く茹でる
- **茹で汁は捨てないこと！**

### 5. 仕上げ
1. 茹で上がったパスタをベーコンのフライパンに入れる
2. 火を止める（**重要**）
3. 卵液を加えて素早く混ぜる
4. 茹で汁を少しずつ加えて調整

## 🎯 成功のコツ

### 温度管理が重要
- 卵液を加える時は必ず火を止める
- パスタが熱すぎると卵が固まってしまう

### 混ぜ方のコツ
- 卵液は一気に加える
- 手早く混ぜて乳化させる
- 茹で汁で滑らかさを調整

## アレンジ

### 🍄 きのこカルボナーラ
- しめじやマッシュルームを追加
- ベーコンと一緒に炒める

### 🌶️ ピリ辛カルボナーラ
- 唐辛子を少量加える
- 大人の味に変身

### 🥬 野菜カルボナーラ
- ほうれん草やブロッコリーを追加
- 栄養バランスもアップ

## 失敗しがちなポイント

| 失敗例 | 原因 | 対策 |
|--------|------|------|
| 卵がボソボソ | 温度が高すぎる | 火を止めてから卵液を加える |
| 味が薄い | チーズが少ない | パルミジャーノチーズを多めに |
| パサパサ | 茹で汁が少ない | 茹で汁を多めに取っておく |

## 栄養価（1人分）

- **カロリー**: 約580kcal
- **タンパク質**: 25g
- **脂質**: 22g
- **炭水化物**: 70g

## まとめ

本格的なカルボナーラは意外と簡単！ポイントは温度管理と手早い作業です。

何度か作って慣れれば、10分で完成します。ぜひ試してみてください！

---

**Question**: このレシピを試した方、感想をコメントで教えてください！アレンジ方法も大歓迎です。

#料理 #パスタ #カルボナーラ #レシピ #簡単料理
MARKDOWN;
    }

    /**
     * レビュー投稿を生成
     */
    private function generateReviewPost(): string
    {
        return <<<'MARKDOWN'
# 【レビュー】MacBook Pro M3 Max を1ヶ月使ってみた

新しい MacBook Pro M3 Max を購入して1ヶ月が経ったので、開発者目線でレビューしてみます。

## スペック

### 購入したモデル
- **CPU**: M3 Max（16コア）
- **メモリ**: 64GB
- **ストレージ**: 2TB SSD
- **GPU**: 40コア
- **ディスプレイ**: 16インチ Liquid Retina XDR
- **価格**: ¥998,800（税込）

## 📊 パフォーマンス評価

### 開発環境での動作

#### ⭐⭐⭐⭐⭐ 5/5点
- Docker コンテナの起動が爆速
- 大規模なプロジェクトのビルドが30%高速化
- 複数のIDEを同時起動してもサクサク

#### ベンチマーク結果
```
Geekbench 6:
- Single-Core: 3,147
- Multi-Core: 24,356

Cinebench R24:
- Single-Core: 141
- Multi-Core: 1,856
```

## 🔥 良かった点

### 1. 圧倒的なパフォーマンス
- **Node.js**: ビルド時間が半分以下に
- **Docker**: 起動時間が3分の1に短縮
- **Xcode**: シミュレーターの動作が軽快

### 2. バッテリー持続時間
- **開発作業**: 約12-14時間
- **動画編集**: 約8-10時間
- **通常使用**: 約16-18時間

### 3. 静音性
- 負荷をかけてもほとんどファンが回らない
- 図書館やカフェでも気にならない

### 4. ディスプレイ品質
- **解像度**: 3456×2234の高精細
- **色域**: P3広色域対応
- **輝度**: 最大1,600nits

## 😅 気になった点

### 1. 価格
- **高額**: 100万円近い投資
- **コスパ**: 用途によっては過剰スペック

### 2. 重量
- **重い**: 2.14kg（前モデルより+0.1kg）
- **持ち運び**: 毎日だと少し疲れる

### 3. 発熱
- **高負荷時**: 結構熱くなる
- **膝上作業**: 長時間は辛い

## 🛠️ 開発環境での使用感

### 対応状況
| ツール | 動作 | 評価 |
|--------|------|------|
| VS Code | ネイティブ | ⭐⭐⭐⭐⭐ |
| Docker | ARM64 | ⭐⭐⭐⭐⭐ |
| Node.js | ネイティブ | ⭐⭐⭐⭐⭐ |
| Python | ネイティブ | ⭐⭐⭐⭐⭐ |
| Java | ネイティブ | ⭐⭐⭐⭐⭐ |
| Homebrew | ARM64 | ⭐⭐⭐⭐⭐ |

### 実際の作業での変化
- **大規模プロジェクト**: ビルド時間が劇的に短縮
- **仮想環境**: 複数のVMを同時起動可能
- **AI開発**: ローカルでのモデル訓練が現実的に

## 💰 コストパフォーマンス

### 🎯 おすすめする人
- **プロの開発者**: 時間コストを考えると投資価値あり
- **動画編集者**: 4K編集が快適
- **3Dアーティスト**: レンダリング時間の短縮

### 🤔 おすすめしない人
- **軽い作業のみ**: MacBook Air で十分
- **予算重視**: 前世代モデルの方がコスパ良い
- **Windows必須**: Boot Campは使用不可

## 🔄 前モデルとの比較

### M2 Max から M3 Max への進化
- **CPU性能**: 約20%向上
- **GPU性能**: 約15%向上
- **メモリ帯域**: 400GB/s → 300GB/s（実は下がった）
- **バッテリー**: 微増

## 📝 総評

### 総合評価: ⭐⭐⭐⭐☆ 4.5/5

プロの開発者にとっては間違いなく最高の選択肢の一つです。価格は高いですが、それに見合う価値はあります。

### 購入を検討している方へのアドバイス

1. **用途を明確に**: 本当にこのスペックが必要か検討
2. **予算と相談**: 分割払いも検討
3. **前世代も検討**: M2 Maxでも十分な場合が多い

## まとめ

M3 Max MacBook Pro は確実に素晴らしいマシンですが、全ての人に必要というわけではありません。自分の用途と予算をしっかり考えて選択することが大切です。

何か質問があれば、コメントで気軽に聞いてください！

---

*この記事が参考になったら、シェアしてもらえると嬉しいです！*

#MacBook #M3Max #レビュー #開発環境 #Apple
MARKDOWN;
    }

    /**
     * 非公開の投稿を作成
     */
    public function private(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_open' => false,
        ]);
    }

    /**
     * 特定のタグを持つ投稿を作成
     */
    public function withTags(array $tags): static
    {
        return $this->state(fn (array $attributes) => [
            'tag' => implode(',', $tags),
        ]);
    }

    /**
     * 特定のパスワードを持つ投稿を作成
     */
    public function withPassword(string $password): static
    {
        return $this->state(fn (array $attributes) => [
            'password' => Hash::make($password),
        ]);
    }
}