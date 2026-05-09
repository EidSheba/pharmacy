# 🎯 شرح استخدام النظام والـ Dashboard

## خطوات البدء 🚀

### 1. تفعيل قاعدة البيانات

```bash
# تشغيل المهاجرات
php artisan migrate

# إدراج بيانات تجريبية (اختياري)
php artisan db:seed
```

### 2. تشغيل السيرفر

```bash
# في Terminal الأول
php artisan serve

# في Terminal الثاني
npm run dev
```

الموقع سيكون متاح على: `http://localhost:8000`

---

## الوصول إلى Dashboard 🔑

### 1. إنشاء حساب Admin

```bash
# عبر Tinker
php artisan tinker

# ثم أكتب:
App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@pharmacy.com',
    'password' => bcrypt('admin123'),
    'phone' => '0501234567',
    'role' => 'admin'
]);

exit
```

### 2. تسجيل الدخول

- اذهب إلى `/login`
- أدخل البريد: `admin@pharmacy.com`
- أدخل كلمة المرور: `admin123`
- سيتم نقلك تلقائياً للـ Dashboard

### 3. الوصول المباشر

- عند التسجيل، اذهب إلى `/admin` أو `/admin/dashboard`

---

## خصائص Dashboard المهمة 📊

### Tab 1: النظرة العامة (Overview)

- **الإحصائيات الرئيسية**: إجمالي الطلبات، الإيرادات، المنتجات، العملاء
- **رسم بياني المبيعات**: يعرض المبيعات في آخر 7 أيام
- **حالة الطلبات**: رسم بياني دائري يوضح توزيع الطلبات
- **أفضل 5 منتجات**: المنتجات الأكثر مبيعاً
- **أفضل 5 عملاء**: العملاء الذين أنفقوا أكثر

### Tab 2: إدارة المنتجات (Products)

- **عرض المنتجات**: جدول يحتوي على جميع المنتجات
- **إضافة منتج جديد**: زر "➕ منتج جديد"
    - اسم المنتج
    - الماركة
    - الفئة
    - السعر والمخزون
    - الوصف
    - خيارات: منتج مميز، تفعيل
- **تعديل المنتج**: زر ✏️
- **حذف المنتج**: زر 🗑️

### Tab 3: إدارة الطلبات (Orders)

- **قائمة الطلبات**: عرض جميع الطلبات
- **معلومات الطلب**: رقم الطلب، الهاتف، العنوان، المبلغ
- **تحديث الحالة**: dropdown لتغيير حالة الطلب
    - قيد الانتظار (pending)
    - مؤكد (confirmed)
    - مرسل (shipped)
    - تم التسليم (delivered)
    - ملغى (cancelled)

### Tab 4: التحليلات (Analytics)

- **قيمة المخزون**:
    - القيمة الكلية للمخزون
    - إجمالي عدد المنتجات
    - عدد المنتجات الناقصة
- **إحصائيات الفئات**:
    - جدول يعرض كل فئة بـ:
        - عدد المنتجات
        - عدد المبيعات
        - الكمية المباعة

### Tab 5: الإعدادات (Settings)

- **بيانات التواصل** 📞:
    - الهاتف الأول والثاني
    - البريد الإلكتروني
    - واتساب
    - الفيسبوك والإنستجرام
- **إعدادات العروض** 🎁:
    - تفعيل/تعطيل العرض
    - نسبة الخصم (%)
    - تاريخ بداية ونهاية العرض
    - مبلغ التوصيل المجاني

---

## استخدام الأزرار في الموقع 🔘

### أزرار السلة والمفضلة

```javascript
// في أي صفحة منتج
// أضغط على الزر "أضف للسلة"
// سيتم تنفيذ هذا الكود:
await addToCart(productId, quantity);

// لإضافة للمفضلة
await addToWishlist(productId);
```

### البحث

```javascript
// البحث عن منتجات
const results = await searchProducts("اسم المنتج");
// سيظهر النتائج بشكل ديناميكي
```

### الفلترة والفرز

```javascript
// الفلترة حسب الفئة
const products = await getProducts(1, {
    category_id: 1,
    sort: "price_low", // price_low, price_high, latest, popular
});
```

### إنشاء طلب جديد

```javascript
// من صفحة السلة
const order = await createOrder({
    phone: "0501234567",
    address: "شارع النيل",
    city: "الرياض",
    postal_code: "11111",
    notes: "تسليم مساءً",
    coupon_code: "SUMMER20", // اختياري
});
```

---

## إدارة الكوبونات 🎟️

### إضافة كوبون عبر API

```bash
curl -X POST http://localhost:8000/api/coupons \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "code": "SUMMER20",
    "type": "percentage",
    "value": 20,
    "max_uses": 100,
    "active": true,
    "expires_at": "2024-12-31"
  }'
```

### التحقق من الكوبون

```javascript
const coupon = await validateCoupon("SUMMER20");
// سيعيد: { code, type, value, ... }
```

---

## إدارة بيانات التواصل ☎️

### تحديث بيانات التواصل

```javascript
await fetch("/api/settings/contact/update", {
    method: "PUT",
    headers: {
        Authorization: "Bearer YOUR_TOKEN",
        "Content-Type": "application/json",
    },
    body: JSON.stringify({
        phone_1: "0501234567",
        phone_2: "0509876543",
        email: "info@pharmacy.com",
        whatsapp: "966501234567",
        facebook: "https://facebook.com/pharma",
        instagram: "https://instagram.com/pharma",
    }),
});
```

---

## إدارة العروض والتايمر ⏰

### تفعيل عرض جديد

```javascript
await fetch("/api/settings/offers/update", {
    method: "PUT",
    headers: {
        Authorization: "Bearer YOUR_TOKEN",
        "Content-Type": "application/json",
    },
    body: JSON.stringify({
        offer_active: true,
        offer_discount: 30,
        offer_start_date: "2024-05-01T00:00:00",
        offer_end_date: "2024-05-07T23:59:59",
        free_shipping_amount: 100,
    }),
});
```

---

## نصائح مهمة 💡

1. **المنتجات المميزة**:
    - قم بتفعيل "منتج مميز" لظهور المنتج في الصفحة الرئيسية
    - يظهر في الـ API endpoint `/api/products/featured`

2. **المخزون**:
    - عند إنشاء طلب، يتم تقليل المخزون تلقائياً
    - إذا كان المخزون أقل من 10، يظهر باللون الأحمر

3. **حالات الطلب**:
    - لا يمكن العودة لحالة سابقة (يجب تحديث يدوي من قاعدة البيانات)
    - يمكن إلغاء الطلب في أي وقت

4. **الصور**:
    - الصور يتم حفظها في `storage/app/public/products`
    - يمكن تحديد صورة رئيسية لكل منتج
    - يمكن ترتيب الصور بـ sort_order

5. **المراجعات**:
    - المراجعات تحتاج موافقة من الـ Admin
    - لا يمكن تقييم منتج لم تشتريه

---

## معالجة الأخطاء ❌

### Response الناجح

```json
{
    "success": true,
    "message": "تم العملية بنجاح",
    "data": { ... }
}
```

### Response الخطأ

```json
{
    "success": false,
    "message": "رسالة الخطأ"
}
```

---

## الحالة الحالية للنظام ✅

- ✅ جميع الـ Controllers جاهزة
- ✅ جميع الـ Routes محددة
- ✅ Dashboard كامل وفعال
- ✅ API functions في JavaScript جاهزة
- ✅ Database models تم تحديثها

---

**مبروك! النظام جاهز للعمل الآن 🎉**
