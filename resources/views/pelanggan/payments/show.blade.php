@extends('layouts.pelanggan')

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Pembayaran
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Pilih metode pembayaran untuk pesanan kamu.
        </p>
    </div>

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3">
            <p class="text-sm text-red-700">
                {{ session('error') }}
            </p>
        </div>
    @endif

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3">
            <p class="text-sm text-green-700">
                {{ session('success') }}
            </p>
        </div>
    @endif


    {{-- Ringkasan --}}
    <div class="rounded-xl border border-gray-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-6 py-5">

            <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                Invoice
            </p>

            <p class="mt-1 text-lg font-bold text-gray-800">
                {{ $payment->transaction?->invoice }}
            </p>

        </div>


        <div class="p-6">

            <div class="flex justify-between">

                <span class="text-sm text-gray-500">
                    Total Pembayaran
                </span>

                <span class="text-xl font-bold text-blue-600">
                    Rp {{ number_format($payment->jumlah, 0, ',', '.') }}
                </span>

            </div>


            <div class="mt-4 flex justify-between items-center">

                <span class="text-sm text-gray-500">
                    Status
                </span>

                @if($payment->status === 'success')
                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                        Berhasil
                    </span>

                @elseif($payment->status === 'pending')
                    <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                        Menunggu Pembayaran
                    </span>

                @elseif($payment->status === 'failed')
                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                        Gagal
                    </span>

                @else
                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                        {{ ucfirst($payment->status) }}
                    </span>
                @endif

            </div>

        </div>

    </div>


    {{-- Pilihan Metode --}}
    @if($payment->status === 'pending' && $payment->jumlah > 0)

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            {{-- Cash --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-gray-100">

                    <svg
                        class="h-6 w-6 text-gray-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-2m4-6h-6m0 0l2-2m-2 2l2 2"
                        />
                    </svg>

                </div>


                <h2 class="mt-4 text-lg font-semibold text-gray-800">
                    Cash
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Pembayaran dilakukan secara langsung kepada kasir.
                </p>


                <a
                    href="{{ route('pelanggan.payments.cash', $payment) }}"
                    class="mt-5 inline-flex w-full items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                >
                    Pilih Cash
                </a>

            </div>


            {{-- Midtrans --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-gray-100">

                    <svg
                        class="h-6 w-6 text-gray-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 10h18M7 15h1m3 0h2m-8 4h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                        />
                    </svg>

                </div>


                <h2 class="mt-4 text-lg font-semibold text-gray-800">
                    Midtrans
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Bayar secara online menggunakan metode pembayaran yang tersedia.
                </p>


                <a
                    href="{{ route('pelanggan.payments.midtrans', $payment) }}"
                    class="mt-5 inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700"
                >
                    @if($payment->snap_token)
                        Lanjutkan Pembayaran
                    @else
                        Bayar dengan Midtrans
                    @endif
                </a>

            </div>

        </div>

     @elseif($payment->status === 'pending' && $payment->jumlah <= 0)

        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-5">
            <div class="flex items-start gap-3">

                <div class="text-yellow-600 text-xl">
                    ⚠
                </div>

                <div>
                    <h3 class="font-semibold text-yellow-800">
                        Pembayaran Belum Tersedia
                    </h3>

                    <p class="mt-1 text-sm text-yellow-700">
                        Pesanan kamu masih menunggu proses penimbangan dan
                        validasi berat oleh admin. Silakan tunggu hingga
                        nominal pembayaran ditentukan.
                    </p>
                </div>

            </div>
        </div>

    @else

        <div class="rounded-xl border border-gray-100 bg-white p-6 text-center shadow-sm">

            <p class="text-sm text-gray-500">
                Pembayaran ini sudah tidak berada dalam status pending.
            </p>

        </div>

    @endif


    <div>

        <a
            href="{{ route('pelanggan.orders.show', $payment->transaction) }}"
            class="text-sm font-medium text-gray-600 hover:text-gray-800"
        >
            ← Kembali ke Detail Pesanan
        </a>

    </div>

</div>

@endsection
