<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Edit Peralatan</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-2xl rounded bg-white p-6 shadow">
        @include('partials.flash')
        <form method="POST" action="{{ route('peralatan.update', $peralatan) }}">
            @method('PUT')
            @include('peralatan._form')
        </form>
    </div></div>
</x-app-layout>