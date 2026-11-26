<?php
declare(strict_types=1);
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'caca_tesouro');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES => false]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Não foi possível conectar ao banco. Confira o banco caca_tesouro e as configurações em config.php.');
}

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
function jogador(): bool {
    return isset($_SESSION['usuario']) && $_SESSION['usuario']['perfil'] === 'jogador';
}
function admin(): bool {
    return isset($_SESSION['usuario']) && $_SESSION['usuario']['perfil'] === 'admin';
}
function exigir_jogador(): void {
    if (!jogador()) { header('Location: login.php'); exit; }
}
function exigir_admin(): void {
    if (!admin()) { header('Location: admin/login.php'); exit; }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function validar_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403); exit('Solicitação inválida. Atualize a página e tente novamente.');
    }
}
function pontos_formatados(int $p): string {
    return number_format($p, 0, ',', '.') . ' pts';
}
