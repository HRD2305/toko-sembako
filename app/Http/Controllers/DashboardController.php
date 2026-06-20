<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total macam produk di database
        $totalProducts = Product::count();
        
        // Menghitung total item yang sedang ada di keranjang (session)
        $cart = session()->get('cart', []);
        $totalCartItems = array_sum(array_column($cart, 'quantity'));

        return view('dashboard', compact('totalProducts', 'totalCartItems'));
    }
}