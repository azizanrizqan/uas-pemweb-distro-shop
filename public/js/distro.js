/**
 * Distro Shop Custom JavaScript
 * Handles Cart, Badge updates, and Midtrans Snap Payment
 */

// 0. CUSTOM NOTIFICATION LOGIC
function showNotification(message) {
    const container = document.getElementById('notification-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `
        bg-black border border-neon/50 text-white px-6 py-4 rounded shadow-[0_0_20px_rgba(204,255,0,0.1)]
        flex items-center gap-3 transform translate-x-full transition-all duration-500 ease-out pointer-events-auto
    `;

    toast.innerHTML = `
        <div class="w-2 h-8 bg-neon"></div>
        <div class="flex-1">
            <p class="text-xs font-black uppercase tracking-widest text-neon mb-0.5">Notification</p>
            <p class="text-sm font-bold">${message}</p>
        </div>
        <button onclick="this.parentElement.remove()" class="text-gray-500 hover:text-white">&times;</button>
    `;

    container.appendChild(toast);

    // Slide in
    setTimeout(() => {
        toast.classList.remove('translate-x-full');
    }, 10);

    // Auto remove
    setTimeout(() => {
        toast.classList.add('translate-x-full');
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 500);
    }, 4000);
}

// 1. GLOBAL CART & FAVORITES LOGIC
function addToCart(id, name, price, image) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    let exists = cart.find(item => item.id === id);

    if (exists) {
        exists.qty += 1;
    } else {
        cart.push({ id, name, price, image, qty: 1 });
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartBadge();

    // Custom Notification instead of alert
    showNotification('Added to bag: ' + name);
}

function updateCartBadge() {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    let count = cart.reduce((acc, item) => acc + item.qty, 0);
    let badge = document.getElementById('cart-count');
    if (badge) badge.innerText = count;
}

// FAVORITES LOGIC
function toggleFavorite(id, name, price, image) {
    let favs = JSON.parse(localStorage.getItem('favorites') || '[]');
    let index = favs.findIndex(item => item.id == id); // Use == for ID comparison

    if (index > -1) {
        favs.splice(index, 1);
        showNotification('Removed from favorites');
    } else {
        favs.push({ id, name, price, image });
        showNotification('Added to favorites');
    }

    localStorage.setItem('favorites', JSON.stringify(favs));
    updateFavBadge();
    updateFavUI(id); // Update the heart color instantly
    if (window.location.pathname.includes('/favorites')) renderFavorites();
}

function updateFavBadge() {
    let favs = JSON.parse(localStorage.getItem('favorites') || '[]');
    let badge = document.getElementById('fav-count');
    if (badge) badge.innerText = favs.length;
}

function updateFavUI(id) {
    // Check for both index cards and detail buttons
    const btns = document.querySelectorAll(`[data-fav-id="${id}"]`);
    if (btns.length === 0) return;

    let favs = JSON.parse(localStorage.getItem('favorites') || '[]');
    let exists = favs.some(item => item.id == id);

    btns.forEach(btn => {
        const svg = btn.querySelector('svg');
        if (exists) {
            svg.classList.add('text-red-500', 'fill-current');
            svg.classList.remove('text-white', 'text-gray-300');
        } else {
            svg.classList.remove('text-red-500', 'fill-current');
            svg.classList.add('text-white');
        }
    });
}

// 2. CART & FAVORITE PAGE RENDERING
function renderCart() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const container = document.getElementById('cart-items');
    if (!container) return; // Not on cart page

    const emptyState = document.getElementById('cart-empty');
    const subtotalEl = document.getElementById('subtotal');
    const totalEl = document.getElementById('total');

    container.innerHTML = '';
    let total = 0;

    if (cart.length === 0) {
        container.classList.add('hidden');
        if (emptyState) emptyState.classList.remove('hidden');
    } else {
        container.classList.remove('hidden');
        if (emptyState) emptyState.classList.add('hidden');

        cart.forEach((item, index) => {
            const itemTotal = item.price * item.qty;
            total += itemTotal;

            const imageHtml = item.image
                ? `<img src="${item.image}" class="w-20 h-20 object-cover border border-gray-700">`
                : `<div class="w-20 h-20 bg-gray-900 flex items-center justify-center text-xs text-gray-600">IMG</div>`;

            const html = `
                <div class="flex gap-4 bg-black/40 p-4 border border-gray-800 hover:border-gray-700 transition">
                    ${imageHtml}
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <h3 class="font-bold text-white text-lg">${item.name}</h3>
                            <button onclick="removeFromCart(${index})" class="text-gray-600 hover:text-red-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        <p class="text-neon font-mono text-sm mb-2">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</p>
                        <div class="flex items-center gap-3">
                            <button onclick="updateQty(${index}, -1)" class="w-6 h-6 bg-gray-800 text-white flex items-center justify-center hover:bg-neon hover:text-black transition">-</button>
                            <span class="text-white font-mono w-4 text-center">${item.qty}</span>
                            <button onclick="updateQty(${index}, 1)" class="w-6 h-6 bg-gray-800 text-white flex items-center justify-center hover:bg-neon hover:text-black transition">+</button>
                        </div>
                    </div>
                </div>
            `;
            container.innerHTML += html;
        });
    }

    const formattedTotal = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    if (subtotalEl) subtotalEl.innerText = formattedTotal;
    if (totalEl) totalEl.innerText = formattedTotal;
}

function renderFavorites() {
    const favs = JSON.parse(localStorage.getItem('favorites') || '[]');
    const container = document.getElementById('fav-items');
    if (!container) return;

    const emptyState = document.getElementById('fav-empty');
    const countText = document.getElementById('fav-count-text');

    container.innerHTML = '';
    if (countText) countText.innerText = `${favs.length} ITEMS`;

    if (favs.length === 0) {
        if (emptyState) emptyState.classList.remove('hidden');
    } else {
        if (emptyState) emptyState.classList.add('hidden');
        favs.forEach((item) => {
            const imageHtml = item.image
                ? `<img src="${item.image}" class="w-full h-80 object-cover group-hover:scale-105 transition duration-700">`
                : `<div class="w-full h-80 bg-gray-900 flex items-center justify-center text-gray-700">NO IMAGE</div>`;

            const html = `
                <div class="group relative bg-cardbg border border-gray-800 hover:border-neon transition duration-500">
                    <div class="relative aspect-[3/4] overflow-hidden">
                        ${imageHtml}
                        <button data-fav-id="${item.id}" onclick="toggleFavorite(${item.id}, '${item.name}', ${item.price}, '${item.image}')" 
                                class="absolute top-4 right-4 z-10 p-2 bg-black/50 text-red-500 hover:bg-neon hover:text-black transition rounded-full">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </button>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-white mb-2 uppercase tracking-wide tracking-tighter">${item.name}</h3>
                        <p class="text-neon font-mono text-sm mb-4 tracking-widest italic">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</p>
                        <div class="flex gap-2">
                             <a href="/products/${item.id}" class="flex-1 py-3 text-center border border-gray-700 text-white text-xs font-bold uppercase tracking-widest hover:bg-white hover:text-black transition">View</a>
                             <button onclick="addToCart(${item.id}, '${item.name}', ${item.price}, '${item.image}')" class="flex-1 py-3 bg-neon text-black text-xs font-black uppercase tracking-widest hover:bg-white transition">To Bag</button>
                        </div>
                    </div>
                </div>
            `;
            container.innerHTML += html;
        });
    }
}

function removeFromCart(index) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
    updateCartBadge();
}

function updateQty(index, change) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    cart[index].qty += change;
    if (cart[index].qty < 1) cart[index].qty = 1;
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
    updateCartBadge();
}

// 3. CHECKOUT & MIDTRANS LOGIC
document.addEventListener('DOMContentLoaded', () => {
    // Initial badge values
    updateCartBadge();
    updateFavBadge();

    // Specific page renders
    if (document.getElementById('cart-items')) renderCart();
    if (document.getElementById('fav-items')) renderFavorites();

    // Update all favorite buttons on load
    document.querySelectorAll('[data-fav-id]').forEach(btn => {
        updateFavUI(btn.getAttribute('data-fav-id'));
    });

    // Checkout form listener
    const checkoutForm = document.getElementById('checkout-form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            if (cart.length === 0) {
                showNotification('Your bag is empty!');
                return;
            }

            const name = document.getElementById('name').value;
            const address = document.getElementById('address').value;

            // Get CSRF Token from meta tag
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            try {
                const response = await fetch('/checkout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ name, address, items: cart })
                });

                if (response.ok) {
                    const data = await response.json();

                    // HAPUS KERANJANG SEKARANG (Agar instan & tidak terpengaruh redirect Midtrans)
                    localStorage.removeItem('cart');
                    updateCartBadge();
                    renderCart();

                    // Hapus data diri di form
                    const nInput = document.getElementById('name');
                    const aInput = document.getElementById('address');
                    if (nInput) nInput.value = '';
                    if (aInput) aInput.value = '';

                    window.snap.pay(data.snap_token, {
                        onSuccess: function (result) {
                            showNotification("Payment Successful!");
                            window.location.href = '/my-orders';
                        },
                        onPending: function (result) {
                            showNotification("Waiting for your payment!");
                            window.location.href = '/my-orders';
                        },
                        onError: function (result) {
                            showNotification("Payment failed!");
                        },
                        onClose: function () {
                            showNotification('Order created! You can pay later in "My Orders" page.');
                            window.location.href = '/my-orders';
                        }
                    });
                } else {
                    const err = await response.json();
                    showNotification('Checkout failed: ' + (err.error || 'Unknown error'));
                }
            } catch (e) {
                console.error(e);
                showNotification('An error occurred.');
            }
        });
    }
});

