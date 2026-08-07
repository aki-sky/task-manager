<<<<<<< HEAD
<x-app-layout>
    <div class="max-w-md mx-auto">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">新規登録</h2>

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">名前</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">メールアドレス</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">パスワード</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">パスワード（確認）</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition">
                    登録
                </button>
            </form>

            <p class="text-center text-sm text-gray-600 mt-4">
                すでにアカウントをお持ちの方は<a href="{{ route('login') }}" class="text-blue-600 hover:underline">ログイン</a>
            </p>
        </div>
    </div>
</x-app-layout>
=======
<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center py-6 px-4">
        <div class="w-full max-w-md">
            <h1 class="text-3xl font-serif text-amber-900 text-center mb-6">{{ __('Register') }}</h1>
            <div class="bg-white rounded-lg shadow-sm">
                <form method="POST" action="{{ route('register') }}" class="px-8 py-8" novalidate>
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block font-medium text-sm text-amber-900">
                            {{ __('お名前') }}
                        </label>
                        <input id="name"
                            class="block mt-1 w-full border-gray-200 bg-gray-50 text-gray-900 placeholder-gray-300 focus:border-amber-500 focus:ring-amber-500 rounded-md shadow-sm px-3 py-2"
                            type="text" name="name" value="{{ old('name') }}" placeholder="山田 太郎" required
                            autofocus />
                        @if ($errors->get('name'))
                            <ul class="text-sm text-red-600 space-y-1 mt-2">
                                @foreach ((array) $errors->get('name') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <!-- Email Address -->
                    <div class="mt-4">
                        <label for="email" class="block font-medium text-sm text-amber-900">
                            {{ __('メールアドレス') }}
                        </label>
                        <input id="email"
                            class="block mt-1 w-full border-gray-200 bg-gray-50 text-gray-900 placeholder-gray-300 focus:border-amber-500 focus:ring-amber-500 rounded-md shadow-sm px-3 py-2"
                            type="email" name="email" value="{{ old('email') }}" placeholder="email@example.com"
                            required />
                        @if ($errors->get('email'))
                            <ul class="text-sm text-red-600 space-y-1 mt-2">
                                @foreach ((array) $errors->get('email') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <!-- Password -->
                    <div class="mt-4">
                        <label for="password" class="block font-medium text-sm text-amber-900">
                            {{ __('パスワード') }}
                        </label>
                        <input id="password"
                            class="block mt-1 w-full border-gray-200 bg-gray-50 text-gray-900 placeholder-gray-300 focus:border-amber-500 focus:ring-amber-500 rounded-md shadow-sm px-3 py-2"
                            type="password" name="password" placeholder="password" required />
                        @if ($errors->get('password'))
                            <ul class="text-sm text-red-600 space-y-1 mt-2">
                                @foreach ((array) $errors->get('password') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <!-- Confirm Password -->
                    <div class="mt-4">
                        <label for="password_confirmation" class="block font-medium text-sm text-amber-900">
                            {{ __('パスワード確認') }}
                        </label>
                        <input id="password_confirmation"
                            class="block mt-1 w-full border-gray-200 bg-gray-50 text-gray-900 placeholder-gray-300 focus:border-amber-500 focus:ring-amber-500 rounded-md shadow-sm px-3 py-2"
                            type="password" name="password_confirmation" placeholder="password" required />
                    </div>

                    <div class="flex items-center justify-center mt-6">
                        <button type="submit"
                            class="inline-flex items-center px-6 py-2 bg-[#82746a] hover:bg-[#6b5f57] focus:bg-[#6b5f57] active:bg-[#5a4f47] border border-transparent rounded-md font-semibold text-sm text-white focus:outline-none focus:ring-2 focus:ring-[#82746a] focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-25">
                            {{ __('登録') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
>>>>>>> 12db387 (Initial commit)
