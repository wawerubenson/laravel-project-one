<x-layout>

    <x-slot:title>Sign In</x-slot:title>

    <div class="min-h-[80vh] flex items-center justify-center px-4">
        <div class="w-full max-w-md">

            {{-- Brand mark --}}
            <div class="flex flex-col items-center mb-8">
                <div class="w-10 h-10 bg-amber-400 rounded-md rotate-12 mb-4 shadow-lg shadow-amber-400/20"></div>
                <h1 class="text-2xl font-bold text-stone-100 tracking-tight">Welcome back</h1>
                <p class="text-stone-500 text-sm mt-1 font-light">Sign in to continue chirping</p>
            </div>

            {{-- Card --}}
            <div class="bg-stone-900/60 border border-stone-800 rounded-2xl p-8 shadow-xl">

                {{-- Session errors --}}
                @if ($errors->any())
                    <div class="flex items-start gap-2 mb-5 px-4 py-3 bg-red-500/10 border border-red-500/30 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4 text-red-400 mt-0.5 shrink-0" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <ul class="text-xs text-red-400 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/login" method="POST" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs text-stone-400 font-medium mb-1.5 uppercase tracking-widest">
                            Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            autofocus
                            class="w-full px-4 py-3 rounded-xl bg-stone-800/70 border text-sm text-stone-200 placeholder-stone-600
                                   focus:outline-none focus:ring-2 transition-all duration-200
                                   @error('email') border-red-500/60 focus:ring-red-500/30 @else border-stone-700 focus:ring-amber-400/40 focus:border-amber-400/50 @enderror"
                        >
                        @error('email')
                            <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs text-stone-400 font-medium uppercase tracking-widest">
                                Password
                            </label>
                            @if (Route::has('password.request'))
                                <a href=""
                                   class="text-xs text-amber-400/70 hover:text-amber-400 transition-colors duration-150">
                                    Forgot password?
                                </a>
                            @endif
                        </div>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            class="w-full px-4 py-3 rounded-xl bg-stone-800/70 border text-sm text-stone-200 placeholder-stone-600
                                   focus:outline-none focus:ring-2 transition-all duration-200
                                   @error('password') border-red-500/60 focus:ring-red-500/30 @else border-stone-700 focus:ring-amber-400/40 focus:border-amber-400/50 @enderror"
                        >
                        @error('password')
                            <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember me --}}
                    <div class="flex items-center gap-2.5">
                        <input type="checkbox" id="remember" name="remember"
                               class="w-4 h-4 rounded border-stone-600 bg-stone-800 accent-amber-400 cursor-pointer">
                        <label for="remember" class="text-sm text-stone-500 font-light cursor-pointer select-none">
                            Remember me
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            class="w-full py-3 bg-amber-400 text-stone-950 text-sm font-semibold rounded-full
                                   hover:bg-amber-300 active:scale-[0.98] transition-all duration-200 mt-2">
                        Sign in
                    </button>

                </form>

            </div>

            {{-- Register link --}}
            @if (Route::has('register'))
                <p class="text-center text-stone-600 text-sm mt-6 font-light">
                    Don't have an account?
                    <a href="/register" class="text-amber-400 hover:text-amber-300 transition-colors duration-150 ml-1">
                        Create one
                    </a>
                </p>
            @endif

        </div>
    </div>

</x-layout>