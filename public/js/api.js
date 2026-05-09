// PharmaCare Frontend API Handler
const API_URL = "/api";

// Get Auth Token
function getAuthToken() {
    return localStorage.getItem("auth_token") || null;
}

// Axios Config
const apiClient = axios.create({
    baseURL: API_URL,
    headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
    },
});

// Add token to requests
apiClient.interceptors.request.use((config) => {
    const token = getAuthToken();
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

// ===== AUTH FUNCTIONS =====

async function registerUser(formData) {
    try {
        const response = await apiClient.post("/auth/register", formData);
        if (response.data.success) {
            localStorage.setItem("auth_token", response.data.token);
            localStorage.setItem("user", JSON.stringify(response.data.data));
            window.location.href = "/";
            return true;
        }
    } catch (error) {
        console.error("Registration error:", error);
        alert(error.response?.data?.message || "خطأ في التسجيل");
        return false;
    }
}

async function loginUser(email, password) {
    try {
        const response = await apiClient.post("/auth/login", {
            email,
            password,
        });
        if (response.data.success) {
            localStorage.setItem("auth_token", response.data.token);
            localStorage.setItem("user", JSON.stringify(response.data.data));
            window.location.href = "/";
            return true;
        }
    } catch (error) {
        console.error("Login error:", error);
        alert(error.response?.data?.message || "خطأ في الدخول");
        return false;
    }
}

function logoutUser() {
    localStorage.removeItem("auth_token");
    localStorage.removeItem("user");
    window.location.href = "/login";
}

// ===== PRODUCTS FUNCTIONS =====

async function getProducts(page = 1, filters = {}) {
    try {
        const params = new URLSearchParams({
            page,
            ...filters,
        });
        const response = await apiClient.get(`/products?${params}`);
        return response.data;
    } catch (error) {
        console.error("Error fetching products:", error);
        return null;
    }
}

async function getProduct(id) {
    try {
        const response = await apiClient.get(`/products/${id}`);
        return response.data;
    } catch (error) {
        console.error("Error fetching product:", error);
        return null;
    }
}

async function getFeaturedProducts() {
    try {
        const response = await apiClient.get("/products/featured");
        return response.data.data;
    } catch (error) {
        console.error("Error fetching featured products:", error);
        return [];
    }
}

// ===== CART FUNCTIONS =====

async function getCart() {
    try {
        const response = await apiClient.get("/cart");
        return response.data;
    } catch (error) {
        console.error("Error fetching cart:", error);
        return null;
    }
}

async function addToCart(productId, quantity = 1) {
    try {
        const response = await apiClient.post("/cart/add", {
            product_id: productId,
            quantity,
        });
        if (response.data.success) {
            showNotification("تم إضافة المنتج للسلة", "success");
            updateCartCount();
            return true;
        }
    } catch (error) {
        alert(error.response?.data?.message || "خطأ في إضافة المنتج");
        return false;
    }
}

async function removeFromCart(cartItemId) {
    try {
        const response = await apiClient.delete(`/cart/${cartItemId}`);
        if (response.data.success) {
            showNotification("تم حذف المنتج من السلة", "info");
            updateCartCount();
            return true;
        }
    } catch (error) {
        alert(error.response?.data?.message || "خطأ في حذف المنتج");
        return false;
    }
}

async function updateCartItem(cartItemId, quantity) {
    try {
        const response = await apiClient.put(`/cart/${cartItemId}`, {
            quantity,
        });
        if (response.data.success) {
            return true;
        }
    } catch (error) {
        alert(error.response?.data?.message || "خطأ في تحديث السلة");
        return false;
    }
}

async function getCartCount() {
    try {
        const response = await apiClient.get("/cart/count");
        return response.data.count;
    } catch (error) {
        return 0;
    }
}

async function clearCart() {
    try {
        const response = await apiClient.delete("/cart/clear/all");
        if (response.data.success) {
            updateCartCount();
            return true;
        }
    } catch (error) {
        alert(error.response?.data?.message || "خطأ في تفريغ السلة");
        return false;
    }
}

// ===== WISHLIST FUNCTIONS =====

async function getWishlist() {
    try {
        const response = await apiClient.get("/wishlist");
        return response.data;
    } catch (error) {
        console.error("Error fetching wishlist:", error);
        return null;
    }
}

async function addToWishlist(productId) {
    try {
        const response = await apiClient.post("/wishlist/add", {
            product_id: productId,
        });
        if (response.data.success) {
            showNotification("تم إضافة المنتج للمفضلة", "success");
            updateWishlistCount();
            return true;
        }
    } catch (error) {
        alert(error.response?.data?.message || "خطأ في إضافة المنتج");
        return false;
    }
}

async function removeFromWishlist(wishlistItemId) {
    try {
        const response = await apiClient.delete(`/wishlist/${wishlistItemId}`);
        if (response.data.success) {
            showNotification("تم حذف المنتج من المفضلة", "info");
            updateWishlistCount();
            return true;
        }
    } catch (error) {
        alert(error.response?.data?.message || "خطأ في حذف المنتج");
        return false;
    }
}

async function isInWishlist(productId) {
    try {
        const response = await apiClient.get(`/wishlist/check/${productId}`);
        return response.data.exists;
    } catch (error) {
        return false;
    }
}

async function getWishlistCount() {
    try {
        const response = await apiClient.get("/wishlist/count");
        return response.data.count;
    } catch (error) {
        return 0;
    }
}

// ===== ORDER FUNCTIONS =====

async function createOrder(orderData) {
    try {
        const response = await apiClient.post("/orders", orderData);
        if (response.data.success) {
            showNotification("تم إنشاء الطلب بنجاح", "success");
            clearCart();
            return response.data.data;
        }
    } catch (error) {
        alert(error.response?.data?.message || "خطأ في إنشاء الطلب");
        return null;
    }
}

async function getMyOrders() {
    try {
        const response = await apiClient.get("/orders");
        return response.data.data;
    } catch (error) {
        console.error("Error fetching orders:", error);
        return [];
    }
}

async function getOrder(id) {
    try {
        const response = await apiClient.get(`/orders/${id}`);
        return response.data.data;
    } catch (error) {
        console.error("Error fetching order:", error);
        return null;
    }
}

// ===== REVIEW FUNCTIONS =====

async function getProductReviews(productId) {
    try {
        const response = await apiClient.get(`/products/${productId}/reviews`);
        return response.data;
    } catch (error) {
        console.error("Error fetching reviews:", error);
        return { data: [], average_rating: 0 };
    }
}

async function addReview(productId, rating, title, comment) {
    try {
        const response = await apiClient.post("/reviews", {
            product_id: productId,
            rating,
            title,
            comment,
        });
        if (response.data.success) {
            showNotification(response.data.message, "success");
            return true;
        }
    } catch (error) {
        alert(error.response?.data?.message || "خطأ في إضافة التقييم");
        return false;
    }
}

// ===== CATEGORY FUNCTIONS =====

async function getCategories() {
    try {
        const response = await apiClient.get("/categories");
        return response.data.data;
    } catch (error) {
        console.error("Error fetching categories:", error);
        return [];
    }
}

async function getCategory(id) {
    try {
        const response = await apiClient.get(`/categories/${id}`);
        return response.data.data;
    } catch (error) {
        console.error("Error fetching category:", error);
        return null;
    }
}

// ===== COUPON FUNCTIONS =====

async function validateCoupon(code) {
    try {
        const response = await apiClient.post("/coupons/validate", { code });
        if (response.data.success) {
            return response.data.data;
        }
    } catch (error) {
        console.error("Coupon validation error:", error);
        return null;
    }
}

// ===== SETTINGS FUNCTIONS =====

async function getContactInfo() {
    try {
        const response = await apiClient.get("/settings/contact/get");
        return response.data.data;
    } catch (error) {
        return {};
    }
}

async function getOfferSettings() {
    try {
        const response = await apiClient.get("/settings/offers/get");
        return response.data.data;
    } catch (error) {
        return {};
    }
}

// ===== SEARCH FUNCTION =====

async function searchProducts(query) {
    try {
        const response = await apiClient.get("/products", {
            params: { search: query },
        });
        return response.data.data.data || [];
    } catch (error) {
        console.error("Search error:", error);
        return [];
    }
}

// ===== USER ACCOUNT FUNCTIONS =====

async function getUserProfile() {
    try {
        const response = await apiClient.get("/auth/profile");
        return response.data.data;
    } catch (error) {
        return null;
    }
}

async function updateUserProfile(name, email, phone) {
    try {
        const response = await apiClient.put("/auth/profile", {
            name,
            email,
            phone,
        });
        if (response.data.success) {
            showNotification("تم تحديث البيانات بنجاح", "success");
            return true;
        }
    } catch (error) {
        alert(error.response?.data?.message || "خطأ في تحديث البيانات");
        return false;
    }
}

async function changePassword(
    currentPassword,
    newPassword,
    newPasswordConfirm,
) {
    try {
        const response = await apiClient.post("/auth/change-password", {
            current_password: currentPassword,
            new_password: newPassword,
            new_password_confirmation: newPasswordConfirm,
        });
        if (response.data.success) {
            showNotification("تم تغيير كلمة المرور بنجاح", "success");
            return true;
        }
    } catch (error) {
        alert(error.response?.data?.message || "خطأ في تغيير كلمة المرور");
        return false;
    }
}

// ===== UTILITY FUNCTIONS =====

function updateCartCount() {
    getCartCount().then((count) => {
        const badge = document.getElementById("cart-count");
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? "inline-block" : "none";
        }
    });
}

function updateWishlistCount() {
    getWishlistCount().then((count) => {
        const badge = document.getElementById("wishlist-count");
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? "inline-block" : "none";
        }
    });
}

function showNotification(message, type = "info") {
    const notification = document.createElement("div");
    notification.className = `fixed top-4 right-4 px-4 py-3 rounded-lg text-white font-semibold z-50 ${
        type === "success"
            ? "bg-green-500"
            : type === "error"
              ? "bg-red-500"
              : type === "info"
                ? "bg-blue-500"
                : "bg-slate-500"
    }`;
    notification.textContent = message;
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function isLoggedIn() {
    return !!getAuthToken();
}

function requireLogin(callback) {
    if (!isLoggedIn()) {
        alert("يجب تسجيل الدخول أولاً");
        window.location.href = "/login";
        return;
    }
    callback();
}

// Init on page load
document.addEventListener("DOMContentLoaded", () => {
    updateCartCount();
    updateWishlistCount();
});
