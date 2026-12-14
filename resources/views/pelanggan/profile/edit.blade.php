
@extends('layouts.pelanggan')

@section('content')

<div class="space-y-5 sm:space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-xl font-bold text-gray-800 sm:text-2xl">
            Edit Profil
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Perbarui informasi akun pelanggan kamu.
        </p>
    </div>

    {{-- Error Validasi --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3">
            <p class="text-sm font-semibold text-red-700">
                Terdapat kesalahan pada data yang dimasukkan.
            </p>

            <ul class="mt-2 list-disc pl-5 text-sm text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Edit --}}
    <div class="rounded-xl border border-gray-100 bg-white shadow-sm">

        <form action="{{ route('pelanggan.profile.update') }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="p-4 sm:p-6 space-y-5">

                {{-- Nama --}}
                <div>
                    <label for="name"
                           class="block text-sm font-medium text-gray-600">
                        Nama
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900/10"
                        placeholder="Masukkan nama lengkap"
                    >
                </div>

                {{-- Email --}}
                <div>
                    <label for="email"
                           class="block text-sm font-medium text-gray-600">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900/10"
                        placeholder="Masukkan email"
                    >
                </div>

                {{-- Nomor Telepon --}}
                <div>
                    <label for="phone"
                           class="block text-sm font-medium text-gray-600">
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900/10"
                        placeholder="Masukkan nomor telepon"
                    >
                </div>

                {{-- Alamat --}}
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700">
                        Alamat
                    </label>

                    <textarea
                        name="address"
                        id="address"
                        rows="3"
                        class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        placeholder="Masukkan alamat lengkap"
                    >{{ old('address', auth()->user()->address) }}</textarea>

                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Role Tidak Bisa Diubah --}}
                <div>
                    <label class="block text-sm font-medium text-gray-600">
                        Role
                    </label>

                    <div class="mt-2 flex items-center justify-between rounded-lg bg-gray-100 px-4 py-3">

                        <span class="text-sm text-gray-700">
                            Pelanggan
                        </span>

                        <span class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-600">
                            Tetap
                        </span>

                    </div>

                    <p class="mt-1 text-xs text-gray-500">
                        Role akun tidak dapat diubah melalui halaman ini.
                    </p>
                </div>

            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 p-4 sm:flex-row sm:justify-end sm:p-6">

                <a href="{{ route('pelanggan.profile.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 transition">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
