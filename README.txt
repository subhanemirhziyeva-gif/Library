PAGE & PINE + BİRGƏ OXUMA & KLUBLAR (Tam İşlək PHP + SQLite Layihə)

Qovluq strukturu:
- app/Config/database.php              -> SQLite baza (users, books, user_books, clubs, club_members, club_messages, reading_sessions)
- app/Controllers/AuthController.php   -> Giriş, qeydiyyat, şifrə bərpası
- app/Controllers/BookController.php   -> Kitab kataloqu, rəflər, favoritlər, admin əlavə/silmə
- app/Controllers/CommunityController.php -> Oxu klubları, müzakirə mesajları, birgə oxu sessiyaları və liderlər cədvəli
- public/index.php                     -> Router və JSON API
- public/css/style.css                 -> Page & Pine mövcud dizaynı (rənglər və düzülüş tam qorunub)
- public/js/app.js                     -> Bütün frontend məntiqi
- views/library.php                    -> Əsas səhifə və modallar

İşə salmaq:
1. Arxivi çıxarın və terminalda `page-and-pine-library/public` qovluğuna keçin:
   cd public
   php -S localhost:8000
2. Brauzerdə `http://localhost:8000` ünvanını açın.
3. Admin girişi: admin / admin123
