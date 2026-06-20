@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card border-0 shadow-lg rounded-4 p-4">
                <div class="mb-3">
                    <i class="bi bi-wallet2 text-success" style="font-size: 4rem;"></i>
                </div>
                <h2 class="fw-bold">Selesaikan Pembayaran</h2>
                <p class="text-muted">Halo <strong>{{ $customer }}</strong>, silahkan transfer sesuai nominal di bawah ini untuk memproses pesanan Anda.</p>
                
                <div class="bg-light p-4 rounded-4 my-4">
                    <span class="text-muted d-block small text-uppercase">Total Tagihan</span>
                    <h1 class="fw-bold text-success mb-0">Rp {{ number_format($totalPayment, 0, ',', '.') }}</h1>
                </div>

                <div class="text-start mb-4">
                    <label class="small fw-bold text-muted text-uppercase">Metode Transfer (Dummy):</label>
                    <div class="d-flex align-items-center border p-3 rounded-3 mt-2">
                        <i class="bi bi-bank fs-3 me-3 text-primary"></i>
                        <div>
                            <div class="fw-bold">BANK BCA (Virtual Account)</div>
                            <div class="text-primary fw-bold fs-5">8830 0812 3456 7890</div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info border-0 rounded-4 small">
                    <i class="bi bi-info-circle-fill me-1"></i> Pesanan akan diproses otomatis setelah admin memvalidasi pembayaran Anda di sistem dashboard.
                </div>

                <a href="{{ route('track.index') }}" class="btn btn-success btn-lg w-100 rounded-pill fw-bold shadow">Cek Status Pesanan</a>
                <a href="{{ route('home') }}" class="btn btn-link mt-2 text-decoration-none text-muted">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection