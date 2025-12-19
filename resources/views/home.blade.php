<x-layout title="Zero Hunger - Berbagi Makanan">
    <section
        class="bg-gradient-to-br from-[#165A54] via-[#0E3338] to-[#091E27] py-20 border-b border-[#23643D] overflow-hidden">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
                <h1 x-show="show" x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 -translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                    class="text-5xl font-bold text-[#FFFFFF]">
                    Berbagi Makanan, Kurangi Limbah
                </h1>
                <p x-show="show" x-transition:enter="transition ease-out duration-700 delay-200"
                    x-transition:enter-start="opacity-0 -translate-y-4"
                    x-transition:enter-end="opacity-100 translate-y-0" class="mt-4 text-xl text-[#E2E8F0]">
                    Temukan makanan berlebih dari restoran sekitar Anda
                </p>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-16 bg-[#0E3338] border-y border-[#165A54]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div x-data="{ show: false }" x-intersect.once="show = true"
                    x-transition:enter="transition-all ease-in-out duration-1200"
                    x-transition:enter-start="opacity-0 translate-y-16 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    class="text-center p-6 bg-[#091E27] rounded-lg border border-[#165A54] hover:border-[#91DA73] transition-all duration-300"
                    :class="{ 'opacity-0 translate-y-16 scale-95': !show }">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-[#165A54] rounded-full mb-4">
                        <svg class="h-8 w-8 text-[#91DA73]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-[#91DA73]">1000+</h3>
                    <p class="mt-2 text-sm text-[#E2E8F0]">Pengguna Aktif</p>
                </div>

                <div x-data="{ show: false }" x-intersect.once="setTimeout(() => show = true, 150)"
                    x-transition:enter="transition-all ease-in-out duration-1200"
                    x-transition:enter-start="opacity-0 translate-y-16 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    class="text-center p-6 bg-[#091E27] rounded-lg border border-[#165A54] hover:border-[#91DA73] transition-all duration-300"
                    :class="{ 'opacity-0 translate-y-16 scale-95': !show }">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-[#165A54] rounded-full mb-4">
                        <svg class="h-8 w-8 text-[#91DA73]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-[#91DA73]">500+</h3>
                    <p class="mt-2 text-sm text-[#E2E8F0]">Makanan Tersalurkan</p>
                </div>

                <div x-data="{ show: false }" x-intersect.once="setTimeout(() => show = true, 300)"
                    x-transition:enter="transition-all ease-in-out duration-1200"
                    x-transition:enter-start="opacity-0 translate-y-16 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    class="text-center p-6 bg-[#091E27] rounded-lg border border-[#165A54] hover:border-[#91DA73] transition-all duration-300"
                    :class="{ 'opacity-0 translate-y-16 scale-95': !show }">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-[#165A54] rounded-full mb-4">
                        <svg class="h-8 w-8 text-[#91DA73]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-[#91DA73]">50+</h3>
                    <p class="mt-2 text-sm text-[#E2E8F0]">Restoran Mitra</p>
                </div>

                <div x-data="{ show: false }" x-intersect.once="setTimeout(() => show = true, 450)"
                    x-transition:enter="transition-all ease-in-out duration-1200"
                    x-transition:enter-start="opacity-0 translate-y-16 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    class="text-center p-6 bg-[#091E27] rounded-lg border border-[#165A54] hover:border-[#91DA73] transition-all duration-300"
                    :class="{ 'opacity-0 translate-y-16 scale-95': !show }">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-[#165A54] rounded-full mb-4">
                        <svg class="h-8 w-8 text-[#91DA73]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-[#91DA73]">2 Ton</h3>
                    <p class="mt-2 text-sm text-[#E2E8F0]">Limbah Makanan Dicegah</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-20 bg-gradient-to-b from-[#021C25] to-[#091E27]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" x-data="{ show: false }" x-intersect.once="show = true">
                <h2 x-transition:enter="transition ease-in-out duration-1000"
                    x-transition:enter-start="opacity-0 -translate-y-6 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    class="text-4xl font-bold text-[#FFFFFF]" :class="{ 'opacity-0': !show }">Cara Kerja Zero Hunger
                </h2>
                <p x-transition:enter="transition ease-in-out duration-1000 delay-150"
                    x-transition:enter-start="opacity-0 -translate-y-6"
                    x-transition:enter-end="opacity-100 translate-y-0" class="mt-4 text-lg text-[#E2E8F0]"
                    :class="{ 'opacity-0': !show }">Mudah dan cepat untuk mengurangi food waste</p>
            </div>

            <div class="grid grid-cols-1 gap-12 md:grid-cols-3">
                <div x-data="{ show: false }" x-intersect.once="setTimeout(() => show = true, 100)"
                    x-transition:enter="transition ease-in-out duration-1000"
                    x-transition:enter-start="opacity-0 scale-90 translate-y-8"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0" class="relative text-center group"
                    :class="{ 'opacity-0 scale-90': !show }">
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 bg-[#165A54] rounded-full mb-6 group-hover:bg-[#91DA73] transition-all duration-300 group-hover:scale-110">
                        <span class="text-3xl font-bold text-[#91DA73] group-hover:text-[#021C25]">1</span>
                    </div>
                    <h3 class="text-xl font-semibold text-[#FFFFFF] mb-3 group-hover:text-[#91DA73] transition-colors">
                        Cari Makanan</h3>
                    <p class="text-[#E2E8F0]">Jelajahi makanan berlebih dari restoran terdekat melalui peta interaktif
                        atau pencarian</p>
                </div>

                <div x-data="{ show: false }" x-intersect.once="setTimeout(() => show = true, 200)"
                    x-transition:enter="transition ease-in-out duration-1000"
                    x-transition:enter-start="opacity-0 scale-90 translate-y-8"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0" class="relative text-center group"
                    :class="{ 'opacity-0 scale-90': !show }">
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 bg-[#165A54] rounded-full mb-6 group-hover:bg-[#91DA73] transition-all duration-300 group-hover:scale-110">
                        <span class="text-3xl font-bold text-[#91DA73] group-hover:text-[#021C25]">2</span>
                    </div>
                    <h3 class="text-xl font-semibold text-[#FFFFFF] mb-3 group-hover:text-[#91DA73] transition-colors">
                        Klaim Makanan</h3>
                    <p class="text-[#E2E8F0]">Dapatkan kode pickup unik untuk mengambil makanan yang sudah Anda pilih
                    </p>
                </div>

                <div x-data="{ show: false }" x-intersect.once="setTimeout(() => show = true, 300)"
                    x-transition:enter="transition ease-in-out duration-1000"
                    x-transition:enter-start="opacity-0 scale-90 translate-y-8"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0" class="relative text-center group"
                    :class="{ 'opacity-0 scale-90': !show }">
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 bg-[#165A54] rounded-full mb-6 group-hover:bg-[#91DA73] transition-all duration-300 group-hover:scale-110">
                        <span class="text-3xl font-bold text-[#91DA73] group-hover:text-[#021C25]">3</span>
                    </div>
                    <h3 class="text-xl font-semibold text-[#FFFFFF] mb-3 group-hover:text-[#91DA73] transition-colors">
                        Ambil & Nikmati</h3>
                    <p class="text-[#E2E8F0]">Kunjungi restoran sesuai lokasi dan waktu yang ditentukan, tunjukkan kode
                        pickup Anda</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Section -->
    <section class="py-20 bg-[#0E3338] border-y border-[#165A54]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div x-data="{ show: false }" x-intersect.once="show = true">
                    <h2 x-transition:enter="transition ease-in-out duration-1000"
                        x-transition:enter-start="opacity-0 -translate-x-12 scale-95"
                        x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                        class="text-4xl font-bold text-[#FFFFFF] mb-6" :class="{ 'opacity-0': !show }">Dampak Positif
                        untuk Lingkungan</h2>

                    <div x-transition:enter="transition ease-in-out duration-1000 delay-150"
                        x-transition:enter-start="opacity-0 -translate-x-12"
                        x-transition:enter-end="opacity-100 translate-x-0" class="space-y-6"
                        :class="{ 'opacity-0': !show }">
                        <div class="flex items-start group">
                            <div
                                class="flex-shrink-0 w-12 h-12 bg-[#165A54] rounded-lg flex items-center justify-center group-hover:bg-[#91DA73] transition-colors duration-300">
                                <svg class="h-6 w-6 text-[#91DA73] group-hover:text-[#021C25]" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3
                                    class="text-lg font-semibold text-[#FFFFFF] group-hover:text-[#91DA73] transition-colors">
                                    Kurangi Food Waste</h3>
                                <p class="mt-1 text-[#E2E8F0]">Setiap makanan yang diselamatkan mengurangi emisi gas
                                    rumah kaca dari pembusukan sampah organik</p>
                            </div>
                        </div>

                        <div class="flex items-start group">
                            <div
                                class="flex-shrink-0 w-12 h-12 bg-[#165A54] rounded-lg flex items-center justify-center group-hover:bg-[#91DA73] transition-colors duration-300">
                                <svg class="h-6 w-6 text-[#91DA73] group-hover:text-[#021C25]" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3
                                    class="text-lg font-semibold text-[#FFFFFF] group-hover:text-[#91DA73] transition-colors">
                                    Hemat Sumber Daya</h3>
                                <p class="mt-1 text-[#E2E8F0]">Menghemat air, energi, dan lahan yang digunakan untuk
                                    memproduksi makanan yang terbuang</p>
                            </div>
                        </div>

                        <div class="flex items-start group">
                            <div
                                class="flex-shrink-0 w-12 h-12 bg-[#165A54] rounded-lg flex items-center justify-center group-hover:bg-[#91DA73] transition-colors duration-300">
                                <svg class="h-6 w-6 text-[#91DA73] group-hover:text-[#021C25]" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3
                                    class="text-lg font-semibold text-[#FFFFFF] group-hover:text-[#91DA73] transition-colors">
                                    Bantu Sesama</h3>
                                <p class="mt-1 text-[#E2E8F0]">Memberikan akses makanan berkualitas kepada mereka yang
                                    membutuhkan secara gratis</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div x-data="{ show: false }" x-intersect.once="setTimeout(() => show = true, 300)"
                    x-transition:enter="transition ease-in-out duration-1200"
                    x-transition:enter-start="opacity-0 translate-x-16 scale-95"
                    x-transition:enter-end="opacity-100 translate-x-0 scale-100" class="relative"
                    :class="{ 'opacity-0': !show }">
                    <div
                        class="aspect-video bg-gradient-to-br from-[#165A54] to-[#053A3D] rounded-2xl shadow-2xl p-8 border border-[#91DA73]">
                        <div class="h-full flex flex-col justify-center items-center text-center">
                            <svg class="h-24 w-24 text-[#91DA73] mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="text-2xl font-bold text-[#FFFFFF] mb-2">Bersama Kita Bisa</h3>
                            <p class="text-[#E2E8F0]">Bergabunglah dengan gerakan global untuk mengakhiri kelaparan dan
                                food waste</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Food Items Section -->
    <section id="food-items" class="py-12 bg-[#021C25] scroll-mt-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-[#FFFFFF]">Makanan Tersedia</h2>
                <p class="mt-2 text-[#E2E8F0]">Temukan makanan yang bisa Anda selamatkan hari ini</p>
            </div>

            <!-- Search Bar -->
            <div class="mx-auto max-w-2xl mb-8" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
                <form action="{{ route('home') }}" method="GET" x-show="show"
                    x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 translate-y-4"
                    x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari makanan atau restoran..."
                            class="flex-1 rounded-md border border-[#165A54] bg-[#053A3D] px-4 py-3 text-[#E2E8F0] placeholder-[#23643D] shadow-sm focus:ring-2 focus:ring-[#91DA73] focus:border-[#91DA73] focus:outline-none transition-all duration-300 hover:border-[#91DA73]">
                        <button type="submit"
                            class="rounded-md bg-[#91DA73] px-6 py-3 text-[#021C25] font-semibold hover:bg-[#69B437] transition-all duration-300 hover:scale-105 hover:shadow-lg hover:shadow-[#91DA73]/50 active:scale-95">
                            <svg class="h-5 w-5 inline-block" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span class="ml-1">Cari</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                @if ($foodItems->isEmpty())
                    <div class="py-20 text-center" x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)">
                        <svg x-show="show" x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 scale-50"
                            x-transition:enter-end="opacity-100 scale-100" class="mx-auto h-24 w-24 text-[#23643D]"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <p x-show="show" x-transition:enter="transition ease-out duration-500 delay-200"
                            x-transition:enter-start="opacity-0 translate-y-4"
                            x-transition:enter-end="opacity-100 translate-y-0" class="mt-4 text-xl text-[#E2E8F0]">
                            Belum ada
                            makanan tersedia</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        @foreach ($foodItems as $index => $item)
                            <div x-data="{ show: false, hover: false }" x-init="setTimeout(() => show = true, {{ $index * 100 }})" x-show="show"
                                @mouseenter="hover = true" @mouseleave="hover = false"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                class="overflow-hidden rounded-lg bg-[#0E3338] border border-[#165A54] shadow-lg transition-all duration-300"
                                :class="{ 'shadow-2xl border-[#91DA73] -translate-y-2': hover }">

                                <div class="relative overflow-hidden">
                                    <img src="{{ $item->image_path ? asset('food/' . $item->image_path) : asset('images/no-image.svg') }}"
                                        alt="{{ $item->title }}"
                                        class="h-48 w-full object-cover transition-transform duration-500"
                                        :class="{ 'scale-110': hover }">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0E3338]/80 to-transparent opacity-0 transition-opacity duration-300"
                                        :class="{ 'opacity-100': hover }"></div>
                                </div>

                                <div class="p-4">
                                    <h3 class="text-lg font-semibold text-[#FFFFFF] transition-colors duration-300"
                                        :class="{ 'text-[#91DA73]': hover }">{{ $item->title }}</h3>
                                    <p class="mt-1 text-sm text-[#E2E8F0]">{{ Str::limit($item->description, 80) }}</p>

                                    <div class="mt-3 flex items-center text-sm text-[#23643D] transition-all duration-300"
                                        :class="{ 'text-[#E2E8F0]': hover }">
                                        <svg class="mr-1 h-4 w-4 transition-transform duration-300"
                                            :class="{ 'animate-bounce': hover }" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ $item->address }}
                                    </div>

                                    <div class="mt-2 flex items-center text-sm text-[#23643D] transition-all duration-300"
                                        :class="{ 'text-[#E2E8F0]': hover }">
                                        <svg class="mr-1 h-4 w-4 transition-transform duration-300"
                                            :class="{ 'animate-spin': hover }" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Sampai {{ $item->pickup_deadline->format('d M, H:i') }}
                                    </div>

                                    <div class="mt-4 flex gap-2">
                                        <a href="{{ route('food-items.show', $item) }}"
                                            class="flex-1 rounded-md bg-[#165A54] px-4 py-2 text-center text-sm font-medium text-[#E2E8F0] hover:bg-[#053A3D] transition-all duration-300 hover:scale-105 active:scale-95">
                                            Detail
                                        </a>
                                        @auth
                                            @if (auth()->user()->role === 'user')
                                                <form action="{{ route('claims.store', $item) }}" method="POST"
                                                    class="flex-1">
                                                    @csrf
                                                    <button type="submit"
                                                        class="w-full rounded-md bg-[#91DA73] px-4 py-2 text-sm font-medium text-[#021C25] font-semibold hover:bg-[#69B437] transition-all duration-300 hover:scale-105 hover:shadow-lg hover:shadow-[#91DA73]/50 active:scale-95">
                                                        Ambil
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <a href="{{ route('login') }}"
                                                class="flex-1 rounded-md bg-[#91DA73] px-4 py-2 text-center text-sm font-medium text-[#021C25] font-semibold hover:bg-[#69B437] transition-all duration-300 hover:scale-105 hover:shadow-lg hover:shadow-[#91DA73]/50 active:scale-95">
                                                Login
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $foodItems->links() }}
                    </div>
                @endif
            </div>
    </section>

    <script>
        // Auto scroll to food items section if search parameter exists
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('search')) {
                setTimeout(() => {
                    const foodItemsSection = document.getElementById('food-items');
                    if (foodItemsSection) {
                        foodItemsSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }, 100);
            }
        });
    </script>
</x-layout>
