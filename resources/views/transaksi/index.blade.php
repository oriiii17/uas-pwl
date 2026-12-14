<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Transaksi Peminjaman</h2></x-slot>

    <div class="py-8"><div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        @include('partials.flash')

        <a href="{{ route('transaksi.create') }}"
           class="mb-4 inline-block rounded bg-indigo-600 px-4 py-2 text-white">+ Pinjam Alat</a>

        <div class="overflow-x-auto rounded bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="px-4 py-2">Peminjam</th>
                        <th class="px-4 py-2">Alat</th>
                        <th class="px-4 py-2">Jumlah</th>
                        <th class="px-4 py-2">Tgl Pinjam</th>
                        <th class="px-4 py-2">Tgl Kembali</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transaksi as $t)
                        <tr>
                            <td class="px-4 py-2">{{ $t->user->name }}</td>
                            <td class="px-4 py-2">{{ $t->peralatan->nama_alat }}</td>
                            <td class="px-4 py-2">{{ $t->jumlah }}</td>
                            <td class="px-4 py-2">{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td class="px-4 py-2">{{ $t->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $t->status }}</td>
                            <td class="flex gap-3 px-4 py-2">
                                @if($t->status === 'dipinjam')
                                    <form method="POST" action="{{ route('transaksi.kembalikan', $t) }}">
                                        @csrf @method('PATCH')
                                        <button class="text-green-700">Kembalikan</button>
                                    </form>
                                @endif
                                @if(auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('transaksi.destroy', $t) }}"
                                          onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-4 text-center text-gray-500">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div></div>
</x-app-layout>