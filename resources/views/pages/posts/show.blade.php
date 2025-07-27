<x-app-layout>
    <x-slot name="title">{{ $post->title }}</x-slot>

    <div class="px-4 sm:px-0">
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $post->title }}</h1>
                    <div class="mt-2 text-sm text-gray-500">
                        作成日: {{ $post->created_at->format('Y年m月d日 H:i') }}
                        @if ($post->updated_at != $post->created_at)
                            | 更新日: {{ $post->updated_at->format('Y年m月d日 H:i') }}
                        @endif
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('posts.password', $post->hash) }}"
                       class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        編集
                    </a>
                </div>
            </div>

            @if ($post->description)
                <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-blue-800">{{ $post->description }}</p>
                </div>
            @endif

            @if ($post->tag)
                <div class="mb-6 flex flex-wrap gap-2">
                    @foreach (explode(',', $post->tag) as $tag)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            {{ trim($tag) }}
                        </span>
                    @endforeach
                </div>
            @endif

            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-6">
                    <div class="markdown-content prose max-w-none">
                        {!! $post->detail_html !!}
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('posts.index') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    一覧に戻る
                </a>
            </div>
        </div>
    </div>
</x-app-layout>