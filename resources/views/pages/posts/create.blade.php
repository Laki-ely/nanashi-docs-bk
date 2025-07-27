<x-app-layout>
    <x-slot name="title">新規投稿作成</x-slot>

    <div class="px-4 sm:px-0">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">新規投稿作成</h1>

            <form method="POST" action="{{ route('posts.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">
                        タイトル <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('title') border-red-500 @enderror"
                        required>
                    @error('title')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">概要</label>
                    <textarea id="description" name="description" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tag" class="block text-sm font-medium text-gray-700">タグ</label>
                    <input type="text" id="tag" name="tag" value="{{ old('tag') }}"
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
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 font-mono"
                        required></textarea>

                    <!-- 文字数カウント表示 -->
                    <div class="mt-2 flex justify-between items-center">
                        <p class="text-sm text-gray-500">Markdown記法で記述できます。最大100,000文字</p>
                        <div class="text-sm">
                            <span id="charCount" class="text-gray-600">0</span>
                            <span class="text-gray-400"> / 100,000文字</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="is_open" name="is_open" value="1"
                        {{ old('is_open', true) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <label for="is_open" class="ml-2 block text-sm text-gray-700">
                        一覧画面に表示する
                    </label>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        パスワード <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="password" name="password"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('password') border-red-500 @enderror"
                        required>
                    <p class="mt-2 text-sm text-gray-500">編集・削除時に必要になります</p>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 利用規約同意チェック -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <input type="checkbox" id="agree_terms" name="agree_terms" value="1"
                            {{ old('agree_terms') ? 'checked' : '' }}
                            class="mt-1 rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('agree_terms') border-red-500 @enderror"
                            required>
                        <label for="agree_terms" class="ml-3 block text-sm text-gray-700">
                            <button type="button" onclick="openTermsModal()"
                                class="text-blue-600 hover:text-blue-800 underline">利用規約</button>に同意する <span
                                class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('agree_terms')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-xs text-gray-500">
                        投稿前に必ず利用規約をお読みください。不適切な内容の投稿は予告なく削除される場合があります。
                    </p>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('posts.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        戻る
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        作成する
                    </button>
                </div>
            </form>

            <!-- Markdownガイド -->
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
                        <div>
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
    </div>

    <!-- 利用規約モーダル -->
    <div id="termsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div
            class="relative top-16 mx-auto p-4 border w-11/12 sm:w-3/4 md:w-2/3 lg:w-1/2 xl:w-2/5 shadow-lg rounded-md bg-white max-w-2xl">
            <div class="mt-2">
                <!-- モーダルヘッダー -->
                <div class="flex justify-between items-center pb-3 border-b">
                    <h3 class="text-lg font-medium text-gray-900">利用規約</h3>
                    <button type="button" onclick="closeTermsModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- モーダルコンテンツ -->
                <div class="mt-3 max-h-80 overflow-y-auto">
                    <div class="prose prose-sm max-w-none">
                        <h4 class="text-sm font-semibold text-gray-900 mb-2">第1条（適用）</h4>
                        <p class="text-xs text-gray-700 mb-3">
                            本規約は、ナナシドキュメント（以下「本サービス」）の利用条件を定めるものです。
                            本サービスを利用される方（以下「利用者」）は、本規約に同意したものとみなします。
                        </p>

                        <h4 class="text-sm font-semibold text-gray-900 mb-2">第2条（利用登録）</h4>
                        <p class="text-xs text-gray-700 mb-3">
                            本サービスは登録不要でご利用いただけます。
                            投稿に際しては、パスワードの設定が必要です。
                        </p>

                        <h4 class="text-sm font-semibold text-gray-900 mb-2">第3条（禁止事項）</h4>
                        <p class="text-xs text-gray-700 mb-1">利用者は、本サービスの利用にあたり、以下の行為をしてはなりません：</p>
                        <ul class="text-xs text-gray-700 mb-3 list-disc list-inside space-y-1">
                            <li>法令または公序良俗に違反する行為</li>
                            <li>犯罪行為に関連する行為</li>
                            <li>他者の知的財産権、肖像権、プライバシー等の権利を侵害する行為</li>
                            <li>他者を誹謗中傷し、または名誉を損なう行為</li>
                            <li>わいせつな表現を含む行為</li>
                            <li>差別的表現を含む行為</li>
                            <li>宗教的・政治的な宣伝を目的とする行為</li>
                            <li>商業的な宣伝・広告を目的とする行為</li>
                            <li>その他、運営者が不適切と判断する行為</li>
                        </ul>

                        <h4 class="text-sm font-semibold text-gray-900 mb-2">第4条（投稿内容の削除）</h4>
                        <p class="text-xs text-gray-700 mb-3">
                            運営者は、利用者の投稿が禁止事項に該当すると判断した場合、
                            事前の通知なく当該投稿を削除することができます。
                        </p>

                        <h4 class="text-sm font-semibold text-gray-900 mb-2">第5条（免責事項）</h4>
                        <p class="text-xs text-gray-700 mb-3">
                            運営者は、本サービスに投稿された内容について一切の責任を負いません。
                            利用者が本サービスを利用することで被った損害について、運営者は責任を負いません。
                        </p>

                        <h4 class="text-sm font-semibold text-gray-900 mb-2">第6条（規約の変更）</h4>
                        <p class="text-xs text-gray-700 mb-3">
                            運営者は、必要に応じて本規約を変更することができます。
                            変更後の利用により、変更に同意したものとみなします。
                        </p>

                        <h4 class="text-sm font-semibold text-gray-900 mb-2">第7条（準拠法・裁判管轄）</h4>
                        <p class="text-xs text-gray-700 mb-3">
                            本規約の解釈にあたっては、日本法を準拠法とします。
                            本サービスに関して紛争が生じた場合には、運営者の所在地を管轄する裁判所を専属的合意管轄とします。
                        </p>

                        <p class="text-xs text-gray-500 mt-4">
                            最終更新日：2025年1月1日
                        </p>
                    </div>
                </div>

                <!-- モーダルフッター -->
                <div class="flex justify-end pt-3 border-t mt-3 space-x-2">
                    <button type="button" onclick="acceptTerms()"
                        class="px-3 py-2 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700">
                        同意して閉じる
                    </button>
                    <button type="button" onclick="closeTermsModal()"
                        class="px-3 py-2 bg-gray-300 text-gray-700 text-xs font-medium rounded-md hover:bg-gray-400">
                        閉じる
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.getElementById('detail');
            const charCount = document.getElementById('charCount');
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
                // ペースト後に少し遅延してカウント更新
                setTimeout(updateCharCount, 10);
            });

            // 初期値設定
            updateCharCount();
        });

        function openTermsModal() {
            document.getElementById('termsModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeTermsModal() {
            document.getElementById('termsModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function acceptTerms() {
            document.getElementById('agree_terms').checked = true;
            closeTermsModal();
        }

        // モーダル外クリックで閉じる
        document.getElementById('termsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeTermsModal();
            }
        });

        // Escキーで閉じる
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeTermsModal();
            }
        });
    </script>
</x-app-layout>
