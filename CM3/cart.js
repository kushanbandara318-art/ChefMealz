


function getCart() {
    var cart = localStorage.getItem('cf_cart');
    return cart ? JSON.parse(cart) : [];
}


function saveCart(cart) {
    localStorage.setItem('cf_cart', JSON.stringify(cart));
    updateCartCount();
}


function updateCartCount() {
    var cart  = getCart();
    var total = 0;
    cart.forEach(function(item) { total += item.qty; });
    var badges = document.querySelectorAll('.cart-count');
    badges.forEach(function(b) { b.textContent = total; });
}


function addToCart(name, price, image) {
    var cart = getCart();
    var existing = cart.find(function(i) { return i.name === name; });
    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ name: name, price: price, image: image, qty: 1 });
    }
    saveCart(cart);

    
    showToast('✅ ' + name + ' added to cart!');
}


function showToast(msg) {
    var old = document.getElementById('cf-toast');
    if (old) old.remove();

    var toast = document.createElement('div');
    toast.id = 'cf-toast';
    toast.style.cssText = 'position:fixed;bottom:30px;left:50%;transform:translateX(-50%);background:#FF5200;color:#fff;padding:12px 24px;border-radius:25px;font-family:Poppins,sans-serif;font-size:14px;font-weight:600;z-index:9999;box-shadow:0 4px 20px rgba(255,82,0,0.4);transition:opacity 0.3s;';
    toast.textContent = msg;
    document.body.appendChild(toast);
    setTimeout(function() { toast.style.opacity='0'; setTimeout(function(){ toast.remove(); }, 300); }, 2000);
}


function attachCartButtons() {
    var buttons = document.querySelectorAll('.add-to-cart');
    buttons.forEach(function(btn) {
        
        var newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);

        newBtn.addEventListener('click', function(e) {
            e.stopPropagation(); 
            var card   = this.closest('.product-card');
            var name   = card ? (card.querySelector('.product-title') ? card.querySelector('.product-title').textContent.trim() : 'Item') : 'Item';
            var priceEl= card ? card.querySelector('.product-price') : null;
            var price  = priceEl ? parseInt(priceEl.textContent.replace(/[^0-9]/g,'')) : 0;
            var imgEl  = card ? card.querySelector('img') : null;
            var image  = imgEl ? imgEl.src : '';
            addToCart(name, price, image);
        });
    });
}


function loadCartPage() {
    var cart = getCart();
    var container = document.querySelector('.cart-items');
    if (!container) return;

    if (cart.length === 0) {
        container.innerHTML = '<div style="text-align:center;padding:60px 20px;color:#6b7280;"><div style="font-size:60px;margin-bottom:16px;">🛒</div><h3 style="font-size:18px;margin-bottom:8px;">Your cart is empty</h3><p style="font-size:14px;">Add some delicious items from our <a href="Product.html" style="color:#FF5200;font-weight:700">Menu</a></p></div>';
        updateSummary();
        return;
    }

    container.innerHTML = cart.map(function(item, index) {
        return '<div class="cart-item" data-index="' + index + '">' +
            '<img src="' + item.image + '" onerror="this.src=\'img 01.png\'" alt="' + item.name + '">' +
            '<div class="cart-item-info">' +
                '<div class="cart-item-name">' + item.name + '</div>' +
                '<div class="cart-item-sub">Fresh &amp; Delicious</div>' +
                '<div class="qty-control">' +
                    '<button onclick="changeQtyCart(' + index + ',-1)">-</button>' +
                    '<span>' + item.qty + '</span>' +
                    '<button onclick="changeQtyCart(' + index + ',1)">+</button>' +
                '</div>' +
            '</div>' +
            '<div class="cart-item-price" data-base="' + item.price + '">LKR ' + (item.price * item.qty).toLocaleString() + '</div>' +
            '<button class="remove-btn" onclick="removeCartItem(' + index + ')">✕</button>' +
        '</div>';
    }).join('');

    updateSummary();
}


function changeQtyCart(index, delta) {
    var cart = getCart();
    if (!cart[index]) return;
    cart[index].qty = Math.max(1, cart[index].qty + delta);
    saveCart(cart);
    loadCartPage();
}


function removeCartItem(index) {
    var cart = getCart();
    cart.splice(index, 1);
    saveCart(cart);
    loadCartPage();
}


function updateSummary() {
    var cart = getCart();
    var sub  = 0;
    cart.forEach(function(item) { sub += item.price * item.qty; });

    var subtotalEl = document.getElementById('subtotal');
    var taxesEl    = document.getElementById('taxes');
    var totalEl    = document.getElementById('total');

    if (subtotalEl) subtotalEl.textContent = 'LKR ' + sub.toLocaleString();
    var tax  = Math.round(sub * 0.08);
    if (taxesEl)    taxesEl.textContent    = 'LKR ' + tax.toLocaleString();
    if (totalEl)    totalEl.textContent    = 'LKR ' + (sub + tax).toLocaleString();
}


function applyPromo() {
    var code = document.getElementById('promoInput') ? document.getElementById('promoInput').value.trim().toUpperCase() : '';
    if (code === 'CHEFNEW') {
        showToast('🎉 CHEFNEW applied! 20% off');
    } else if (code === 'SAVE50') {
        showToast('🎉 SAVE50 applied! LKR 50 off');
    } else {
        showToast('❌ Invalid promo code');
    }
}


function checkout() {
    window.location.href = 'Card.html';
}


window.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    attachCartButtons();
    if (document.querySelector('.cart-items')) {
        loadCartPage();
    }
});
