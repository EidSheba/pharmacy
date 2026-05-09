# ⚡ أوامر سريعة - PharmaCare Pharmacy

## 🚀 البدء السريع

```bash
# 1. تثبيت المتعلقات
composer install && npm install

# 2. إعداد البيئة
cp .env.example .env
php artisan key:generate

# 3. إعداد قاعدة البيانات
php artisan migrate
# php artisan db:seed (اختياري)

# 4. تشغيل السيرفر
php artisan serve

# 5. في terminal منفصل - تجميع الأصول
npm run dev
```

---

## 📝 إنشاء مستخدم Admin

```bash
php artisan tinker

# ثم أكتب:
App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@pharmacy.com',
    'password' => bcrypt('admin123'),
    'phone' => '0501234567',
    'role' => 'admin'
]);

exit
```

---

## 🧪 اختبار سريع للـ API

### 1. تسجيل حساب جديد

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "أحمد",
    "email": "ahmed@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "0501234567"
  }'
```

### 2. تسجيل الدخول

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "ahmed@example.com",
    "password": "password123"
  }'
```

### 3. الحصول على المنتجات

```bash
curl http://localhost:8000/api/products
```

### 4. إضافة للسلة (مع Token)

```bash
curl -X POST http://localhost:8000/api/cart/add \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "product_id": 1,
    "quantity": 2
  }'
```

---

## 🎯 الروابط المهمة

| الرابط                           | الوصف                             |
| -------------------------------- | --------------------------------- |
| `http://localhost:8000`          | الصفحة الرئيسية                   |
| `http://localhost:8000/products` | صفحة المنتجات                     |
| `http://localhost:8000/login`    | تسجيل الدخول                      |
| `http://localhost:8000/register` | إنشاء حساب                        |
| `http://localhost:8000/admin`    | لوحة التحكم (بعد الدخول كـ Admin) |
| `http://localhost:8000/api`      | جميع API الـ Endpoints            |

---

## 📊 أوامر قاعدة البيانات

```bash
# عرض قائمة جداول قاعدة البيانات
php artisan migrate:status

# إعادة تشغيل جميع الـ Migrations
php artisan migrate:refresh

# حذف وإعادة جميع البيانات
php artisan migrate:refresh --seed

# إرجاع آخر migration
php artisan migrate:rollback
```

---

## 🔧 أوامر Laravel مفيدة

```bash
# إنشاء Model جديد
php artisan make:model ModelName

# إنشاء Controller جديد
php artisan make:controller ControllerName

# إنشاء Migration جديدة
php artisan make:migration create_table_name

# مسح الـ cache
php artisan cache:clear
php artisan config:clear

# مسح جميع الـ cache والملفات
php artisan optimize:clear

# التحقق من الـ routes
php artisan route:list

# إنشاء ملف Middleware
php artisan make:middleware MiddlewareName
```

---

## 🧹 تنظيف وصيانة

```bash
# حذف ملفات جلسة المستخدمين
php artisan session:clear

# حذف جميع الملفات المؤقتة
php artisan view:clear
php artisan route:clear

# تحسين الأداء
php artisan optimize
```

---

## 🐛 استكشاف الأخطاء

### خطأ: "SQLSTATE[HY000]"

- تحقق من اسم قاعدة البيانات في `.env`
- تأكد من تشغيل MySQL/PostgreSQL

### خطأ: "Class not found"

- قم بتشغيل `composer install`
- قم بتشغيل `composer dump-autoload`

### خطأ: في الأصول (CSS/JS)

- تأكد من تشغيل `npm run dev`
- حاول تشغيل `npm run build`

### مشاكل في API

- تحقق من صحة الـ Token
- تأكد من إضافة `Authorization: Bearer TOKEN` في Headers
- تحقق من الـ CORS في `config/cors.php`

---

## 📱 اختبار API من Postman

### الخطوات:

1. استيراد المشروع في Postman
2. إنشاء Environment جديد
3. إضافة متغير `token` و `url`
4. تشغيل الاختبارات

### متغيرات Postman:

```
url = http://localhost:8000
token = YOUR_AUTH_TOKEN
api_url = {{url}}/api
```

---

## 🎨 تغيير الألوان والتصميم

جميع الألوان موجودة في:

- `resources/views/admin/dashboard.blade.php` (Dashboard)
- `resources/views/auth/*.blade.php` (Auth Pages)
- `public/css/app.css` (Custom CSS)

### الألوان المستخدمة:

```
Primary:   #0f172a (أسود مزرق)
Secondary: #1e3a8a (أزرق داكن)
Accent:    #3b82f6 (أزرق فاتح)
Success:   #10b981 (أخضر)
Warning:   #f59e0b (برتقالي)
Danger:    #ef4444 (أحمر)
```

---

## 📈 معلومات الأداء

### قاعدة البيانات:

- **اسم DB**: `pharma`
- **عدد الجداول**: 12
- **نوع العلاقات**: One-to-Many, Many-to-One

### API:

- **عدد الـ Routes**: 40+
- **Authentication**: Laravel Sanctum (Tokens)
- **Pagination**: 12 عنصر لكل صفحة

### Frontend:

- **Framework**: Tailwind CSS
- **JavaScript**: Vanilla JS + Axios
- **Charts**: Chart.js
- **RTL Support**: نعم (العربية)

---

## 🔐 ملاحظات الأمان

```
⚠️ لا تنسَ تغيير:
- APP_KEY في .env
- Database credentials
- Admin password الافتراضي
- CORS allowed origins

✅ استخدم:
- HTTPS في الإنتاج
- Environment variables للحساسة البيانات
- Strong passwords
- CORS security headers
```

---

## 📞 مساعدة سريعة

### دائماً شغّل في Terminal منفصلة:

```bash
# Terminal 1: السيرفر
php artisan serve

# Terminal 2: تجميع الأصول
npm run dev

# Terminal 3: (اختياري) Queue
php artisan queue:work
```

---

## 📚 موارد إضافية

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com)
- [Axios Documentation](https://axios-http.com)
- [Chart.js](https://www.chartjs.org)

---

**✨ كل شيء جاهز للعمل الآن! 🚀**
