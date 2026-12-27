<?php
class Database {
    public static function connect(): PDO {
        $dbPath = __DIR__ . '/../../database/library.sqlite';
        $pdo = new PDO('sqlite:' . $dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                username TEXT NOT NULL UNIQUE,
                email TEXT NOT NULL UNIQUE,
                password TEXT NOT NULL,
                is_admin INTEGER NOT NULL DEFAULT 0,
                monthly_goal INTEGER NOT NULL DEFAULT 5,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS books (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                author TEXT NOT NULL,
                genre TEXT NOT NULL,
                description TEXT,
                cover_image TEXT,
                cover_color TEXT DEFAULT '#253024',
                pages INTEGER DEFAULT 300,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS user_books (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                book_id INTEGER NOT NULL,
                status TEXT DEFAULT 'none',
                is_favorite INTEGER DEFAULT 0,
                rating INTEGER DEFAULT 0,
                UNIQUE(user_id, book_id)
            );

            CREATE TABLE IF NOT EXISTS clubs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                description TEXT,
                book_id INTEGER,
                creator_id INTEGER NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS club_members (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                club_id INTEGER NOT NULL,
                user_id INTEGER NOT NULL,
                joined_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE(club_id, user_id)
            );

            CREATE TABLE IF NOT EXISTS club_messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                club_id INTEGER NOT NULL,
                user_id INTEGER NOT NULL,
                message TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS reading_sessions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                book_id INTEGER,
                minutes INTEGER NOT NULL DEFAULT 25,
                pages_read INTEGER NOT NULL DEFAULT 0,
                session_date DATE DEFAULT (date('now')),
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        if ((int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() === 0) {
            $ins = $pdo->prepare("INSERT INTO users (name, username, email, password, is_admin, monthly_goal) VALUES (?, ?, ?, ?, ?, ?)");
            $ins->execute(['Admin Kitabxanaçı', 'admin', 'admin@library.az', password_hash('admin123', PASSWORD_DEFAULT), 1, 6]);
            $ins->execute(['Sübhanə', 'subhane', 'oxucu@library.az', password_hash('12345678', PASSWORD_DEFAULT), 0, 5]);
            $ins->execute(['Aysel Məmmədova', 'aysel', 'aysel@library.az', password_hash('12345678', PASSWORD_DEFAULT), 0, 4]);
        }

        if ((int)$pdo->query("SELECT COUNT(*) FROM books")->fetchColumn() === 0) {
            $seed = [
                ['Gecəyarısı Kitabxanası', 'Mett Heyq', 'Fantastika', 'Həyatla ölüm arasında yerləşən sirli kitabxanada Nora Sid peşman olduğu seçimləri dəyişdirərək fərqli həyatları sınaqdan keçirir.', 'uploads/covers/geceyari-kitabxanasi.png', '#1A2426', 304],
                ['Çərpələng Uçuran', 'Xalid Hüseyni', 'Bədii Ədəbiyyat', 'Əfqanıstanda iki uşaqlıq dostu — Əmir və Həsənin sarsıdıcı dostluq, xəyanət və bağışlanma hekayəsi.', 'uploads/covers/cerpeleng-ucuran.jpg', '#253024', 371],
                ['Kimyagər', 'Paulo Koelyo', 'Fəlsəfi', 'Öz şəxsi əfsanəsini tapmaq üçün Əndəlüsdən Misir ehramlarına yola düşən gənc çoban Santyaqonun mənəvi səyahəti.', 'uploads/covers/kimyager.jpg', '#B08962', 208],
                ['Cinayət və Cəza', 'Fyodor Dostoyevski', 'Klassiklər', 'Sankt-Peterburqda yoxsul tələbə Rodion Raskolnikovun törətdiyi cinayətdən sonra yaşadığı dərin vicdan əzabı.', 'uploads/covers/cinayet-ve-ceza.png', '#3B2F2F', 671],
                ['Atomik Vərdişlər', 'Ceyms Klir', 'Şəxsi İnkişaf', 'Hər gün cəmi 1% yaxşılaşaraq kiçik vərdişlərlə həyatda böyük və davamlı dəyişikliklər yaratmağın elmi yolları.', 'uploads/covers/atomik-verdisler.png', '#6E665F', 320],
                ['Min Möhtəşəm Günəş', 'Xalid Hüseyni', 'Bədii Ədəbiyyat', 'Müharibənin dağıtdığı Kabildə taleləri birləşən iki fərqli nəsil qadının fədakarlıq və ümid dolu hekayəsi.', 'uploads/covers/min-mohtesem-gunes.png', '#8C5A3C', 384],
                ['1984', 'Corc Oruell', 'Klassiklər', 'Böyük Qardaşın hər addımı izlədiyi totalitar rejimdə azad düşüncə uğrunda mübarizə aparan Uinston Smitin hekayəsi.', 'uploads/covers/1984.jpg', '#2B303A', 328],
                ['Balaca Şahzadə', 'Antuan dö Sent-Ekzüperi', 'Uşaq və Fəlsəfi', 'Böyüklərin dünyasına uşaq gözü ilə baxan, sevgi, dostluq və məsuliyyət haqqında ölməz fəlsəfi əsər.', 'uploads/covers/balaca-sahzade.png', '#4A6B5D', 96],
            ];
            $insB = $pdo->prepare("INSERT INTO books (title, author, genre, description, cover_image, cover_color, pages) VALUES (?, ?, ?, ?, ?, ?, ?)");
            foreach ($seed as $b) {
                $insB->execute($b);
            }
        }

        if ((int)$pdo->query("SELECT COUNT(*) FROM clubs")->fetchColumn() === 0) {
            $pdo->exec("
                INSERT INTO clubs (name, description, book_id, creator_id) VALUES
                ('Klassiklər Axşamı', 'Dostoyevski və Oruell əsərlərini həftəlik müzakirə edirik.', 4, 1),
                ('Səhər Qəhvəsi və İnkişaf', 'Atomik Vərdişlər kitabını birlikdə tətbiq edirik.', 5, 2);
                INSERT INTO club_members (club_id, user_id) VALUES (1, 1), (1, 2), (2, 2), (2, 3);
                INSERT INTO club_messages (club_id, user_id, message) VALUES
                (1, 1, 'Salam oxucular! Bu həftə Cinayət və Cəza əsərinin ilk hissəsini müzakirə edirik.'),
                (1, 2, 'Raskolnikovun daxili monoloqları çox təsirlidir.');
                INSERT INTO reading_sessions (user_id, book_id, minutes, pages_read) VALUES
                (2, 1, 50, 32), (1, 4, 75, 45), (3, 5, 40, 24);
            ");
        }

        return $pdo;
    }
}
