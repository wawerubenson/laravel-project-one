<x-layout>

    <x-slot:title>
        Home Feed
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mt-8 text-white">Latest Chirps</h1>

        <div class="rounded-2xl shadow-sm border p-6 my-6">

            <!-- Card Header -->
            <h2 class="text-lg font-semibold text-gray-300 mb-4">
                Create Chirp
            </h2>

            <form action="/chirps" method="POST">
                @csrf

                <!-- Chirp Text -->
                <div>
                    <textarea name="message" rows="3" placeholder="What's on your mind?"
                        class="w-full resize-none border rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none @error('message') border-red-500 textarea-error @enderror">{{ old('message') }}</textarea>
                </div>

                @error('message')
                    <div class="label">
                        <span class="label-text-alt text-error">
                            {{ $message }}
                        </span>
                    </div>
                @enderror

                <!-- Actions -->
                <div class="flex justify-end mt-4">
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition cursor-pointer">
                        Chirp <i class="bi bi-bird"></i>
                    </button>
                </div>
            </form>

        </div>

        @forelse ($chirps as $chirp)
            <x-chirp :chirp="$chirp" />
        @empty
            <div
                class="flex flex-col items-center justify-center text-center mt-16 p-10 border border-dashed rounded-2xl bg-gray-50">

                <!-- Icon -->
                <div class="bg-blue-100 text-blue-600 p-4 rounded-full mb-4">
                    <i class="fas fa-feather-alt text-2xl"></i>
                </div>

                <!-- Title -->
                <h2 class="text-xl font-semibold text-gray-800">
                    No chirps yet
                </h2>

                <!-- Description -->
                <p class="text-gray-500 mt-2 max-w-sm">
                    Looks like the feed is quiet... be the first to share something!
                </p>

                <!-- CTA -->
                <a href="#"
                    class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-plus"></i>
                    Create Chirp
                </a>
            </div>
        @endforelse
    </div>
</x-layout>