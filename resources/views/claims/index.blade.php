<x-layout title="Klaim Saya - Zero Hunger">
    <div class="min-h-screen bg-gradient-to-b from-[#021C25] to-[#091E27] py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="mb-8 text-4xl font-bold text-[#FFFFFF]" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)"
                x-show="show" x-transition:enter="transition ease-out duration-700"
                x-transition:enter-start="opacity-0 -translate-y-8" x-transition:enter-end="opacity-100 translate-y-0">
                Klaim Saya</h1>

            @if ($claims->isEmpty())
                <div class="rounded-lg bg-[#0E3338] border border-[#165A54] p-12 text-center shadow-xl">
                    <p class="text-[#E2E8F0]">Anda belum mengklaim makanan apapun.</p>
                    <a href="{{ route('home') }}"
                        class="mt-4 inline-block text-[#91DA73] hover:text-[#7BC55E] transition-colors">
                        Jelajahi makanan tersedia
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($claims as $claim)
                        <div class="rounded-lg bg-[#0E3338] border border-[#165A54] p-6 shadow-xl hover:border-[#91DA73] transition-all duration-300"
                            x-data="{ show: false }" x-intersect.once="show = true"
                            x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 translate-y-4"
                            x-transition:enter-end="opacity-100 translate-y-0">
                            <div class="flex gap-4">
                                <img src="{{ $claim->foodItem->image_path ? asset('food/' . $claim->foodItem->image_path) : asset('images/no-image.svg') }}"
                                    alt="{{ $claim->foodItem->title }}"
                                    class="h-24 w-24 rounded-lg object-cover border border-[#165A54]">

                                <div class="flex-1">
                                    <h3 class="text-xl font-semibold text-[#FFFFFF]">{{ $claim->foodItem->title }}</h3>
                                    <p class="mt-1 text-[#E2E8F0]">{{ $claim->foodItem->address }}</p>

                                    <div class="mt-3 flex items-center gap-4">
                                        <span
                                            class="rounded-full px-3 py-1 text-sm font-semibold border
                                            {{ $claim->status === 'completed' ? 'bg-[#165A54] border-[#91DA73] text-[#91DA73]' : 'bg-[#3D2E16] border-yellow-500 text-yellow-400' }}">
                                            {{ ucfirst($claim->status) }}
                                        </span>
                                        <span class="text-sm text-[#E2E8F0]">
                                            Diklaim {{ $claim->claimed_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex flex-col items-end gap-2">
                                    <div class="rounded-lg bg-[#165A54] border border-[#91DA73] p-4 text-center">
                                        <p class="text-sm text-[#E2E8F0]">Kode Pickup</p>
                                        <p class="text-2xl font-bold text-[#91DA73]">{{ $claim->pickup_code }}</p>
                                    </div>
                                    <a href="{{ route('claims.show', $claim) }}"
                                        class="rounded-md bg-[#091E27] border border-[#165A54] px-4 py-2 text-sm text-[#E2E8F0] hover:bg-[#165A54] hover:border-[#91DA73] transition-all duration-300">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $claims->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layout>
