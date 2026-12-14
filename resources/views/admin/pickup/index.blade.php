
@extends('layouts.admin')

@section('title', 'Pickup')

@section('content')

<div class="space-y-6">

    {{-- Header Halaman --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Pickup Pesanan
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Daftar pesanan pelanggan yang menunggu penjemputan laundry.
        </p>
    </div>

    {{-- Informasi Jumlah Pesanan --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
        <div class="flex items-center gap-4">

            <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-6 h-6 text-blue-600"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 7h11v11H3z"
                    />
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M14 11h4l3 3v4h-7z"
                    />
                    <circle cx="7.5" cy="18" r="1.5" />
                    <circle cx="17.5" cy="18" r="1.5" />
                </svg>
            </div>

            <div>
                <p class="text-sm text-gray-500">
                    Pesanan Menunggu Pickup
                </p>

                <p class="text-2xl font-bold text-gray-800">
                    {{ $transactions->total() }}
                </p>
            </div>

        </div>
    </div>


    {{-- TAMPILAN MOBILE --}}
    <div class="sm:hidden bg-white rounded-xl border border-gray-200 overflow-hidden">

        <div class="p-4 border-b border-gray-200">
            <h2 class="font-semibold text-gray-800">
                Daftar Pesanan Pickup
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Pesanan yang menunggu penjemputan.
            </p>
        </div>

        <div class="p-3 space-y-3">

            @forelse($transactions as $index => $transaction)

                <div class="border border-gray-200 rounded-xl p-4">

                    {{-- Invoice dan Nomor --}}
                    <div class="flex items-start justify-between gap-3">

                        <div class="min-w-0">
                            <p class="text-xs text-gray-400">
                                Invoice
                            </p>

                            <h3 class="font-semibold text-gray-900 break-all">
                                {{ $transaction->invoice }}
                            </h3>
                        </div>

                        <span class="shrink-0 text-xs text-gray-500">
                            #{{ $transactions->firstItem() + $index }}
                        </span>

                    </div>

                    {{-- Nama Pelanggan --}}
                    <div class="mt-3">
                        <p class="text-xs text-gray-400 mb-1">
                            Pelanggan
                        </p>

                        <p class="text-sm font-medium text-gray-800">
                            {{ $transaction->customer?->name ?? '-' }}
                        </p>
                    </div>

                    {{-- Alamat Pickup --}}
                    <div class="mt-3">
                        <p class="text-xs text-gray-400 mb-1">
                            Alamat Penjemputan
                        </p>

                        <p class="text-sm text-gray-700 break-words">
                            {{ $transaction->pickup_address ?? 'Alamat tidak tersedia' }}
                        </p>
                    </div>

                    {{-- Tanggal --}}
                    <div class="mt-3">
                        <p class="text-xs text-gray-400 mb-1">
                            Tanggal Pesanan
                        </p>

                        <p class="text-sm text-gray-700">
                            {{ $transaction->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </p>
                    </div>

                    {{-- Tombol Lokasi --}}
                    <div class="mt-4">

                        @if(
                            $transaction->pickup_latitude !== null &&
                            $transaction->pickup_longitude !== null
                        )

                            <a
                                href="https://www.google.com/maps/dir/?api=1&destination={{ $transaction->pickup_latitude }},{{ $transaction->pickup_longitude }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="w-full inline-flex items-center justify-center gap-2
                                       px-3 py-2.5 bg-blue-600 text-white rounded-lg
                                       text-sm font-medium hover:bg-blue-700 transition"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 21s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"
                                    />
                                    <circle cx="12" cy="10" r="2.5" />
                                </svg>

                                Buka Google Maps
                            </a>

                        @elseif($transaction->pickup_address)

                            <a
                                href="https://www.google.com/maps/search/?api=1&query={{ urlencode($transaction->pickup_address) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="w-full inline-flex items-center justify-center gap-2
                                       px-3 py-2.5 bg-blue-600 text-white rounded-lg
                                       text-sm font-medium hover:bg-blue-700 transition"
                            >
                                Buka Google Maps
                            </a>

                        @else

                            <div class="text-center text-sm text-gray-400 py-2">
                                Lokasi tidak tersedia
                            </div>

                        @endif

                    </div>

                    {{-- Tombol Konfirmasi --}}
                    <div class="mt-2">

                        <a
                            href="{{ route('admin.transactions.weight.edit', $transaction->id) }}"
                            class="w-full inline-flex items-center justify-center gap-2
                                   px-3 py-2.5 bg-green-600 text-white rounded-lg
                                   text-sm font-medium hover:bg-green-700 transition"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 3v18m9-9H3"
                                />
                            </svg>

                            Konfirmasi & Timbang
                        </a>

                    </div>

                </div>

            @empty

                <div class="text-center py-8">
                    <p class="font-medium text-gray-600">
                        Belum ada pesanan pickup
                    </p>

                    <p class="text-sm text-gray-400 mt-1">
                        Pesanan pelanggan yang belum dikonfirmasi akan muncul di sini.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

    {{-- Tabel Dekstop --}}
    <div class="hidden sm:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="p-5 border-b border-gray-200">
            <h2 class="font-semibold text-gray-800">
                Daftar Pesanan Pickup
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Pesanan dengan status belum dikonfirmasi.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Invoice</th>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Alamat Penjemputan</th>
                        <th class="px-5 py-4">Tanggal Pesanan</th>
                        <th class="px-5 py-4 text-center">Lokasi</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($transactions as $index => $transaction)

                        <tr class="hover:bg-gray-50">

                            {{-- Nomor --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $transactions->firstItem() + $index }}
                            </td>

                            {{-- Invoice --}}
                            <td class="px-5 py-4">
                                <span class="font-semibold text-gray-800">
                                    {{ $transaction->invoice }}
                                </span>
                            </td>

                            {{-- Nama Pelanggan --}}
                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-800">
                                    {{ $transaction->customer?->name ?? '-' }}
                                </span>
                            </td>

                            {{-- Alamat Pickup --}}
                            <td class="px-5 py-4">
                                <div class="max-w-xs text-gray-600">
                                    {{ $transaction->pickup_address ?? '-' }}
                                </div>
                            </td>

                            {{-- Tanggal Pesanan --}}
                            <td class="px-5 py-4 text-gray-600 whitespace-nowrap">
                                {{ $transaction->created_at?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                            {{-- Google Maps --}}
                            <td class="px-5 py-4 text-center">

                                @if(
                                    $transaction->pickup_latitude !== null &&
                                    $transaction->pickup_longitude !== null
                                )

                                    <a
                                        href="https://www.google.com/maps/dir/?api=1&destination={{ $transaction->pickup_latitude }},{{ $transaction->pickup_longitude }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-2 px-3 py-2
                                               bg-blue-600 text-white rounded-lg
                                               hover:bg-blue-700 transition"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M12 21s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"
                                            />
                                            <circle cx="12" cy="10" r="2.5" />
                                        </svg>

                                        <span>Buka Maps</span>
                                    </a>

                                @elseif($transaction->pickup_address)

                                    <a
                                        href="https://www.google.com/maps/search/?api=1&query={{ urlencode($transaction->pickup_address) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-2 px-3 py-2
                                               bg-blue-600 text-white rounded-lg
                                               hover:bg-blue-700 transition"
                                    >
                                        Buka Maps
                                    </a>

                                @else

                                    <span class="text-gray-400">
                                        Lokasi tidak tersedia
                                    </span>

                                @endif

                            </td>

                            {{-- Konfirmasi --}}
                            <td class="px-5 py-4 text-center">
                                <a
                                    href="{{ route('admin.transactions.weight.edit', $transaction->id) }}"
                                    class="inline-flex items-center gap-2 px-3 py-2
                                        bg-green-600 text-white rounded-lg
                                        hover:bg-green-700 transition"
                                >
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 3v18m9-9H3"
                                        />
                                    </svg>

                                    <span>Konfirmasi</span>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <div class="flex flex-col items-center">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-12 h-12 text-gray-300 mb-3"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M3 7h11v11H3z"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M14 11h4l3 3v4h-7z"
                                        />
                                        <circle cx="7.5" cy="18" r="1.5" />
                                        <circle cx="17.5" cy="18" r="1.5" />
                                    </svg>

                                    <p class="font-medium text-gray-600">
                                        Belum ada pesanan pickup
                                    </p>

                                    <p class="text-sm text-gray-400 mt-1">
                                        Pesanan pelanggan yang belum dikonfirmasi akan muncul di sini.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($transactions->hasPages())

            <div class="p-5 border-t border-gray-200">
                {{ $transactions->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
