<?php

$host = 'localhost';
$user = 'root';
$db = 'diario_de_financas';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Erro ao conectar ao banco de dados. Tente novamente mais tarde.");
}

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/categorias.php';
require_once __DIR__ . '/../includes/transacoes.php';
require_once __DIR__ . '/../includes/mensagens.php';