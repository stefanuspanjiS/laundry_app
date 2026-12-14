<?php

namespace App\Http\Controllers\Pelanggan;

use Midtrans\Config;
use Midtrans\Snap;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Daftar pembayaran milik pelanggan.
     */
    public function index()
    {
        $pembayaran = Payment::with([
                'transaction'
            ])
            ->whereHas('transaction', function ($query) {
                $query->where('customer_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('pelanggan.payments.index', compact('pembayaran'));
    }


    /**
     * Menampilkan halaman pembayaran.
     */
    public function show(Payment $payment)
    {
        /*
        |--------------------------------------------------------------------------
        | Pastikan payment milik pelanggan yang login
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $payment->transaction?->customer_id === auth()->id(),
            403
        );


        $payment->load([
            'transaction.customer',
            'transaction.details.package',
        ]);


        return view(
            'pelanggan.payments.show',
            compact('payment')
        );
    }

    public function cash(Payment $payment)
    {
        /*
        |--------------------------------------------------------------------------
        | Pastikan payment milik pelanggan login
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $payment->transaction?->customer_id === auth()->id(),
            403
        );


        /*
        |--------------------------------------------------------------------------
        | Hanya payment pending yang boleh memilih metode
        |--------------------------------------------------------------------------
        */

        if ($payment->status !== 'pending') {
            return redirect()
                ->route('pelanggan.payments.show', $payment)
                ->with('error', 'Pembayaran ini sudah diproses.');
        }


        /*
        |--------------------------------------------------------------------------
        | Simpan metode cash
        |--------------------------------------------------------------------------
        |
        | Status tetap pending.
        |
        */

        $payment->update([
            'metode' => 'cash',
            'status' => 'pending',
        ]);


        return redirect()
            ->route('pelanggan.payments.show', $payment)
            ->with(
                'success',
                'Metode pembayaran Cash dipilih. Silakan lakukan pembayaran kepada kasir.'
            );
    }

    public function midtrans(Payment $payment)
    {
        // Pastikan pembayaran milik pelanggan yang login
        abort_unless(
            $payment->transaction?->customer_id === auth()->id(),
            403
        );

        // Pastikan pembayaran masih pending
        if ($payment->status !== 'pending') {
            return redirect()
                ->route('pelanggan.payments.show', $payment)
                ->with('error', 'Pembayaran ini sudah diproses.');
        }

        // Pastikan nominal pembayaran sudah ditentukan
        if ((float) $payment->jumlah <= 0) {
            return redirect()
                ->route('pelanggan.payments.show', $payment)
                ->with(
                    'error',
                    'Pembayaran belum tersedia karena pesanan masih menunggu penimbangan dan validasi admin.'
                );
        }

        // Pastikan nominal pembayaran valid
        if ((float) $payment->jumlah <= 0) {
            return redirect()
                ->route('pelanggan.payments.show', $payment)
                ->with(
                    'error',
                    'Nominal pembayaran tidak valid. Silakan hubungi admin.'
                );
        }

        try {
            // Konfigurasi Midtrans
            Config::$serverKey = config('midtrans.serverKey');
            Config::$clientKey = config('midtrans.clientKey');
            Config::$isProduction = config('midtrans.isProduction');
            Config::$isSanitized = config('midtrans.isSanitized');
            Config::$is3ds = config('midtrans.is3ds');

            // Gunakan token dan URL lama jika sudah tersedia
            if (
                $payment->snap_token &&
                $payment->midtrans_redirect_url
            ) {
                return redirect()->away(
                    $payment->midtrans_redirect_url
                );
            }

            // Buat Order ID unik
            $orderId = 'PAY-' . $payment->id . '-' . now()->format('YmdHis');

            // Parameter transaksi Midtrans
            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $payment->jumlah,
                ],
                'credit_card' => [
                    'secure' => true,
                ],
            ];

            // Buat Snap Transaction
            $snapTransaction = Snap::createTransaction($params);

            // Simpan informasi Midtrans ke database
            $payment->update([
                'metode' => 'midtrans',
                'midtrans_order_id' => $orderId,
                'snap_token' => $snapTransaction->token,
                'midtrans_redirect_url' => $snapTransaction->redirect_url,
            ]);

            // Arahkan pelanggan ke halaman pembayaran Midtrans
            return redirect()->away(
                $snapTransaction->redirect_url
            );

        } catch (\Throwable $e) {

            Log::error('Midtrans Payment Error', [
                'payment_id' => $payment->id,
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('pelanggan.payments.show', $payment)
                ->with(
                    'error',
                    'Gagal menghubungkan ke Midtrans. Silakan coba kembali.'
                );
        }
    }

}
