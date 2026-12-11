'use strict';

/* =========================================
   TANJAK BERMARWAH
   CATALOG & SHOPPING CART SYSTEM
========================================= */

// =========================================
// 01. KONFIGURASI
// =========================================

const WHATSAPP_NUMBER = '62895634804325';
const CART_STORAGE_KEY = 'tanjakBermarwahCart';


// =========================================
// 02. ELEMENT HTML
// =========================================

const menuToggle = document.getElementById('menuToggle');
const navMenu = document.getElementById('navMenu');

const cartBar = document.getElementById('cartBar');
const cartCount = document.getElementById('cartCount');
const cartTypeCount = document.getElementById('cartTypeCount');

const clearCartButton = document.getElementById('clearCartButton');
const openCartButton = document.getElementById('openCartButton');
const closeCartButton = document.getElementById('closeCartButton');

const cartDrawer = document.getElementById('cartDrawer');
const cartOverlay = document.getElementById('cartOverlay');

const cartItems = document.getElementById('cartItems');
const cartEmpty = document.getElementById('cartEmpty');

const checkoutForm = document.getElementById('checkoutForm');
const cartToast = document.getElementById('cartToast');

const continueShoppingButton =
    document.getElementById('continueShoppingButton');

const checkoutSubmitButton =
    document.getElementById('checkoutSubmitButton');

const checkoutFeedback =
    document.getElementById('checkoutFeedback');

const orderSuccess =
    document.getElementById('orderSuccess');

const successOrderCode =
    document.getElementById('successOrderCode');

const successOrderTotal =
    document.getElementById('successOrderTotal');

const confirmWhatsappButton =
    document.getElementById('confirmWhatsappButton');

const newOrderButton =
    document.getElementById('newOrderButton');


// =========================================
// 03. DATA PRODUK DARI DATABASE
// =========================================

const productCards = [
    ...document.querySelectorAll('.product-card')
];

const products = new Map();

productCards.forEach(function (card) {

    const id = card.dataset.productId;

    products.set(id, {
        id: id,
        name: card.dataset.productName,
        stock: Number(card.dataset.stock),
        price: Number(card.dataset.price)
    });

});


// =========================================
// 04. MEMBACA KERANJANG
// =========================================

function loadCart() {

    try {

        const storedCart =
            localStorage.getItem(CART_STORAGE_KEY);

        if (!storedCart) {
            return {};
        }

        const parsedCart = JSON.parse(storedCart);

        if (
            !parsedCart ||
            typeof parsedCart !== 'object' ||
            Array.isArray(parsedCart)
        ) {
            return {};
        }

        const validCart = {};

        Object.entries(parsedCart).forEach(function ([id, quantity]) {

            const product = products.get(id);
            const qty = Math.floor(Number(quantity));

            if (
                product &&
                Number.isFinite(qty) &&
                qty > 0 &&
                product.stock > 0
            ) {

                validCart[id] = Math.min(
                    qty,
                    product.stock
                );

            }

        });

        return validCart;

    } catch (error) {

        console.error('Gagal membaca keranjang:', error);

        return {};

    }

}

let cart = loadCart();


// =========================================
// 05. MENYIMPAN KERANJANG
// =========================================

function saveCart() {

    try {

        localStorage.setItem(
            CART_STORAGE_KEY,
            JSON.stringify(cart)
        );

    } catch (error) {

        console.error('Gagal menyimpan keranjang:', error);

        showToast('Keranjang gagal disimpan.');

    }

}


// =========================================
// 06. FORMAT RUPIAH
// =========================================

function formatRupiah(value) {

    return 'Rp' + Number(value).toLocaleString('id-ID');

}


// =========================================
// 07. HITUNG JUMLAH ITEM
// =========================================

function getCartQuantity() {

    return Object.values(cart).reduce(
        function (total, quantity) {
            return total + quantity;
        },
        0
    );

}


// =========================================
// 08. HITUNG JENIS PRODUK
// =========================================

function getCartTypes() {

    return Object.keys(cart).length;

}


// =========================================
// 09. HITUNG TOTAL HARGA
// =========================================

function getCartTotal() {

    return Object.entries(cart).reduce(
        function (total, [id, quantity]) {

            const product = products.get(id);

            return total + (
                product
                    ? product.price * quantity
                    : 0
            );

        },
        0
    );

}


// =========================================
// 10. UPDATE KONTROL PRODUK
// =========================================

function renderProductControls() {

    productCards.forEach(function (card) {

        const id = card.dataset.productId;
        const quantity = cart[id] || 0;
        const product = products.get(id);

        const addButton =
            card.querySelector('[data-add-to-cart]');

        const quantityControl =
            card.querySelector('[data-product-quantity-control]');

        const quantityText =
            card.querySelector('[data-product-quantity]');

        if (!product || !addButton || !quantityControl) {
            return;
        }

        // Tampilkan tombol tambah jika belum dipilih
        addButton.hidden = quantity > 0;

        // Tampilkan kontrol jumlah jika sudah dipilih
        quantityControl.hidden = quantity === 0;

        // Perbarui angka jumlah
        if (quantityText) {
            quantityText.textContent = quantity;
        }

        // Periksa stok
        if (quantity === 0 && product.stock <= 0) {
            addButton.disabled = true;
            addButton.textContent = 'STOK HABIS';
        }

        // Batasi tombol tambah sesuai stok
        const increaseButton =
            quantityControl.querySelector(
                '[data-product-action="increase"]'
            );

        if (increaseButton) {
            increaseButton.disabled =
                quantity >= product.stock;
        }

    });

}


// =========================================
// 11. TAMBAH PRODUK
// =========================================

function addToCart(id) {

    const product = products.get(id);

    if (!product) {
        return;
    }

    const currentQuantity = cart[id] || 0;

    if (currentQuantity >= product.stock) {

        showToast('Jumlah sudah mencapai batas stok.');

        return;

    }

    cart[id] = currentQuantity + 1;

    saveCart();

    renderCart();

    showToast(
        product.name + ' berhasil ditambahkan.'
    );

}


// =========================================
// 12. TAMBAH, KURANG, DAN HAPUS PRODUK
// =========================================

function updateCartItem(id, action) {

    const product = products.get(id);

    if (!product || !cart[id]) {
        return;
    }

    // TAMBAH
    if (action === 'increase') {

        if (cart[id] >= product.stock) {

            showToast('Jumlah sudah mencapai batas stok.');

            return;

        }

        cart[id] += 1;

    }

    // KURANG
    else if (action === 'decrease') {

        cart[id] -= 1;

        if (cart[id] <= 0) {
            delete cart[id];
        }

    }

    // HAPUS SATU PRODUK
    else if (action === 'remove') {

        delete cart[id];

        showToast(
            product.name + ' dihapus dari keranjang.'
        );

    }

    saveCart();

    renderCart();

}


// =========================================
// 13. KOSONGKAN SELURUH KERANJANG
// =========================================

function clearAllCart() {

    if (getCartQuantity() === 0) {
        return;
    }

    const confirmed = window.confirm(
        'Yakin ingin menghapus semua produk dari keranjang?'
    );

    if (!confirmed) {
        return;
    }

    cart = {};

    saveCart();

    renderCart();

    closeCart();

    showToast(
        'Semua produk berhasil dihapus dari keranjang.'
    );

}

if (clearCartButton) {

    clearCartButton.addEventListener(
        'click',
        clearAllCart
    );

}


// =========================================
// 14. NOTIFIKASI
// =========================================

let toastTimer = null;

function showToast(message) {

    if (!cartToast) {
        return;
    }

    cartToast.textContent = message;

    cartToast.classList.add('show');

    clearTimeout(toastTimer);

    toastTimer = setTimeout(function () {

        cartToast.classList.remove('show');

    }, 2500);

}


// =========================================
// 15. RENDER KERANJANG
// =========================================

function renderCart() {

    if (!cartItems || !cartBar) {
        return;
    }

    cartItems.replaceChildren();

    const entries = Object.entries(cart).filter(
        function ([id, quantity]) {
            return products.has(id) && quantity > 0;
        }
    );

    const totalQuantity = getCartQuantity();

    // Saat customer mulai membuat keranjang baru, tampilkan kembali isi keranjang.
    if (totalQuantity > 0) {

        if (orderSuccess) {
            orderSuccess.hidden = true;
        }

        cartItems.hidden = false;

        if (cartEmpty) {
            cartEmpty.hidden = true;
        }

    }

    // Bottom cart bar
    cartBar.hidden = totalQuantity === 0;

    // Jumlah item
    if (cartCount) {
        cartCount.textContent =
            totalQuantity + ' item';
    }

    // Jumlah jenis tanjak
    if (cartTypeCount) {
        cartTypeCount.textContent =
            getCartTypes() + ' jenis tanjak';
    }

    // Keranjang kosong
    if (cartEmpty) {
        cartEmpty.hidden = totalQuantity !== 0;
    }

    // Form checkout
    if (checkoutForm) {

        const showingSuccess =
            Boolean(orderSuccess && !orderSuccess.hidden);

        checkoutForm.hidden =
            totalQuantity === 0 || showingSuccess;

    }


    // TAMPILKAN SETIAP PRODUK DI KERANJANG
    entries.forEach(function ([id, quantity]) {

        const product = products.get(id);

        const item = document.createElement('article');
        item.className = 'cart-item';


        // INFORMASI PRODUK
        const info = document.createElement('div');
        info.className = 'cart-item-info';

        const title = document.createElement('h4');
        title.textContent = product.name;

        const price = document.createElement('p');
        price.textContent =
            formatRupiah(product.price) + ' / tanjak';

        const subtotal = document.createElement('p');
        subtotal.textContent =
            'Subtotal: ' +
            formatRupiah(product.price * quantity);

        info.append(title, price, subtotal);


        // KONTROL JUMLAH
        const actions = document.createElement('div');
        actions.className = 'cart-item-actions';


        // TOMBOL KURANG
        const decrease = document.createElement('button');

        decrease.type = 'button';
        decrease.className = 'cart-qty-button';
        decrease.textContent = '−';
        decrease.dataset.cartAction = 'decrease';
        decrease.dataset.productId = id;
        decrease.setAttribute('aria-label', 'Kurangi jumlah');


        // JUMLAH
        const qty = document.createElement('span');

        qty.className = 'cart-qty';
        qty.textContent = quantity;


        // TOMBOL TAMBAH
        const increase = document.createElement('button');

        increase.type = 'button';
        increase.className = 'cart-qty-button';
        increase.textContent = '+';
        increase.dataset.cartAction = 'increase';
        increase.dataset.productId = id;
        increase.disabled = quantity >= product.stock;
        increase.setAttribute('aria-label', 'Tambah jumlah');


        // TOMBOL X PER PRODUK
        const remove = document.createElement('button');

        remove.type = 'button';
        remove.className = 'cart-remove';
        remove.textContent = '×';
        remove.dataset.cartAction = 'remove';
        remove.dataset.productId = id;
        remove.setAttribute('aria-label', 'Hapus produk');


        actions.append(
            decrease,
            qty,
            increase,
            remove
        );

        item.append(info, actions);

        cartItems.appendChild(item);

    });


    // TOTAL HARGA
    if (totalQuantity > 0) {

        const totalContainer =
            document.createElement('div');

        totalContainer.className = 'cart-total-summary';

        const totalLabel =
            document.createElement('span');

        totalLabel.textContent = 'Total sementara';

        const totalValue =
            document.createElement('strong');

        totalValue.textContent =
            formatRupiah(getCartTotal());

        totalContainer.append(
            totalLabel,
            totalValue
        );

        cartItems.appendChild(totalContainer);

    }


    // UPDATE KONTROL PRODUK
    renderProductControls();


    // UPDATE TOTAL CHECKOUT
    const cartTotalElement =
        document.getElementById('cartTotal');

    if (cartTotalElement) {

        cartTotalElement.textContent =
            'Total: ' + formatRupiah(getCartTotal());

    }

}


// =========================================
// 16. EVENT PRODUK DAN KERANJANG
// =========================================

document.addEventListener('click', function (event) {

    if (!(event.target instanceof Element)) {
        return;
    }


    // TAMBAH PRODUK
    const addButton =
        event.target.closest('[data-add-to-cart]');

    if (addButton) {

        const card = addButton.closest('.product-card');

        if (card) {
            addToCart(card.dataset.productId);
        }

        return;

    }


    // KONTROL PADA KARTU PRODUK
    const productAction =
        event.target.closest('[data-product-action]');

    if (productAction) {

        const card =
            productAction.closest('.product-card');

        if (card) {

            updateCartItem(
                card.dataset.productId,
                productAction.dataset.productAction
            );

        }

        return;

    }


    // KONTROL DI DRAWER KERANJANG
    const cartAction =
        event.target.closest('[data-cart-action]');

    if (cartAction) {

        updateCartItem(
            cartAction.dataset.productId,
            cartAction.dataset.cartAction
        );

    }

});


// =========================================
// 17. BUKA KERANJANG
// =========================================

function openCart() {

    if (getCartQuantity() === 0) {
        return;
    }

    closeMenu();

    if (cartOverlay) {
        cartOverlay.hidden = false;
    }

    if (cartDrawer) {
        cartDrawer.hidden = false;
    }

    document.body.classList.add('cart-open');

    if (closeCartButton) {
        closeCartButton.focus();
    }

}

if (openCartButton) {

    openCartButton.addEventListener(
        'click',
        openCart
    );

}


// =========================================
// 18. TUTUP KERANJANG
// =========================================

function closeCart() {

    if (cartOverlay) {
        cartOverlay.hidden = true;
    }

    if (cartDrawer) {
        cartDrawer.hidden = true;
    }

    document.body.classList.remove('cart-open');

}

if (closeCartButton) {

    closeCartButton.addEventListener(
        'click',
        closeCart
    );

}

if (cartOverlay) {

    cartOverlay.addEventListener(
        'click',
        closeCart
    );

}

if (continueShoppingButton) {

    continueShoppingButton.addEventListener(
        'click',
        closeCart
    );

}


// =========================================
// 19. TUTUP DENGAN ESCAPE
// =========================================

document.addEventListener('keydown', function (event) {

    if (event.key === 'Escape') {
        closeCart();
    }

});


// =========================================
// 20. HAMBURGER MENU
// =========================================

function closeMenu() {

    if (!menuToggle || !navMenu) {
        return;
    }

    navMenu.classList.remove('show');

    menuToggle.classList.remove('is-active');

    menuToggle.setAttribute(
        'aria-expanded',
        'false'
    );

    menuToggle.setAttribute(
        'aria-label',
        'Buka menu navigasi'
    );

}


if (menuToggle && navMenu) {

    menuToggle.addEventListener('click', function () {

        const isOpen =
            !navMenu.classList.contains('show');

        navMenu.classList.toggle('show', isOpen);

        menuToggle.classList.toggle('is-active', isOpen);

        menuToggle.setAttribute(
            'aria-expanded',
            String(isOpen)
        );

        menuToggle.setAttribute(
            'aria-label',
            isOpen
                ? 'Tutup menu navigasi'
                : 'Buka menu navigasi'
        );

    });


    navMenu.querySelectorAll('a').forEach(function (link) {

        link.addEventListener('click', closeMenu);

    });


    window.addEventListener('resize', function () {

        if (window.innerWidth > 768) {
            closeMenu();
        }

    });

}


// =========================================
// 21. SIMPAN PESANAN KE DATABASE, LALU OPSI WHATSAPP
// =========================================

function showCheckoutFeedback(message, isError = false) {

    if (!checkoutFeedback) {
        return;
    }

    checkoutFeedback.textContent = message;
    checkoutFeedback.classList.toggle('error', isError);

}


function createWhatsappMessage(order) {

    const orderItems = Array.isArray(order.items) ? order.items : [];

    const orderList = orderItems.map(function (item) {

        return [
            '- ' + item.product_name,
            '  Jumlah: ' + item.quantity,
            '  Harga: ' + formatRupiah(Number(item.price)),
            '  Subtotal: ' + formatRupiah(Number(item.subtotal))
        ].join('\n');

    });

    return [
        'Assalamu’alaikum Tanjak Bermarwah.',
        '',
        'Saya ingin mengonfirmasi pesanan yang sudah dibuat melalui website.',
        '',
        'KODE PESANAN: ' + order.order_code,
        '',
        'DAFTAR PESANAN:',
        ...orderList,
        '',
        'TOTAL PESANAN: ' + formatRupiah(Number(order.total_price)),
        '',
        'DATA PEMESAN:',
        'Nama: ' + order.customer_name,
        'Nomor WhatsApp: ' + order.customer_phone,
        'Catatan: ' + (order.notes || '-'),
        '',
        'Mohon konfirmasi ketersediaan produk dan biaya pengiriman.',
        'Terima kasih.'
    ].join('\n');

}


if (checkoutForm) {

    checkoutForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (!checkoutForm.reportValidity()) {
            return;
        }

        if (getCartQuantity() === 0) {
            showToast('Keranjang masih kosong.');
            return;
        }

        const customerName =
            document.getElementById('checkoutName').value.trim();

        const customerPhone =
            document.getElementById('checkoutPhone').value.trim();

        const notes =
            document.getElementById('checkoutNotes').value.trim();

        // Format cart harus sesuai validasi CheckoutOrderController:
        // cart: [{ id: product_id, quantity: jumlah }]
        const cartData = Object.entries(cart).map(function ([id, quantity]) {

            return {
                id: Number(id),
                quantity: Number(quantity)
            };

        });

        const csrfToken =
            document.querySelector('meta[name="csrf-token"]')?.content;

        const storeUrl = checkoutForm.dataset.storeUrl;

        if (!csrfToken || !storeUrl) {

            showCheckoutFeedback(
                'Pengaturan checkout belum lengkap. Muat ulang halaman dan coba kembali.',
                true
            );

            return;

        }

        if (checkoutSubmitButton) {

            checkoutSubmitButton.disabled = true;
            checkoutSubmitButton.textContent = 'MENYIMPAN PESANAN...';

        }

        showCheckoutFeedback('Sedang menyimpan pesanan...');

        try {

            const response = await fetch(storeUrl, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },

                body: JSON.stringify({
                    customer_name: customerName,
                    customer_phone: customerPhone,
                    notes: notes,
                    cart: cartData
                })

            });

            let result;

            try {

                result = await response.json();

            } catch (parseError) {

                throw new Error(
                    'Server memberikan balasan yang tidak dapat dibaca. Periksa log Laravel.'
                );

            }

            if (!response.ok) {

                let message =
                    result.message || 'Pesanan gagal disimpan.';

                if (result.errors) {

                    const firstError =
                        Object.values(result.errors).flat()[0];

                    if (firstError) {
                        message = firstError;
                    }

                }

                throw new Error(message);

            }

            if (
                !result.success ||
                !result.order ||
                !result.order.order_code
            ) {

                throw new Error(
                    'Pesanan belum dapat dikonfirmasi oleh server. Periksa data pesanan di database.'
                );

            }

            const order = result.order;

            // Tampilkan kode dan total dari hasil penyimpanan database.
            if (successOrderCode) {

                successOrderCode.textContent =
                    order.order_code;

            }

            if (successOrderTotal) {

                successOrderTotal.textContent =
                    formatRupiah(Number(order.total_price));

            }

            // Siapkan tautan WhatsApp, tetapi tidak membukanya otomatis.
            if (confirmWhatsappButton) {

                const message =
                    createWhatsappMessage(order);

                confirmWhatsappButton.href =
                    'https://wa.me/' +
                    WHATSAPP_NUMBER +
                    '?text=' +
                    encodeURIComponent(message);

            }

            // Kosongkan keranjang browser hanya setelah database berhasil menyimpan.
            cart = {};

            saveCart();

            renderCart();

            if (cartItems) {
                cartItems.hidden = true;
            }

            if (cartEmpty) {
                cartEmpty.hidden = true;
            }

            if (checkoutForm) {
                checkoutForm.hidden = true;
            }

            if (orderSuccess) {
                orderSuccess.hidden = false;
            }

            if (cartDrawer) {

                cartDrawer.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

            }

            showToast('Pesanan berhasil disimpan.');

            showCheckoutFeedback('');

        } catch (error) {

            console.error('Gagal menyimpan pesanan:', error);

            showCheckoutFeedback(
                error.message || 'Terjadi kesalahan saat menyimpan pesanan.',
                true
            );

        } finally {

            if (checkoutSubmitButton) {

                checkoutSubmitButton.disabled = false;
                checkoutSubmitButton.textContent = 'BUAT PEMESANAN';

            }

        }

    });

}


// =========================================
// 22. TOMBOL SELESAI / KEMBALI BELANJA
// =========================================

if (newOrderButton) {

    newOrderButton.addEventListener('click', function () {

        if (orderSuccess) {
            orderSuccess.hidden = true;
        }

        if (cartItems) {
            cartItems.hidden = false;
        }

        if (cartEmpty) {
            cartEmpty.hidden = false;
        }

        if (checkoutForm) {

            checkoutForm.reset();
            checkoutForm.hidden = true;

        }

        showCheckoutFeedback('');

        closeCart();

    });

}


// =========================================
// 23. INISIALISASI
// =========================================

renderCart();


// =========================================
// FORM PEMESANAN HOME KE WHATSAPP
// =========================================

const orderForm = document.getElementById('orderForm');

if (orderForm) {

    orderForm.addEventListener('submit', function (event) {

        event.preventDefault();

        if (!orderForm.reportValidity()) {
            return;
        }

        const customerName =
            document.getElementById('customerName').value.trim();

        const customerPhone =
            document.getElementById('customerPhone').value.trim();

        const modelTanjak =
            document.getElementById('modelTanjak').value;

        const quantity =
            document.getElementById('quantity').value;

        const notes =
            document.getElementById('orderNotes').value.trim();

        const message = [

            'Assalamu’alaikum Tanjak Bermarwah.',

            '',

            'Saya ingin melakukan pemesanan/konsultasi tanjak.',

            '',

            'Nama: ' + customerName,

            'Nomor WhatsApp: ' + customerPhone,

            'Model tanjak: ' + modelTanjak,

            'Jumlah: ' + quantity,

            'Catatan: ' + (notes || '-'),

            '',

            'Mohon informasi lebih lanjut. Terima kasih.'

        ].join('\n');

        window.location.assign(
            'https://wa.me/' +
            WHATSAPP_NUMBER +
            '?text=' +
            encodeURIComponent(message)
        );

    });

}