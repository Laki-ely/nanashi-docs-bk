<x-app-layout>
    <x-slot name="title">投稿編集</x-slot>

    <div class="px-4 sm:px-0">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">投稿編集</h1>

            <form method="POST" action="{{ route('posts.update', $post->hash) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">
                        タイトル <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('title') border-red-500 @enderror"
                        required>
                    @error('title')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">概要</label>
                    <textarea id="description" name="description" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $post->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tag" class="block text-sm font-medium text-gray-700">タグ</label>
                    <input type="text" id="tag" name="tag" value="{{ old('tag', $post->tag) }}"
                        placeholder="タグ1,タグ2,タグ3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('tag') border-red-500 @enderror">
                    <p class="mt-2 text-sm text-gray-500">カンマ区切りで入力してください</p>
                    @error('tag')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="detail" class="block text-sm font-medium text-gray-700">
                        内容 (Markdown対応) <span class="text-red-500">*</span>
                    </label>
                    <textarea id="detail" name="detail" rows="15" maxlength="100000"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 font-mono @error('detail') border-red-500 @enderror"
                        required>{{ old('detail', $post->detail) }}</textarea>

                    <!-- 文字数カウント表示 -->
                    <div class="mt-2 flex justify-between items-center">
                        <p class="text-sm text-gray-500">Markdown記法で記述できます。最大100,000文字</p>
                        <div class="text-sm">
                            <span id="detailCharCount" class="text-gray-600">0</span>
                            <span class="text-gray-400"> / 100,000文字</span>
                        </div>
                    </div>

                    @error('detail')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="is_open" name="is_open" value="1"
                        {{ old('is_open', $post->is_open) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <label for="is_open" class="ml-2 block text-sm text-gray-700">
                        一覧画面に表示する
                    </label>
                </div>

                {{-- <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        パスワード <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="password" name="password"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('password') border-red-500 @enderror"
                        required>
                    <p class="mt-2 text-sm text-gray-500">編集には投稿時に設定したパスワードが必要です</p>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div> --}}

                <div class="flex justify-between items-center">
                    <button type="button" onclick="confirmDelete()"
                        class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        削除
                    </button>

                    <div class="flex space-x-3">
                        <a href="{{ route('posts.show', $post->hash) }}"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            戻る
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            更新する
                        </button>
                    </div>
                </div>
            </form>

            <!-- 削除確認フォーム（非表示） -->
            <form id="deleteForm" method="POST" action="{{ route('posts.destroy', $post->hash) }}"
                style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </div>
        <div class="mt-8 bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Markdownの書き方</h3>
            </div>
            <div class="px-6 py-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 mb-2">見出し</h4>
                        <pre class="bg-gray-50 p-3 rounded text-sm">
                            <code>
# 見出し1
## 見出し2
### 見出し3
                            </code>
                        </pre>
                    </div>
                    <div>ß
                        <h4 class="text-sm font-medium text-gray-900 mb-2">強調</h4>
                        <pre class="bg-gray-50 p-3 rounded text-sm">
                            <code>
**太字**
*斜体*
`コード`
                            </code>
                        </pre>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 mb-2">ルビ（読み仮名）</h4>
                        <pre class="bg-gray-50 p-3 rounded text-sm">
                            <code>
｜漢字《かんじ》
｜東京《とうきょう》
｜日本《にほん》
                            </code>
                        </pre>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 mb-2">リンク</h4>
                        <pre class="bg-gray-50 p-3 rounded text-sm"><code>[リンクテキスト](https://example.com)</code></pre>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 mb-2">リスト</h4>
                        <pre class="bg-gray-50 p-3 rounded text-sm">
                            <code>
- 項目1
- 項目2
    - サブ項目
                            </code>
                        </pre>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 mb-2">コードブロック</h4>
                        <pre class="bg-gray-50 p-3 rounded text-sm">
                            <code>
```
コードをここに書く
```
                            </code>
                        </pre>
                    </div>
                </div>

                <!-- ルビの表示例 -->
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <h4 class="text-sm font-medium text-blue-900 mb-2">ルビの表示例</h4>
                    <div class="text-sm text-blue-800">
                        入力：<code>｜漢字《かんじ》を｜使用《しよう》します</code><br>
                        表示：<ruby>漢字<rt>かんじ</rt></ruby>を<ruby>使用<rt>しよう</rt></ruby>します
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function confirmDelete() {
                if (confirm('本当に削除しますか？この操作は取り消すことができません。')) {
                    document.getElementById('deleteForm').submit();
                }
            }

            // 文字数カウント機能
            document.addEventListener('DOMContentLoaded', function() {
                const textarea = document.getElementById('detail');
                const charCount = document.getElementById('detailCharCount');
                const maxLength = 100000;

                // 文字数を更新する関数
                function updateCharCount() {
                    const currentLength = textarea.value.length;
                    charCount.textContent = currentLength.toLocaleString();

                    // 文字数に応じて色を変更
                    if (currentLength > maxLength * 0.9) {
                        charCount.className = 'text-red-600 font-semibold';
                    } else if (currentLength > maxLength * 0.8) {
                        charCount.className = 'text-yellow-600 font-semibold';
                    } else {
                        charCount.className = 'text-gray-600';
                    }
                }

                // リアルタイム更新
                textarea.addEventListener('input', updateCharCount);
                textarea.addEventListener('paste', function() {
                    setTimeout(updateCharCount, 10);
                });

                // 初期値設定
                updateCharCount();
            });
        </script>
    @endpush
</x-app-layout>
