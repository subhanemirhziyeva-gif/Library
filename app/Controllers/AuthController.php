<?php
class AuthController {
    public static function currentUser(PDO $pdo): ?array {
        if (empty($_SESSION['user_id'])) return null;
        $st = $pdo->prepare("SELECT id, name, username, email, is_admin, monthly_goal FROM users WHERE id = ?");
        $st->execute([$_SESSION['user_id']]);
        return $st->fetch() ?: null;
    }

    public static function login(PDO $pdo, array $in): void {
        $login = trim($in['login'] ?? '');
        $pass = $in['password'] ?? '';
        $st = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
        $st->execute([$login, $login]);
        $user = $st->fetch();

        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            unset($user['password']);
            echo json_encode(['success' => true, 'user' => $user]);
        } else {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'İstifadəçi adı və ya şifrə yanlışdır!']);
        }
    }

    public static function register(PDO $pdo, array $in): void {
        $name = trim($in['name'] ?? '');
        $username = trim($in['username'] ?? '');
        $email = trim($in['email'] ?? '');
        $pass = $in['password'] ?? '';

        if (!$name || !$username || !$email || strlen($pass) < 6) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Bütün xanaları doldurun (şifrə min. 6 simvol).']);
            return;
        }

        try {
            $ins = $pdo->prepare("INSERT INTO users (name, username, email, password, is_admin, monthly_goal) VALUES (?, ?, ?, ?, 0, 5)");
            $ins->execute([$name, $username, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Bu istifadəçi adı və ya e-poçt artıq mövcuddur!']);
        }
    }

    public static function resetPassword(PDO $pdo, array $in): void {
        $login = trim($in['login'] ?? '');
        $newPass = $in['new_password'] ?? '';

        if (!$login || strlen($newPass) < 6) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'İstifadəçi adı/E-poçt və yeni şifrəni (min. 6 simvol) daxil edin.']);
            return;
        }

        $st = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $st->execute([$login, $login]);
        $user = $st->fetch();

        if (!$user) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Bu istifadəçi adı və ya e-poçt tapılmadı!']);
            return;
        }

        $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([password_hash($newPass, PASSWORD_DEFAULT), $user['id']]);
        echo json_encode(['success' => true, 'message' => 'Şifrəniz uğurla yeniləndi!']);
    }

    public static function logout(): void {
        session_destroy();
        echo json_encode(['success' => true]);
    }
}
