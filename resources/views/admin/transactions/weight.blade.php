
@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Konfirmasi Berat Aktual
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Masukkan hasil penimbangan pakaian untuk menentukan total pembayaran.
        </p>
    </div>


    {{-- Informasi Transaksi --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 sm:p-6">

        <h2 class="font-semibold text-gray-900 mb-5">
            Informasi Transaksi
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            <div>
                <p class="text-xs text-gray-500">
                    Invoice
                </p>

                <p class="font-medium text-gray-900 mt-1 break-all">
                    {{ $transaction->invoice }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">
                    Pelanggan
                </p>

                <p class="font-medium text-gray-900 mt-1 break-words">
                    {{ $transaction->customer->name }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">
                    Tanggal Masuk
                </p>

                <p class="font-medium text-gray-900 mt-1">
                    {{ $transaction->tanggal_masuk->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">
                    Status Laundry
                </p>

                <span class="inline-flex mt-1 px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-medium">
                    Belum Dikonfirmasi
                </span>
            </div>

        </div>

    </div>


    {{-- Error Validasi --}}
    @if($errors->any())

        <div class="rounded-xl border border-red-200 bg-red-50 p-4">

            <p class="text-sm font-semibold text-red-800">
                Terdapat kesalahan
            </p>

            <ul class="mt-2 list-disc pl-5 text-sm text-red-700">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- Form Konfirmasi Berat --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="p-4 sm:p-6 border-b border-gray-100">

            <h2 class="font-semibold text-gray-900">
                Penimbangan Laundry
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Masukkan berat aktual setiap paket dalam kilogram.
            </p>

        </div>


        <form
            action="{{ route('admin.transactions.weight.update', $transaction) }}"
            method="POST"
            class="p-4 sm:p-6 space-y-6"
        >

            @csrf
            @method('PUT')


            @foreach($transaction->details as $index => $detail)

                <div class="rounded-xl border border-gray-200 p-4 space-y-4">

                    <div>
                        <p class="text-xs text-gray-500">
                            Paket Laundry {{ $index + 1 }}
                        </p>

                        <h3 class="font-semibold text-gray-900 mt-1">
                            {{ $detail->package->nama_paket }}
                        </h3>
                    </div>


                    <div class="flex items-center justify-between gap-4">

                        <span class="text-sm text-gray-500">
                            Harga per kg
                        </span>

                        <span class="text-sm font-medium text-gray-900">
                            Rp {{ number_format($detail->harga, 0, ',', '.') }}
                        </span>

                    </div>


                    <div>

                        <label
                            for="berat_{{ $index }}"
                            class="block text-sm font-medium text-gray-700"
                        >
                            Berat Aktual
                        </label>

                        <div class="relative mt-2">

                            <input
                                type="number"
                                name="details[{{ $index }}][berat]"
                                id="berat_{{ $index }}"
                                class="berat-input block w-full rounded-lg border border-gray-300 px-3 py-3 pr-12 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                min="0.1"
                                step="0.1"
                                value="{{ old('details.' . $index . '.berat') }}"
                                data-price="{{ $detail->harga }}"
                                required
                                placeholder="Contoh: 3.5"
                            >

                            <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-400">
                                kg
                            </span>

                        </div>

                    </div>


                    <div class="flex items-center justify-between gap-4">

                        <span class="text-sm text-gray-500">
                            Estimasi Subtotal
                        </span>

                        <span
                            id="subtotal_{{ $index }}"
                            class="text-sm font-semibold text-gray-900"
                        >
                            Rp 0
                        </span>

                    </div>

                </div>

            @endforeach


            {{-- Ringkasan --}}
            <div class="rounded-xl bg-gray-900 p-4 sm:p-5 text-white space-y-4">

                <h3 class="font-semibold">
                    Ringkasan Penimbangan
                </h3>

                <div class="flex items-center justify-between gap-4 text-sm">

                    <span class="text-gray-400">
                        Total Berat
                    </span>

                    <span id="total_berat" class="font-medium">
                        0 kg
                    </span>

                </div>

                <div class="flex items-center justify-between gap-4 text-sm">

                    <span class="text-gray-400">
                        Subtotal
                    </span>

                    <span id="total_subtotal" class="font-medium">
                        Rp 0
                    </span>

                </div>

                <div class="flex items-center justify-between gap-4 text-sm">

                    <span class="text-gray-400">
                        Diskon
                    </span>

                    <span class="font-medium">
                        Rp {{ number_format($transaction->diskon, 0, ',', '.') }}
                    </span>

                </div>

                <div class="border-t border-gray-700 pt-4 flex items-center justify-between gap-4">

                    <span class="font-semibold">
                        Estimasi Total Bayar
                    </span>

                    <span
                        id="total_bayar"
                        class="text-xl font-bold text-right"
                    >
                        Rp 0
                    </span>

                </div>

                <p class="text-xs text-gray-400">
                    Total pembayaran akan dihitung kembali oleh sistem saat berat dikonfirmasi.
                </p>

            </div>


            {{-- Tombol --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                <a
                    href="{{ route('admin.transactions.show', $transaction) }}"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 text-center hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700"
                >
                    Konfirmasi Berat
                </button>

            </div>

        </form>

    </div>

</div>


{{-- JavaScript Estimasi Perhitungan --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const beratInputs = document.querySelectorAll('.berat-input');

    const totalBeratElement = document.getElementById('total_berat');
    const totalSubtotalElement = document.getElementById('total_subtotal');
    const totalBayarElement = document.getElementById('total_bayar');

    const diskon = {{ (float) $transaction->diskon }};


    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(number);
    }


    function updateEstimate() {

        let totalBerat = 0;
        let totalSubtotal = 0;

        beratInputs.forEach(function (input, index) {

            const berat = parseFloat(input.value) || 0;
            const harga = parseFloat(input.dataset.price) || 0;

            const subtotal = berat * harga;

            totalBerat += berat;
            totalSubtotal += subtotal;

            document.getElementById('subtotal_' + index).textContent =
                'Rp ' + formatRupiah(subtotal);

        });


        const totalBayar = Math.max(0, totalSubtotal - diskon);

        totalBeratElement.textContent =
            totalBerat.toFixed(1) + ' kg';

        totalSubtotalElement.textContent =
            'Rp ' + formatRupiah(totalSubtotal);

        totalBayarElement.textContent =
            'Rp ' + formatRupiah(totalBayar);

    }


    beratInputs.forEach(function (input) {
        input.addEventListener('input', updateEstimate);
    });

    updateEstimate();

});
</script>

@endsection
