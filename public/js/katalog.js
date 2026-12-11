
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

const customerSidebar =
    document.getElementById('customerSidebar');

const sidebarOverlay =
    document.getElementById('sidebarOverlay');

const cartBar =
    document.getElementById('cartBar');

const cartCount =
    document.getElementById('cartCount');

const cartTypeCount =
    document.getElementById('cartTypeCount');

const clearCartButton =
    document.getElementById('clearCartButton');

const openCartButton =
    document.getElementById('openCartButton');

const closeCartButton =
    document.getElementById('closeCartButton');

const cartDrawer =
    document.getElementById('cartDrawer');

const cartOverlay =
    document.getElementById('cartOverlay');

const cartItems =
    document.getElementById('cartItems');

const cartEmpty =
    document.getElementById('cartEmpty');

const checkoutForm =
    document.getElementById('checkoutForm');

const cartToast =
    document.getElementById('cartToast');

const continueShoppingButton =
    document.getElementById('continueShoppingButton');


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


        // TOMBOL TAMBAH
        addButton.hidden = quantity > 0;


        // KONTROL KUANTITAS
        quantityControl.hidden = quantity === 0;


        // JUMLAH
        if (quantityText) {

            quantityText.textContent = quantity;

        }


        // STOK HABIS
        if (quantity === 0 && product.stock <= 0) {

            addButton.disabled = true;

            addButton.textContent = 'STOK HABIS';

        }


        // BATASI STOK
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
// 12. TAMBAH, KURANG, HAPUS PRODUK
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


    // HAPUS PRODUK TERTENTU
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


    // KOSONGKAN SEMUA
    cart = {};


    // SIMPAN KONDISI KOSONG
    saveCart();


    // PERBARUI TAMPILAN
    renderCart();


    // TUTUP DRAWER
    closeCart();


    // NOTIFIKASI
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


    // BOTTOM BAR
    cartBar.hidden = totalQuantity === 0;


    // JUMLAH ITEM
    if (cartCount) {

        cartCount.textContent =
            totalQuantity + ' item';

    }


    // JENIS TANJAK
    if (cartTypeCount) {

        cartTypeCount.textContent =
            getCartTypes() + ' jenis tanjak';

    }


    // KERANJANG KOSONG
    if (cartEmpty) {

        cartEmpty.hidden =
            totalQuantity !== 0;

    }


    // CHECKOUT
    if (checkoutForm) {

        checkoutForm.hidden =
            totalQuantity === 0;

    }


    // RENDER ITEM
    entries.forEach(function ([id, quantity]) {

        const product = products.get(id);


        // CONTAINER
        const item = document.createElement('article');

        item.className = 'cart-item';


        // INFORMASI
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


        // KONTROL
        const actions = document.createElement('div');

        actions.className = 'cart-item-actions';


        // KURANG
        const decrease = document.createElement('button');

        decrease.type = 'button';
        decrease.className = 'cart-qty-button';
        decrease.textContent = '−';

        decrease.dataset.cartAction = 'decrease';
        decrease.dataset.productId = id;

        decrease.setAttribute(
            'aria-label',
            'Kurangi jumlah'
        );


        // JUMLAH
        const qty = document.createElement('span');

        qty.className = 'cart-qty';
        qty.textContent = quantity;


        // TAMBAH
        const increase = document.createElement('button');

        increase.type = 'button';
        increase.className = 'cart-qty-button';
        increase.textContent = '+';

        increase.dataset.cartAction = 'increase';
        increase.dataset.productId = id;

        increase.disabled =
            quantity >= product.stock;

        increase.setAttribute(
            'aria-label',
            'Tambah jumlah'
        );


        // HAPUS
        const remove = document.createElement('button');

        remove.type = 'button';
        remove.className = 'cart-remove';
        remove.textContent = '×';

        remove.dataset.cartAction = 'remove';
        remove.dataset.productId = id;

        remove.setAttribute(
            'aria-label',
            'Hapus produk dari keranjang'
        );


        actions.append(
            decrease,
            qty,
            increase,
            remove
        );


        item.append(info, actions);

        cartItems.appendChild(item);

    });


    // TOTAL
    if (totalQuantity > 0) {

        const totalContainer =
            document.createElement('div');

        totalContainer.className =
            'cart-total-summary';


        const totalLabel =
            document.createElement('span');

        totalLabel.textContent =
            'Total sementara';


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


    // UPDATE KARTU PRODUK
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

        const card =
            addButton.closest('.product-card');

        if (card) {

            addToCart(card.dataset.productId);

        }

        return;

    }


    // KONTROL KARTU PRODUK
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


    // KONTROL DRAWER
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
// 17. SIDEBAR CUSTOMER
// =========================================

function closeMenu() {

    customerSidebar?.classList.remove('sidebar-open');

    sidebarOverlay?.classList.remove('overlay-show');

    if (menuToggle) {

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

}


function openMenu() {

    customerSidebar?.classList.add('sidebar-open');

    sidebarOverlay?.classList.add('overlay-show');

    if (menuToggle) {

        menuToggle.classList.add('is-active');

        menuToggle.setAttribute(
            'aria-expanded',
            'true'
        );

        menuToggle.setAttribute(
            'aria-label',
            'Tutup menu navigasi'
        );

    }

}


if (menuToggle) {

    menuToggle.addEventListener('click', function () {

        const isOpen =
            customerSidebar?.classList.contains('sidebar-open');

        if (isOpen) {

            closeMenu();

        } else {

            openMenu();

        }

    });

}


sidebarOverlay?.addEventListener(
    'click',
    closeMenu
);


navMenu?.querySelectorAll('a').forEach(function (link) {

    link.addEventListener(
        'click',
        closeMenu
    );

});


document.addEventListener('keydown', function (event) {

    if (event.key === 'Escape') {

        closeMenu();

        closeCart();

    }

});


window.addEventListener('resize', function () {

    if (window.innerWidth > 768) {

        closeMenu();

    }

});


// =========================================
// 18. BUKA KERANJANG
// =========================================

function openCart() {

    if (getCartQuantity() === 0) {
        return;
    }


    // TUTUP SIDEBAR
    closeMenu();


    // BUKA DRAWER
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
// 19. TUTUP KERANJANG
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
// 20. CHECKOUT WHATSAPP
// =========================================

if (checkoutForm) {

    checkoutForm.addEventListener('submit', function (event) {

        event.preventDefault();


        // VALIDASI FORM
        if (!checkoutForm.reportValidity()) {

            return;

        }


        // VALIDASI KERANJANG
        if (getCartQuantity() === 0) {

            showToast('Keranjang masih kosong.');

            return;

        }


        // DATA PEMESAN
        const customerName =
            document.getElementById('checkoutName').value.trim();


        const customerPhone =
            document.getElementById('checkoutPhone').value.trim();


        const notes =
            document.getElementById('checkoutNotes').value.trim();


        if (!customerName || !customerPhone) {

            showToast('Lengkapi nama dan nomor WhatsApp.');

            return;

        }


        // DAFTAR PESANAN
        const orderList = Object.entries(cart).map(
            function ([id, quantity]) {

                const product = products.get(id);

                if (!product) {
                    return '';
                }

                return [

                    '- ' + product.name,

                    '  Jumlah: ' + quantity,

                    '  Harga: ' + formatRupiah(product.price),

                    '  Subtotal: ' +
                        formatRupiah(product.price * quantity)

                ].join('\n');

            }
        ).filter(Boolean);


        if (orderList.length === 0) {

            showToast('Produk tidak ditemukan.');

            return;

        }


        // PESAN WHATSAPP
        const message = [

            'Assalamu’alaikum Tanjak Bermarwah.',

            '',

            'Saya ingin melakukan pemesanan tanjak.',

            '',

            'DAFTAR PESANAN:',

            ...orderList,

            '',

            'TOTAL SEMENTARA: ' +
                formatRupiah(getCartTotal()),

            '',

            'DATA PEMESAN:',

            'Nama: ' + customerName,

            'Nomor WhatsApp: ' + customerPhone,

            'Catatan: ' + (notes || '-'),

            '',

            'Mohon konfirmasi ketersediaan produk dan biaya pengiriman.',

            'Terima kasih.'

        ].join('\n');


        // URL WHATSAPP
        const whatsappURL =
            'https://wa.me/' +
            WHATSAPP_NUMBER +
            '?text=' +
            encodeURIComponent(message);


        // BUKA WHATSAPP
        window.location.assign(whatsappURL);

    });

}


// =========================================
// 21. INISIALISASI
// =========================================

renderCart();
