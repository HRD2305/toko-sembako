<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        // Paksa timezone ke Jakarta
        date_default_timezone_set('Asia/Jakarta');

        // 1. Ambil Statistik Utama
        $totalProducts = (int) Product::count();
        $totalStock = (int) Product::sum('stock');
        
        // 2. Ambil Produk dengan Stok Menipis (Misal di bawah atau sama dengan 5)
        // VARIABEL INI YANG SEBELUMNYA HILANG / TIDAK TERKIRIM
        $lowStockProducts = Product::where('stock', '<=', 5)->get();

        // 3. Ambil Riwayat Penjualan Terbaru
        $sales = Sale::latest()->get();
        
        // 4. Hitung Keuangan
        $totalRevenue = (float) Sale::sum('total_price') ?? 0;
        $totalProfit = (float) Sale::sum('profit') ?? 0;

        // 5. Ambil Waktu Sekarang untuk Header
        $currentTime = Carbon::now('Asia/Jakarta')->isoFormat('dddd, D MMMM YYYY');

        // Mengirimkan SEMUA variabel ke view
        return view('admin.dashboard', compact(
            'totalProducts', 
            'totalStock', 
            'lowStockProducts', // Pastikan variabel ini masuk di compact
            'sales', 
            'totalRevenue', 
            'totalProfit',
            'currentTime'
        ));
    }

    /**
     * Update Status Pesanan
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Pembayaran,Dibayar,Diproses,Dikirim,Selesai'
        ]);

        try {
            $sale = Sale::findOrFail($id);
            $sale->status = $request->status;
            $sale->save();

            return redirect()->back()->with('success', 'Status pesanan ' . $sale->customer_name . ' berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui status.');
        }
    }
}