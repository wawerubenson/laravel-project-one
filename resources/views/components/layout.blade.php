<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title . ' - Chirper' : 'Chirper' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }

        .font-display {
            font-family: 'Instrument Serif', serif;
        }

        @keyframes scroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .animate-marquee {
            animation: scroll 20s linear infinite;
        }
    </style>
</head>

<body class="bg-stone-950 text-stone-100 antialiased overflow-x-hidden">

    {{-- Ambient background glow --}}
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-amber-500 opacity-5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/3 right-1/4 w-80 h-80 bg-orange-600 opacity-5 rounded-full blur-3xl"></div>
    </div>

    {{-- Nav --}}
    <nav class="relative z-10 flex items-center justify-between px-8 py-6 max-w-7xl mx-auto">
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 bg-amber-400 rounded-sm rotate-12"></div>
            <span class="font-display text-xl text-stone-100 italic">{{ config('app.name', 'MyApp') }}</span>
        </div>
        <div class="hidden md:flex items-center gap-8 text-sm text-stone-400 font-light">
            <a href="#features" class="hover:text-stone-100 transition-colors duration-200">Features</a>
            <a href="#how" class="hover:text-stone-100 transition-colors duration-200">How it works</a>
            <a href="#pricing" class="hover:text-stone-100 transition-colors duration-200">Pricing</a>
            <a href="#about" class="hover:text-stone-100 transition-colors duration-200">About</a>
            <a href="#contact" class="hover:text-stone-100 transition-colors duration-200">Contact</a>
        </div>
        <div class="flex items-center gap-3">

            @auth
                <span class="text-sm">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="text-sm text-stone-400 hover:text-stone-100 transition-colors duration-200">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="text-sm text-stone-400 hover:text-stone-100 transition-colors duration-200">Sign
                    in</a>

                <a href="{{ route('register') }}"
                    class="text-sm bg-amber-400 text-stone-950 px-4 py-2 rounded-full font-medium hover:bg-amber-300 transition-colors duration-200">
                    Get started
                </a>
            @endauth

        </div>
    </nav>

    @if(session('success'))
        <div class="toast toast-top toast-center">
            <div class="alert alert-success animate-fade-out">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>

        </div>
    @endif

    <main class="py-2">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="relative z-10 border-t border-stone-800 mt-20">
        <div class="max-w-7xl mx-auto px-8 py-12">

            {{-- Top section --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">

                {{-- Brand --}}
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 bg-amber-400 rounded-sm rotate-12"></div>
                        <span
                            class="font-display italic text-stone-300 text-sm font-semibold">{{ config('app.name', 'MyApp') }}</span>
                    </div>
                    <p class="text-stone-500 text-xs leading-relaxed font-light max-w-xs">
                        Crafted with care by <span class="text-amber-400 font-medium">Benson</span>. Built to be fast,
                        clean, and purposeful.
                    </p>
                </div>

                {{-- Quick Links --}}
                <div class="flex flex-col gap-3">
                    <h4 class="text-stone-400 text-xs uppercase tracking-widest font-medium">Navigation</h4>
                    <ul class="space-y-2">
                        @foreach ([['Home', '/'], ['About', '/about'], ['Projects', '/projects'], ['Contact', '/contact']] as [$label, $url])
                            <li>
                                <a href="{{ $url }}"
                                    class="text-stone-500 hover:text-amber-400 text-xs font-light transition-colors duration-200">
                                    {{ $label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Contact / Social --}}
                <div class="flex flex-col gap-3">
                    <h4 class="text-stone-400 text-xs uppercase tracking-widest font-medium">Connect</h4>
                    <ul class="space-y-2">
                        <li>
                            <a href="mailto:hello@benson.dev"
                                class="text-stone-500 hover:text-amber-400 text-xs font-light transition-colors duration-200">
                                hello@benson.dev
                            </a>
                        </li>
                        <li>
                            <a href="https://github.com/benson" target="_blank"
                                class="text-stone-500 hover:text-amber-400 text-xs font-light transition-colors duration-200">
                                GitHub
                            </a>
                        </li>
                        <li>
                            <a href="https://twitter.com/benson" target="_blank"
                                class="text-stone-500 hover:text-amber-400 text-xs font-light transition-colors duration-200">
                                Twitter / X
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            {{-- Divider --}}
            <div class="border-t border-stone-800/60"></div>

            {{-- Bottom bar --}}
            <div class="flex flex-col md:flex-row items-center justify-between gap-3 pt-6">
                <p class="text-stone-600 text-xs font-light">
                    © {{ date('Y') }} <span class="text-stone-500">Benson</span> · {{ config('app.name', 'MyApp') }}.
                    All rights reserved.
                </p>
                <p class="text-stone-700 text-xs font-light italic">
                    Designed & built by Benson
                </p>
            </div>

        </div>
    </footer>

</body>

</html>