<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Zero Hunger' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#091E27] text-[#E2E8F0]">
    <nav class="bg-gradient-to-r from-[#165A54] via-[#0E3338] to-[#091E27] border-b border-[#23643D] shadow-lg">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center">
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-2 text-2xl font-bold text-[#91DA73] hover:text-[#7BC55E] transition-colors">
                        <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5zm0 10h7c-.53 4.12-3.28 7.79-7 8.94V12H5V9h7V2.18c3.72 1.15 6.47 4.82 7 8.82h-7v1z" />
                        </svg>
                        Zero Hunger
                    </a>
                </div>

                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-[#E2E8F0] hover:text-[#91DA73] transition-colors">Home</a>

                    @auth
                        @if (auth()->user()->role === 'restaurant')
                            <a href="{{ route('food-items.index') }}"
                                class="text-[#E2E8F0] hover:text-[#91DA73] transition-colors">Makanan
                                Saya</a>
                        @else
                            <a href="{{ route('claims.index') }}"
                                class="text-[#E2E8F0] hover:text-[#91DA73] transition-colors">Klaim
                                Saya</a>
                        @endif

                        <div class="relative group">
                            <button class="flex items-center gap-2 text-[#E2E8F0] hover:text-[#91DA73] transition-colors">
                                {{ auth()->user()->name }}
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div
                                class="absolute right-0 mt-2 w-48 rounded-md bg-[#0E3338] border border-[#165A54] shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full px-4 py-2 text-left text-sm text-[#E2E8F0] hover:bg-[#165A54] hover:text-[#91DA73] transition-colors">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-[#E2E8F0] hover:text-[#91DA73] transition-colors">Login</a>
                        <a href="{{ route('register') }}"
                            class="rounded-md bg-[#91DA73] px-4 py-2 font-semibold text-[#091E27] hover:bg-[#7BC55E] transition-colors">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-md bg-[#165A54] border border-[#91DA73] p-4 text-[#91DA73]">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-md bg-[#3D1616] border border-red-500 p-4 text-red-400">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main>
        {{ $slot }}
    </main>

    <footer class="mt-20 bg-gradient-to-r from-[#091E27] to-[#021C25] border-t border-[#165A54] text-[#E2E8F0]">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="text-center">
                <p>&copy; {{ date('Y') }} Zero Hunger. Berbagi makanan, kurangi limbah.</p>
            </div>
        </div>
    </footer>
</body>

</html>
