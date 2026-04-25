<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'MyApp') }}</title>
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
        </div>
        <div class="flex items-center gap-3">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="text-sm text-stone-300 hover:text-white transition-colors">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="text-sm text-stone-400 hover:text-stone-100 transition-colors duration-200">Sign in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="text-sm bg-amber-400 text-stone-950 px-4 py-2 rounded-full font-medium hover:bg-amber-300 transition-colors duration-200">
                            Get started
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    {{-- Hero --}}
    <section class="relative z-10 max-w-7xl mx-auto px-8 pt-24 pb-32">
        <div class="max-w-4xl">

            {{-- Badge --}}
            <div
                class="inline-flex items-center gap-2 border border-stone-800 bg-stone-900 rounded-full px-4 py-1.5 mb-10">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                <span class="text-xs text-stone-400 tracking-wide uppercase font-medium">Now in public beta</span>
            </div>

            {{-- Headline --}}
            <h1 class="font-display text-6xl md:text-8xl leading-none text-stone-100 mb-6">
                Build something<br>
                <span class="italic text-amber-400">remarkable.</span>
            </h1>

            <p class="text-lg text-stone-400 font-light max-w-xl leading-relaxed mb-10">
                The modern foundation for your next great idea. Beautifully crafted, effortlessly scalable, ready for
                whatever comes next.
            </p>

            <div class="flex flex-col sm:flex-row items-start gap-4">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center gap-2 bg-amber-400 text-stone-950 font-medium px-7 py-3.5 rounded-full hover:bg-amber-300 transition-all duration-200">
                        Start for free
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                @endif
                <a href="#how"
                    class="inline-flex items-center gap-2 text-stone-400 hover:text-stone-100 transition-colors duration-200 px-2 py-3.5 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    See how it works
                </a>
            </div>
        </div>

        {{-- Floating stat cards --}}
        <div class="absolute right-8 top-32 hidden lg:flex flex-col gap-4">
            <div class="bg-stone-900 border border-stone-800 rounded-2xl p-5 w-52">
                <p class="text-3xl font-display italic text-stone-100">12k+</p>
                <p class="text-xs text-stone-500 mt-1">Active users this month</p>
            </div>
            <div class="bg-stone-900 border border-stone-800 rounded-2xl p-5 w-52 ml-8">
                <p class="text-3xl font-display italic text-amber-400">99.9%</p>
                <p class="text-xs text-stone-500 mt-1">Uptime guaranteed</p>
            </div>
        </div>
    </section>

    {{-- Marquee divider --}}
    <div class="border-y border-stone-800 bg-stone-900 py-4 overflow-hidden relative z-10">
        <div class="flex gap-12 animate-marquee whitespace-nowrap w-max">
            @foreach(['Laravel', 'Tailwind CSS', 'Livewire', 'Alpine.js', 'Vite', 'Eloquent ORM', 'Blade Templates', 'Artisan CLI', 'Laravel', 'Tailwind CSS', 'Livewire', 'Alpine.js', 'Vite', 'Eloquent ORM', 'Blade Templates', 'Artisan CLI'] as $tech)
                <span class="text-sm text-stone-500 font-light tracking-widest uppercase">{{ $tech }}</span>
                <span class="text-stone-700">·</span>
            @endforeach
        </div>
    </div>

    {{-- Features --}}
    <section id="features" class="relative z-10 max-w-7xl mx-auto px-8 py-28">
        <div class="grid md:grid-cols-2 gap-16 items-center mb-24">
            <div>
                <p class="text-xs text-amber-400 tracking-widest uppercase mb-4 font-medium">What you get</p>
                <h2 class="font-display text-5xl text-stone-100 leading-tight italic mb-6">
                    Everything you need.<br>Nothing you don't.
                </h2>
                <p class="text-stone-400 font-light leading-relaxed">
                    We've made every hard decision so you don't have to. Focus entirely on building what makes your
                    product special.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                @php
                    $features = [
                        ['icon' => '⚡', 'title' => 'Blazing Fast', 'desc' => 'Optimized from the ground up for performance.'],
                        ['icon' => '🔒', 'title' => 'Secure by Default', 'desc' => 'Built-in auth, CSRF, and XSS protection.'],
                        ['icon' => '🧩', 'title' => 'Modular', 'desc' => 'Add only what your project actually needs.'],
                        ['icon' => '📦', 'title' => 'Ready to Ship', 'desc' => 'Deploy in minutes, not days.'],
                    ];
                @endphp
                @foreach($features as $f)
                    <div
                        class="bg-stone-900 border border-stone-800 rounded-2xl p-6 hover:border-stone-700 transition-colors duration-300">
                        <div class="text-2xl mb-3">{{ $f['icon'] }}</div>
                        <h3 class="text-stone-100 font-medium text-sm mb-1">{{ $f['title'] }}</h3>
                        <p class="text-stone-500 text-xs leading-relaxed font-light">{{ $f['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section id="how" class="relative z-10 bg-stone-900 border-y border-stone-800 py-28">
        <div class="max-w-7xl mx-auto px-8">
            <p class="text-xs text-amber-400 tracking-widest uppercase mb-4 font-medium text-center">The process</p>
            <h2 class="font-display text-5xl text-stone-100 text-center italic mb-16">Three steps to launch</h2>
            <div class="grid md:grid-cols-3 gap-8">
                @php
                    $steps = [
                        ['num' => '01', 'title' => 'Create your account', 'desc' => 'Sign up in seconds. No credit card required to get started.'],
                        ['num' => '02', 'title' => 'Set up your project', 'desc' => 'Follow our guided setup and have your app running locally in minutes.'],
                        ['num' => '03', 'title' => 'Ship to the world', 'desc' => 'Deploy with confidence using our one-click production pipeline.'],
                    ];
                @endphp
                @foreach($steps as $step)
                    <div class="relative">
                        <p class="font-display text-8xl text-stone-800 leading-none italic mb-4">{{ $step['num'] }}</p>
                        <h3 class="text-stone-100 font-medium mb-3">{{ $step['title'] }}</h3>
                        <p class="text-stone-500 font-light text-sm leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="relative z-10 max-w-7xl mx-auto px-8 py-28 text-center">
        <div class="max-w-2xl mx-auto">
            <h2 class="font-display text-6xl text-stone-100 italic leading-tight mb-6">
                Ready to begin?
            </h2>
            <p class="text-stone-400 font-light mb-10 leading-relaxed">
                Join thousands of developers who chose to build on a solid foundation.
            </p>
            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                    class="inline-flex items-center gap-2 bg-amber-400 text-stone-950 font-medium px-8 py-4 rounded-full hover:bg-amber-300 transition-all duration-200 text-sm">
                    Create your free account
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            @endif
        </div>
    </section>

    {{-- Footer --}}
    <footer
        class="relative z-10 border-t border-stone-800 py-10 px-8 max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <div class="w-5 h-5 bg-amber-400 rounded-sm rotate-12"></div>
            <span class="font-display italic text-stone-400 text-sm">{{ config('app.name', 'MyApp') }}</span>
        </div>
        <p class="text-stone-600 text-xs font-light">© {{ date('Y') }} {{ config('app.name', 'MyApp') }}. All rights
            reserved.</p>
    </footer>

</body>

</html>