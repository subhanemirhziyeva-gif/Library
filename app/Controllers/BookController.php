<?php
class BookController {
    public static function index(PDO $pdo, ?array $user): void {
        $books = $pdo->query("SELECT * FROM books ORDER BY id DESC")->fetchAll();
        $userMap = [];
        if ($user) {
            $st = $pdo->prepare("SELECT * FROM user_books WHERE user_id = ?");
            $st->execute([$user['id']]);
            foreach ($st->fetchAll() as $r) {
                $userMap[$r['book_id']] = $r;
            }
        }

        $avgMap = [];
        foreach ($pdo->query("SELECT book_id, ROUND(AVG(rating), 1) AS avg_r FROM user_books WHERE rating > 0 GROUP BY book_id") as $r) {
            $avgMap[$r['book_id']] = $r['avg_r'];
        }

        foreach ($books as &$b) {
            $ub = $userMap[$b['id']] ?? null;
            $b['user_status'] = $ub ? $ub['status'] : 'none';
            $b['is_favorite'] = $ub ? (bool)$ub['is_favorite'] : false;
            $b['user_rating'] = $ub ? (int)$ub['rating'] : 0;
            $b['avg_rating'] = $avgMap[$b['id']] ?? 4.9;
        }

        echo json_encode(['books' => $books, 'user' => $user]);
    }

    public static function store(PDO $pdo, ?array $user, string $uploadDir): void {
        if (!$user || !(int)$user['is_admin']) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Yalnız Admin kitab əlavə edə bilər!']);
            return;
        }

        $title = trim($_POST['title'] ?? '');
        $author = trim($_POST['author'] ?? '');
        $genre = trim($_POST['genre'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $pages = (int)($_POST['pages'] ?? 300);
        $coverColor = trim($_POST['cover_color'] ?? '#253024');
        $coverImage = trim($_POST['cover_image'] ?? '');

        if (!$title || !$author || !$genre) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Kitabın adı, müəllifi və janrı mütləqdir!']);
            return;
        }

        if (!empty($_FILES['cover_file']['name']) && $_FILES['cover_file']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['cover_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                $fileName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                move_uploaded_file($_FILES['cover_file']['tmp_name'], $uploadDir . '/' . $fileName);
                $coverImage = 'uploads/covers/' . $fileName;
            }
        }

        if (!$coverImage) {
            $coverImage = 'uploads/covers/geceyari-kitabxanasi.png';
        }

        $ins = $pdo->prepare("INSERT INTO books (title, author, genre, description, cover_image, cover_color, pages) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ins->execute([$title, $author, $genre, $description, $coverImage, $coverColor, $pages]);
        echo json_encode(['success' => true]);
    }

    public static function destroy(PDO $pdo, ?array $user, array $in, string $publicDir): void {
        if (!$user || !(int)$user['is_admin']) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Yalnız Admin silə bilər!']);
            return;
        }

        $id = (int)($in['id'] ?? 0);
        $st = $pdo->prepare("SELECT cover_image FROM books WHERE id = ?");
        $st->execute([$id]);
        $book = $st->fetch();

        $protectedCovers = [
            'uploads/covers/geceyari-kitabxanasi.png',
            'uploads/covers/cerpeleng-ucuran.jpg',
            'uploads/covers/kimyager.jpg',
            'uploads/covers/cinayet-ve-ceza.png',
            'uploads/covers/atomik-verdisler.png',
            'uploads/covers/min-mohtesem-gunes.png',
            'uploads/covers/1984.jpg',
            'uploads/covers/balaca-sahzade.png',
        ];
        if ($book && str_starts_with($book['cover_image'], 'uploads/covers/') && !in_array($book['cover_image'], $protectedCovers, true)) {
            $local = $publicDir . '/' . $book['cover_image'];
            if (file_exists($local)) @unlink($local);
        }

        $pdo->prepare("DELETE FROM user_books WHERE book_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM books WHERE id = ?")->execute([$id]);
        echo json_encode(['success' => true]);
    }

    public static function interact(PDO $pdo, ?array $user, array $in): void {
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Zəhmət olmasa daxil olun!']);
            return;
        }

        $bookId = (int)($in['book_id'] ?? 0);
        $st = $pdo->prepare("SELECT * FROM user_books WHERE user_id = ? AND book_id = ?");
        $st->execute([$user['id'], $bookId]);
        $ex = $st->fetch();

        $status = $in['status'] ?? ($ex['status'] ?? 'none');
        $isFav = isset($in['is_favorite']) ? ($in['is_favorite'] ? 1 : 0) : ($ex['is_favorite'] ?? 0);
        $rating = isset($in['rating']) ? max(0, min(5, (int)$in['rating'])) : ($ex['rating'] ?? 0);

        if ($ex) {
            $pdo->prepare("UPDATE user_books SET status = ?, is_favorite = ?, rating = ? WHERE user_id = ? AND book_id = ?")
                ->execute([$status, $isFav, $rating, $user['id'], $bookId]);
        } else {
            $pdo->prepare("INSERT INTO user_books (user_id, book_id, status, is_favorite, rating) VALUES (?, ?, ?, ?, ?)")
                ->execute([$user['id'], $bookId, $status, $isFav, $rating]);
        }

        echo json_encode(['success' => true]);
    }

    public static function updateGoal(PDO $pdo, ?array $user, array $in): void {
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false]);
            return;
        }
        $goal = max(1, min(100, (int)($in['monthly_goal'] ?? 5)));
        $pdo->prepare("UPDATE users SET monthly_goal = ? WHERE id = ?")->execute([$goal, $user['id']]);
        echo json_encode(['success' => true]);
    }
}
