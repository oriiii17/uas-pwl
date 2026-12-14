<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Data Peralatan Laboratorium</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @include('partials.flash')

            @if(auth()->user()->isAdmin())
                <a href="{{ route('peralatan.create') }}"
                   class="mb-4 inline-block rounded bg-indigo-600 px-4 py-2 text-white">+ Tambah Peralatan</a>
            @endif

            <div class="overflow-x-auto rounded bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-4 py-2">Kode</th>
                            <th class="px-4 py-2">Nama Alat</th>
                            <th class="px-4 py-2">Kategori</th>
                            <th class="px-4 py-2">Stok</th>
                            <th class="px-4 py-2">Kondisi</th>
                            @if(auth()->user()->isAdmin())<th class="px-4 py-2">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($peralatan as $p)
                            <tr>
                                <td class="px-4 py-2">{{ $p->kode_alat }}</td>
                                <td class="px-4 py-2">{{ $p->nama_alat }}</td>
                                <td class="px-4 py-2">{{ $p->kategori }}</td>
                                <td class="px-4 py-2">{{ $p->stok }}</td>
                                <td class="px-4 py-2">{{ str_replace('_', ' ', $p->kondisi) }}</td>
                                @if(auth()->user()->isAdmin())
                                    <td class="flex gap-2 px-4 py-2">
                                        <a href="{{ route('peralatan.edit', $p) }}" class="text-indigo-600">Edit</a>
                                        <form method="POST" action="{{ route('peralatan.destroy', $p) }}"
                                              onsubmit="return confirm('Hapus peralatan ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-4 text-center text-gray-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

@csrf
<div class="mb-4">
    <label class="block text-sm font-medium">Kode Alat</label>
    <input type="text" name="kode_alat" value="{{ old('kode_alat', $peralatan->kode_alat ?? '') }}"
           class="mt-1 w-full rounded border-gray-300" required>
</div>
<div class="mb-4">
    <label class="block text-sm font-medium">Nama Alat</label>
    <input type="text" name="nama_alat" value="{{ old('nama_alat', $peralatan->nama_alat ?? '') }}"
           class="mt-1 w-full rounded border-gray-300" required>
</div>
<div class="mb-4">
    <label class="block text-sm font-medium">Kategori</label>
    <input type="text" name="kategori" value="{{ old('kategori', $peralatan->kategori ?? '') }}"
           class="mt-1 w-full rounded border-gray-300" required>
</div>
<div class="mb-4">
    <label class="block text-sm font-medium">Stok</label>
    <input type="number" min="0" name="stok" value="{{ old('stok', $peralatan->stok ?? 0) }}"
           class="mt-1 w-full rounded border-gray-300" required>
</div>
<div class="mb-4">
    <label class="block text-sm font-medium">Kondisi</label>
    <select name="kondisi" class="mt-1 w-full rounded border-gray-300">
        @foreach(['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan'] as $val => $label)
            <option value="{{ $val }}" @selected(old('kondisi', $peralatan->kondisi ?? 'baik') === $val)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<button class="rounded bg-indigo-600 px-4 py-2 text-white">Simpan</button>
<a href="{{ route('peralatan.index') }}" class="ml-2 text-gray-600">Batal</a>