
📝 وصف المشروع

هذا المشروع عبارة عن نظام مدوّنة 
(Blog) 
متكامل تم تطويره باستخدام 
Laravel + Blade، 
بحيث يحتوي على واجهة مستخدم 
(Frontend) 
و لوحة تحكم للمشرف 
(Admin Panel)، 
مع دعم إضافة المقالات، التصنيفات، رفع الصور، المفضّلة، وسلّة المحذوفات.


🚀 التقنيات المستخدمة

Laravel 10

Blade Templates

Laravel Breeze ( Authentication)

MySQL

Bootstrap 5

Storage (لرفع الصور)


## 📸 لقطات شاشة من المشروع

### 🏠 الصفحة الرئيسية
![Dashboard](storage/app/public/blogs/Dashboard.jpg)

### 🛠 لوحة التحكم
![Control](storage/app/public/blogs/Control.jpg)

### المفضله
![Favorite](storage/app/public/blogs/Favorite.jpg)




👤 صلاحيات المستخدمين

1) المستخدم العادي

مشاهدة المدونات.

مشاهدة تفاصيل كل Blog.

تصفّح المدونات حسب التصنيف.

إضافة المدونات إلى المفضّلة.

مشاهدة صفحة مفضلتي.

2) المشرف (Admin)

إدارة المدونات (إضافة – تعديل – حذف – Trash – Restore – حذف نهائي).

إدارة التصنيفات (إضافة – تعديل – حذف).

رفع صور المدونات وتخزينها داخل storage.

صلاحية الأدمن يتم تحديدها عبر عمود:

is_admin = 1


في جدول المستخدمين.

📦 ميزات المشروع الأساسية
✔ إدارة المدونات (Blogs)

إضافة Blog جديد مع:

عنوان

محتوى

صورة

تصنيفات متعددة (Checkbox)

تعديل Blog

حذف Soft Delete → ينتقل إلى Trash

استرجاع (Restore)

حذف نهائي (Force Delete)

✔ إدارة التصنيفات (Categories)

إضافة

تعديل

حذف

ربط كل Blog بأكثر من Category (many-to-many)

✔ واجهة المستخدم (Frontend)

عرض جميع المدونات.

فلترة حسب التصنيف.

عرض صفحة تفاصيل Blog.

عرض الفئات المرتبطة بكل Blog.

عرض صورة الـ Blog.

✔ نظام المفضلة (Favorites)

المستخدم يقوم بإضافة أو إزالة Blog من المفضلة.

صفحة خاصة لعرض المفضلات.

✔ رفع الصور

يتم رفع صور المدونات داخل:

storage/app/public/blogs


وعرضها عبر:

asset('storage/...') 


بعد تنفيذ:

php artisan storage:link