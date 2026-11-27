<?php

session_start();
require_once '../config/conexao.php';

// 2. só aceita envio de formulário (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../app/extrato.php');
    exit;
}

// 3. pega o que veio do formulário
$usuarioId = exigirLogin();
$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: ../app/extrato.php?status=erro');
    exit;
}

// 4. apaga (só se a transação for deste usuário)
try {
    $apagadas = excluirTransacao($pdo, $usuarioId, $id);
    $status = $apagadas > 0 ? 'excluir_sucesso' : 'erro';
} catch (PDOException $e) {
    error_log($e->getMessage());
    $status = 'erro';
}

// 5. volta para o extrato com o aviso
header('Location: ../app/extrato.php?status=' . $status);
exit;
