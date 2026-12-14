
@extends('layouts.pelanggan')

@section('content')

<div class="w-full min-w-0 space-y-6">

    {{-- Header --}}
    <div class="min-w-0">
        <h1 class="text-xl font-bold text-gray-800 sm:text-2xl">
            Buat Pesanan
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Pilih paket laundry dan tentukan lokasi penjemputan pakaian.
        </p>
    </div>


    {{-- Error --}}
    @if($errors->any())

        <div class="w-full min-w-0 rounded-lg border border-red-200 bg-red-50 p-4">

            <div class="flex items-start">

                <svg
                    class="h-5 w-5 shrink-0 text-red-500"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4m0 4h.01M10.29 3.86l-7.36 12.75A2 2 0 004.66 19h14.68a2 2 0 001.73-2.39L13.71 3.86a2 2 0 00-3.42 0z"
                    />
                </svg>

                <div class="ml-3 min-w-0">

                    <h3 class="text-sm font-semibold text-red-800">
                        Terdapat kesalahan
                    </h3>

                    <ul class="mt-1 list-disc break-words pl-5 text-sm text-red-700">

                        @foreach($errors->all() as $error)

                            <li class="break-words">
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif


    {{-- Success --}}
    @if(session('success'))

        <div class="w-full min-w-0 rounded-lg border border-green-200 bg-green-50 p-4">

            <p class="break-words text-sm font-medium text-green-700">
                {{ session('success') }}
            </p>

        </div>

    @endif


    {{-- Form --}}
    <div class="w-full min-w-0 overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">

        <form
            action="{{ route('pelanggan.orders.store') }}"
            method="POST"
            class="w-full min-w-0 space-y-5 p-4 sm:space-y-6 sm:p-6"
        >

            @csrf


            {{-- Pilih Paket --}}
            <div class="min-w-0">

                <label
                    for="package_id"
                    class="block text-sm font-medium text-gray-700"
                >
                    Paket Laundry
                </label>

                <select
                    name="package_id"
                    id="package_id"
                    required
                    class="mt-2 block w-full min-w-0 rounded-lg border border-gray-300 bg-white px-3 py-3 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:px-4"
                >

                    <option value="">
                        -- Pilih Paket Laundry --
                    </option>

                    @foreach($packages as $package)

                        <option
                            value="{{ $package->id }}"
                            @selected(old('package_id') == $package->id)
                        >
                            {{ $package->nama_paket }}
                            - Rp {{ number_format($package->harga_per_kg, 0, ',', '.') }}/kg
                        </option>

                    @endforeach

                </select>

                @if($packages->count() === 0)

                    <p class="mt-2 break-words text-sm text-red-600">
                        Belum ada paket laundry yang tersedia.
                    </p>

                @endif

            </div>


            {{-- Lokasi Penjemputan --}}
            <div class="min-w-0">

                <label
                    for="pickup_address"
                    class="block text-sm font-medium text-gray-700"
                >
                    Alamat Penjemputan
                </label>

                <textarea
                    name="pickup_address"
                    id="pickup_address"
                    rows="3"
                    placeholder="Masukkan alamat penjemputan atau pilih titik pada peta"
                    class="mt-2 block w-full min-w-0 rounded-lg border border-gray-300 px-3 py-3 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:px-4"
                >{{ old('pickup_address', auth()->user()->address) }}</textarea>

                <p class="mt-2 text-xs text-gray-500">
                    Jika alamat tidak diisi, sistem dapat menggunakan alamat
                    yang tersimpan pada profil pelanggan.
                </p>

            </div>


            {{-- Peta OpenStreetMap --}}
            <div class="min-w-0">

                <label class="block text-sm font-medium text-gray-700">
                    Titik Lokasi Penjemputan
                </label>

                <p class="mt-1 text-xs text-gray-500">
                    Klik pada peta atau geser penanda untuk menentukan lokasi penjemputan.
                </p>

                <div
                    id="pickup-map"
                    class="z-0 mt-3 h-80 w-full overflow-hidden rounded-lg border border-gray-300 sm:h-96"
                ></div>

                <p
                    id="coordinate-info"
                    class="mt-2 break-words text-xs text-gray-500"
                >
                    Belum ada titik lokasi yang dipilih.
                </p>

                {{-- Koordinat Latitude --}}
                <input
                    type="hidden"
                    name="pickup_latitude"
                    id="pickup_latitude"
                    value="{{ old('pickup_latitude') }}"
                >

                {{-- Koordinat Longitude --}}
                <input
                    type="hidden"
                    name="pickup_longitude"
                    id="pickup_longitude"
                    value="{{ old('pickup_longitude') }}"
                >

                <button
                    type="button"
                    id="reset-location"
                    class="mt-3 text-sm font-medium text-red-600 transition hover:text-red-700"
                >
                    Hapus titik lokasi
                </button>

            </div>


            {{-- Informasi Penimbangan --}}
            <div class="w-full min-w-0 rounded-lg bg-blue-50 p-4">

                <p class="text-sm text-blue-800">
                    Berat pakaian akan ditimbang oleh pihak laundry setelah
                    proses penjemputan. Total pembayaran akan dihitung
                    berdasarkan berat aktual tersebut.
                </p>

            </div>


            {{-- Button --}}
            <div class="flex w-full flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('pelanggan.orders.index') }}"
                    class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 sm:w-auto"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 sm:w-auto"
                >
                    Buat Pesanan
                </button>

            </div>

        </form>

    </div>

</div>


{{-- Leaflet CSS --}}
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    crossorigin=""
>


{{-- Leaflet JavaScript --}}
<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    crossorigin=""
></script>


{{-- JavaScript Peta --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const latitudeInput = document.getElementById('pickup_latitude');
    const longitudeInput = document.getElementById('pickup_longitude');
    const coordinateInfo = document.getElementById('coordinate-info');
    const resetButton = document.getElementById('reset-location');

    // Titik awal peta: Indonesia
    const defaultLatitude = -2.5489;
    const defaultLongitude = 118.0149;

    // Ambil koordinat lama jika form dikembalikan karena validasi gagal
    const oldLatitude = parseFloat(latitudeInput.value);
    const oldLongitude = parseFloat(longitudeInput.value);

    const hasOldLocation =
        Number.isFinite(oldLatitude) &&
        Number.isFinite(oldLongitude);

    // Inisialisasi peta
    const map = L.map('pickup-map').setView(
        hasOldLocation
            ? [oldLatitude, oldLongitude]
            : [defaultLatitude, defaultLongitude],
        hasOldLocation ? 16 : 5
    );

    // Tile OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;


    // Memasang atau memindahkan marker
    function setLocation(latitude, longitude) {

        latitudeInput.value = latitude.toFixed(7);
        longitudeInput.value = longitude.toFixed(7);

        if (marker) {

            marker.setLatLng([latitude, longitude]);

        } else {

            marker = L.marker([latitude, longitude], {
                draggable: true
            }).addTo(map);

            // Jika marker digeser
            marker.on('dragend', function (event) {

                const position = event.target.getLatLng();

                setLocation(
                    position.lat,
                    position.lng
                );

            });

        }

        coordinateInfo.textContent =
            'Latitude: ' + latitude.toFixed(7) +
            ' | Longitude: ' + longitude.toFixed(7);

    }


    // Klik peta untuk memilih lokasi
    map.on('click', function (event) {

        setLocation(
            event.latlng.lat,
            event.latlng.lng
        );

    });


    // Tampilkan kembali marker jika ada koordinat lama
    if (hasOldLocation) {

        setLocation(
            oldLatitude,
            oldLongitude
        );

    }


    // Hapus titik lokasi
    resetButton.addEventListener('click', function () {

        latitudeInput.value = '';
        longitudeInput.value = '';

        if (marker) {

            map.removeLayer(marker);
            marker = null;

        }

        coordinateInfo.textContent =
            'Belum ada titik lokasi yang dipilih.';

    });


    // Memastikan ukuran peta tampil dengan benar
    setTimeout(function () {

        map.invalidateSize();

    }, 300);

});
</script>

@endsection
