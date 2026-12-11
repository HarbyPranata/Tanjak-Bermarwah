
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="Katalog Tanjak Bermarwah Pekanbaru. Temukan berbagai koleksi tanjak khas Melayu Riau.">

    <meta name="theme-color" content="#0d0d0d">

    <title>Katalog Tanjak | Tanjak Bermarwah</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('katalog.css') }}">

    <!-- JAVASCRIPT -->
    <script src="{{ asset('js/katalog.js') }}" defer></script>

</head>


<body class="customer-layout">


    <!-- =====================================
         MOBILE TOPBAR
    ====================================== -->

    <div class="customer-mobile-topbar">

        <button
            class="customer-menu-toggle"
            id="menuToggle"
            type="button"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="customerSidebar">

            <span></span>
            <span></span>
            <span></span>

        </button>

        <strong>TANJAK BERMARWAH</strong>

    </div>



    <!-- =====================================
         CUSTOMER SIDEBAR
    ====================================== -->

    <header class="navbar customer-sidebar" id="customerSidebar">

        <div class="container nav-container">


            <!-- BRAND -->
            <a href="{{ route('home') }}#beranda" class="brand">

                <span class="brand-icon">T</span>

                <span class="brand-text">

                    <strong>TANJAK BERMARWAH</strong>

                    <small>PEKANBARU • RIAU</small>

                </span>

            </a>



            <!-- NAVIGATION -->
            <nav class="nav-menu" id="navMenu" aria-label="Navigasi utama">


                <span class="sidebar-section-label">
                    MENU UTAMA
                </span>


                <a href="{{ route('home') }}#beranda">
                    <span>⌂</span>
                    BERANDA
                </a>


                <a href="{{ route('home') }}#tentang">
                    <span>◇</span>
                    TENTANG TANJAK
                </a>


                <a href="{{ route('home') }}#manfaat">
                    <span>✦</span>
                    MANFAAT
                </a>


                <a href="{{ route('katalog.index') }}" class="active">
                    <span>▣</span>
                    KATALOG PRODUK
                </a>


                <a href="{{ route('home') }}#ulasan">
                    <span>☆</span>
                    ULASAN
                </a>



                <span class="sidebar-section-label">
                    PEMESANAN
                </span>


                <a href="{{ route('home') }}#pemesanan" class="nav-button">
                    PESAN TANJAK →
                </a>



                <span class="sidebar-section-label">
                    ADMINISTRATOR
                </span>


                @auth

                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="admin-login-link">

                        <span>♙</span>
                        DASHBOARD ADMIN

                    </a>

                @else

                    <a
                        href="{{ route('admin.login') }}"
                        class="admin-login-link">

                        <span>♙</span>
                        LOGIN ADMIN

                    </a>

                @endauth


            </nav>



            <!-- SIDEBAR FOOTER -->
            <div class="customer-sidebar-footer">

                <span>WARISAN MELAYU</span>

                <small>UMKM PEKANBARU • RIAU</small>

            </div>


        </div>

    </header>



    <!-- SIDEBAR OVERLAY -->
    <div
        class="customer-sidebar-overlay"
        id="sidebarOverlay">
    </div>



    <!-- =====================================
         MAIN CONTENT
    ====================================== -->

    <main>


        <!-- =====================================
             HERO KATALOG
        ====================================== -->

        <section class="catalog-hero">

            <div class="container">

                <span class="section-label">
                    KOLEKSI TANJAK BERMARWAH
                </span>


                <h1>
                    Temukan Tanjak
                    <span>Pilihan Anda.</span>
                </h1>


                <p>
                    Jelajahi berbagai pilihan tanjak khas Melayu Riau.
                    Pilih model yang sesuai dengan kebutuhan acara,
                    kemudian masukkan ke keranjang pemesanan.
                </p>

            </div>

        </section>



        <!-- =====================================
             KATALOG PRODUK DARI MYSQL
        ====================================== -->

        <section class="catalog-section">

            <div class="container">


                <!-- HEADING KATALOG -->
                <div class="catalog-heading">

                    <div>

                        <span class="section-label">
                            PILIHAN PRODUK
                        </span>

                        <h2>Katalog Tanjak</h2>

                    </div>


                    <span class="catalog-total">
                        {{ $products->count() }} MODEL TANJAK
                    </span>

                </div>



                <!-- PRODUCT GRID -->
                <div class="product-grid">


                    @forelse ($products as $product)


                        <!-- PRODUCT CARD -->
                        <article
                            class="product-card"
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}"
                            data-stock="{{ $product->stock }}"
                            data-price="{{ $product->price }}">



                            <!-- GAMBAR PRODUK -->
                            <div class="product-image">


                                @if ($product->image)

                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy">

                                @else

                                    <div class="product-image-placeholder">

                                        <span>TANJAK</span>

                                        <small>
                                            Foto produk belum tersedia
                                        </small>

                                    </div>

                                @endif



                                <!-- KATEGORI GAMBAR -->
                                <span class="product-image-label">

                                    {{ $product->category ?? 'KOLEKSI TANJAK' }}

                                </span>


                            </div>



                            <!-- INFORMASI PRODUK -->
                            <div class="product-info">


                                <!-- KATEGORI -->
                                <span class="product-category">

                                    {{ $product->category ?? 'KOLEKSI TANJAK' }}

                                </span>



                                <!-- NAMA PRODUK -->
                                <h3>

                                    {{ $product->name }}

                                </h3>



                                <!-- DESKRIPSI -->
                                <p class="product-description">

                                    {{ $product->description ?? 'Tanjak khas Melayu Riau.' }}

                                </p>



                                <!-- HARGA -->
                                <div class="product-price">

                                    <span>
                                        Harga
                                    </span>

                                    <strong>
                                        Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                    </strong>

                                </div>



                                <!-- STOK -->
                                <div class="product-stock">


                                    @if ($product->stock > 0)

                                        <span class="stock-available">
                                            ✓ Stok tersedia: {{ $product->stock }}
                                        </span>

                                    @else

                                        <span class="stock-empty">
                                            Stok habis
                                        </span>

                                    @endif


                                </div>



                                <!-- =================================
                                     KONTROL KERANJANG
                                ================================== -->

                                <div class="product-cart-controls">


                                    <!-- TOMBOL TAMBAH -->
                                    <button
                                        type="button"
                                        class="add-cart-button"
                                        data-add-to-cart
                                        @disabled($product->stock <= 0)>


                                        @if ($product->stock > 0)

                                            + TAMBAH KE KERANJANG

                                        @else

                                            STOK HABIS

                                        @endif


                                    </button>



                                    <!-- KONTROL JUMLAH -->
                                    <div
                                        class="product-quantity-control"
                                        data-product-quantity-control
                                        hidden>


                                        <!-- KURANG -->
                                        <button
                                            type="button"
                                            class="quantity-button"
                                            data-product-action="decrease"
                                            aria-label="Kurangi jumlah">

                                            −

                                        </button>



                                        <!-- JUMLAH -->
                                        <span data-product-quantity>
                                            0
                                        </span>



                                        <!-- TAMBAH -->
                                        <button
                                            type="button"
                                            class="quantity-button"
                                            data-product-action="increase"
                                            aria-label="Tambah jumlah">

                                            +

                                        </button>



                                        <!-- HAPUS PRODUK -->
                                        <button
                                            type="button"
                                            class="quantity-remove"
                                            data-product-action="remove"
                                            aria-label="Hapus produk"
                                            title="Hapus dari keranjang">

                                            ×

                                        </button>


                                    </div>


                                </div>


                            </div>

                        </article>


                    @empty


                        <!-- KATALOG KOSONG -->
                        <div class="catalog-empty">

                            <div class="catalog-empty-icon">
                                ▣
                            </div>


                            <h3>
                                Belum Ada Produk
                            </h3>


                            <p>
                                Saat ini belum ada tanjak yang tersedia.
                                Silakan kunjungi kembali nanti.
                            </p>


                        </div>


                    @endforelse


                </div>

            </div>

        </section>


    </main>



    <!-- =====================================
         FOOTER
    ====================================== -->

    <footer class="footer">

        <div class="container">


            <div class="footer-grid">


                <!-- BRAND -->
                <div class="footer-brand">

                    <a href="{{ route('home') }}" class="brand">

                        <span class="brand-icon">T</span>

                        <span class="brand-text">

                            <strong>TANJAK BERMARWAH</strong>

                            <small>PEKANBARU • RIAU</small>

                        </span>

                    </a>


                    <h4>
                        KOTA BERTUAH MELAYU MADANI
                    </h4>


                    <p>
                        Menghidupkan marwah dan tradisi Melayu Riau
                        melalui mahkota adat tanjak berkualitas.
                    </p>

                </div>



                <!-- NAVIGASI -->
                <div class="footer-column">

                    <h4>NAVIGASI WARISAN</h4>


                    <a href="{{ route('home') }}#beranda">
                        Beranda Utama
                    </a>


                    <a href="{{ route('home') }}#tentang">
                        Tentang Tanjak
                    </a>


                    <a href="{{ route('katalog.index') }}">
                        Katalog Produk
                    </a>


                    <a href="{{ route('home') }}#ulasan">
                        Cerita Sahabat Budaya
                    </a>


                </div>



                <!-- KONTAK -->
                <div class="footer-column">

                    <h4>HUBUNGI GERAI ADAT</h4>


                    <a
                        href="https://wa.me/62895634804325"
                        target="_blank"
                        rel="noopener noreferrer">

                        WhatsApp: 0895-6348-04325

                    </a>


                    <p>
                        Pekanbaru, Riau, Indonesia
                    </p>


                </div>


            </div>



            <!-- COPYRIGHT -->
            <div class="footer-bottom">

                <p>
                    © 2026 Tanjak Bermarwah.
                    Hak Cipta Dilindungi.
                </p>


                <span>
                    MELAYU ADAT MENJUNJUNG MARWAH
                </span>


            </div>


        </div>

    </footer>



    <!-- =====================================
         NOTIFIKASI
    ====================================== -->

    <div
        class="cart-toast"
        id="cartToast"
        role="status"
        aria-live="polite">
    </div>



    <!-- =====================================
         BOTTOM CART BAR
    ====================================== -->

    <div
        class="cart-bar"
        id="cartBar"
        hidden>


        <div class="container cart-bar-inner">


            <!-- INFORMASI KERANJANG -->
            <div class="cart-bar-info">

                <div class="cart-bar-icon">
                    🛒
                </div>


                <div>

                    <strong id="cartCount">
                        0 item
                    </strong>

                    <small id="cartTypeCount">
                        0 jenis tanjak
                    </small>

                </div>


            </div>



            <!-- TOMBOL X DAN LIHAT KERANJANG -->
            <div class="cart-bar-actions">


                <!-- X KOSONGKAN SEMUA -->
                <button
                    type="button"
                    class="cart-clear-button"
                    id="clearCartButton"
                    title="Kosongkan seluruh keranjang"
                    aria-label="Kosongkan seluruh keranjang">

                    ×

                </button>



                <!-- LIHAT KERANJANG -->
                <button
                    type="button"
                    class="cart-open-button"
                    id="openCartButton">

                    LIHAT KERANJANG →

                </button>


            </div>

        </div>

    </div>



    <!-- =====================================
         OVERLAY KERANJANG
    ====================================== -->

    <div
        class="cart-overlay"
        id="cartOverlay"
        hidden>
    </div>



    <!-- =====================================
         CART DRAWER
    ====================================== -->

    <aside
        class="cart-drawer"
        id="cartDrawer"
        aria-label="Keranjang pemesanan"
        aria-modal="true"
        role="dialog"
        aria-labelledby="cartDrawerTitle"
        hidden>


        <!-- HEADER KERANJANG -->
        <div class="cart-drawer-header">


            <div>

                <span class="section-label">
                    PESANAN ANDA
                </span>


                <h2 id="cartDrawerTitle">
                    Keranjang Belanja
                </h2>


            </div>



            <button
                type="button"
                class="cart-close"
                id="closeCartButton"
                aria-label="Tutup keranjang">

                ×

            </button>


        </div>



        <!-- ITEM KERANJANG -->
        <div
            class="cart-items"
            id="cartItems">
        </div>



        <!-- KERANJANG KOSONG -->
        <div
            class="cart-empty"
            id="cartEmpty"
            hidden>


            <div class="empty-cart-icon">
                🛒
            </div>


            <h3>
                Keranjang Masih Kosong
            </h3>


            <p>
                Silakan pilih model tanjak yang ingin
                Anda pesan.
            </p>


            <button
                type="button"
                id="continueShoppingButton"
                class="continue-shopping-button">

                LANJUT BELANJA

            </button>


        </div>



        <!-- =================================
             FORM CHECKOUT
        ================================== -->

        <form
            class="checkout-form"
            id="checkoutForm"
            hidden>


            <!-- TOTAL HARGA -->
            <div class="cart-price-note">


                <strong id="cartTotal">
                    Total: Rp0
                </strong>


                <p>
                    Total dihitung berdasarkan harga katalog.
                    Biaya pengiriman dan ketersediaan produk
                    akan dikonfirmasi oleh pengrajin melalui WhatsApp.
                </p>


            </div>



            <h3>
                Informasi Pemesan
            </h3>



            <!-- NAMA -->
            <div class="form-group">

                <label for="checkoutName">
                    NAMA LENGKAP *
                </label>


                <input
                    type="text"
                    id="checkoutName"
                    name="checkoutName"
                    placeholder="Nama lengkap Anda"
                    autocomplete="name"
                    required>


            </div>



            <!-- NOMOR WHATSAPP -->
            <div class="form-group">

                <label for="checkoutPhone">
                    NOMOR WHATSAPP *
                </label>


                <input
                    type="tel"
                    id="checkoutPhone"
                    name="checkoutPhone"
                    placeholder="Contoh: 0812-3456-7890"
                    autocomplete="tel"
                    required>


            </div>



            <!-- CATATAN -->
            <div class="form-group">

                <label for="checkoutNotes">
                    CATATAN PESANAN
                </label>


                <textarea
                    id="checkoutNotes"
                    name="checkoutNotes"
                    rows="3"
                    placeholder="Warna, ukuran, jenis acara, dan lainnya"></textarea>


            </div>



            <!-- CHECKOUT -->
            <button
                type="submit"
                class="checkout-button">

                LANJUTKAN PEMESANAN VIA WHATSAPP

            </button>



            <p class="checkout-disclaimer">
                Pesanan akan dikirim ke WhatsApp untuk
                konfirmasi harga dan proses pembayaran.
            </p>


        </form>


    </aside>


</body>
</html>
