<?php
session_start();

$uploadDir = __DIR__ . '/uploads/covers';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}

require_once __DIR__ . '/../app/Config/database.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/BookController.php';
require_once __DIR__ . '/../app/Controllers/CommunityController.php';

$pdo = Database::connect();

if (isset($_GET['api'])) {
    header('Content-Type: application/json; charset=utf-8');
    $action = $_GET['api'];
    $json = json_decode(file_get_contents('php://input'), true) ?? [];
    $user = AuthController::currentUser($pdo);

    switch ($action) {
        case 'login':
            AuthController::login($pdo, $json);
            break;
        case 'register':
            AuthController::register($pdo, $json);
            break;
        case 'reset_password':
            AuthController::resetPassword($pdo, $json);
            break;
        case 'logout':
            AuthController::logout();
            break;
        case 'books':
            BookController::index($pdo, $user);
            break;
        case 'add_book':
            BookController::store($pdo, $user, $uploadDir);
            break;
        case 'delete_book':
            BookController::destroy($pdo, $user, $json, __DIR__);
            break;
        case 'interact':
            BookController::interact($pdo, $user, $json);
            break;
        case 'goal':
            BookController::updateGoal($pdo, $user, $json);
            break;
        case 'community':
            CommunityController::dashboard($pdo, $user);
            break;
        case 'create_club':
            CommunityController::createClub($pdo, $user, $json);
            break;
        case 'join_club':
            CommunityController::toggleJoinClub($pdo, $user, $json);
            break;
        case 'club_messages':
            CommunityController::clubMessages($pdo, (int)($_GET['club_id'] ?? 0));
            break;
        case 'post_message':
            CommunityController::postMessage($pdo, $user, $json);
            break;
        case 'log_session':
            CommunityController::logSession($pdo, $user, $json);
            break;
        default:
            http_response_code(404);
            echo json_encode(['error' => 'Endpoint tapılmadı']);
    }
    exit;
}

require_once __DIR__ . '/../views/library.php';
