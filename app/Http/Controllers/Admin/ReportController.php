<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Expense;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $dariTanggal = $request->input('dari_tanggal');
        $sampaiTanggal = $request->input('sampai_tanggal');

        $jenisLaporan = $request->input('jenis_laporan', 'semua');

        // Validasi pilihan jenis laporan
        if (!in_array($jenisLaporan, ['semua', 'pemasukan', 'pengeluaran'])) {
            $jenisLaporan = 'semua';
        }


        // ==========================================
        // DATA PEMASUKAN
        // ==========================================

        $transaksiQuery = Transaction::query()
            ->where('status_pembayaran', 'dibayar');

        // Filter tanggal pemasukan
        if ($dariTanggal) {
            $transaksiQuery->whereDate('tanggal_masuk', '>=', $dariTanggal);
        }

        if ($sampaiTanggal) {
            $transaksiQuery->whereDate('tanggal_masuk', '<=', $sampaiTanggal);
        }

        // Ringkasan pemasukan
        $totalTransaksi = (clone $transaksiQuery)->count();

        $totalBerat = (clone $transaksiQuery)->sum('total_berat');

        // Pendapatan kotor sebelum diskon
        $pendapatanKotor = (clone $transaksiQuery)->sum('subtotal');

        // Total pendapatan setelah diskon
        $totalPendapatan = (clone $transaksiQuery)->sum('total_bayar');

        // Ambil data transaksi pemasukan
        $transaksiPemasukan = (clone $transaksiQuery)
            ->with('customer')
            ->latest('tanggal_masuk')
            ->get();


        // ==========================================
        // DATA PENGELUARAN
        // ==========================================

        $pengeluaranQuery = Expense::query();

        // Filter tanggal pengeluaran
        if ($dariTanggal) {
            $pengeluaranQuery->whereDate('tanggal', '>=', $dariTanggal);
        }

        if ($sampaiTanggal) {
            $pengeluaranQuery->whereDate('tanggal', '<=', $sampaiTanggal);
        }

        // Total seluruh pengeluaran
        $totalPengeluaran = (clone $pengeluaranQuery)->sum('jumlah');

        // Ambil data pengeluaran
        $pengeluaran = (clone $pengeluaranQuery)
            ->latest('tanggal')
            ->get();


        // ==========================================
        // PERHITUNGAN LABA / RUGI
        // ==========================================

        $labaRugiBersih = $totalPendapatan - $totalPengeluaran;


        // ==========================================
        // GABUNGKAN PEMASUKAN DAN PENGELUARAN
        // ==========================================

        $laporanPemasukan = $transaksiPemasukan->map(function ($transaction) {
            return [
                'jenis' => 'Pemasukan',
                'referensi' => $transaction->invoice,
                'nama' => $transaction->customer->name ?? '-',
                'keterangan' => 'Transaksi laundry',
                'tanggal' => $transaction->tanggal_masuk,
                'nominal' => $transaction->total_bayar,
            ];
        });

        $laporanPengeluaran = $pengeluaran->map(function ($expense) {
            return [
                'jenis' => 'Pengeluaran',
                'referensi' => $expense->kategori,
                'nama' => $expense->kategori,
                'keterangan' => $expense->keterangan ?: '-',
                'tanggal' => $expense->tanggal,
                'nominal' => $expense->jumlah,
            ];
        });

        // Gabungkan kedua jenis laporan
        $laporan = $laporanPemasukan
            ->concat($laporanPengeluaran)
            ->sortByDesc(function ($item) {
                return $item['tanggal']->timestamp;
            })
            ->values();


        // ==========================================
        // FILTER JENIS LAPORAN
        // ==========================================

        if ($jenisLaporan === 'pemasukan') {
            $laporan = $laporan
                ->where('jenis', 'Pemasukan')
                ->values();
        } elseif ($jenisLaporan === 'pengeluaran') {
            $laporan = $laporan
                ->where('jenis', 'Pengeluaran')
                ->values();
        }


        return view('admin.reports.index', compact(
            'dariTanggal',
            'sampaiTanggal',
            'jenisLaporan',
            'totalTransaksi',
            'totalBerat',
            'pendapatanKotor',
            'totalPendapatan',
            'totalPengeluaran',
            'labaRugiBersih',
            'laporan'
        ));
    }
}
