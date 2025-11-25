// متغيرات سلة التسوق
let cartItems = [];
let cartTotal = 0;

// تحميل سلة التسوق عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    if (!requireAuth()) {
        return;
    }
    
    loadCart();
});

// تحميل سلة التسوق
async function loadCart() {
    try {
        showLoading('جاري تحميل سلة التسوق...');
        
        const response = await fetch(`${API_BASE_URL}/cart.php`);
        const result = await response.json();
        
        hideLoading();
        
        if (result.cart_items) {
            cartItems = result.cart_items;
            cartTotal = result.total || 0;
            displayCart();
        } else {
            showEmptyCart();
        }
    } catch (error) {
        hideLoading();
        console.error('Error loading cart:', error);
        showMessage('حدث خطأ في تحميل سلة التسوق', 'error');
        showEmptyCart();
    }
}

// عرض سلة التسوق
function displayCart() {
    const cartItemsContainer = document.getElementById('cartItems');
    const cartSummary = document.getElementById('cartSummary');
    const emptyCart = document.getElementById('emptyCart');
    
    if (cartItems.length === 0) {
        showEmptyCart();
        return;
    }
    
    // إخفاء رسالة السلة الفارغة
    if (emptyCart) {
        emptyCart.style.display = 'none';
    }
    
    // عرض عناصر السلة
    if (cartItemsContainer) {
        cartItemsContainer.innerHTML = cartItems.map(item => createCartItemHTML(item)).join('');
    }
    
    // عرض ملخص السلة
    if (cartSummary) {
        cartSummary.style.display = 'block';
        updateCartSummary();
    }
}

// إنشاء HTML لعنصر في السلة
function createCartItemHTML(item) {
    const imageUrl = item.image ? item.image : '../images/books/default-book.jpg';
    
    return `
        <div class="cart-item" data-book-id="${item.book_id}">
            <img src="${imageUrl}" alt="${item.title}" onerror="this.src='../images/books/default-book.jpg'">
            <div class="cart-item-details">
                <h3>${item.title}</h3>
                <p><strong>المؤلف:</strong> ${item.author}</p>
                <p class="price">${item.price} ريال</p>
                <p class="subtotal">المجموع الفرعي: ${item.subtotal} ريال</p>
            </div>
            <div class="cart-item-actions">
                <input type="number" value="${item.quantity}" min="1" max="10" 
                       onchange="updateQuantity(${item.book_id}, this.value)">
                <button onclick="removeFromCart(${item.book_id})">حذف</button>
            </div>
        </div>
    `;
}

// تحديث ملخص السلة
function updateCartSummary() {
    const subtotalElement = document.getElementById('subtotal');
    const totalElement = document.getElementById('total');
    
    if (subtotalElement) {
        subtotalElement.textContent = `${cartTotal.toFixed(2)} ريال`;
    }
    
    if (totalElement) {
        totalElement.textContent = `${cartTotal.toFixed(2)} ريال`;
    }
}

// عرض السلة الفارغة
function showEmptyCart() {
    const cartItemsContainer = document.getElementById('cartItems');
    const cartSummary = document.getElementById('cartSummary');
    const emptyCart = document.getElementById('emptyCart');
    
    if (cartItemsContainer) {
        cartItemsContainer.innerHTML = '';
    }
    
    if (cartSummary) {
        cartSummary.style.display = 'none';
    }
    
    if (emptyCart) {
        emptyCart.style.display = 'block';
    }
}

// تحديث كمية عنصر في السلة
async function updateQuantity(bookId, newQuantity) {
    const quantity = parseInt(newQuantity);
    
    if (quantity < 1) {
        removeFromCart(bookId);
        return;
    }
    
    try {
        showLoading('جاري تحديث الكمية...');
        
        const response = await fetch(`${API_BASE_URL}/cart.php`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                book_id: bookId,
                quantity: quantity
            })
        });
        
        const result = await response.json();
        hideLoading();
        
        if (result.success) {
            // إعادة تحميل السلة
            loadCart();
        } else {
            showMessage(result.error || 'فشل في تحديث الكمية', 'error');
            // إعادة تحميل السلة لاستعادة القيم الصحيحة
            loadCart();
        }
    } catch (error) {
        hideLoading();
        console.error('Error updating quantity:', error);
        showMessage('حدث خطأ في تحديث الكمية', 'error');
        loadCart();
    }
}

// حذف عنصر من السلة
async function removeFromCart(bookId) {
    if (!confirm('هل أنت متأكد من حذف هذا الكتاب من السلة؟')) {
        return;
    }
    
    try {
        showLoading('جاري حذف الكتاب...');
        
        const response = await fetch(`${API_BASE_URL}/cart.php?book_id=${bookId}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        hideLoading();
        
        if (result.success) {
            showMessage('تم حذف الكتاب من السلة', 'success');
            loadCart();
        } else {
            showMessage(result.error || 'فشل في حذف الكتاب', 'error');
        }
    } catch (error) {
        hideLoading();
        console.error('Error removing from cart:', error);
        showMessage('حدث خطأ في حذف الكتاب', 'error');
    }
}

// إفراغ السلة بالكامل
async function clearCart() {
    if (!confirm('هل أنت متأكد من إفراغ السلة بالكامل؟')) {
        return;
    }
    
    try {
        showLoading('جاري إفراغ السلة...');
        
        const response = await fetch(`${API_BASE_URL}/cart.php`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        hideLoading();
        
        if (result.success) {
            showMessage('تم إفراغ السلة بنجاح', 'success');
            cartItems = [];
            cartTotal = 0;
            showEmptyCart();
        } else {
            showMessage(result.error || 'فشل في إفراغ السلة', 'error');
        }
    } catch (error) {
        hideLoading();
        console.error('Error clearing cart:', error);
        showMessage('حدث خطأ في إفراغ السلة', 'error');
    }
}

// إتمام الشراء
function checkout() {
    if (cartItems.length === 0) {
        showMessage('السلة فارغة', 'warning');
        return;
    }
    
    // في التطبيق الحقيقي، هنا سيتم توجيه المستخدم إلى صفحة الدفع
    showMessage('شكراً لك! سيتم التواصل معك قريباً لإتمام عملية الشراء.', 'success');
    
    // محاكاة إتمام الطلب
    setTimeout(() => {
        clearCart();
    }, 2000);
}

// تحديث عدد العناصر في السلة في الشريط العلوي
function updateCartCountInHeader() {
    const cartLink = document.querySelector('a[href="cart.html"]');
    if (cartLink && cartItems.length > 0) {
        cartLink.innerHTML = `سلة التسوق (${cartItems.length})`;
    } else if (cartLink) {
        cartLink.innerHTML = 'سلة التسوق';
    }
}

// تحديث عدد العناصر عند تحميل السلة
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        updateCartCountInHeader();
    }, 1000);
});

// إضافة تأثيرات بصرية للسلة
function addCartAnimations() {
    const cartItems = document.querySelectorAll('.cart-item');
    cartItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            item.style.transition = 'all 0.3s ease';
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
        }, index * 100);
    });
}

// تشغيل التأثيرات بعد عرض السلة
function displayCart() {
    const cartItemsContainer = document.getElementById('cartItems');
    const cartSummary = document.getElementById('cartSummary');
    const emptyCart = document.getElementById('emptyCart');
    
    if (cartItems.length === 0) {
        showEmptyCart();
        return;
    }
    
    // إخفاء رسالة السلة الفارغة
    if (emptyCart) {
        emptyCart.style.display = 'none';
    }
    
    // عرض عناصر السلة
    if (cartItemsContainer) {
        cartItemsContainer.innerHTML = cartItems.map(item => createCartItemHTML(item)).join('');
        // إضافة التأثيرات البصرية
        setTimeout(addCartAnimations, 100);
    }
    
    // عرض ملخص السلة
    if (cartSummary) {
        cartSummary.style.display = 'block';
        updateCartSummary();
    }
    
    // تحديث عدد العناصر في الشريط العلوي
    updateCartCountInHeader();
}
