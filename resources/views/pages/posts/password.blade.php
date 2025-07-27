<x-app-layout>
    <x-slot name="title">パスワード入力</x-slot>

    <div class="px-4 sm:px-0">
        <div class="max-w-md mx-auto">
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-8">
                    <div class="text-center mb-6">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <h2 class="mt-4 text-xl font-semibold text-gray-900">パスワード入力</h2>
                        <p class="mt-2 text-sm text-gray-600">
                            「{{ $post->title }}」を編集するにはパスワードが必要です。
                        </p>
                    </div>

                    <form method="POST" action="{{ route('posts.password.verify', $post->hash) }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                パスワード
                            </label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('password') border-red-500 @enderror"
                                   placeholder="投稿時に設定したパスワードを入力"
                                   required
                                   autofocus>
                            @error('password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col space-y-3">
                            <button type="submit"
                                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v-2L3.257 9.257a6 6 0 018.486-8.486L18 7z" />
                                </svg>
                                認証して編集画面へ
                            </button>

                            <a href="{{ route('posts.show', $post->hash) }}"
                               class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                投稿に戻る
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- パスワードを忘れた場合の案内 -->
            <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">
                            パスワードを忘れた場合
                        </h3>
                        <p class="mt-1 text-sm text-yellow-700">
                            パスワードを忘れた場合、投稿を編集・削除することはできません。投稿時に設定したパスワードを正確に入力してください。
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>