@props(['title' => 'Zero Hunger'])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-[#021C25] text-[#E2E8F0]">
    <nav class="bg-[#0E3338] shadow-lg border-b border-[#165A54]" x-data="{ mobileMenuOpen: false }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-2 text-xl font-bold text-[#91DA73] sm:text-2xl">
                        <svg class="h-7 w-7 sm:h-8 sm:w-8" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5zm0 10h7c-.53 4.12-3.28 7.79-7 8.94V12H5V9h7V2.18c3.72 1.15 6.47 4.82 7 8.82h-7v1z" />
                        </svg>
                        <span class="sm:inline">Zero Hunger</span>
                        <span class="sm:hidden">ZH</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex md:items-center md:gap-6">
                    <a href="{{ route('home') }}" class="text-[#E2E8F0] hover:text-[#91DA73] transition-colors">Home</a>

                    @auth
                        @if (auth()->user()->role === 'restaurant')
                            <a href="{{ route('food-items.index') }}"
                                class="text-[#E2E8F0] hover:text-[#91DA73] transition-colors">Makanan
                                Saya</a>
                            <a href="{{ route('claims.incoming') }}"
                                class="text-[#E2E8F0] hover:text-[#91DA73] transition-colors">Klaim
                                Masuk</a>
                        @else
                            <a href="{{ route('claims.index') }}"
                                class="text-[#E2E8F0] hover:text-[#91DA73] transition-colors">Klaim
                                Saya</a>
                        @endif

                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open"
                                class="flex items-center gap-2 text-[#E2E8F0] hover:text-[#91DA73] transition-colors">
                                {{ auth()->user()->name }}
                                <svg class="h-4 w-4 transition-transform" :class="{ 'rotate-180': open }" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-48 rounded-md bg-[#053A3D] shadow-lg ring-1 ring-[#165A54]"
                                style="display: none;">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full px-4 py-2 text-left text-sm text-[#E2E8F0] hover:bg-[#165A54] rounded-md transition-colors">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-[#E2E8F0] hover:text-[#91DA73] transition-colors">Login</a>
                        <a href="{{ route('register') }}"
                            class="rounded-md bg-[#91DA73] px-4 py-2 text-[#021C25] font-semibold hover:bg-[#69B437] transition-colors">Daftar</a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                        class="inline-flex items-center justify-center rounded-md p-2 text-[#E2E8F0] hover:bg-[#165A54] hover:text-[#91DA73] focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#91DA73] transition-colors">
                        <span class="sr-only">Open main menu</span>
                        <!-- Icon hamburger -->
                        <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <!-- Icon close -->
                        <svg x-show="mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-1" class="md:hidden border-t border-[#165A54] bg-[#0E3338]"
            style="display: none;">
            <div class="space-y-1 px-4 pb-3 pt-2">
                <a href="{{ route('home') }}"
                    class="block rounded-md px-3 py-2 text-base font-medium text-[#E2E8F0] hover:bg-[#165A54] hover:text-[#91DA73] transition-colors">Home</a>

                @auth
                    @if (auth()->user()->role === 'restaurant')
                        <a href="{{ route('food-items.index') }}"
                            class="block rounded-md px-3 py-2 text-base font-medium text-[#E2E8F0] hover:bg-[#165A54] hover:text-[#91DA73] transition-colors">Makanan
                            Saya</a>
                        <a href="{{ route('claims.incoming') }}"
                            class="block rounded-md px-3 py-2 text-base font-medium text-[#E2E8F0] hover:bg-[#165A54] hover:text-[#91DA73] transition-colors">Klaim
                            Masuk</a>
                    @else
                        <a href="{{ route('claims.index') }}"
                            class="block rounded-md px-3 py-2 text-base font-medium text-[#E2E8F0] hover:bg-[#165A54] hover:text-[#91DA73] transition-colors">Klaim
                            Saya</a>
                    @endif

                    <div class="border-t border-[#165A54] pt-2 mt-2">
                        <div class="px-3 py-2 text-sm font-medium text-[#23643D]">
                            {{ auth()->user()->name }}
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full text-left rounded-md px-3 py-2 text-base font-medium text-[#91DA73] hover:bg-[#165A54] transition-colors">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-[#E2E8F0] hover:bg-[#165A54] hover:text-[#91DA73] transition-colors">Login</a>
                    <a href="{{ route('register') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium bg-[#91DA73] text-[#021C25] font-semibold hover:bg-[#69B437] transition-colors">Daftar</a>
                @endauth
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
            <div class="rounded-md bg-[#4A1616] border border-[#EF4444] p-4 text-[#FCA5A5]">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main>
        {{ $slot }}
    </main>

    <footer class="mt-20 bg-[#091E27] border-t border-[#165A54] text-[#E2E8F0]">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="text-center">
                <p>&copy; {{ date('Y') }} Zero Hunger. Berbagi makanan, kurangi limbah.</p>
            </div>
        </div>
    </footer>
</body>

</html>
