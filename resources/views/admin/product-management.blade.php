
@extends('admin.layouts.app')

@section('title', 'Pengelolaan Produk')

@section('content')

<div class="product-management">

    <!-- =====================================
         PAGE HEADING
    ====================================== -->

    <div class="product-page-heading">

        <div>
            <span class="admin-label">
                PENGELOLAAN KATALOG
            </span>

            <h1>
                @if ($mode === 'index')
                    Data Produk
                @elseif ($mode === 'create')
                    Tambah Produk
                @else
                    Edit Produk
                @endif
            </h1>

            <p>
                @if ($mode === 'index')
                    Kelola seluruh produk Tanjak Bermarwah.
                @elseif ($mode === 'create')
                    Tambahkan produk baru ke katalog Tanjak Bermarwah.
                @else
                    Perbarui informasi produk Tanjak Bermarwah.
                @endif
            </p>
        </div>

        @if ($mode === 'index')

            <a
                href="{{ route('admin.products.create') }}"
                class="add-product-button">

                + TAMBAH PRODUK

            </a>

        @else

            <a
                href="{{ route('admin.products.index') }}"
                class="visit-website">

                KEMBALI KE PRODUK

            </a>

        @endif

    </div>


    <!-- =====================================
         NOTIFICATION
    ====================================== -->

    @if (session('success'))

        <div class="admin-alert success-message">
            {{ session('success') }}
        </div>

    @endif


    @if ($errors->any())

        <div class="admin-alert error-message">

            @foreach ($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif


    <!-- =====================================
         DAFTAR PRODUK
    ====================================== -->

    @if ($mode === 'index')

        <div class="product-table-card">

            <div class="product-table-heading">

                <h2>Daftar Katalog</h2>

                <span>
                    {{ $products->total() }} produk
                </span>

            </div>


            <div class="table-responsive">

                <table class="admin-product-table">

                    <thead>

                        <tr>
                            <th>GAMBAR</th>
                            <th>NAMA PRODUK</th>
                            <th>KATEGORI</th>
                            <th>HARGA</th>
                            <th>STOK</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($products as $product)

                            <tr>

                                <!-- GAMBAR -->
                                <td>

                                    @if ($product->image)

                                        <img
                                            src="{{ asset('storage/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="table-product-image">

                                    @else

                                        <div class="table-image-placeholder">
                                            TANJAK
                                        </div>

                                    @endif

                                </td>


                                <!-- NAMA PRODUK -->
                                <td>

                                    <strong>
                                        {{ $product->name }}
                                    </strong>

                                </td>


                                <!-- KATEGORI -->
                                <td>
                                    {{ $product->category ?? '-' }}
                                </td>


                                <!-- HARGA -->
                                <td>
                                    Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                </td>


                                <!-- STOK -->
                                <td>
                                    {{ $product->stock }}
                                </td>


                                <!-- STATUS -->
                                <td>

                                    @if ($product->is_active)

                                        <span class="status-active">
                                            AKTIF
                                        </span>

                                    @else

                                        <span class="status-inactive">
                                            NONAKTIF
                                        </span>

                                    @endif

                                </td>


                                <!-- AKSI -->
                                <td>

                                    <div class="table-actions">

                                        <a
                                            href="{{ route('admin.products.edit', $product) }}"
                                            class="edit-button">

                                            EDIT

                                        </a>


                                        <form
                                            action="{{ route('admin.products.destroy', $product) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="delete-button">

                                                HAPUS

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="empty-table">

                                    <div class="empty-product">

                                        <div class="empty-product-icon">
                                            ▣
                                        </div>

                                        <h3>Belum Ada Produk</h3>

                                        <p>
                                            Belum ada produk yang ditambahkan
                                            ke katalog Tanjak Bermarwah.
                                        </p>

                                        <a
                                            href="{{ route('admin.products.create') }}"
                                            class="add-product-button">

                                            + TAMBAH PRODUK PERTAMA

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- PAGINATION -->

            <div class="pagination-wrapper">

                {{ $products->links() }}

            </div>

        </div>


    <!-- =====================================
         FORM TAMBAH DAN EDIT PRODUK
    ====================================== -->

    @else

        <form
            action="{{ $mode === 'edit'
                ? route('admin.products.update', $product)
                : route('admin.products.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            @if ($mode === 'edit')

                @method('PUT')

            @endif


            <div class="product-form-card">


                <!-- NAMA PRODUK -->

                <div class="admin-form-group">

                    <label for="name">
                        NAMA TANJAK *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $product?->name) }}"
                        placeholder="Contoh: Lipatan Mahkota Melayu"
                        maxlength="255"
                        required>

                    @error('name')

                        <small class="field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <!-- KATEGORI -->

                <div class="admin-form-group">

                    <label for="category">
                        KATEGORI
                    </label>

                    <input
                        type="text"
                        id="category"
                        name="category"
                        value="{{ old('category', $product?->category) }}"
                        placeholder="Contoh: Tanjak Riau">

                    @error('category')

                        <small class="field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <!-- HARGA DAN STOK -->

                <div class="admin-form-row">


                    <!-- HARGA -->

                    <div class="admin-form-group">

                        <label for="price">
                            HARGA PRODUK (RP) *
                        </label>

                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price', $product?->price) }}"
                            placeholder="150000"
                            min="0"
                            step="0.01"
                            required>

                        @error('price')

                            <small class="field-error">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>


                    <!-- STOK -->

                    <div class="admin-form-group">

                        <label for="stock">
                            STOK PRODUK *
                        </label>

                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            value="{{ old('stock', $product?->stock ?? 0) }}"
                            placeholder="10"
                            min="0"
                            required>

                        @error('stock')

                            <small class="field-error">
                                {{ $message }}
                            </small>

                        @enderror

                    </div>

                </div>


                <!-- DESKRIPSI -->

                <div class="admin-form-group">

                    <label for="description">
                        DESKRIPSI PRODUK
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Tuliskan deskripsi detail tanjak...">{{ old('description', $product?->description) }}</textarea>

                    @error('description')

                        <small class="field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <!-- FOTO PRODUK -->

                <div class="admin-form-group">

                    <label for="image">
                        FOTO PRODUK
                    </label>


                    @if ($product?->image)

                        <div class="current-product-image">

                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}">

                            <span>
                                Foto produk saat ini
                            </span>

                        </div>

                    @endif


                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small class="input-help">

                        Format JPG, JPEG, PNG atau WEBP.
                        Maksimal 2 MB.

                        @if ($mode === 'edit')
                            Kosongkan jika tidak ingin mengganti foto.
                        @endif

                    </small>

                    @error('image')

                        <small class="field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <!-- STATUS PRODUK -->

                <div class="admin-form-group">

                    <label class="active-option">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $product?->is_active ?? true))>

                        <span>
                            Aktifkan produk agar tampil di katalog customer.
                        </span>

                    </label>

                </div>


                <!-- TOMBOL SIMPAN -->

                <div class="admin-form-actions">

                    <button
                        type="submit"
                        class="save-product-button">

                        @if ($mode === 'edit')

                            PERBARUI PRODUK

                        @else

                            SIMPAN PRODUK

                        @endif

                    </button>


                    <a
                        href="{{ route('admin.products.index') }}"
                        class="cancel-product-button">

                        BATAL

                    </a>

                </div>


            </div>

        </form>

    @endif

</div>

@endsection
