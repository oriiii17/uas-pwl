<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Form Peminjaman</h2></x-slot>

    <div class="py-8"><div class="mx-auto max-w-2xl rounded bg-white p-6 shadow">
        @include('partials.flash')
        <form method="POST" action="{{ route('transaksi.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium">Peralatan</label>
                <select name="peralatan_id" class="mt-1 w-full rounded border-gray-300" required>
                    <option value="">-- Pilih alat --</option>
                    @foreach($peralatan as $p)
                        <option value="{{ $p->id }}" @selected(old('peralatan_id') == $p->id)>
                            {{ $p->kode_alat }} - {{ $p->nama_alat }} (stok: {{ $p->stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium">Jumlah</label>
                <input type="number" min="1" name="jumlah" value="{{ old('jumlah', 1) }}"
                       class="mt-1 w-full rounded border-gray-300" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->toDateString()) }}"
                       class="mt-1 w-full rounded border-gray-300" required>
            </div>
            <button class="rounded bg-indigo-600 px-4 py-2 text-white">Pinjam</button>
            <a href="{{ route('transaksi.index') }}" class="ml-2 text-gray-600">Batal</a>
        </form>
    </div></div>
</x-app-layout>