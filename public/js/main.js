/**
 * PharmaCare - Frontend Main JavaScript
 * ربط جميع الأزرار والـ Forms بـ API
 */

const API_URL = "/api";

// ═══════════════════════════════════════════════════
// 1. AUTH TOKEN & CONFIG
// ═══════════════════════════════════════════════════

function getAuthToken() {
    return localStorage.getItem("auth_token") || null;
}

function setAuthToken(token) {
    localStorage.setItem("auth_token", token);
    window.axios.defaults.headers.common["Authorization"] = `Bearer ${token}`;
}

function clearAuthToken() {
    localStorage.removeItem("auth_token");
    localStorage.removeItem("user");
    delete window.axios.defaults.headers.common["Authorization"];
}

function isLoggedIn() {
    return !!getAuthToken();
}

function getUserData() {
    const user = localStorage.getItem("user");
    return user ? JSON.parse(user) : null;
}

// Add token to all requests
if (getAuthToken()) {
    window.axios.defaults.headers.common["Authorization"] =
        `Bearer ${getAuthToken()}`;
}

// ═══════════════════════════════════════════════════
// 2. NOTIFICATION SYSTEM
// ═══════════════════════════════════════════════════

function showNotification(message, type = "success") {
    const id = "notification-" + Date.now();
    const bgColor =
        {
            success: "bg-green-500",
            error: "bg-red-500",
            info: "bg-blue-500",
            warning: "bg-yellow-500",
        }[type] || "bg-blue-500";

    const notification = document.createElement("div");
    notification.id = id;
    notification.innerHTML = `
        <div class="fixed top-4 right-4 z-[9999] ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg animate-pulse">
            ${message}
        </div>
    `;
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// ═══════════════════════════════════════════════════
// 3. SEARCH FUNCTIONALITY
// ═══════════════════════════════════════════════════

function setupSearch() {
    const searchInput = document.querySelector('input[placeholder*="Search"]');
    const searchBtn = document
        .querySelector('button[title*="Search"] svg')
        ?.closest("button");

    if (!searchInput || !searchBtn) return;

    const performSearch = async () => {
        const query = searchInput.value.trim();
        if (!query) {
            showNotification("أدخل كلمة للبحث", "info");
            return;
        }

        try {
            const response = await window.axios.get(`${API_URL}/products`, {
                params: {
                    search: query,
                    per_page: 50,
                },
            });

            if (response.data.success) {
                // Redirect to products page with search query
                window.location.href = `/products?search=${encodeURIComponent(query)}`;
            }
        } catch (error) {
            showNotification("خطأ في البحث", "error");
            console.error("Search error:", error);
        }
    };

    searchBtn.addEventListener("click", performSearch);
    searchInput.addEventListener("keypress", (e) => {
        if (e.key === "Enter") performSearch();
    });
}

// ═══════════════════════════════════════════════════
// 4. CART FUNCTIONALITY
// ═══════════════════════════════════════════════════

async function getCartCount() {
    if (!isLoggedIn()) return 0;
    try {
        const response = await window.axios.get(`${API_URL}/cart/count`);
        return response.data.data?.count || 0;
    } catch (error) {
        console.error("Cart count error:", error);
        return 0;
    }
}

async function updateCartBadge() {
    const count = await getCartCount();
    const cartBadge = document.querySelector('button[title="Cart"] span');
    if (cartBadge) {
        cartBadge.textContent = count;
    }
}

function setupCartBtn() {
    const cartBtn = document.querySelector('button[title="Cart"]');
    if (!cartBtn) return;

    cartBtn.addEventListener("click", async () => {
        if (!isLoggedIn()) {
            showNotification("يجب تسجيل الدخول أولاً", "warning");
            openLoginModal();
            return;
        }
        window.location.href = "/cart";
    });
}

async function addToCart(productId, quantity = 1) {
    if (!isLoggedIn()) {
        showNotification("يجب تسجيل الدخول أولاً", "warning");
        openLoginModal();
        return false;
    }

    try {
        const response = await window.axios.post(`${API_URL}/cart/add`, {
            product_id: productId,
            quantity: quantity,
        });

        if (response.data.success) {
            showNotification("تم إضافة المنتج للسلة ✓", "success");
            await updateCartBadge();
            return true;
        }
    } catch (error) {
        showNotification(
            error.response?.data?.message || "خطأ في إضافة المنتج",
            "error",
        );
        return false;
    }
}

// ═══════════════════════════════════════════════════
// 5. WISHLIST FUNCTIONALITY
// ═══════════════════════════════════════════════════

async function getWishlistCount() {
    if (!isLoggedIn()) return 0;
    try {
        const response = await window.axios.get(`${API_URL}/wishlist/count`);
        return response.data.data?.count || 0;
    } catch (error) {
        console.error("Wishlist count error:", error);
        return 0;
    }
}

async function updateWishlistBadge() {
    const count = await getWishlistCount();
    const wishlistBadge = document.querySelector(
        'button[title="Wishlist"] span',
    );
    if (wishlistBadge) {
        wishlistBadge.textContent = count;
    }
}

function setupWishlistBtn() {
    const wishlistBtn = document.querySelector('button[title="Wishlist"]');
    if (!wishlistBtn) return;

    wishlistBtn.addEventListener("click", async () => {
        if (!isLoggedIn()) {
            showNotification("يجب تسجيل الدخول أولاً", "warning");
            openLoginModal();
            return;
        }
        window.location.href = "/wishlist";
    });
}

async function addToWishlist(productId) {
    if (!isLoggedIn()) {
        showNotification("يجب تسجيل الدخول أولاً", "warning");
        openLoginModal();
        return false;
    }

    try {
        const response = await window.axios.post(`${API_URL}/wishlist/add`, {
            product_id: productId,
        });

        if (response.data.success) {
            showNotification("تم إضافة المنتج للمفضلة ♥", "success");
            await updateWishlistBadge();
            return true;
        }
    } catch (error) {
        showNotification(
            error.response?.data?.message || "خطأ في إضافة المنتج",
            "error",
        );
        return false;
    }
}

// ═══════════════════════════════════════════════════
// 6. AUTH MODALS
// ═══════════════════════════════════════════════════

function openLoginModal() {
    window.location.href = "/login";
}

function openSignUpModal() {
    window.location.href = "/register";
}

function setupAuthBtn() {
    const signInBtn =
        document.querySelector('button:has-text("Sign In")') ||
        Array.from(document.querySelectorAll("button")).find((btn) =>
            btn.textContent.includes("Sign In"),
        );

    if (!signInBtn) return;

    signInBtn.addEventListener("click", () => {
        if (isLoggedIn()) {
            // Logout
            clearAuthToken();
            showNotification("تم تسجيل الخروج", "success");
            setTimeout(() => window.location.reload(), 1000);
        } else {
            openLoginModal();
        }
    });

    // Update button text if logged in
    if (isLoggedIn()) {
        const user = getUserData();
        signInBtn.textContent = `${user?.name || "Account"} ↓`;
    }
}

// ═══════════════════════════════════════════════════
// 7. PRODUCT PAGE FUNCTIONALITY
// ═══════════════════════════════════════════════════

function setupProductButtons() {
    // Add to cart buttons
    const addToCartBtns = document.querySelectorAll('[onclick*="addToCart"]');
    addToCartBtns.forEach((btn) => {
        btn.addEventListener("click", async (e) => {
            e.preventDefault();
            const productId = btn.getAttribute("data-product-id");
            if (productId) {
                await addToCart(productId);
            }
        });
    });

    // Add to wishlist buttons
    const addToWishlistBtns = document.querySelectorAll(
        '[onclick*="addToWishlist"]',
    );
    addToWishlistBtns.forEach((btn) => {
        btn.addEventListener("click", async (e) => {
            e.preventDefault();
            const productId = btn.getAttribute("data-product-id");
            if (productId) {
                await addToWishlist(productId);
            }
        });
    });
}

// ═══════════════════════════════════════════════════
// 8. INITIALIZE ALL
// ═══════════════════════════════════════════════════

document.addEventListener("DOMContentLoaded", async () => {
    console.log("🔧 PharmaCare Frontend Initialized");

    // Setup all functionality
    setupSearch();
    setupCartBtn();
    setupWishlistBtn();
    setupAuthBtn();
    setupProductButtons();

    // Update badges
    if (isLoggedIn()) {
        await updateCartBadge();
        await updateWishlistBadge();
    }
});

// ═══════════════════════════════════════════════════
// 9. EXPORT FUNCTIONS FOR HTML
// ═══════════════════════════════════════════════════

window.pharmaCare = {
    addToCart,
    addToWishlist,
    openLoginModal,
    openSignUpModal,
    isLoggedIn,
    getUserData,
    showNotification,
    getCartCount,
    getWishlistCount,
};

console.log("✅ PharmaCare API Client Ready");
