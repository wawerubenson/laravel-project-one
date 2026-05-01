<x-layout>

    <x-slot:title>
        Edit Chirp
    </x-slot:title>

    <div class="max-w-2xl mx-auto">

        {{-- Page Header --}}
        <div class="flex items-center gap-3 mt-8 mb-6">
            <a href="/"
               class="p-2 rounded-lg text-stone-500 hover:text-amber-400 hover:bg-stone-800/50 transition-all duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 5l-7 7 7 7"/>
                </svg>
            </a>
            <h1 class="text-3xl font-bold text-white">Edit Chirp</h1>
        </div>

        {{-- Edit Card --}}
        <div class="rounded-2xl shadow-sm border border-stone-800 bg-stone-900/60 p-6 mb-6">

            {{-- Card Header --}}
            <div class="flex items-center gap-2 mb-5">
                <div class="w-4 h-4 bg-amber-400 rounded-sm rotate-12"></div>
                <h2 class="text-lg font-semibold text-stone-300">Update your chirp</h2>
            </div>

            <form action="/chirps/{{ $chirp->id }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Textarea --}}
                <div>
                    <textarea
                        name="message"
                        rows="4"
                        placeholder="What's on your mind?"
                        class="w-full resize-none rounded-xl p-4 text-sm text-stone-200 bg-stone-800/70 border
                               placeholder-stone-600 focus:outline-none focus:ring-2 transition-all duration-200
                               @error('message')
                                   border-red-500/60 focus:ring-red-500/40
                               @else
                                   border-stone-700 focus:ring-amber-400/40 focus:border-amber-400/50
                               @enderror"
                    >{{ old('message', $chirp->message) }}</textarea>

                    {{-- Character hint --}}
                    <p class="text-xs text-stone-600 mt-1.5 text-right">Keep it short and sweet</p>
                </div>

                {{-- Error --}}
                @error('message')
                    <div class="flex items-center gap-2 mt-3 px-3 py-2.5 bg-red-500/10 border border-red-500/30 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4 text-red-400 shrink-0" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span class="text-xs text-red-400">{{ $message }}</span>
                    </div>
                @enderror

                {{-- Actions --}}
                <div class="flex items-center justify-between mt-5">

                    {{-- Cancel --}}
                    <a href="/"
                       class="px-4 py-2 text-sm text-stone-500 hover:text-stone-300 rounded-lg hover:bg-stone-800/50 transition-all duration-150">
                        Cancel
                    </a>

                    {{-- Save --}}
                    <button type="submit"
                            class="flex items-center gap-2 px-5 py-2 bg-amber-400 text-stone-950 text-sm font-medium
                                   rounded-full hover:bg-amber-300 transition-colors duration-200">
                        Save changes
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                    </button>

                </div>
            </form>

        </div>

        {{-- Original chirp preview --}}
        <div class="rounded-xl border border-stone-800/60 bg-stone-900/30 px-5 py-4">
            <p class="text-xs text-stone-600 uppercase tracking-widest mb-2 font-medium">Original</p>
            <p class="text-sm text-stone-500 leading-relaxed italic">"{{ $chirp->message }}"</p>
            <p class="text-xs text-stone-700 mt-2">Posted {{ $chirp->created_at->diffForHumans() }}</p>
        </div>

    </div>

</x-layout>