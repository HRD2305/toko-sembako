<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);
        $requestedQty = (int) $request->input('quantity', 1);
        $currentQty = isset($cart[$product->id]) ? $cart[$product->id]['quantity'] : 0;

        if ($currentQty + $requestedQty > $product->stock) {
            return redirect()->back()->with('error', 'Stok tidak cukup!');
        }

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $requestedQty;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => $requestedQty,
                "price" => $product->price,
                "category" => $product->category,
                "image" => $product->image
            ];
        }
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk berhasil masuk keranjang!');
    }

    // MEMPERBAIKI FITUR UPDATE (TAMBAH/KURANG DI KERANJANG)
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart');
        $product = Product::find($id);
        $action = $request->input('action');

        if (isset($cart[$id])) {
            if ($action == 'increase') {
                if ($cart[$id]['quantity'] + 1 > $product->stock) {
                    return redirect()->back()->with('error', 'Stok tidak mencukupi.');
                }
                $cart[$id]['quantity']++;
            } elseif ($action == 'decrease') {
                if ($cart[$id]['quantity'] > 1) {
                    $cart[$id]['quantity']--;
                } else {
                    unset($cart[$id]);
                }
            }
            session()->put('cart', $cart);
        }
        return redirect()->back();
    }

    // MEMPERBAIKI FITUR HAPUS PRODUK DARI KERANJANG
    public function remove($id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart');
        if (!$cart) return redirect()->route('home');

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'delivery_method' => 'required|in:ambil,kirim',
            'customer_address' => 'required_if:delivery_method,kirim',
        ]);

        $totalPayment = 0;
        foreach ($cart as $id => $details) {
            $product = Product::find($id);
            if ($product && $product->stock >= $details['quantity']) {
                $product->decrement('stock', $details['quantity']);
                
                $sale = Sale::create([
                    'product_name' => $product->name,
                    'quantity' => $details['quantity'],
                    'purchase_price' => $product->purchase_price,
                    'selling_price' => $product->price,
                    'total_price' => $product->price * $details['quantity'],
                    'profit' => ($product->price - $product->purchase_price) * $details['quantity'],
                    'customer_name' => $request->customer_name,
                    'customer_phone' => $request->customer_phone,
                    'delivery_method' => $request->delivery_method,
                    'customer_address' => $request->customer_address,
                    'status' => 'Menunggu Pembayaran',
                ]);
                $totalPayment += $sale->total_price;
            }
        }

        session()->forget('cart');
        $customer = $request->customer_name;
        return view('cart.payment', compact('totalPayment', 'customer'));
    }

    // --- FUNGSI YANG MENYEBABKAN ERROR JIKA TIDAK ADA ---

    /**
     * Menampilkan halaman awal lacak pesanan
     */
    public function track()
    {
        return view('track.index');
    }

    /**
     * Menangani pencarian status pesanan berdasarkan nomor HP
     */
    public function searchTrack(Request $request)
    {
        $request->validate([
            'customer_phone' => 'required',
        ]);

        $results = Sale::where('customer_phone', $request->customer_phone)
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('track.index', compact('results'));
    }
}