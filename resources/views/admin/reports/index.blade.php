@extends('layouts.admin')

@section('title', 'Laporan')
@section('page-title', 'Laporan')

@section('content')

<div class="mb-6 sm:mb-8">

    <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
        Laporan Keuangan Laundry
    </h1>

    <p class="mt-1 text-sm text-gray-500">
        Pantau seluruh pemasukan, pengeluaran, dan kondisi keuangan laundry.
    </p>

</div>


{{-- FILTER LAPORAN --}}

<div class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6 mb-6">

    <form method="GET" action="{{ route('admin.reports.index') }}">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

            {{-- Dari Tanggal --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Dari Tanggal
                </label>

                <input
                    type="date"
                    name="dari_tanggal"
                    value="{{ $dariTanggal }}"
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-2.5 text-sm focus:outline-none
                           focus:ring-2 focus:ring-gray-900"
                >

            </div>


            {{-- Sampai Tanggal --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Sampai Tanggal
                </label>

                <input
                    type="date"
                    name="sampai_tanggal"
                    value="{{ $sampaiTanggal }}"
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-2.5 text-sm focus:outline-none
                           focus:ring-2 focus:ring-gray-900"
                >

            </div>


            {{-- Jenis Laporan --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jenis Laporan
                </label>

                <select
                    name="jenis_laporan"
                    class="w-full border border-gray-300 rounded-lg
                           px-4 py-2.5 text-sm focus:outline-none
                           focus:ring-2 focus:ring-gray-900"
                >

                    <option value="semua"
                        {{ $jenisLaporan === 'semua' ? 'selected' : '' }}>
                        Semua Laporan
                    </option>

                    <option value="pemasukan"
                        {{ $jenisLaporan === 'pemasukan' ? 'selected' : '' }}>
                        Pemasukan
                    </option>

                    <option value="pengeluaran"
                        {{ $jenisLaporan === 'pengeluaran' ? 'selected' : '' }}>
                        Pengeluaran
                    </option>

                </select>

            </div>


            {{-- Tampilkan --}}
            <div class="flex items-end">

                <button
                    type="submit"
                    class="w-full bg-gray-900 text-white rounded-lg
                           py-2.5 text-sm font-medium hover:bg-gray-800
                           transition"
                >
                    Tampilkan
                </button>

            </div>


            {{-- Reset --}}
            <div class="flex items-end">

                <a
                    href="{{ route('admin.reports.index') }}"
                    class="w-full border border-gray-300 rounded-lg
                           py-2.5 text-sm text-center font-medium
                           text-gray-700 hover:bg-gray-50 transition"
                >
                    Reset
                </a>

            </div>

        </div>

    </form>

</div>


{{-- RINGKASAN KEUANGAN --}}

<div class="mb-4">

    <h2 class="text-base sm:text-lg font-semibold text-gray-900">
        Ringkasan Keuangan
    </h2>

    <p class="text-sm text-gray-500 mt-1">
        Ringkasan berdasarkan periode tanggal yang dipilih.
    </p>

</div>


<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 mb-6">


    {{-- Total Transaksi --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6">

        <p class="text-sm text-gray-500">
            Total Transaksi Dibayar
        </p>

        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mt-2 break-words">
            {{ number_format($totalTransaksi, 0, ',', '.') }}
        </h2>

        <p class="text-xs text-gray-400 mt-2">
            Jumlah transaksi yang sudah dibayar.
        </p>

    </div>


    {{-- Total Berat --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6">

        <p class="text-sm text-gray-500">
            Total Berat Laundry
        </p>

        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mt-2 break-words">
            {{ number_format($totalBerat, 2, ',', '.') }} Kg
        </h2>

        <p class="text-xs text-gray-400 mt-2">
            Total berat dari transaksi yang sudah dibayar.
        </p>

    </div>


    {{-- Pendapatan Kotor --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6">

        <p class="text-sm text-gray-500">
            Pendapatan Kotor
        </p>

        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mt-2 break-words">
            Rp {{ number_format($pendapatanKotor, 0, ',', '.') }}
        </h2>

        <p class="text-xs text-gray-400 mt-2">
            Total sebelum dikurangi diskon.
        </p>

    </div>


    {{-- Total Pendapatan --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6">

        <p class="text-sm text-gray-500">
            Total Pendapatan
        </p>

        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mt-2 break-words">
            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </h2>

        <p class="text-xs text-gray-400 mt-2">
            Total setelah dikurangi diskon.
        </p>

    </div>


    {{-- Total Pengeluaran --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6">

        <p class="text-sm text-gray-500">
            Total Pengeluaran
        </p>

        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mt-2 break-words">
            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
        </h2>

        <p class="text-xs text-gray-400 mt-2">
            Total biaya operasional laundry.
        </p>

    </div>


    {{-- Laba / Rugi Bersih --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6">

        <p class="text-sm text-gray-500">
            Laba / Rugi Bersih
        </p>

        <h2 class="text-2xl sm:text-3xl font-bold mt-2 break-words
            {{ $labaRugiBersih >= 0 ? 'text-green-700' : 'text-red-600' }}">

            Rp {{ number_format($labaRugiBersih, 0, ',', '.') }}

        </h2>

        <p class="text-xs text-gray-400 mt-2">
            Total pendapatan dikurangi total pengeluaran.
        </p>

    </div>

</div>


{{-- RINGKASAN LAPORAN --}}

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

    <div class="p-4 sm:p-6 border-b border-gray-200">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

            <div>

                <h2 class="font-semibold text-gray-900">
                    Riwayat Pemasukan dan Pengeluaran
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Menampilkan {{ $laporan->count() }} data laporan.
                </p>

            </div>

            <span class="text-xs text-gray-500">
                @if ($jenisLaporan === 'pemasukan')
                    Filter: Pemasukan
                @elseif ($jenisLaporan === 'pengeluaran')
                    Filter: Pengeluaran
                @else
                    Filter: Semua Laporan
                @endif
            </span>

        </div>

    </div>


    {{-- TABEL DESKTOP --}}

    <div class="hidden md:block overflow-x-auto">

        <table class="w-full min-w-[850px] text-sm">

            <thead class="bg-gray-50">

                <tr class="text-left text-gray-500">

                    <th class="px-6 py-4">
                        Jenis
                    </th>

                    <th class="px-6 py-4">
                        Referensi
                    </th>

                    <th class="px-6 py-4">
                        Pelanggan / Keterangan
                    </th>

                    <th class="px-6 py-4">
                        Tanggal
                    </th>

                    <th class="px-6 py-4 text-right">
                        Nominal
                    </th>

                </tr>

            </thead>


            <tbody class="divide-y divide-gray-100">

                @forelse ($laporan as $item)

                    <tr class="hover:bg-gray-50 transition">

                        {{-- Jenis --}}
                        <td class="px-6 py-4">

                            @if ($item['jenis'] === 'Pemasukan')

                                <span class="inline-flex px-2.5 py-1 rounded-full
                                             bg-green-50 text-green-700 text-xs
                                             font-medium whitespace-nowrap">
                                    Pemasukan
                                </span>

                            @else

                                <span class="inline-flex px-2.5 py-1 rounded-full
                                             bg-red-50 text-red-700 text-xs
                                             font-medium whitespace-nowrap">
                                    Pengeluaran
                                </span>

                            @endif

                        </td>


                        {{-- Referensi --}}
                        <td class="px-6 py-4 font-medium text-gray-900">

                            <span class="break-all">
                                {{ $item['referensi'] }}
                            </span>

                        </td>


                        {{-- Pelanggan / Keterangan --}}
                        <td class="px-6 py-4">

                            <p class="text-gray-900">
                                {{ $item['nama'] }}
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                {{ $item['keterangan'] }}
                            </p>

                        </td>


                        {{-- Tanggal --}}
                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">

                            {{ $item['tanggal']->format('d-m-Y') }}

                        </td>


                        {{-- Nominal --}}
                        <td class="px-6 py-4 text-right whitespace-nowrap
                            font-semibold
                            {{ $item['jenis'] === 'Pemasukan' ? 'text-green-700' : 'text-red-600' }}">

                            {{ $item['jenis'] === 'Pemasukan' ? '+' : '-' }}
                            Rp {{ number_format($item['nominal'], 0, ',', '.') }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5"
                            class="px-6 py-10 text-center text-gray-500">

                            Tidak ada data laporan pada periode tersebut.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- CARD MOBILE --}}

    <div class="md:hidden divide-y divide-gray-100">

        @forelse ($laporan as $item)

            <div class="p-4">

                <div class="flex items-start justify-between gap-3">

                    <div class="min-w-0">

                        @if ($item['jenis'] === 'Pemasukan')

                            <span class="inline-flex px-2.5 py-1 rounded-full
                                         bg-green-50 text-green-700 text-xs
                                         font-medium">
                                Pemasukan
                            </span>

                        @else

                            <span class="inline-flex px-2.5 py-1 rounded-full
                                         bg-red-50 text-red-700 text-xs
                                         font-medium">
                                Pengeluaran
                            </span>

                        @endif

                        <p class="font-semibold text-gray-900 mt-2 break-words">
                            {{ $item['referensi'] }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1 break-words">
                            {{ $item['nama'] }}
                        </p>

                    </div>


                    <div class="text-right shrink-0">

                        <p class="text-sm font-semibold
                            {{ $item['jenis'] === 'Pemasukan' ? 'text-green-700' : 'text-red-600' }}">

                            {{ $item['jenis'] === 'Pemasukan' ? '+' : '-' }}
                            Rp {{ number_format($item['nominal'], 0, ',', '.') }}

                        </p>

                        <p class="text-xs text-gray-400 mt-2 whitespace-nowrap">
                            {{ $item['tanggal']->format('d-m-Y') }}
                        </p>

                    </div>

                </div>


                <p class="text-xs text-gray-500 mt-3 break-words">
                    {{ $item['keterangan'] }}
                </p>

            </div>

        @empty

            <div class="px-4 py-10 text-center text-sm text-gray-500">

                Tidak ada data laporan pada periode tersebut.

            </div>

        @endforelse

    </div>

</div>


{{-- CATATAN LAPORAN --}}

<div class="mt-4 bg-gray-50 border border-gray-200 rounded-xl p-4">

    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">

        <strong>Catatan:</strong>
        Laporan pemasukan hanya menghitung transaksi dengan status pembayaran
        Dibayar. Pendapatan kotor merupakan nilai sebelum diskon, sedangkan
        total pendapatan merupakan nilai setelah diskon. Laba/rugi bersih
        dihitung dari total pendapatan dikurangi total pengeluaran.

    </p>

</div>

@endsection
