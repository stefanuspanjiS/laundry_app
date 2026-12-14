<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\LaundryStatus;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan pelanggan.
     */
    public function index()
    {
        $pesanan = Transaction::with([
                'details.package',
                'payment',
            ])
            ->where('customer_id', auth()->id())
            ->latest('tanggal_masuk')
            ->latest('id')
            ->paginate(5);

        return view('pelanggan.orders.index', compact('pesanan'));
    }


    /**
     * Menampilkan form buat pesanan.
     */
    public function create()
    {
        $packages = Package::where('status', true)
            ->orderBy('id')
            ->get();

        return view('pelanggan.orders.create', compact('packages'));
    }


    /**
     * Menyimpan pesanan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_id' => [
                'required',
                'exists:packages,id',
            ],

            'pickup_address' => [
                'required',
                'string',
                'max:255',
            ],

            'pickup_latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'pickup_longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],
        ], [
            'package_id.required' => 'Silakan pilih paket laundry.',
            'package_id.exists' => 'Paket laundry tidak ditemukan.',

            'pickup_address.required' => 'Alamat penjemputan wajib diisi.',
            'pickup_address.max' => 'Alamat penjemputan maksimal 255 karakter.',

            'pickup_latitude.required' => 'Silakan tentukan lokasi penjemputan pada peta.',
            'pickup_latitude.numeric' => 'Koordinat latitude tidak valid.',

            'pickup_longitude.required' => 'Silakan tentukan lokasi penjemputan pada peta.',
            'pickup_longitude.numeric' => 'Koordinat longitude tidak valid.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Ambil paket aktif
        |--------------------------------------------------------------------------
        */

        $package = Package::where('status', true)
            ->findOrFail($validated['package_id']);


        /*
        |--------------------------------------------------------------------------
        | Nilai awal transaksi
        |--------------------------------------------------------------------------
        |
        | Berat dan total pembayaran belum ditentukan karena pakaian
        | akan ditimbang terlebih dahulu oleh pihak laundry.
        |
        */

        $berat = 0;

        $harga = (float) $package->harga_per_kg;

        $subtotal = 0;

        $diskon = 0;

        $totalBayar = 0;


        /*
        |--------------------------------------------------------------------------
        | Simpan transaksi
        |--------------------------------------------------------------------------
        */

        $transaction = DB::transaction(function () use (
            $berat,
            $harga,
            $subtotal,
            $diskon,
            $totalBayar,
            $package,
            $validated
        ) {

            /*
            |--------------------------------------------------------------------------
            | Invoice
            |--------------------------------------------------------------------------
            */

            $invoice = 'INV-' . now()->format('Ymd') . '-' . strtoupper(
                Str::random(6)
            );


            /*
            |--------------------------------------------------------------------------
            | Transaction
            |--------------------------------------------------------------------------
            */

            $transaction = Transaction::create([
                'invoice' => $invoice,

                'customer_id' => auth()->id(),

                // Pesanan dari pelanggan belum memiliki kasir
                'cashier_id' => null,

                // Berat akan diisi setelah pakaian ditimbang
                'total_berat' => $berat,

                'subtotal' => $subtotal,

                'diskon' => $diskon,

                'total_bayar' => $totalBayar,

                // Belum dilakukan pembayaran
                'status_pembayaran' => 'belum_bayar',

                // Status laundry awal
                'status_laundry' => 'belum_dikonfirmasi',

                'tanggal_masuk' => now(),

                'tanggal_selesai' => null,

                // Lokasi penjemputan pelanggan
                'pickup_address' => $validated['pickup_address'],

                'pickup_latitude' => $validated['pickup_latitude'],

                'pickup_longitude' => $validated['pickup_longitude'],
            ]);


            /*
            |--------------------------------------------------------------------------
            | Transaction Detail
            |--------------------------------------------------------------------------
            */

            TransactionDetail::create([
                'transaction_id' => $transaction->id,

                'package_id' => $package->id,

                // Berat akan diisi oleh petugas laundry
                'berat' => $berat,

                'harga' => $harga,

                'subtotal' => $subtotal,
            ]);


            /*
            |--------------------------------------------------------------------------
            | Payment
            |--------------------------------------------------------------------------
            |
            | Record pembayaran dibuat dengan jumlah 0.
            | Jumlah pembayaran akan diperbarui setelah pakaian ditimbang.
            |
            */

            Payment::create([
                'transaction_id' => $transaction->id,

                // Metode belum dipilih
                'metode' => null,

                // Menunggu proses penimbangan dan pembayaran
                'status' => 'pending',

                'jumlah' => $totalBayar,

                'midtrans_order_id' => null,

                'midtrans_transaction_id' => null,

                'paid_at' => null,
            ]);


            /*
            |--------------------------------------------------------------------------
            | Laundry Status History
            |--------------------------------------------------------------------------
            */

            LaundryStatus::create([
                'transaction_id' => $transaction->id,

                'status' => 'belum_dikonfirmasi',

                'keterangan' => 'Pesanan dibuat oleh pelanggan. Menunggu penjemputan dan penimbangan pakaian.',

                'updated_by' => auth()->id(),
            ]);


            return $transaction;
        });


        /*
        |--------------------------------------------------------------------------
        | Redirect ke halaman konfirmasi pesanan
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('pelanggan.orders.show', $transaction)
            ->with('success', 'Pesanan berhasil dibuat. Silakan menunggu penjemputan dan penimbangan pakaian.');
    }


    /**
     * Menampilkan detail pesanan pelanggan.
     */
    public function show(Transaction $transaction)
    {
        /*
        |--------------------------------------------------------------------------
        | Pastikan transaksi milik pelanggan yang sedang login
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $transaction->customer_id === auth()->id(),
            403
        );


        $transaction->load([
            'customer',
            'details.package',
            'payment',
            'laundryStatuses',
            'laundryStatuses.updater',
        ]);


        return view(
            'pelanggan.orders.show',
            compact('transaction')
        );
    }
}
