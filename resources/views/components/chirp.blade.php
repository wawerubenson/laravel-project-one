@props(['chirp'])

<div class="card bg-base-100 shadow">
    <div class="card-body">
        <div class="flex space-x-3 group px-4 py-3 rounded-xl hover:bg-stone-800/40 transition-colors duration-200">

            {{-- Avatar --}}
            @if($chirp->user)
                <div class="shrink-0">
                    <img src="https://avatars.laravel.cloud/{{ urlencode($chirp->user->email) }}"
                        alt="{{ $chirp->user->name }}"
                        class="size-10 rounded-full ring-2 ring-stone-700 group-hover:ring-amber-400/50 transition-all duration-200 object-cover">
                </div>
            @else
                <div class="shrink-0">
                    <img src="https://avatars.laravel.cloud/f61123d5-0b27-434c-a4ae-c653c7fc9ed6?vibe=stealth"
                        alt="Anonymous user" class="size-10 rounded-full ring-2 ring-stone-700 object-cover">
                </div>
            @endif

            {{-- Content --}}
            <div class="min-w-0 flex-1">

                {{-- Meta row --}}
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-sm font-semibold text-stone-200">
                            {{ $chirp->user ? $chirp->user->name : 'Anonymous' }}
                        </span>
                        <span class="text-stone-600 text-xs">•</span>
                        <span class="text-xs text-stone-500 font-light">
                            {{ $chirp->created_at->diffForHumans() }}
                        </span>
                    </div>

                    {{-- Actions (only for chirp owner) --}}
                    <div
                        class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200">

                        @can('update', $chirp)

                            {{-- Edit --}}
                            <a href="/chirps/{{ $chirp->id }}/edit" title="Edit"
                                class="p-1.5 rounded-lg text-stone-500 hover:text-amber-400 hover:bg-stone-700/50 transition-all duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                </svg>
                            </a>

                            {{-- Delete --}}
                            <form action="/chirps/{{ $chirp->id }}" method="POST"
                                onsubmit="return confirm('Delete this chirp?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Delete"
                                    class="p-1.5 rounded-lg text-stone-500 hover:text-red-400 hover:bg-red-400/10 transition-all duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                        <path d="M10 11v6M14 11v6" />
                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                                    </svg>
                                </button>
                            </form>

                        @endcan

                    </div>

                </div>

                {{-- Message --}}
                <p class="mt-1 text-sm text-stone-400 leading-relaxed break-words">
                    {{ $chirp->message }}
                </p>

            </div>
        </div>

    </div>
</div>