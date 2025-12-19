<x-layout title="Klaim Masuk - Zero Hunger">
    <div class="min-h-screen bg-gradient-to-b from-[#021C25] to-[#091E27] py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
                <h1 x-show="show" x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 -translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
                    class="text-4xl font-bold text-[#FFFFFF]">Klaim Masuk</h1>
                <p x-show="show" x-transition:enter="transition ease-out duration-700 delay-200"
                    x-transition:enter-start="opacity-0 -translate-y-4"
                    x-transition:enter-end="opacity-100 translate-y-0" class="mt-2 text-lg text-[#E2E8F0]">Daftar klaim
                    untuk makanan yang Anda posting</p>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-lg bg-[#165A54] border border-[#91DA73] p-4 text-[#91DA73]">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-lg bg-[#3D1616] border border-red-500 p-4 text-red-400">
                    {{ session('error') }}
                </div>
            @endif

            @if ($claims->isEmpty())
                <div class="rounded-lg border border-[#165A54] bg-[#0E3338] p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-[#91DA73]" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-[#FFFFFF]">Belum ada klaim</h3>
                    <p class="mt-1 text-[#E2E8F0]">Klaim akan muncul di sini setelah pengguna mengklaim makanan Anda</p>
                </div>
            @else
                <div class="overflow-hidden rounded-lg border border-[#165A54] bg-[#0E3338] shadow-xl">
                    <table class="min-w-full divide-y divide-[#165A54]">
                        <thead class="bg-[#091E27]">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-[#91DA73]">
                                    Makanan</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-[#91DA73]">
                                    Diklaim Oleh</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-[#91DA73]">
                                    Pickup Code</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-[#91DA73]">
                                    Status</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-[#91DA73]">
                                    Waktu Klaim</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-[#91DA73]">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#165A54] bg-[#0E3338]">
                            @foreach ($claims as $claim)
                                <tr class="hover:bg-[#165A54] transition-colors duration-200">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-[#FFFFFF]">{{ $claim->foodItem->title }}
                                        </div>
                                        <div class="text-sm text-[#E2E8F0]">
                                            {{ Str::limit($claim->foodItem->description, 50) }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-[#FFFFFF]">{{ $claim->user->name }}</div>
                                        <div class="text-sm text-[#E2E8F0]">{{ $claim->user->phone }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex rounded-full bg-[#165A54] border border-[#91DA73] px-3 py-1 text-sm font-semibold text-[#91DA73]">
                                            {{ $claim->pickup_code }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($claim->status === 'completed')
                                            <span
                                                class="inline-flex rounded-full bg-[#165A54] border border-[#91DA73] px-2 text-xs font-semibold leading-5 text-[#91DA73]">
                                                Selesai
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex rounded-full bg-[#3D2E16] border border-yellow-500 px-2 text-xs font-semibold leading-5 text-yellow-400">
                                                Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-[#E2E8F0]">
                                        {{ $claim->claimed_at->diffForHumans() }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($claim->status === 'pending')
                                            <button onclick="showCompleteModal('{{ $claim->id }}')"
                                                class="text-sm font-medium text-[#91DA73] hover:text-[#FFFFFF] transition-colors">
                                                Selesaikan
                                            </button>
                                        @else
                                            <span class="text-sm text-[#23643D]">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $claims->links() }}
                </div>
            @endif
        </div>
    </div>

    <div id="completeModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-75">
        <div class="w-full max-w-md rounded-lg bg-[#0E3338] border border-[#165A54] p-6 shadow-xl">
            <h3 class="text-lg font-medium text-[#FFFFFF]">Konfirmasi Pickup</h3>
            <p class="mt-2 text-sm text-[#E2E8F0]">Masukkan kode pickup yang diberikan oleh pengambil makanan</p>

            <form id="completeForm" method="POST" class="mt-4">
                @csrf
                <div>
                    <label for="pickup_code" class="block text-sm font-medium text-[#91DA73]">Kode Pickup</label>
                    <input type="text" name="pickup_code" id="pickup_code" required
                        class="mt-1 block w-full rounded-md border-[#165A54] bg-[#091E27] text-[#FFFFFF] px-3 py-2 uppercase shadow-sm focus:border-[#91DA73] focus:outline-none focus:ring-[#91DA73]"
                        placeholder="Contoh: ABC123">
                </div>

                <div class="mt-4 flex justify-end gap-3">
                    <button type="button" onclick="hideCompleteModal()"
                        class="rounded-md border border-[#165A54] bg-[#091E27] px-4 py-2 text-sm font-medium text-[#E2E8F0] hover:bg-[#165A54] transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="rounded-md bg-[#91DA73] px-4 py-2 text-sm font-medium text-[#091E27] hover:bg-[#7BC55E] transition-colors">
                        const form = document.getElementById('completeForm');
                        form.action = `/claims/${claimId}/complete`;
                        document.getElementById('completeModal').classList.remove('hidden');
                        document.getElementById('completeModal').classList.add('flex');
                        document.getElementById('pickup_code').focus();
                        }

                        function hideCompleteModal() {
                        document.getElementById('completeModal').classList.add('hidden');
                        document.getElementById('completeModal').classList.remove('flex');
                        document.getElementById('pickup_code').value = '';
                        }
                        </script>
</x-layout>
