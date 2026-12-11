
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="dashboard-heading">
    <div>
        <span class="admin-label">ADMINISTRATION</span>
        <h1>Dashboard Admin</h1>
        <p>Selamat datang di panel pengelolaan Tanjak Bermarwah.</p>
    </div>

    <a href="{{ route('home') }}" class="visit-website">
        LIHAT WEBSITE ↗
    </a>
</div>

<div class="dashboard-stats">

    <div class="stat-card">
        <span class="stat-icon">▣</span>
        <p>Total Produk</p>
        <h2>{{ $totalProducts }}</h2>
        <small>Semua produk katalog</small>
    </div>

    <div class="stat-card">
        <span class="stat-icon">◆</span>
        <p>Produk Aktif</p>
        <h2>{{ $activeProducts }}</h2>
        <small>Produk yang ditampilkan</small>
    </div>

    <div class="stat-card">
        <span class="stat-icon">▤</span>
        <p>Total Pesanan</p>
        <h2>{{ $totalOrders }}</h2>
        <small>Seluruh transaksi pelanggan</small>
    </div>

    <div class="stat-card">
        <span class="stat-icon">◷</span>
        <p>Pesanan Pending</p>
        <h2>{{ $pendingOrders }}</h2>
        <small>Menunggu konfirmasi</small>
    </div>

</div>

<section class="dashboard-content">

    <div class="dashboard-section-heading">
        <h2>Pengelolaan Website</h2>
        <p>Pilih bagian yang ingin dikelola.</p>
    </div>

    <div class="management-grid">

        <div class="management-card">
            <div class="management-icon">▣</div>
            <h3>Katalog Produk</h3>
            <p>Mengelola nama tanjak, kategori, harga, stok, gambar, dan deskripsi produk.</p>

            <a href="{{ route('admin.products.index') }}" class="management-link">
                KELOLA PRODUK →
            </a>
        </div>

        <div class="management-card">
            <div class="management-icon">▤</div>
            <h3>Data Pemesanan</h3>
            <p>Melihat daftar pesanan pelanggan, detail produk, dan status transaksi.</p>
            <span class="management-status">Tahap berikutnya</span>
        </div>

        <div class="management-card">
            <div class="management-icon">◈</div>
            <h3>Website Customer</h3>
            <p>Melihat tampilan website dan halaman katalog pelanggan.</p>

            <a href="{{ route('katalog.index') }}" class="management-link">
                BUKA KATALOG →
            </a>
        </div>

    </div>

</section>

@endsection
