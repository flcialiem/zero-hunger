<x-layout title="Detail Klaim - Zero Hunger">
    <div class="min-h-screen bg-gradient-to-b from-[#021C25] to-[#091E27] py-12">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-[#0E3338] border border-[#165A54] shadow-xl">
                <div class="bg-gradient-to-r from-[#165A54] to-[#0E3338] p-6 border-b border-[#91DA73]">
                    <h1 class="text-2xl font-bold text-[#FFFFFF]">Detail Klaim</h1>
                    <p class="mt-1 text-[#E2E8F0]">Tunjukkan kode ini kepada restoran saat pengambilan</p>
                </div>

                <div class="p-6">
                    <div class="mb-6 text-center">
                        <p class="text-sm text-[#91DA73]">Kode Pickup</p>
                        <p class="text-5xl font-bold text-[#91DA73]">{{ $claim->pickup_code }}</p>
                        <p
                            class="mt-2 rounded-full px-4 py-2 text-sm font-semibold inline-block border
                            {{ $claim->status === 'completed' ? 'bg-[#165A54] border-[#91DA73] text-[#91DA73]' : 'bg-[#3D2E16] border-yellow-500 text-yellow-400' }}">
                            Status: {{ ucfirst($claim->status) }}
                        </p>
                    </div>

                    <div class="border-t border-[#165A54] pt-6">
                        <h2 class="text-lg font-semibold text-[#FFFFFF]">Detail Makanan</h2>

                        <div class="mt-4 flex gap-4">
                            <img src="{{ $claim->foodItem->image_path ? asset('food/' . $claim->foodItem->image_path) : asset('images/no-image.svg') }}"
                                alt="{{ $claim->foodItem->title }}"
                                class="h-32 w-32 rounded-lg object-cover border border-[#165A54]">

                            <div class="flex-1">
                                <h3 class="text-xl font-semibold text-[#FFFFFF]">{{ $claim->foodItem->title }}</h3>
                                <p class="mt-2 text-[#E2E8F0]">{{ $claim->foodItem->description }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-4 border-t border-[#165A54] pt-6 sm:grid-cols-2">
                        <div>
                            <h3 class="text-sm font-medium text-[#91DA73]">Restoran</h3>
                            <p class="mt-1 text-[#FFFFFF]">{{ $claim->foodItem->user->name }}</p>
                            <p class="text-sm text-[#E2E8F0]">{{ $claim->foodItem->user->phone }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-[#91DA73]">Batas Waktu Pengambilan</h3>
                            <p class="mt-1 text-[#FFFFFF]">{{ $claim->foodItem->pickup_deadline->format('d M Y, H:i') }}
                            </p>
                        </div>
                        <div class="sm:col-span-2">
                            <h3 class="text-sm font-medium text-[#91DA73]">Alamat Pengambilan</h3>
                            <p class="mt-1 text-[#FFFFFF]">{{ $claim->foodItem->address }}</p>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-[#165A54] pt-6">
                        <h3 class="mb-2 text-sm font-medium text-[#91DA73]">Lokasi</h3>
                        <div id="map" class="h-64 rounded-lg border border-[#165A54]"></div>
                    </div>

                    <div class="mt-6 flex gap-4">
                        <a href="{{ route('claims.index') }}"
                            class="flex-1 rounded-md bg-[#091E27] border border-[#165A54] px-6 py-3 text-center text-[#E2E8F0] hover:bg-[#165A54] hover:border-[#91DA73] transition-all duration-300">
                            Kembali
                        </a>
                        <a href="{{ route('food-items.show', $claim->foodItem) }}"
                            class="flex-1 rounded-md bg-[#91DA73] px-6 py-3 text-center text-[#091E27] font-semibold hover:bg-[#7BC55E] transition-all duration-300">
                            Lihat Detail Makanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <link href='https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css' rel='stylesheet' />
    <script src='https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js'></script>
    <script>
        mapboxgl.accessToken = '{{ config('services.mapbox.token') }}';

        const map = new mapboxgl.Map({
            container: 'map',
            style: 'mapbox://styles/mapbox/streets-v12',
            center: [{{ $claim->foodItem->longitude }}, {{ $claim->foodItem->latitude }}],
            zoom: 14
        });

        new mapboxgl.Marker()
            .setLngLat([{{ $claim->foodItem->longitude }}, {{ $claim->foodItem->latitude }}])
            .addTo(map);
    </script>
</x-layout>
