<?php
require 'vendor/autoload.php';
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$logger = new Logger('uaflmv');
$logger->pushHandler(new StreamHandler('logs/uaflmv.log', Logger::INFO));

//$logger->info(sprintf("%s %s", $_POST['username'], $_POST['password']));
$dsn = 'mysql:host=127.0.0.1;port=3306;dbname=UAFLMV;charset=utf8mb4';
$pdo = new PDO($dsn, 'root','root');

session_start();

$stmt  = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
$stmt->execute([$_POST['username']]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin && password_verify($_POST['password'], $admin['password'])) {
    session_regenerate_id(true);

    $token = bin2hex(random_bytes(32));
    $expires = time() + 60 * 60; // 1 heure
    $stmt = $pdo->prepare("INSERT INTO remember_token (user_id, token_hash, expires_at) VALUES (?,?,FROMUNIXTIME(?))");
    $stmt->execute([$admin['id'], hash('sha256',$token), $expires]);
    setcookie('remember_token', $token, [
        'expires'=>$expires,
        'path'=>'/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);

    $_SESSION['user_id'] = $admin['id'];
    header('Location: dashboard.php');
    $logger->info("Connexion réussie");
    exit;
}
header("Location: admin.html?error=1");
$logger->info("Connexion échouée");
exit;


