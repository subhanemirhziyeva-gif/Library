<?php
class CommunityController {
    public static function dashboard(PDO $pdo, ?array $user): void {
        $clubs = $pdo->query("
            SELECT c.*, b.title AS book_title, u.name AS creator_name,
                   (SELECT COUNT(*) FROM club_members cm WHERE cm.club_id = c.id) AS member_count
            FROM clubs c
            LEFT JOIN books b ON b.id = c.book_id
            LEFT JOIN users u ON u.id = c.creator_id
            ORDER BY c.id DESC
        ")->fetchAll();

        $joinedIds = [];
        if ($user) {
            $st = $pdo->prepare("SELECT club_id FROM club_members WHERE user_id = ?");
            $st->execute([$user['id']]);
            $joinedIds = array_map('intval', array_column($st->fetchAll(), 'club_id'));
        }

        foreach ($clubs as &$c) {
            $c['is_member'] = in_array((int)$c['id'], $joinedIds, true);
        }

        $leaders = $pdo->query("
            SELECT u.id, u.name, u.username,
                   COALESCE(SUM(rs.minutes), 0) AS total_minutes,
                   COALESCE(SUM(rs.pages_read), 0) AS total_pages,
                   COUNT(rs.id) AS session_count
            FROM users u
            LEFT JOIN reading_sessions rs ON rs.user_id = u.id
            GROUP BY u.id
            ORDER BY total_minutes DESC, total_pages DESC
            LIMIT 10
        ")->fetchAll();

        $recentSessions = $pdo->query("
            SELECT rs.*, u.name AS user_name, b.title AS book_title
            FROM reading_sessions rs
            JOIN users u ON u.id = rs.user_id
            LEFT JOIN books b ON b.id = rs.book_id
            ORDER BY rs.id DESC
            LIMIT 12
        ")->fetchAll();

        echo json_encode([
            'clubs' => $clubs,
            'leaders' => $leaders,
            'sessions' => $recentSessions,
        ]);
    }

    public static function createClub(PDO $pdo, ?array $user, array $in): void {
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Klub yaratmaq üçün daxil olun!']);
            return;
        }
        $name = trim($in['name'] ?? '');
        $desc = trim($in['description'] ?? '');
        $bookId = !empty($in['book_id']) ? (int)$in['book_id'] : null;

        if (!$name) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Klubun adını daxil edin!']);
            return;
        }

        $ins = $pdo->prepare("INSERT INTO clubs (name, description, book_id, creator_id) VALUES (?, ?, ?, ?)");
        $ins->execute([$name, $desc, $bookId, $user['id']]);
        $clubId = (int)$pdo->lastInsertId();

        $pdo->prepare("INSERT OR IGNORE INTO club_members (club_id, user_id) VALUES (?, ?)")->execute([$clubId, $user['id']]);
        echo json_encode(['success' => true, 'club_id' => $clubId]);
    }

    public static function toggleJoinClub(PDO $pdo, ?array $user, array $in): void {
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Daxil olun!']);
            return;
        }
        $clubId = (int)($in['club_id'] ?? 0);
        $st = $pdo->prepare("SELECT id FROM club_members WHERE club_id = ? AND user_id = ?");
        $st->execute([$clubId, $user['id']]);
        if ($st->fetch()) {
            $pdo->prepare("DELETE FROM club_members WHERE club_id = ? AND user_id = ?")->execute([$clubId, $user['id']]);
        } else {
            $pdo->prepare("INSERT INTO club_members (club_id, user_id) VALUES (?, ?)")->execute([$clubId, $user['id']]);
        }
        echo json_encode(['success' => true]);
    }

    public static function clubMessages(PDO $pdo, int $clubId): void {
        $st = $pdo->prepare("
            SELECT cm.*, u.name AS user_name
            FROM club_messages cm
            JOIN users u ON u.id = cm.user_id
            WHERE cm.club_id = ?
            ORDER BY cm.id ASC
        ");
        $st->execute([$clubId]);
        echo json_encode(['messages' => $st->fetchAll()]);
    }

    public static function postMessage(PDO $pdo, ?array $user, array $in): void {
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Mesaj yazmaq üçün daxil olun!']);
            return;
        }
        $clubId = (int)($in['club_id'] ?? 0);
        $msg = trim($in['message'] ?? '');
        if (!$clubId || !$msg) {
            http_response_code(422);
            echo json_encode(['success' => false]);
            return;
        }
        $pdo->prepare("INSERT OR IGNORE INTO club_members (club_id, user_id) VALUES (?, ?)")->execute([$clubId, $user['id']]);
        $pdo->prepare("INSERT INTO club_messages (club_id, user_id, message) VALUES (?, ?, ?)")->execute([$clubId, $user['id'], $msg]);
        echo json_encode(['success' => true]);
    }

    public static function logSession(PDO $pdo, ?array $user, array $in): void {
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Oxu sessiyasını qeyd etmək üçün daxil olun!']);
            return;
        }
        $bookId = !empty($in['book_id']) ? (int)$in['book_id'] : null;
        $minutes = max(1, min(600, (int)($in['minutes'] ?? 25)));
        $pagesRead = max(0, min(2000, (int)($in['pages_read'] ?? 0)));

        $pdo->prepare("INSERT INTO reading_sessions (user_id, book_id, minutes, pages_read) VALUES (?, ?, ?, ?)")
            ->execute([$user['id'], $bookId, $minutes, $pagesRead]);
        echo json_encode(['success' => true]);
    }
}
