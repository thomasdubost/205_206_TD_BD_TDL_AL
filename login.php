<?php
require 'vendor/autoload.php';
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$logger = new Logger('uaflmv');
$logger->pushHandler(new StreamHandler('logs/uaflmv.log', Logger::INFO));
$logger->info("Page load");
//$logger->info(sprintf("%s %s", $_POST['username'], $_POST['password']));
$dsn = "mysql:host={$_ENV['DB_HOST']};port=3306;dbname={$_ENV['DB_NAME']};charset=utf8mb4";
$pdo = new PDO($dsn, "{$_ENV['DB_USER']}","{$_ENV['DB_PASS']}");
$passhash = password_hash("{$_ENV['DB_PASS']}", PASSWORD_DEFAULT);
$logger->info("{$passhash}");

session_start();

$stmt  = $pdo->prepare("SELECT userId, username, passwordHash FROM users WHERE username = ? AND admin = true LIMIT 1");
$stmt->execute([$_POST['username']]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

//if (!isset($_SESSION['user_id']) && !empty($_COOKIE['remember_token'])) {
//    $tokenHash = hash('sha256', $_COOKIE['remember_token']);
//
//    $stmt = $pdo->prepare(
//        "SELECT rt.user_id, a.role FROM remember_tokens rt
//         JOIN admins a ON a.id = rt.user_id
//         WHERE rt.token_hash = ? AND rt.expires_at > NOW()"
//    );
//    $stmt->execute([$tokenHash]);
//    $row = $stmt->fetch(PDO::FETCH_ASSOC);
//
//    if ($row) {
//        session_regenerate_id(true);
//        $_SESSION['user_id'] = $row['user_id'];
//        $_SESSION['role']    = $row['role'];
//    } else {
//        // Invalid or expired — clear the cookie
//        setcookie('remember_token', '', ['expires' => time() - 3600, 'path' => '/']);
//    }
//}
//
//function logout() {
//    global $pdo;
//    if (!empty($_COOKIE['remember_token'])) {
//        $pdo->prepare("DELETE FROM remember_tokens WHERE token_hash = ?")
//            ->execute([hash('sha256', $_COOKIE['remember_token'])]);
//        setcookie('remember_token', '', ['expires' => time() - 3600, 'path' => '/']);
//    }
//    $_SESSION = [];
//    session_destroy();
//}

if (!isset($_SESSION['userId']) && !empty($_COOKIE['remember_token'])){ // Si un user_id est enregistré dans la session et qu'il y'a un cookie
    $tokenHash = hash('sha256', $_COOKIE['remember_token']);
    $stmt = $pdo->prepare("SELECT rt.userId, u.admin FROM remember_tokens rt JOIN users u on u.userId = rt.userId WHERE rt.token_hash = ? AND  rt.expires_at > NOW()");
    $row = $stmt->execute([$tokenHash]);
    if ($row){ // Si token valide (existe et n'est pas périmé).
        session_regenerate_id(true);
        $_SESSION['userId'] = $admin['userId'];
        $logger->info("Utilisateur connecté (cookie)");
        exit;
    }
    else{
        // Invalidation du cookie
        setcookie('remember_token', '', [
            'expires' => time() - 3600, // Le cookie est désormais périmé
            'path'=>'/'
        ]);
        $logger->info("Utilisateur non connecté (cookie invalide)");

    }
}
else{
    $logger->info("No cookies");
}
if ($admin && password_verify($_POST['password'], $admin['passwordHash'])) { // Vérification que le mot de passe entré correspond au hash du mot de passe enregistré.
    session_regenerate_id(true);
    $logger->info("Successful");
    $token = bin2hex(random_bytes(32)); // Création d'un token de connexion pour garder l'utilisateur connecté
    $expires = time() + 60 * 60; // 1 heure
    $stmt = $pdo->prepare("INSERT INTO remember_tokens (userId, token_hash, expires_at) VALUES (?,?,FROM_UNIXTIME(?))");
    $stmt->execute([$admin['userId'], hash('sha256',$token), $expires]);
    setcookie('remember_token', $token, [ // Enregistrement dans les cookies
        'expires'=>$expires,
        'path'=>'/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);

    $_SESSION['userId'] = $admin['userId'];
    header('Location: dashboard.php');
    $logger->info("Connexion réussie");
    $logger->info("Cookie enregistré");
    exit;
}
header("Location: admin.html?error=1");
$logger->info("Connexion échouée");
exit;


