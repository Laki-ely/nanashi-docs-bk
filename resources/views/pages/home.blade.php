<x-app-layout>
    <x-slot name="title">ホーム</x-slot>

    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <!-- メインコンテンツ -->
            <div class="text-center">
                <!-- タイトル -->
                <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-8">
                    ナナシドキュメント
                </h1>

                <!-- 説明文 -->
                <div class="max-w-4xl mx-auto mb-12">
                    <p class="text-lg sm:text-xl text-gray-700 leading-relaxed mb-6">
                        ナナシドキュメントは匿名かつログイン不要でドキュメントを作成できるサイトです。<br>
                        備忘録や独り言を公開したり、家族や友人との旅行計画を非公開で共有したり。使い方はさまざまです。
                    </p>

                    <p class="text-base sm:text-lg text-gray-600 leading-relaxed">
                        マークダウン形式を使用できるため、<strong>見出しや箇条書き、コードブロックなど</strong>を簡単に記述でき、
                        読みやすく整理されたドキュメントを素早く作成できます。
                        プレーンテキストで書けるので、他のエディタからの移行も簡単です。
                    </p>
                </div>

                <!-- アクションボタン -->
                <div class="flex flex-col sm:flex-row gap-6 justify-center items-center mb-16">
                    <a href="{{ route('posts.create') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center px-10 py-5 bg-blue-600 text-white text-base sm:text-lg font-semibold rounded-lg hover:bg-blue-700 transition-colors shadow-lg">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        新しいドキュメントを作成
                    </a>

                    <a href="{{ route('posts.index') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center px-10 py-5 bg-white text-gray-700 text-base sm:text-lg font-semibold rounded-lg hover:bg-gray-50 transition-colors shadow-lg border border-gray-200">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        ドキュメント一覧を見る
                    </a>
                </div>

                <!-- 特徴説明 -->
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                    <div class="bg-white rounded-lg p-8 shadow-md">
                        <div class="w-14 h-14 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-6">
                            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">簡単・匿名</h3>
                        <p class="text-gray-600 leading-relaxed">
                            ログイン不要で誰でも簡単にドキュメントを作成できます。
                            個人情報の登録は一切必要ありません。
                        </p>
                    </div>

                    <div class="bg-white rounded-lg p-8 shadow-md">
                        <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-6">
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">マークダウン対応</h3>
                        <p class="text-gray-600 leading-relaxed">
                            見出し、リスト、コードブロックなど、マークダウン記法で
                            美しく整理されたドキュメントを作成できます。
                        </p>
                    </div>

                    <div class="bg-white rounded-lg p-8 shadow-md sm:col-span-2 lg:col-span-1">
                        <div class="w-14 h-14 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-6">
                            <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">公開・非公開選択</h3>
                        <p class="text-gray-600 leading-relaxed">
                            ドキュメントを一般公開するか、URLを知る人だけが
                            アクセスできる非公開にするか選択できます。
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>