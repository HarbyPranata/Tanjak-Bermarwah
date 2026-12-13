
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tanjak Bermarwah - Warisan Melayu dan UMKM Pekanbaru.">
    <meta name="theme-color" content="#0d0d0d">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tanjak Bermarwah | Pekanbaru</title>

    <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ md5_file(public_path('style.css')) }}">
    <script src="{{ asset('js/script.js') }}" defer></script>

    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MDNHJMZVS3"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-MDNHJMZVS3');
    </script>
</head>
<body>

    <!-- ======================================
         NAVBAR
    ======================================= -->
    <header class="navbar">
        <div class="container nav-container">

            <a href="#beranda" class="brand" aria-label="Tanjak Bermarwah">
    <img
        src="{{ asset('images/logo.webp') }}"
        alt="Tanjak Bermarwah Pekanbaru"
        class="site-logo">
</a>

            <!-- HAMBURGER MENU MOBILE -->
            <button
                class="menu-toggle"
                id="menuToggle"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="navMenu">

                <span></span>
                <span></span>
                <span></span>

            </button>

            <!-- NAVIGATION -->
           <!-- NAVIGATION -->
<nav class="nav-menu" id="navMenu" aria-label="Navigasi utama">

    <a href="#beranda" class="active">
        BERANDA
    </a>

    <a href="#tentang">
        TENTANG TANJAK
    </a>

    <a href="#manfaat">
        MANFAAT
    </a>

    <a href="#katalog">
        KATALOG
    </a>

    <a href="#ulasan">
        ULASAN
    </a>

    <a href="#pemesanan" class="nav-button">
        PESAN TANJAK
    </a>

    @auth
        <a href="{{ route('admin.dashboard') }}" class="admin-login-link">ADMIN</a>
    @else
        <a href="{{ route('admin.login') }}" class="admin-login-link">LOGIN ADMIN</a>
    @endauth

</nav>
        </div>
    </header>


    <!-- ======================================
         MAIN CONTENT
    ======================================= -->
    <main>

        <!-- ======================================
             HERO SECTION
        ======================================= -->
        <section class="hero" id="beranda">

            <div class="container hero-container">

                <!-- HERO CONTENT -->
                <div class="hero-content">

                    <div class="hero-label">
                        ✦ WARISAN MELAYU • UMKM PEKANBARU
                    </div>

                    <h1>
                        Kenakan tanjak.<br>
                        <span>Bawa jati diri Melayu.</span>
                    </h1>

                    <p>
                        Tanjak khas Melayu Riau dari UMKM rumahan Pekanbaru.
                        Pilih model, motif, dan warna untuk acara adat, formal,
                        maupun kegiatan budaya dengan sentuhan marwah kemuliaan tradisi.
                    </p>

                    <div class="hero-actions">

                        <a href="#pemesanan" class="btn-primary">
                            PESAN TANJAK SEKARANG →
                        </a>

                        <a href="#tentang" class="btn-secondary">
                            LIHAT PILIHAN MODEL
                        </a>

                    </div>

                    <div class="hero-features">

                        <span>✓ Pengiriman Cepat & Aman</span>

                        <span>✓ Kualitas Tanjak Terjamin</span>

                        <span>✓ Dukung UMKM Lokal Riau</span>

                    </div>

                </div>


                <!-- HERO PRODUCT IMAGE -->
                <div class="hero-visual">

    <div class="hero-image-placeholder">
        <img
            src="{{ asset('images/DSC08613.jpg') }}"
            alt="Koleksi Tanjak Bermarwah Melayu Riau">
    </div>

    <div class="product-caption">
        <small>KOLEKSI TANJAK RIAU</small>
        <h3>Lipatan Mahkota Melayu</h3>
    </div>

</div>

            </div>

        </section>


        <!-- ======================================
             TENTANG TANJAK
        ======================================= -->
        <section class="about-section" id="tentang">

            <div class="container">

                <!-- SECTION HEADING -->
                <div class="section-heading">

                    <span class="section-label">
                        01 / TENTANG TANJAK
                    </span>

                    <h2>
                        Tanjak untuk momen yang berarti.
                    </h2>

                    <p>
                        Tanjak bukan sekadar penutup kepala, melainkan simbol marwah,
                        martabat, dan keteguhan adat Melayu Riau. Dikenakan secara
                        turun-temurun pada saat perhelatan adat, prosesi wisuda,
                        penyambutan tamu agung, hingga hari perayaan kebudayaan.
                    </p>

                </div>


                <!-- ABOUT CONTENT -->
                <div class="about-grid">

                    <!-- DOKUMENTASI ADAT -->
                    <article class="culture-card">

                        <div class="culture-image">

    <img
        src="{{ asset('images/dokumentasi-tanjak.jpeg') }}"
        alt="Dokumentasi penggunaan tanjak dalam prosesi adat Melayu">

</div>

                        <div class="culture-info">

                            <span class="culture-category">
                                ✦ PROSESI AGUNG BERTUAH
                            </span>

                            <h3>
                                Keanggunan Berakar Tradisi
                            </h3>

                            <p>
                                Ditentukan oleh pengerjaan dengan ketepatan simpul adat Melayu,
                                menjaga struktur tanjak tetap tegak dan berwibawa sepanjang
                                rangkaian acara berlangsung.
                            </p>

                        </div>

                    </article>


                    <!-- KUTIPAN PELANGGAN -->
                    <article class="quote-card">

                        <div class="quote-symbol">
                            “
                        </div>

                        <blockquote>
                            Kerapian sulam benang emas dan kokohnya lipatan Dedam Tak Sudah
                            dari Tanjak Bermarwah membuat penampilan pernikahan saya terasa
                            amat sakral dan penuh wibawa adat. Sangat nyaman dipakai berjam-jam.
                        </blockquote>

                        <div class="quote-author">

                            <div class="author-info">

                                <div class="author-avatar">
                                    RS
                                </div>

                                <div>
                                    <h4>Raja Syahputra</h4>

                                    <span>
                                        Pengantin Adat Melayu • Pekanbaru
                                    </span>
                                </div>

                            </div>

                            <div class="rating" aria-label="5 dari 5 bintang">
                                ★★★★★
                            </div>

                        </div>

                    </article>

                </div>

            </div>

        </section>


        <!-- ======================================
             MANFAAT UNTUK ANDA
        ======================================= -->
        <section class="benefit-section" id="manfaat">

            <div class="container">

                <!-- SECTION HEADING -->
                <div class="benefit-heading">

                    <span class="section-label">
                        02 / MANFAAT UNTUK ANDA
                    </span>

                    <h2>
                        Lebih dari pelengkap busana.
                    </h2>

                    <p>
                        Setiap helai kain dan lekukan lipatan membawa nilai luhur serta
                        penghormatan pada kearifan bumi Lancang Kuning.
                    </p>

                </div>


                <!-- BENEFIT CARDS -->
                <div class="benefit-grid">

                    <!-- CARD 1 -->
                    <article class="benefit-card">

                        <div class="benefit-icon">
                            ♜
                        </div>

                        <span class="benefit-category">
                            KEMULIAAN ADAT
                        </span>

                        <h3>
                            Jati Diri Melayu
                        </h3>

                        <p>
                            Hadirkan identitas dan marwah kebudayaan Melayu Riau dalam setiap
                            penampilan terhormat Anda, memancarkan aura wibawa dan kesantunan adat.
                        </p>

                        <a href="#tentang" class="benefit-link">
                            AUTENTIK &amp; BERMARWAH →
                        </a>

                    </article>


                    <!-- CARD 2 -->
                    <article class="benefit-card featured">

                        <div class="featured-label">
                            BANYAK PILIHAN
                        </div>

                        <div class="benefit-icon">
                            ◈
                        </div>

                        <span class="benefit-category">
                            RAGAM LIPATAN
                        </span>

                        <h3>
                            Pilihan Setiap Momen
                        </h3>

                        <p>
                            Sesuaikan model lipatan seperti Dedam Tak Sudah, Elang Menyongsong
                            Angin, Merbah, motif songket, dan palet warna selaras dengan busana Anda.
                        </p>

                        <a href="#pemesanan" class="benefit-link">
                            KATALOG LENGKAP ADAT →
                        </a>

                    </article>


                    <!-- CARD 3 -->
                    <article class="benefit-card">

                        <div class="benefit-icon">
                            ◆
                        </div>

                        <span class="benefit-category">
                            EKONOMI BUDAYA
                        </span>

                        <h3>
                            Dukung UMKM Lokal
                        </h3>

                        <p>
                            Karya tangan orisinal pengrajin UMKM rumahan Pekanbaru. Setiap pesanan
                            berkontribusi langsung menjaga kelestarian tradisi dan ekonomi kerajinan lokal.
                        </p>

                        <a href="#pemesanan" class="benefit-link">
                            PEMBERDAYAAN DAERAH →
                        </a>

                    </article>

                </div>

            </div>

        </section>


        <!-- =================================
             KATALOG PRODUK DARI MYSQL
        ================================== -->

        <section class="catalog-section" id="katalog">

            <div class="container">

                <!-- HEADING -->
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

                        <article
                            class="product-card"
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}"
                            data-stock="{{ $product->stock }}"
                            data-price="{{ $product->price }}">


                            <!-- GAMBAR -->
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


                                <span class="product-image-label">
                                    {{ $product->category ?? 'KOLEKSI TANJAK' }}
                                </span>

                            </div>



                            <!-- INFORMASI PRODUK -->
                            <div class="product-info">

                                <span class="product-category">
                                    {{ $product->category ?? 'KOLEKSI TANJAK' }}
                                </span>


                                <h3>
                                    {{ $product->name }}
                                </h3>


                                <p class="product-description">
                                    {{ $product->description ?? 'Tanjak khas Melayu Riau.' }}
                                </p>



                                <!-- HARGA -->
                                <div class="product-price">

                                    <span>Harga</span>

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



                                <!-- KONTROL KERANJANG -->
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



                                    <!-- TOMBOL JUMLAH -->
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



        <!-- ======================================
             ULASAN PELANGGAN
        ======================================= -->
        <section class="testimonial-section" id="ulasan">

            <div class="container">

                <!-- SECTION HEADING -->
                <div class="testimonial-heading">

                    <div>

                        <span class="section-label">
                            03 / CERITA PELANGGAN
                        </span>

                        <h2>
                            Cerita mereka, inspirasi untuk Anda.
                        </h2>

                    </div>

                    <p>
                        Apresiasi dari tokoh masyarakat, pasangan pengantin hingga lembaga
                        kebudayaan yang mempercayakan mahkota marwahnya kepada kami.
                    </p>

                </div>


                <!-- TESTIMONIAL CARDS -->
                <div class="testimonial-grid">

                    <!-- TESTIMONI 1 -->
                    <article class="testimonial-card">

                        <div class="testimonial-top">

                            <span class="testimonial-category">
                                PERNIKAHAN ADAT
                            </span>

                            <div class="rating" aria-label="5 dari 5 bintang">
                                ★★★★★
                            </div>

                        </div>

                        <blockquote>
                            “Kesan saat pertama kali memakai tanjak ini untuk resepsi adat keluarga
                            terasa sangat presisi di lingkar kepala. Struktur lipatan yang kokoh
                            membuat penampilan lebih berwibawa dan serasi dengan busana adat.”
                        </blockquote>

                        <div class="testimonial-author">

                            <div class="author-avatar">
                                FA
                            </div>

                            <div>
                                <h4>Fahmi Al-Hafiz, S.H.</h4>

                                <span>
                                    Pelanggan Tanjak Bermarwah • Pekanbaru
                                </span>
                            </div>

                        </div>

                    </article>


                    <!-- TESTIMONI 2 -->
                    <article class="testimonial-card">

                        <div class="testimonial-top">

                            <span class="testimonial-category">
                                KOMUNITAS DAN INSTANSI
                            </span>

                            <div class="rating" aria-label="5 dari 5 bintang">
                                ★★★★★
                            </div>

                        </div>

                        <blockquote>
                            “Pengalaman komunitas saat memesan puluhan seragam tanjak untuk delegasi
                            festival budaya Nusantara sangat memuaskan. Selesai tepat waktu, ukuran
                            konsisten, dan mendapat apresiasi tinggi dari para juri tamu kenegaraan.”
                        </blockquote>

                        <div class="testimonial-author">

                            <div class="author-avatar">
                                DK
                            </div>

                            <div>
                                <h4>Datuk Khairul Anwar</h4>

                                <span>
                                    Perwakilan Pengadaan Tanjak
                                </span>
                            </div>

                        </div>

                    </article>

                </div>

            </div>

        </section>


        <!-- ======================================
             FORM PEMESANAN
        ======================================= -->
        <section class="order-section" id="pemesanan">

            <div class="container order-grid">

                <!-- INFORMASI PEMESANAN -->
                <div class="order-info">

                    <span class="section-label">
                        04 / MULAI PEMESANAN
                    </span>

                    <h2>
                        Temukan tanjak untuk momen Anda.
                    </h2>

                    <p class="order-description">
                        Konsultasikan kebutuhan tanjak Anda secara langsung bersama tim pengrajin
                        Tanjak Bermarwah Pekanbaru. Kami melayani pesanan satuan untuk akad nikah,
                        maupun seragam dalam jumlah besar untuk paguyuban dan instansi.
                    </p>


                    <!-- INFO WHATSAPP -->
                    <div class="order-info-card">

                        <div class="order-info-icon">
                            ▣
                        </div>

                        <div>
                            <h4>
                                Respon Cepat via WhatsApp
                            </h4>

                            <p>
                                Tim kami membantu konsultasi mengenai setiap detail pesanan Anda.
                            </p>
                        </div>

                    </div>


                    <!-- INFO CUSTOM -->
                    <div class="order-info-card">

                        <div class="order-info-icon">
                            ⚒
                        </div>

                        <div>
                            <h4>
                                Bisa Kustom Motif &amp; Ukuran
                            </h4>

                            <p>
                                Bisa menyesuaikan motif kain dan warna dengan kebutuhan acara
                                maupun preferensi pribadi.
                            </p>
                        </div>

                    </div>

                </div>


                <!-- ORDER FORM -->
                <div class="order-form-card">

                    <div class="form-heading">

                        <h3>
                            Formulir Pemesanan dan Konsultasi
                        </h3>

                        <p>
                            Isi detail di bawah untuk terhubung langsung ke layanan WhatsApp pengrajin kami.
                        </p>

                    </div>


                    <form id="orderForm">

                        <!-- NAMA -->
                        <div class="form-group">

                            <label for="customerName">
                                NAMA LENGKAP *
                            </label>

                            <input
                                type="text"
                                id="customerName"
                                name="customerName"
                                placeholder="Nama lengkap Anda"
                                autocomplete="name"
                                required>

                        </div>


                        <!-- NOMOR WHATSAPP -->
                        <div class="form-group">

                            <label for="customerPhone">
                                NOMOR WHATSAPP *
                            </label>

                            <input
                                type="tel"
                                id="customerPhone"
                                name="customerPhone"
                                placeholder="Contoh: 0812-3456-7890"
                                autocomplete="tel"
                                required>

                        </div>


                        <!-- MODEL DAN JUMLAH -->
                        <div class="form-row">

                            <div class="form-group">

                                <label for="modelTanjak">
                                    MODEL LIPATAN
                                </label>

                                <select
                                    id="modelTanjak"
                                    name="modelTanjak"
                                    required>

                                    <option value="">
                                        Pilih model tanjak
                                    </option>

                                    <option value="Dedam Tak Sudah">
                                        Dedam Tak Sudah
                                    </option>

                                    <option value="Elang Menyongsong Angin">
                                        Elang Menyongsong Angin
                                    </option>

                                    <option value="Merbah">
                                        Merbah
                                    </option>

                                    <option value="Konsultasi model lainnya">
                                        Konsultasi model lainnya
                                    </option>

                                </select>

                            </div>


                            <div class="form-group">

                                <label for="quantity">
                                    JUMLAH PESANAN
                                </label>

                                <select
                                    id="quantity"
                                    name="quantity"
                                    required>

                                    <option value="">
                                        Pilih jumlah
                                    </option>

                                    <option value="1 Pcs (Pribadi)">
                                        1 Pcs (Pribadi)
                                    </option>

                                    <option value="2-5 Pcs">
                                        2-5 Pcs
                                    </option>

                                    <option value="6-20 Pcs">
                                        6-20 Pcs
                                    </option>

                                    <option value="Lebih dari 20 Pcs">
                                        Lebih dari 20 Pcs
                                    </option>

                                </select>

                            </div>

                        </div>


                        <!-- CATATAN -->
                        <div class="form-group">

                            <label for="orderNotes">
                                CATATAN WARNA / JENIS ACARA
                            </label>

                            <textarea
                                id="orderNotes"
                                name="orderNotes"
                                rows="4"
                                placeholder="Contoh: Warna hitam emas, untuk acara pernikahan tanggal ..."></textarea>

                        </div>


                        <!-- SUBMIT -->
                        <button type="submit" class="submit-button">
                            KIRIM PERMINTAAN PEMESANAN (VIA WHATSAPP)
                        </button>


                        <p class="form-disclaimer">
                            Data Anda hanya digunakan untuk membantu memproses pesanan
                            dan konsultasi Tanjak Bermarwah.
                        </p>

                        <p
                            class="form-feedback"
                            id="formFeedback"
                            role="status"
                            aria-live="polite">
                        </p>

                    </form>

                </div>

            </div>

        </section>

    </main>


    <!-- ======================================
         FOOTER
    ======================================= -->
    <footer class="footer">

        <div class="container">

            <div class="footer-grid">

                <!-- FOOTER BRAND -->
                <div class="footer-brand">

                    <a href="#beranda" class="brand">

                        <span class="brand-icon">
                            T
                        </span>

                        <span class="brand-text">
                            <strong>TANJAK BERMARWAH</strong>
                            <small>PEKANBARU • RIAU</small>
                        </span>

                    </a>

                    <h4>
                        KOTA BERTUAH MELAYU MADANI
                    </h4>

                    <p>
                        Menghidupkan marwah dan tradisi Melayu Riau melalui mahkota adat tanjak
                        berkualitas untuk acara keluarga, adat, dan perayaan bermartabat.
                    </p>

                </div>


                <!-- FOOTER NAVIGATION -->
                <div class="footer-column">

                    <h4>
                        NAVIGASI WARISAN
                    </h4>

                    <a href="#beranda">
                        Beranda Utama
                    </a>

                    <a href="#tentang">
                        Sejarah &amp; Anatomi
                    </a>

                    <a href="#manfaat">
                        Filosofi &amp; Adat
                    </a>

                    <a href="#ulasan">
                        Cerita Sahabat Budaya
                    </a>

                    <a href="#pemesanan">
                        Pemesanan
                    </a>

                </div>


                <!-- FOOTER CONTACT -->
                <div class="footer-column">

                    <h4>
                        HUBUNGI GERAI ADAT
                    </h4>

                    <a
                        href="https://wa.me/62895634804325"
                        target="_blank"
                        rel="noopener noreferrer">

                        WhatsApp: 0895-6348-04325

                    </a>

                    <p>
                        Instagram: Tanjak Bermarwah
                    </p>

                    <p>
                        Pekanbaru, Riau, Indonesia
                    </p>

                </div>

            </div>


            <!-- COPYRIGHT -->
            <div class="footer-bottom">

                <p>
                    © 2026 Tanjak Bermarwah. Hak Cipta Dilindungi.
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


        <!-- HEADER -->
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
            data-store-url="{{ route('checkout.orders.store') }}"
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



            <!-- WHATSAPP -->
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



            <!-- BUAT PESANAN DI WEBSITE TERLEBIH DAHULU -->
            <button
                type="submit"
                class="checkout-button"
                id="checkoutSubmitButton">
                BUAT PEMESANAN
            </button>

            <p
                class="checkout-feedback"
                id="checkoutFeedback"
                role="status"
                aria-live="polite"></p>

            <p class="checkout-disclaimer">
                Pesanan akan disimpan terlebih dahulu ke website.
                Setelah berhasil, Anda dapat memilih untuk mengonfirmasi melalui WhatsApp.
            </p>

        </form>

        <!-- PANEL SUKSES SETELAH PESANAN TERSIMPAN -->
        <section
            class="order-success"
            id="orderSuccess"
            aria-live="polite"
            hidden>

            <div class="order-success-icon" aria-hidden="true">✓</div>

            <span class="section-label">PESANAN TERCATAT</span>
            <h3>Pesanan Berhasil Dibuat!</h3>

            <p class="order-success-description">
                Pesanan Anda sudah tersimpan di website.
                Anda dapat menekan tombol di bawah untuk mengonfirmasi pesanan melalui WhatsApp.
            </p>

            <div class="order-success-detail">
                <span>Kode Pesanan</span>
                <strong id="successOrderCode">-</strong>
                <span>Total Pesanan</span>
                <strong id="successOrderTotal">Rp0</strong>
            </div>

            <a
                href="#"
                id="confirmWhatsappButton"
                class="checkout-button whatsapp-confirm-button"
                target="_blank"
                rel="noopener noreferrer">
                KONFIRMASI VIA WHATSAPP
            </a>

            <button
                type="button"
                id="newOrderButton"
                class="continue-shopping-button">
                SELESAI / KEMBALI BELANJA
            </button>

        </section>

    </aside>



</body>
</html>
