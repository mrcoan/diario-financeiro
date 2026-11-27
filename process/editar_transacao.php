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
$descricao = trim($_POST['descricao'] ?? '');
$valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
$tipo = $_POST['tipo'] ?? '';
$categoriaId = ($_POST['categoria_id'] ?? '') !== '' ? (int) $_POST['categoria_id'] : null;
$data_transacao = $_POST['data_transacao'] ?? '';

// 4. confere se está tudo certo; se não, volta com aviso
if ($id <= 0 || $descricao === '' || $valor === false || $valor <= 0
    || !in_array($tipo, ['entrada', 'saida', 'investimento']) || $data_transacao === '') {
    header('Location: ../app/extrato.php?status=erro');
    exit;
}

// 5. atualiza no banco (só se a transação for deste usuário)
try {
        editarTransacao($pdo, $usuarioId, $id, $descricao, $valor, 
        $tipo, $categoriaId, $data_transacao);

    header('Location: ../app/extrato.php?status=editar_sucesso');
} catch (PDOException $e) {
    error_log($e->getMessage());
    header('Location: ../app/extrato.php?status=erro');
}
exit;