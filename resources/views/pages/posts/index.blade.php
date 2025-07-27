<x-app-layout>
    <x-slot name="title">投稿一覧</x-slot>

    <div class="px-4 sm:px-0">
        <!-- 検索フォーム -->
        <div class="mb-6">
            <form method="GET" action="{{ route('posts.index') }}" class="flex items-center gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ old('search', request('search')) }}"
                    placeholder="タイトル・タグで検索..."
                    class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('search') border-red-500 @enderror"
                    maxlength="100"
                >
                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    検索
                </button>
                @if(request('search'))
                    <a href="{{ route('posts.index') }}"
                       class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        リセット
                    </a>
                @endif
            </form>

            @error('search')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @if(request('search'))
                <p class="mt-2 text-sm text-gray-600">
                    「{{ e(request('search')) }}」の検索結果: {{ $posts->total() }}件
                </p>
            @endif
        </div>

        @if ($posts->count() > 0)
            <div class="space-y-4">
                @foreach ($posts as $post)
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="px-6 py-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                <a href="{{ route('posts.show', $post->hash) }}"
                                   class="hover:text-blue-600 transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            @if ($post->description)
                                <p class="text-gray-600 mb-3">{{ $post->description }}</p>
                            @endif
                            @if ($post->tag)
                                <div class="flex flex-wrap gap-2 mb-3">
                                    @foreach (explode(',', $post->tag) as $tag)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ trim($tag) }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                            <div class="text-sm text-gray-500">
                                作成日: {{ $post->created_at->format('Y年m月d日 H:i') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">
                    @if(request('search'))
                        検索結果が見つかりませんでした
                    @else
                        まだ投稿がありません
                    @endif
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    @if(request('search'))
                        別のキーワードで検索してみてください
                    @else
                        最初の投稿を作成してみましょう
                    @endif
                </p>
                <div class="mt-6">
                    <a href="{{ route('posts.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @if(request('search'))
                            新規投稿を作成
                        @else
                            最初の投稿を作成
                        @endif
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>