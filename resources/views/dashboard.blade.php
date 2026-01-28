<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome Card --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-2">
                    👋 Selamat datang, {{ auth()->user()->name }}
                </h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Kamu sudah login dan siap melanjutkan perjalanan belajar <strong>Laravel</strong>.
                </p>

                <div class="mt-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                        Membership {{ auth()->user()->membership_type }}
                    </span>
                </div>
            </div>

            {{-- Laravel Overview --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6">
                <h4 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-3">
                    ⚡ Tentang Laravel
                </h4>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Laravel adalah framework PHP modern yang membantu developer membangun aplikasi
                    web dengan cepat, rapi, dan aman. Laravel menyediakan fitur seperti
                    <strong>MVC</strong>, <strong>Eloquent ORM</strong>, <strong>Routing</strong>,
                    dan <strong>Blade Template</strong>.
                </p>
            </div>

            {{-- Quick Access --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Articles --}}
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6 hover:shadow-md transition">
                    <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">
                        📖 Artikel Laravel
                    </h4>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">
                        Pelajari konsep Laravel melalui artikel yang ringkas dan mudah dipahami.
                    </p>
                    <a href="{{ route('articles') }}"
                       class="inline-flex items-center text-blue-600 dark:text-blue-400 font-medium hover:underline">
                        Lihat Artikel →
                    </a>
                </div>

                {{-- Videos --}}
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6 hover:shadow-md transition">
                    <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">
                        🎬 Video Tutorial
                    </h4>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">
                        Ikuti video tutorial Laravel step-by-step secara praktis.
                    </p>
                    <a href="{{ route('videos') }}"
                       class="inline-flex items-center text-blue-600 dark:text-blue-400 font-medium hover:underline">
                        Tonton Video →
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
