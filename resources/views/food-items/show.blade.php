<x-layout title="{{ $foodItem->title }} - Zero Hunger">
    <div class="min-h-screen bg-gradient-to-b from-[#021C25] to-[#091E27] py-12">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-[#0E3338] border border-[#165A54] shadow-xl">
                <!-- Image -->
                <img src="{{ $foodItem->image_path ? asset('food/' . $foodItem->image_path) : asset('images/no-image.svg') }}"
                    alt="{{ $foodItem->title }}" class="h-64 w-full object-cover sm:h-80 border-b border-[#165A54]">

                <!-- Content -->
                <div class="p-6">
                    <!-- Header -->
                    <div class="mb-6 flex items-start justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-[#FFFFFF]">{{ $foodItem->title }}</h1>
                            <p class="mt-2 text-[#E2E8F0]">Oleh: {{ $foodItem->user->name }}</p>
                        </div>
                        <span
                            class="rounded-full px-4 py-2 text-sm font-semibold border {{ $foodItem->is_available ? 'bg-[#165A54] border-[#91DA73] text-[#91DA73]' : 'bg-[#2E2E2E] border-gray-600 text-gray-400' }}">
                            {{ $foodItem->is_available ? 'Tersedia' : 'Sudah Diambil' }}
                        </span>
                    </div>

                    <!-- Description -->
                    <div class="mb-6 border-t border-[#165A54] pt-6">
                        <h2 class="text-lg font-semibold text-[#FFFFFF]">Deskripsi</h2>
                        <p class="mt-2 text-[#E2E8F0]">{{ $foodItem->description }}</p>
                    </div>

                    <!-- Pickup Info Grid -->
                    <div class="mb-6 grid grid-cols-1 gap-6 border-t border-[#165A54] pt-6 sm:grid-cols-2">
                        <div>
                            <h3 class="text-sm font-medium text-[#91DA73]">Alamat Pengambilan</h3>
                            <p class="mt-1 text-[#FFFFFF]">{{ $foodItem->address }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-[#91DA73]">Batas Waktu</h3>
                            <p class="mt-1 text-[#FFFFFF]">{{ $foodItem->pickup_deadline->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <!-- Map -->
                    <div class="mb-6 border-t border-[#165A54] pt-6">
                        <h3 class="mb-3 text-sm font-medium text-[#91DA73]">Lokasi</h3>
                        <div id="map" class="h-64 rounded-lg border border-[#165A54]"></div>
                    </div>

                    <!-- Claim Status -->
                    @if ($foodItem->claim)
                        <div class="mb-6 rounded-lg bg-[#1E3A5F] border border-blue-500 p-4">
                            <h3 class="font-semibold text-blue-300">Status Klaim</h3>
                            <p class="mt-1 text-sm text-blue-200">
                                Diklaim oleh: {{ $foodItem->claim->user->name }}
                            </p>
                            <p class="text-sm text-blue-200">
                                Kode Pickup: <span
                                    class="font-mono font-bold">{{ $foodItem->claim->pickup_code }}</span>
                            </p>
                            <p class="text-sm text-blue-200">
                                Status: {{ ucfirst($foodItem->claim->status) }}
                            </p>

                            @if (auth()->id() === $foodItem->user_id && $foodItem->claim->status === 'pending')
                                <form action="{{ route('claims.complete', $foodItem->claim) }}" method="POST"
                                    class="mt-4">
                                    @csrf
                                    <label class="block text-sm font-medium text-blue-300">Konfirmasi Kode
                                        Pickup</label>
                                    <div class="mt-1 flex gap-2">
                                        <input type="text" name="pickup_code" placeholder="Masukkan kode" required
                                            class="flex-1 rounded-md border border-blue-400 bg-[#091E27] text-[#FFFFFF] px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                        <button type="submit"
                                            class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 transition-colors">
                                            Konfirmasi
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex gap-4">
                        @auth
                            @if (auth()->user()->role === 'user' && $foodItem->is_available)
                                <form action="{{ route('claims.store', $foodItem) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit"
                                        class="w-full rounded-md bg-[#91DA73] px-6 py-3 text-lg font-semibold text-[#091E27] hover:bg-[#7BC55E] transition-all duration-300 shadow-lg hover:shadow-xl">
                                        Ambil Makanan Ini
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="flex-1 rounded-md bg-[#91DA73] px-6 py-3 text-center text-lg font-semibold text-[#091E27] hover:bg-[#7BC55E] transition-all duration-300 shadow-lg hover:shadow-xl">
                                Login untuk Mengambil
                            </a>
                        @endauth

                        <a href="{{ route('home') }}"
                            class="rounded-md bg-[#091E27] border border-[#165A54] px-6 py-3 text-[#E2E8F0] hover:bg-[#165A54] hover:border-[#91DA73] transition-all duration-300">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const map = L.map('map').setView([{{ $foodItem->latitude }}, {{ $foodItem->longitude }}], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        L.marker([{{ $foodItem->latitude }}, {{ $foodItem->longitude }}]).addTo(map);
    </script>
</x-layout>
