<x-layout title="Makanan Saya - Zero Hunger">
    <div class="min-h-screen bg-gradient-to-b from-[#021C25] to-[#091E27] py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8 flex items-center justify-between" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
                <h1 x-show="show" x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 -translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                    class="text-4xl font-bold text-[#FFFFFF]">Makanan Saya</h1>
                <a href="{{ route('food-items.create') }}" x-show="show"
                    x-transition:enter="transition ease-out duration-700 delay-200"
                    x-transition:enter-start="opacity-0 translate-x-8"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    class="rounded-md bg-[#91DA73] px-6 py-3 font-semibold text-[#091E27] hover:bg-[#7BC55E] transition-all duration-300 shadow-lg hover:shadow-xl">
                    Tambah Makanan
                </a>
            </div>

            @if ($foodItems->isEmpty())
                <div class="rounded-lg bg-[#0E3338] border border-[#165A54] p-12 text-center shadow-xl">
                    <p class="text-[#E2E8F0]">Anda belum menambahkan makanan.</p>
                    <a href="{{ route('food-items.create') }}"
                        class="mt-4 inline-block text-[#91DA73] hover:text-[#7BC55E] transition-colors">
                        Tambah makanan pertama Anda
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($foodItems as $item)
                        <div class="flex gap-4 rounded-lg bg-[#0E3338] border border-[#165A54] p-4 shadow-xl hover:border-[#91DA73] transition-all duration-300"
                            x-data="{ show: false }" x-intersect.once="show = true"
                            x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 translate-x-8"
                            x-transition:enter-end="opacity-100 translate-x-0">
                            <img src="{{ $item->image_path ? asset('food/' . $item->image_path) : asset('images/no-image.svg') }}"
                                alt="{{ $item->title }}"
                                class="h-24 w-24 rounded-lg object-cover border border-[#165A54]">

                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-[#FFFFFF]">{{ $item->title }}</h3>
                                <p class="mt-1 text-sm text-[#E2E8F0]">{{ Str::limit($item->description, 100) }}</p>
                                <div class="mt-2 flex items-center gap-4 text-sm text-[#E2E8F0]">
                                    <span class="flex items-center">
                                        <svg class="mr-1 h-4 w-4 text-[#91DA73]" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $item->pickup_deadline->format('d M Y, H:i') }}
                                    </span>
                                    <span
                                        class="rounded-full px-2 py-1 text-xs border {{ $item->is_available ? 'bg-[#165A54] border-[#91DA73] text-[#91DA73]' : 'bg-[#2E2E2E] border-gray-600 text-gray-400' }}">
                                        {{ $item->is_available ? 'Tersedia' : 'Sudah Diambil' }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <a href="{{ route('food-items.show', $item) }}"
                                    class="rounded-md bg-[#091E27] border border-[#165A54] px-4 py-2 text-center text-sm text-[#E2E8F0] hover:bg-[#165A54] hover:border-[#91DA73] transition-all duration-300">
                                    Detail
                                </a>
                                <a href="{{ route('food-items.edit', $item) }}"
                                    class="rounded-md bg-[#1E3A5F] border border-blue-500 px-4 py-2 text-center text-sm text-blue-400 hover:bg-blue-900 transition-all duration-300">
                                    Edit
                                </a>
                                <form action="{{ route('food-items.destroy', $item) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full rounded-md bg-[#3D1616] border border-red-500 px-4 py-2 text-sm text-red-400 hover:bg-red-900 transition-all duration-300">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $foodItems->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layout>
