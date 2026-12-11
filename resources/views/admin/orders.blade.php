@extends('admin.layouts.app')

@section('title', 'Manajemen Pesanan')

@section('content')

@php
    $mode = $mode ?? 'list';

    $statusLabels = [
        'pending' => 'Menunggu Konfirmasi',
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    $statusClasses = [
        'pending' => 'pending',
        'menunggu_konfirmasi' => 'pending',
        'diproses' => 'process',
        'selesai' => 'done',
        'dibatalkan' => 'cancel',
    ];
@endphp

<style>
    .orders-page {
        color: #f5f0e6;
    }

    .orders-page .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 30px;
    }

    .orders-page .page-eyebrow {
        color: #d6ae52;
        font-size: 11px;
        letter-spacing: 2px;
        font-weight: bold;
        margin-bottom: 12px;
    }

    .orders-page .page-title {
        font: 38px Georgia, serif;
        margin-bottom: 10px;
    }

    .orders-page .page-description {
        color: #aaa49a;
        font-size: 13px;
        line-height: 1.7;
    }

    .orders-page .order-card {
        background: #191919;
        border: 1px solid #393329;
        border-radius: 7px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .orders-page .order-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 15px;
        border: 1px solid transparent;
        border-radius: 4px;
        cursor: pointer;
        font-size: 11px;
        font-weight: bold;
        text-decoration: none;
        transition: .2s;
    }

    .orders-page .btn-gold {
        background: #d6ae52;
        color: #17130c;
    }

    .orders-page .btn-gold:hover {
        background: #edca77;
    }

    .orders-page .btn-outline {
        background: transparent;
        border-color: #514735;
        color: #f5f0e6;
    }

    .orders-page .btn-outline:hover {
        border-color: #d6ae52;
        color: #d6ae52;
    }

    .orders-page .btn-danger {
        background: #512522;
        color: #ffb4a9;
    }

    .orders-page .btn-small {
        padding: 8px 10px;
        font-size: 10px;
    }

    .orders-page .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .orders-page .order-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .orders-page .order-table th {
        color: #d6ae52;
        font-size: 10px;
        letter-spacing: 1px;
        text-align: left;
        padding: 15px 12px;
        border-bottom: 1px solid #393329;
        white-space: nowrap;
    }

    .orders-page .order-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #302b23;
        color: #ddd6ca;
        font-size: 12px;
        vertical-align: middle;
    }

    .orders-page .order-table tr:last-child td {
        border-bottom: none;
    }

    .orders-page .muted {
        color: #aaa49a;
    }

    .orders-page .status {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: bold;
        white-space: nowrap;
    }

    .orders-page .status.pending {
        background: #49391c;
        color: #f2ca72;
    }

    .orders-page .status.process {
        background: #18354b;
        color: #91cfff;
    }

    .orders-page .status.done {
        background: #1d422e;
        color: #8ee0a9;
    }

    .orders-page .status.cancel {
        background: #512522;
        color: #ffaaa0;
    }

    .orders-page .action-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .orders-page .filter-form {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 22px;
    }

    .orders-page .order-input {
        width: 100%;
        background: #101010;
        border: 1px solid #454034;
        border-radius: 4px;
        padding: 13px 14px;
        color: #f5f0e6;
        outline: none;
        font-size: 12px;
    }

    .orders-page .order-input:focus {
        border-color: #d6ae52;
    }

    .orders-page .filter-form .order-input {
        width: auto;
        min-width: 190px;
    }

    .orders-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .orders-page .form-group {
        margin-bottom: 18px;
        min-width: 0;
    }

    .orders-page .form-group.full {
        grid-column: 1 / -1;
    }

    .orders-page .form-group label {
        display: block;
        color: #e5d4a7;
        font-size: 10px;
        font-weight: bold;
        letter-spacing: .5px;
        margin-bottom: 9px;
    }

    .orders-page textarea.order-input {
        min-height: 110px;
        resize: vertical;
        line-height: 1.6;
    }

    .orders-page .form-error {
        color: #ff9288;
        font-size: 11px;
        margin-top: 7px;
    }

    .orders-page .alert {
        padding: 14px 17px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 12px;
        line-height: 1.7;
    }

    .orders-page .alert-success {
        background: #173522;
        border: 1px solid #326a43;
        color: #a9e5b7;
    }

    .orders-page .alert-error {
        background: #482321;
        border: 1px solid #7a3932;
        color: #ffb4a9;
    }

    .orders-page .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .orders-page .detail-item {
        background: #111;
        border: 1px solid #393329;
        border-radius: 5px;
        padding: 16px;
    }

    .orders-page .detail-item small {
        display: block;
        color: #aaa49a;
        font-size: 10px;
        margin-bottom: 9px;
    }

    .orders-page .detail-item strong {
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .orders-page .order-total {
        text-align: right;
        color: #d6ae52;
        font-size: 20px;
        font-weight: bold;
        margin: 22px 0;
    }

    .orders-page .order-item-row {
        display: grid;
        grid-template-columns: 2fr 1fr auto;
        gap: 12px;
        align-items: end;
        margin-bottom: 12px;
    }

    .orders-page .pagination {
        margin-top: 22px;
        color: #aaa49a;
        font-size: 12px;
    }

    .orders-page .pagination nav {
        margin-top: 12px;
    }

    .orders-page .empty-state {
        text-align: center;
        padding: 40px 15px;
        color: #aaa49a;
        font-size: 13px;
    }

    .orders-page .section-title {
        font: 22px Georgia, serif;
        margin-bottom: 22px;
    }

    .orders-page .card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    @media (max-width: 700px) {
        .orders-page .page-title {
            font-size: 29px;
        }

        .orders-page .order-card {
            padding: 16px;
        }

        .orders-page .form-grid,
        .orders-page .detail-grid {
            grid-template-columns: 1fr;
        }

        .orders-page .form-group.full,
        .orders-page .detail-item.full {
            grid-column: auto;
        }

        .orders-page .order-item-row {
            grid-template-columns: 1fr 1fr;
        }

        .orders-page .order-item-row .remove-item {
            grid-column: 1 / -1;
        }

        .orders-page .filter-form {
            align-items: stretch;
            flex-direction: column;
        }

        .orders-page .filter-form .order-input {
            width: 100%;
        }
    }
</style>


<div class="orders-page">

    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>

            <ul style="margin: 8px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- =====================================================
         1. DAFTAR PESANAN
    ====================================================== --}}

    @if ($mode === 'list')

        <div class="page-heading">

            <div>
                <div class="page-eyebrow">
                    ADMINISTRATION / TRANSAKSI
                </div>

                <h1 class="page-title">
                    Data Pesanan
                </h1>

                <p class="page-description">
                    Kelola seluruh pesanan yang masuk dari customer Tanjak Bermarwah.
                </p>
            </div>

            <a href="{{ route('admin.orders.create') }}"
               class="order-button btn-gold">
                + Tambah Pesanan
            </a>

        </div>


        <div class="order-card">

            {{-- PENCARIAN DAN FILTER --}}
            <form action="{{ route('admin.orders.index') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="search"
                    class="order-input"
                    placeholder="Cari nama, nomor, atau ID pesanan..."
                    value="{{ request('search') }}">

                <select name="status" class="order-input">

                    <option value="">Semua Status</option>

                    <option value="pending"
                        @selected(request('status') === 'pending')>
                        Menunggu Konfirmasi
                    </option>

                    <option value="menunggu_konfirmasi"
                        @selected(request('status') === 'menunggu_konfirmasi')>
                        Menunggu Konfirmasi (Lama)
                    </option>

                    <option value="diproses"
                        @selected(request('status') === 'diproses')>
                        Diproses
                    </option>

                    <option value="selesai"
                        @selected(request('status') === 'selesai')>
                        Selesai
                    </option>

                    <option value="dibatalkan"
                        @selected(request('status') === 'dibatalkan')>
                        Dibatalkan
                    </option>

                </select>

                <button type="submit"
                        class="order-button btn-gold">
                    Cari
                </button>

                <a href="{{ route('admin.orders.index') }}"
                   class="order-button btn-outline">
                    Reset
                </a>

            </form>


            {{-- TABEL PESANAN --}}
            <div class="table-responsive">

                <table class="order-table">

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>KODE PESANAN</th>
                            <th>NAMA CUSTOMER</th>
                            <th>WHATSAPP</th>
                            <th>JUMLAH PRODUK</th>
                            <th>TOTAL</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($orders as $order)

                            @php
                                $orderCode = 'TB-' .
                                    $order->created_at->format('Ymd') .
                                    '-' .
                                    str_pad($order->id, 6, '0', STR_PAD_LEFT);
                            @endphp

                            <tr>

                                <td>
                                    {{ $orders->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>{{ $orderCode }}</strong>

                                    <br>

                                    <small class="muted">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </td>

                                <td>
                                    {{ $order->customer_name }}
                                </td>

                                <td>
                                    {{ $order->customer_phone }}
                                </td>

                                <td>
                                    {{ $order->items_count }} item
                                </td>

                                <td>
                                    <strong>
                                        Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="status {{ $statusClasses[$order->status] ?? 'pending' }}">
                                        {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                    </span>
                                </td>

                                <td>

                                    <div class="action-group">

                                        <a
                                            href="{{ route('admin.orders.show', $order) }}"
                                            class="order-button btn-outline btn-small">
                                            Detail
                                        </a>

                                        <a
                                            href="{{ route('admin.orders.edit', $order) }}"
                                            class="order-button btn-gold btn-small">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.orders.destroy', $order) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="order-button btn-danger btn-small">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        Belum ada data pesanan.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="pagination">

                <span>
                    Menampilkan {{ $orders->firstItem() ?? 0 }}
                    sampai {{ $orders->lastItem() ?? 0 }}
                    dari {{ $orders->total() }} pesanan
                </span>

                {{ $orders->links() }}

            </div>

        </div>


    {{-- =====================================================
         2. TAMBAH PESANAN
    ====================================================== --}}

    @elseif ($mode === 'create')

        <div class="page-heading">

            <div>
                <div class="page-eyebrow">
                    ADMINISTRATION / TRANSAKSI
                </div>

                <h1 class="page-title">
                    Tambah Pesanan
                </h1>

                <p class="page-description">
                    Tambahkan pesanan customer secara manual melalui panel admin.
                </p>
            </div>

            <a href="{{ route('admin.orders.index') }}"
               class="order-button btn-outline">
                ← Kembali
            </a>

        </div>


        <form action="{{ route('admin.orders.store') }}"
              method="POST">

            @csrf


            {{-- INFORMASI CUSTOMER --}}
            <div class="order-card">

                <h3 class="section-title">
                    Informasi Customer
                </h3>

                <div class="form-grid">

                    <div class="form-group">

                        <label>Nama Customer *</label>

                        <input
                            type="text"
                            name="customer_name"
                            class="order-input"
                            value="{{ old('customer_name') }}"
                            placeholder="Masukkan nama customer"
                            required>

                        @error('customer_name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label>Nomor WhatsApp *</label>

                        <input
                            type="tel"
                            name="customer_phone"
                            class="order-input"
                            value="{{ old('customer_phone') }}"
                            placeholder="Contoh: 081234567890"
                            required>

                        @error('customer_phone')
                            <p class="form-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <div class="form-group full">

                        <label>Catatan Pesanan</label>

                        <textarea
                            name="notes"
                            class="order-input"
                            placeholder="Masukkan catatan pesanan">{{ old('notes') }}</textarea>

                        @error('notes')
                            <p class="form-error">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

            </div>


            {{-- PRODUK PESANAN --}}
            <div class="order-card">

                <div class="card-heading">

                    <h3 class="section-title" style="margin:0;">
                        Produk Pesanan
                    </h3>

                    <button
                        type="button"
                        id="addOrderItem"
                        class="order-button btn-outline">
                        + Tambah Produk
                    </button>

                </div>


                @if ($products->isEmpty())

                    <div class="alert alert-error">
                        Belum ada produk aktif dengan stok tersedia.
                        Tambahkan stok produk terlebih dahulu.
                    </div>

                @endif


                <div id="orderItemsContainer">

                    <div class="order-item-row" data-order-item-row>

                        <div class="form-group">

                            <label>Produk *</label>

                            <select
                                class="order-input item-product"
                                name="items[0][product_id]"
                                required>

                                <option value="">
                                    Pilih produk
                                </option>

                                @foreach ($products as $product)

                                    <option
                                        value="{{ $product->id }}"
                                        data-price="{{ $product->price }}"
                                        data-stock="{{ $product->stock }}">

                                        {{ $product->name }}
                                        — Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                        (Stok: {{ $product->stock }})

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="form-group">

                            <label>Jumlah *</label>

                            <input
                                type="number"
                                class="order-input item-quantity"
                                name="items[0][quantity]"
                                value="1"
                                min="1"
                                required>

                        </div>


                        <button
                            type="button"
                            class="order-button btn-danger remove-item"
                            style="margin-bottom:18px;"
                            disabled>
                            Hapus
                        </button>

                    </div>

                </div>


                <div class="order-total">
                    Estimasi Total:
                    <span id="estimatedTotal">Rp0</span>
                </div>

                <p class="muted" style="font-size:11px; line-height:1.7;">
                    Harga dan stok akan diperiksa kembali berdasarkan data produk di database.
                </p>

            </div>


            <div class="action-group">

                <button
                    type="submit"
                    class="order-button btn-gold"
                    @disabled($products->isEmpty())>
                    SIMPAN PESANAN
                </button>

                <a href="{{ route('admin.orders.index') }}"
                   class="order-button btn-outline">
                    BATAL
                </a>

            </div>

        </form>


    {{-- =====================================================
         3. DETAIL PESANAN
    ====================================================== --}}

    @elseif ($mode === 'show')

        @php
            $waNumber = preg_replace('/\D/', '', $order->customer_phone);

            if (str_starts_with($waNumber, '0')) {
                $waNumber = '62' . substr($waNumber, 1);
            }
        @endphp

        <div class="page-heading">

            <div>
                <div class="page-eyebrow">
                    ADMINISTRATION / DETAIL TRANSAKSI
                </div>

                <h1 class="page-title">
                    Detail Pesanan
                </h1>

                <p class="page-description">
                    Kode pesanan: {{ $orderCode }}
                </p>
            </div>

            <a href="{{ route('admin.orders.index') }}"
               class="order-button btn-outline">
                ← Kembali
            </a>

        </div>


        {{-- INFORMASI PESANAN --}}
        <div class="order-card">

            <div class="card-heading">

                <div>
                    <h3 class="section-title" style="margin-bottom:8px;">
                        Informasi Pesanan
                    </h3>

                    <p class="muted" style="font-size:12px;">
                        Dibuat pada
                        {{ $order->created_at->format('d F Y, H:i') }}
                    </p>
                </div>

                <span class="status {{ $statusClasses[$order->status] ?? 'pending' }}">
                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                </span>

            </div>


            <div class="detail-grid">

                <div class="detail-item">
                    <small>KODE PESANAN</small>
                    <strong>{{ $orderCode }}</strong>
                </div>

                <div class="detail-item">
                    <small>NAMA CUSTOMER</small>
                    <strong>{{ $order->customer_name }}</strong>
                </div>

                <div class="detail-item">
                    <small>NOMOR WHATSAPP</small>
                    <strong>{{ $order->customer_phone }}</strong>
                </div>

                <div class="detail-item">
                    <small>TOTAL PESANAN</small>
                    <strong style="color:#d6ae52;">
                        Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="detail-item full" style="grid-column:1/-1;">
                    <small>CATATAN PESANAN</small>
                    <strong>{{ $order->notes ?: '-' }}</strong>
                </div>

            </div>

        </div>


        {{-- DETAIL PRODUK --}}
        <div class="order-card">

            <h3 class="section-title">
                Produk yang Dipesan
            </h3>

            <div class="table-responsive">

                <table class="order-table">

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA PRODUK</th>
                            <th>HARGA</th>
                            <th>JUMLAH</th>
                            <th>SUBTOTAL</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($order->items as $item)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $item->product_name }}</td>

                                <td>
                                    Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                                </td>

                                <td>{{ $item->quantity }}</td>

                                <td>
                                    Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" style="text-align:center;">
                                    Tidak ada detail produk.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <div class="order-total">
                Total Pesanan:
                Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
            </div>

        </div>


        <div class="action-group">

            <a href="{{ route('admin.orders.edit', $order) }}"
               class="order-button btn-gold">
                EDIT PESANAN
            </a>

            <a
                href="https://wa.me/{{ $waNumber }}"
                target="_blank"
                rel="noopener"
                class="order-button btn-outline">
                HUBUNGI CUSTOMER VIA WHATSAPP
            </a>

        </div>


    {{-- =====================================================
         4. EDIT PESANAN
    ====================================================== --}}

    @elseif ($mode === 'edit')

        @php
            $orderCode = 'TB-' .
                $order->created_at->format('Ymd') .
                '-' .
                str_pad($order->id, 6, '0', STR_PAD_LEFT);
        @endphp

        <div class="page-heading">

            <div>
                <div class="page-eyebrow">
                    ADMINISTRATION / EDIT TRANSAKSI
                </div>

                <h1 class="page-title">
                    Edit Pesanan
                </h1>

                <p class="page-description">
                    Perbarui informasi customer dan status pesanan.
                </p>
            </div>

            <a href="{{ route('admin.orders.show', $order) }}"
               class="order-button btn-outline">
                ← Kembali
            </a>

        </div>


        <div class="order-card">

            <div style="margin-bottom:25px;">

                <span class="muted" style="font-size:11px;">
                    KODE PESANAN
                </span>

                <h3 style="color:#d6ae52; margin-top:7px;">
                    {{ $orderCode }}
                </h3>

            </div>


            <form
                action="{{ route('admin.orders.update', $order) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="form-grid">

                    <div class="form-group">

                        <label for="customer_name">
                            Nama Customer *
                        </label>

                        <input
                            type="text"
                            id="customer_name"
                            name="customer_name"
                            class="order-input"
                            value="{{ old('customer_name', $order->customer_name) }}"
                            required>

                        @error('customer_name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="customer_phone">
                            Nomor WhatsApp *
                        </label>

                        <input
                            type="tel"
                            id="customer_phone"
                            name="customer_phone"
                            class="order-input"
                            value="{{ old('customer_phone', $order->customer_phone) }}"
                            required>

                        @error('customer_phone')
                            <p class="form-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <div class="form-group full">

                        <label for="status">
                            Status Pesanan *
                        </label>

                        <select
                            name="status"
                            id="status"
                            class="order-input"
                            required>

                            <option value="pending"
                                @selected(old('status', $order->status) === 'pending')>
                                Menunggu Konfirmasi
                            </option>

                            <option value="menunggu_konfirmasi"
                                @selected(old('status', $order->status) === 'menunggu_konfirmasi')>
                                Menunggu Konfirmasi (Status Lama)
                            </option>

                            <option value="diproses"
                                @selected(old('status', $order->status) === 'diproses')>
                                Diproses
                            </option>

                            <option value="selesai"
                                @selected(old('status', $order->status) === 'selesai')>
                                Selesai
                            </option>

                            <option value="dibatalkan"
                                @selected(old('status', $order->status) === 'dibatalkan')>
                                Dibatalkan
                            </option>

                        </select>

                        @error('status')
                            <p class="form-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <div class="form-group full">

                        <label for="notes">
                            Catatan Pesanan
                        </label>

                        <textarea
                            name="notes"
                            id="notes"
                            class="order-input"
                            placeholder="Catatan pesanan customer">{{ old('notes', $order->notes) }}</textarea>

                        @error('notes')
                            <p class="form-error">{{ $message }}</p>
                        @enderror

                    </div>

                </div>


                <div class="action-group"
                     style="padding-top:18px; border-top:1px solid #393329;">

                    <button type="submit"
                            class="order-button btn-gold">
                        SIMPAN PERUBAHAN
                    </button>

                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="order-button btn-outline">
                        BATAL
                    </a>

                </div>

            </form>

        </div>


        {{-- RINGKASAN PRODUK --}}
        <div class="order-card">

            <h3 class="section-title">
                Ringkasan Produk
            </h3>

            <div class="table-responsive">

                <table class="order-table">

                    <thead>
                        <tr>
                            <th>PRODUK</th>
                            <th>HARGA</th>
                            <th>JUMLAH</th>
                            <th>SUBTOTAL</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($order->items as $item)

                            <tr>

                                <td>{{ $item->product_name }}</td>

                                <td>
                                    Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                                </td>

                                <td>{{ $item->quantity }}</td>

                                <td>
                                    Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <p class="muted" style="font-size:11px; margin-top:15px;">
                Halaman ini mengubah informasi customer dan status.
                Detail produk tidak diubah dari formulir ini.
            </p>

        </div>

    @endif

</div>


{{-- =====================================================
     JAVASCRIPT FORM TAMBAH PESANAN
====================================================== --}}

@if ($mode === 'create')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('orderItemsContainer');
    const addButton = document.getElementById('addOrderItem');
    const totalElement = document.getElementById('estimatedTotal');

    if (!container || !addButton || !totalElement) {
        return;
    }

    function formatRupiah(value) {
        return 'Rp' + Number(value).toLocaleString('id-ID');
    }

    function updateIndexes() {

        const rows = container.querySelectorAll('[data-order-item-row]');

        rows.forEach(function (row, index) {

            row.querySelector('.item-product').name =
                `items[${index}][product_id]`;

            row.querySelector('.item-quantity').name =
                `items[${index}][quantity]`;

            row.querySelector('.remove-item').disabled =
                rows.length === 1;

        });

    }

    function calculateTotal() {

        let total = 0;

        container.querySelectorAll('[data-order-item-row]').forEach(function (row) {

            const select = row.querySelector('.item-product');
            const quantityInput = row.querySelector('.item-quantity');

            const option = select.options[select.selectedIndex];

            const price = Number(option?.dataset.price || 0);
            const quantity = Number(quantityInput.value || 0);

            if (quantity > 0) {
                total += price * quantity;
            }

        });

        totalElement.textContent = formatRupiah(total);

    }

    function attachEvents(row) {

        const select = row.querySelector('.item-product');
        const quantityInput = row.querySelector('.item-quantity');

        select.addEventListener('change', function () {

            const option = this.options[this.selectedIndex];
            const stock = Number(option?.dataset.stock || 0);

            quantityInput.max = stock || '';
            quantityInput.value = 1;

            calculateTotal();

        });

        quantityInput.addEventListener('input', calculateTotal);

        row.querySelector('.remove-item').addEventListener('click', function () {

            const rows = container.querySelectorAll('[data-order-item-row]');

            if (rows.length > 1) {
                row.remove();
                updateIndexes();
                calculateTotal();
            }

        });

    }

    const firstRow = container.querySelector('[data-order-item-row]');

    if (!firstRow) {
        return;
    }

    attachEvents(firstRow);

    updateIndexes();
    calculateTotal();

    addButton.addEventListener('click', function () {

        const newRow = firstRow.cloneNode(true);

        newRow.querySelector('.item-product').value = '';
        newRow.querySelector('.item-quantity').value = 1;
        newRow.querySelector('.item-quantity').removeAttribute('max');

        container.appendChild(newRow);

        attachEvents(newRow);

        updateIndexes();
        calculateTotal();

    });

});
</script>

@endif

@endsection