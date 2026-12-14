
@extends('layouts.pelanggan')

@section('content')

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Pembayaran
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Lihat pembayaran pesanan laundry kamu.
        </p>
    </div>

    <div class="rounded-xl border border-gray-100 bg-white shadow-sm">

        @if($pembayaran->count() > 0)

            {{-- DESKTOP: TABEL --}}
            <div class="hidden md:block overflow-x-auto">

                <table class="min-w-full">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Invoice
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Jumlah
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Metode
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Status
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Tanggal
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-200">

                        @foreach($pembayaran as $payment)

                            <tr class="hover:bg-gray-50">

                                <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-gray-800">
                                    {{ $payment->transaction?->invoice ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800">
                                    Rp {{ number_format($payment->jumlah, 0, ',', '.') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ strtoupper($payment->metode ?? '-') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">

                                    @if($payment->status === 'success')

                                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            Berhasil
                                        </span>

                                    @elseif($payment->status === 'pending')

                                        <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                            Menunggu
                                        </span>

                                    @elseif($payment->status === 'failed')

                                        <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                            Gagal
                                        </span>

                                    @elseif($payment->status === 'expire')

                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                            Expired
                                        </span>

                                    @else

                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                            {{ ucfirst($payment->status) }}
                                        </span>

                                    @endif

                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ $payment->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- MOBILE: KARTU PEMBAYARAN --}}
            <div class="md:hidden bg-gray-100 p-3 space-y-4">

                @foreach($pembayaran as $payment)

                    <div class="bg-white p-5 space-y-4 border border-gray-300 rounded-xl">

                        {{-- Invoice dan Jumlah --}}
                        <div class="flex items-start justify-between gap-3">

                            <div class="min-w-0">

                                <p class="text-xs text-gray-500 mb-1">
                                    Invoice
                                </p>

                                <p class="text-sm font-semibold text-gray-800 break-all">
                                    {{ $payment->transaction?->invoice ?? '-' }}
                                </p>

                            </div>

                            <div class="text-right shrink-0">

                                <p class="text-xs text-gray-500 mb-1">
                                    Jumlah
                                </p>

                                <p class="text-sm font-semibold text-gray-800">
                                    Rp {{ number_format($payment->jumlah, 0, ',', '.') }}
                                </p>

                            </div>

                        </div>

                        {{-- Metode --}}
                        <div>

                            <p class="text-xs text-gray-500 mb-1">
                                Metode Pembayaran
                            </p>

                            <p class="text-sm text-gray-600">
                                {{ strtoupper($payment->metode ?? '-') }}
                            </p>

                        </div>

                        {{-- Status --}}
                        <div class="flex items-center justify-between gap-3">

                            <p class="text-xs text-gray-500">
                                Status Pembayaran
                            </p>

                            @if($payment->status === 'success')

                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Berhasil
                                </span>

                            @elseif($payment->status === 'pending')

                                <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                    Belum Bayar
                                </span>

                            @elseif($payment->status === 'failed')

                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                    Gagal
                                </span>

                            @elseif($payment->status === 'expire')

                                <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                    Expired
                                </span>

                            @else

                                <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                    {{ ucfirst($payment->status) }}
                                </span>

                            @endif

                        </div>

                        {{-- Tanggal --}}
                        <div class="pt-2 border-t border-gray-100">

                            <p class="text-xs text-gray-500">
                                Tanggal Pembayaran
                            </p>

                            <p class="text-sm text-gray-600 mt-1">
                                {{ $payment->paid_at?->format('d/m/Y H:i') ?? 'Belum Bayar' }}
                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="p-10 text-center">

                <h2 class="text-lg font-semibold text-gray-800">
                    Belum Ada Pembayaran
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Pembayaran pesanan kamu akan muncul di sini.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection
