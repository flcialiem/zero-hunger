<x-layout title="Edit Makanan - Zero Hunger">
    <div class="min-h-screen bg-gradient-to-b from-[#021C25] to-[#091E27] py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <h1 class="mb-8 text-4xl font-bold text-[#FFFFFF]" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)"
                x-show="show" x-transition:enter="transition ease-out duration-700"
                x-transition:enter-start="opacity-0 -translate-y-8" x-transition:enter-end="opacity-100 translate-y-0">
                Edit Makanan</h1>

            @if ($errors->any())
                <div class="mb-4 rounded-md bg-[#3D1616] border border-red-500 p-4 text-sm text-red-400">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('food-items.update', $foodItem) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6 rounded-lg bg-[#0E3338] border border-[#165A54] p-6 shadow-xl">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-sm font-medium text-[#91DA73]">Nama Makanan</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $foodItem->title) }}"
                        required
                        class="mt-1 block w-full rounded-md border border-[#165A54] bg-[#091E27] text-[#FFFFFF] px-3 py-2 focus:border-[#91DA73] focus:outline-none focus:ring-1 focus:ring-[#91DA73]">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-[#91DA73]">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" required
                        class="mt-1 block w-full rounded-md border border-[#165A54] bg-[#091E27] text-[#FFFFFF] px-3 py-2 focus:border-[#91DA73] focus:outline-none focus:ring-1 focus:ring-[#91DA73]">{{ old('description', $foodItem->description) }}</textarea>
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-[#91DA73]">Foto Makanan
                        (Opsional)</label>
                    <div class="mt-2">
                        <img src="{{ $foodItem->image_path ? asset('food/' . $foodItem->image_path) : asset('images/no-image.svg') }}"
                            alt="Current" class="mb-2 h-32 w-32 rounded-lg object-cover border border-[#165A54]">
                    </div>
                    <input type="file" name="image" id="image" accept="image/*"
                        class="mt-1 block w-full text-sm text-[#E2E8F0] file:mr-4 file:rounded-md file:border-0 file:bg-[#165A54] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-[#91DA73] hover:file:bg-[#1F7A6F]">
                    <p class="mt-1 text-sm text-[#E2E8F0]">Kosongkan jika tidak ingin mengubah foto</p>
                </div>

                <div>
                    <label for="pickup_deadline" class="block text-sm font-medium text-[#91DA73]">Waktu Kadaluarsa
                        Pengambilan</label>
                    <input type="datetime-local" name="pickup_deadline" id="pickup_deadline"
                        value="{{ old('pickup_deadline', $foodItem->pickup_deadline->format('Y-m-d\TH:i')) }}" required
                        class="mt-1 block w-full rounded-md border border-[#165A54] bg-[#091E27] text-[#FFFFFF] px-3 py-2 focus:border-[#91DA73] focus:outline-none focus:ring-1 focus:ring-[#91DA73]">
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-[#91DA73]">Alamat Pengambilan</label>
                    <input type="text" name="address" id="address" value="{{ old('address', $foodItem->address) }}"
                        required
                        class="mt-1 block w-full rounded-md border border-[#165A54] bg-[#091E27] text-[#FFFFFF] px-3 py-2 focus:border-[#91DA73] focus:outline-none focus:ring-1 focus:ring-[#91DA73]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#91DA73]">Lokasi pada Peta</label>
                    <div id="map" class="mt-2 h-96 rounded-lg border border-[#165A54]"></div>
                    <p class="mt-1 text-sm text-[#E2E8F0]">Klik pada peta untuk menandai lokasi pengambilan</p>
                    <input type="hidden" name="latitude" id="latitude"
                        value="{{ old('latitude', $foodItem->latitude) }}">
                    <input type="hidden" name="longitude" id="longitude"
                        value="{{ old('longitude', $foodItem->longitude) }}">
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                        class="flex-1 rounded-md bg-[#91DA73] px-4 py-3 font-semibold text-[#091E27] hover:bg-[#7BC55E] transition-all duration-300">
                        Update
                    </button>
                    <a href="{{ route('food-items.index') }}"
                        class="flex-1 rounded-md bg-[#091E27] border border-[#165A54] px-4 py-3 text-center text-[#E2E8F0] hover:bg-[#165A54] hover:border-[#91DA73] transition-all duration-300">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const initialLat = {{ $foodItem->latitude }};
        const initialLng = {{ $foodItem->longitude }};

        const map = L.map('map').setView([initialLat, initialLng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        const marker = L.marker([initialLat, initialLng], {
            draggable: true
        }).addTo(map);

        function updateCoordinates(latlng) {
            document.getElementById('latitude').value = latlng.lat.toFixed(8);
            document.getElementById('longitude').value = latlng.lng.toFixed(8);
        }

        marker.on('dragend', function(e) {
            updateCoordinates(e.target.getLatLng());
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            updateCoordinates(e.latlng);
        });
    </script>
</x-layout>
