# نظام صيدلية PharmaCare الكامل

## ما تم إنجازه ✅

### 1. **Backend API كامل**

- ✅ نظام المستخدمين (تسجيل، دخول، تسجيل الخروج)
- ✅ إدارة المنتجات (إضافة، تعديل، حذف، البحث، الفلترة)
- ✅ إدارة الفئات
- ✅ نظام السلة الديناميكي
- ✅ نظام المفضلة
- ✅ نظام الطلبات
- ✅ نظام المراجعات والتقييمات
- ✅ نظام الكوبونات (أكواد الخصم)
- ✅ إدارة الصور
- ✅ نظام الإعدادات (بيانات التواصل، العروض، التايمر)

### 2. **Dashboard احترافي**

- ✅ نظرة عامة شاملة (إحصائيات رئيسية)
- ✅ تقرير المبيعات بـ charts
- ✅ إدارة المنتجات من Dashboard
- ✅ إدارة الطلبات مع تحديث الحالة
- ✅ إحصائيات الجرد المالي
- ✅ أفضل المنتجات المباعة
- ✅ أفضل العملاء
- ✅ إحصائيات الفئات
- ✅ إدارة بيانات التواصل
- ✅ إدارة إعدادات العروض والتايمر

### 3. **Frontend ديناميكي**

- ✅ ربط الأزرار بـ API
- ✅ نظام البحث الديناميكي
- ✅ نظام الفلترة والفرز
- ✅ تحديث السلة الحي
- ✅ تحديث المفضلة الحي
- ✅ نظام التسجيل والدخول

---

## API Endpoints

### Authentication 🔐

```
POST   /api/auth/register       - تسجيل مستخدم جديد
POST   /api/auth/login          - تسجيل الدخول
POST   /api/auth/logout         - تسجيل الخروج
GET    /api/auth/profile        - الحصول على بيانات المستخدم
PUT    /api/auth/profile        - تحديث بيانات المستخدم
POST   /api/auth/change-password - تغيير كلمة المرور
```

### Products 📦

```
GET    /api/products            - عرض جميع المنتجات
GET    /api/products/featured   - المنتجات المميزة
GET    /api/products/{id}       - عرض منتج واحد
POST   /api/products            - إنشاء منتج (Admin)
PUT    /api/products/{id}       - تحديث منتج (Admin)
DELETE /api/products/{id}       - حذف منتج (Admin)
```

### Categories 📂

```
GET    /api/categories          - عرض الفئات
GET    /api/categories/{id}     - عرض فئة واحدة
POST   /api/categories          - إنشاء فئة (Admin)
PUT    /api/categories/{id}     - تحديث فئة (Admin)
DELETE /api/categories/{id}     - حذف فئة (Admin)
```

### Cart 🛒

```
GET    /api/cart                - عرض السلة
GET    /api/cart/count          - عدد العناصر
POST   /api/cart/add            - إضافة منتج
PUT    /api/cart/{id}           - تحديث الكمية
DELETE /api/cart/{id}           - حذف منتج
DELETE /api/cart/clear/all      - تفريغ السلة
```

### Wishlist ❤️

```
GET    /api/wishlist            - عرض المفضلة
GET    /api/wishlist/count      - عدد العناصر
GET    /api/wishlist/check/{id} - التحقق من وجود المنتج
POST   /api/wishlist/add        - إضافة للمفضلة
DELETE /api/wishlist/{id}       - حذف من المفضلة
DELETE /api/wishlist/clear/all  - تفريغ المفضلة
```

### Orders 📋

```
GET    /api/orders              - طلبات المستخدم
GET    /api/orders/{id}         - تفاصيل طلب واحد
POST   /api/orders              - إنشاء طلب جديد
PUT    /api/orders/{id}/status  - تحديث حالة الطلب (Admin)
```

### Reviews ⭐

```
GET    /api/products/{id}/reviews      - مراجعات المنتج
POST   /api/reviews                     - إضافة مراجعة
DELETE /api/reviews/{id}                - حذف مراجعة
GET    /api/reviews                     - عرض جميع المراجعات (Admin)
POST   /api/reviews/{id}/approve        - الموافقة على مراجعة (Admin)
POST   /api/reviews/{id}/reject         - رفض مراجعة (Admin)
```

### Coupons 🎁

```
GET    /api/coupons             - عرض الكوبونات (Admin)
POST   /api/coupons             - إنشاء كوبون (Admin)
PUT    /api/coupons/{id}        - تحديث كوبون (Admin)
DELETE /api/coupons/{id}        - حذف كوبون (Admin)
POST   /api/coupons/validate    - التحقق من الكوبون
```

### Settings ⚙️

```
GET    /api/settings            - جميع الإعدادات
GET    /api/settings/{key}      - إعداد واحد
PUT    /api/settings/{key}      - تحديث إعداد (Admin)
GET    /api/settings/contact/get         - بيانات التواصل
PUT    /api/settings/contact/update      - تحديث بيانات التواصل (Admin)
GET    /api/settings/offers/get          - إعدادات العروض
PUT    /api/settings/offers/update       - تحديث العروض (Admin)
```

### Dashboard 📊

```
GET    /api/dashboard/summary           - ملخص الإحصائيات
GET    /api/dashboard/sales             - تقرير المبيعات
GET    /api/dashboard/top-products      - أفضل المنتجات
GET    /api/dashboard/category-stats    - إحصائيات الفئات
GET    /api/dashboard/order-status      - حالة الطلبات
GET    /api/dashboard/inventory         - الجرد المالي
GET    /api/dashboard/top-customers     - أفضل العملاء
GET    /api/dashboard/report            - تقرير شامل
GET    /api/dashboard/export            - تصدير التقرير (قريباً)
```

### Product Images 🖼️

```
POST   /api/products/{id}/images        - إضافة صورة
PUT    /api/product-images/{id}         - تحديث صورة
DELETE /api/product-images/{id}         - حذف صورة
DELETE /api/products/{id}/images        - حذف جميع الصور
```

---

## Frontend JavaScript Functions

جميع الدوال في `/public/js/api.js`

### استخدام الدوال:

```javascript
// البحث عن منتجات
const products = await getProducts(1, { category_id: 1, sort: "price_low" });

// إضافة للسلة
await addToCart(productId, quantity);

// إضافة للمفضلة
await addToWishlist(productId);

// إنشاء طلب
await createOrder({
    phone: "0501234567",
    address: "العنوان",
    city: "المدينة",
    coupon_code: "CODE123",
});

// التحقق من الكوبون
const coupon = await validateCoupon("CODE123");

// تسجيل المراجعة
await addReview(productId, 5, "عنوان", "التعليق");
```

---

## كيفية الاستخدام

### 1. تسجيل مستخدم جديد

```
POST /api/auth/register
{
    "name": "أحمد محمد",
    "email": "ahmed@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "0501234567"
}
```

### 2. تسجيل الدخول

```
POST /api/auth/login
{
    "email": "ahmed@example.com",
    "password": "password123"
}
```

### 3. إضافة منتج للسلة

```
POST /api/cart/add
{
    "product_id": 1,
    "quantity": 2
}
```

### 4. إنشاء طلب جديد

```
POST /api/orders
{
    "phone": "0501234567",
    "address": "شارع النيل",
    "city": "الرياض",
    "postal_code": "11111",
    "notes": "تسليم بعد الخمسة مساءً",
    "coupon_code": "SUMMER20"
}
```

---

## Dashboard Features

### صفحة النظرة العامة

- إجمالي الطلبات والإيرادات
- المنتجات النشطة والعملاء
- رسوم بيانية للمبيعات
- أفضل المنتجات والعملاء

### إدارة المنتجات

- عرض جميع المنتجات
- إضافة منتج جديد
- تعديل المنتجات
- حذف المنتجات
- إدارة الصور

### إدارة الطلبات

- عرض جميع الطلبات
- تحديث حالة الطلب (قيد الانتظار، مؤكد، مرسل، مُسلّم، ملغى)
- عرض تفاصيل الطلب

### التحليلات

- قيمة المخزون الكلية
- إحصائيات الفئات
- المنتجات الناقصة

### الإعدادات

- بيانات التواصل (هاتف، بريد، عناوين سوشيال ميديا)
- إعدادات العروض والتايمر
- إدارة الكوبونات

---

## متطلبات النظام

- PHP 8.1+
- Laravel 11
- MySQL/PostgreSQL
- Node.js (لتجميع الأصول)

---

## التثبيت والتشغيل

```bash
# تثبيت المتعلقات
composer install
npm install

# إنشاء قاعدة البيانات
php artisan migrate

# تشغيل السيرفر
php artisan serve

# تجميع الأصول (في terminal منفصل)
npm run dev
```

---

## الملاحظات الهامة

1. **جميع API الـ Endpoints محمية** بـ Token Authentication
2. **صلاحيات Admin** يتم التحقق منها من خلال `user->isAdmin()`
3. **جميع الصور** يتم حفظها في `storage/app/public/products`
4. **قاعدة البيانات**: pharma

---

## ما سيتم إضافته لاحقاً

- [ ] نظام الدفع الإلكتروني
- [ ] نظام الإشعارات
- [ ] تطبيق الموبايل
- [ ] نظام الشحن والتتبع
- [ ] تقارير PDF
- [ ] نظام المراجعات المرئية

---

**النظام جاهز للاستخدام ✨**
