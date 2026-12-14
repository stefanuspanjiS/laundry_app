
@extends('layouts.pelanggan')

@section('content')

<div class="space-y-5 sm:space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

        <div>
            <h1 class="text-xl font-bold text-gray-800 sm:text-2xl">
                Profil
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola informasi akun pelanggan kamu.
            </p>
        </div>

        <a href="{{ route('pelanggan.profile.edit') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 transition">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-4 h-4"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>

            Edit Profil

        </a>

    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-xl border border-gray-100 bg-white shadow-sm">

        <div class="p-4 sm:p-6">

            <div class="grid grid-cols-1 gap-4 sm:gap-6 md:grid-cols-2">

                <div class="min-w-0">
                    <label class="text-sm font-medium text-gray-600">
                        Nama
                    </label>

                    <div class="mt-2 break-words rounded-lg bg-gray-50 px-4 py-3 text-gray-800">
                        {{ auth()->user()->name }}
                    </div>
                </div>

                <div class="min-w-0">
                    <label class="text-sm font-medium text-gray-600">
                        Email
                    </label>

                    <div class="mt-2 break-words rounded-lg bg-gray-50 px-4 py-3 text-gray-800">
                        {{ auth()->user()->email }}
                    </div>
                </div>

                <div class="min-w-0">
                    <label class="text-sm font-medium text-gray-600">
                        Nomor Telepon
                    </label>

                    <div class="mt-2 break-words rounded-lg bg-gray-50 px-4 py-3 text-gray-800">
                        {{ auth()->user()->phone ?? '-' }}
                    </div>
                </div>

                <div class="min-w-0">
                    <label class="text-sm font-medium text-gray-600">
                        Alamat
                    </label>

                    <div class="mt-2 break-words rounded-lg bg-gray-50 px-4 py-3 text-gray-800">
                        {{ auth()->user()->address ?? '-' }}
                    </div>
                </div>

                <div class="min-w-0">
                    <label class="text-sm font-medium text-gray-600">
                        Role
                    </label>

                    <div class="mt-2 rounded-lg bg-gray-50 px-4 py-3 text-gray-800">
                        Pelanggan
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
