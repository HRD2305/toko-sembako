@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Detail Produk</h2>
    <p><strong>Nama:</strong> {{ $product->name }}</p>
    <p><strong>Kategori:</strong> {{ $product->category }}</p>
    <p><strong>Harga:</strong> Rp {{ number_format($product->price, 2) }}</p>
    <p><strong>Stok:</strong> {{ $product->stock }}</p>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
