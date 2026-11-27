<?php

session_start();
require_once '../config/conexao.php';

$usuarioId = exigirLogin();

// verificar se a requsição veio via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioId = $_SESSION['usuario_id'];
    $descricao = trim($_POST['descricao']);
    $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
    $tipo = $_POST['tipo'] ?? '';
    $categoriaId = ($_POST['categoria_id'] ?? '') !== '' ? (int) $_POST['categoria_id'] : null;
    $data_transacao = $_POST['data'] ?? '';

    // validar se os campos obrigatorios foram preenchidos
    if (!empty($descricao) && $valor !== false && $valor > 0 && in_array($tipo, ['entrada', 'saida', 'investimento']) && !empty($data_transacao)) {
        try {
            criarTransacao($pdo, $usuarioId, $descricao, $valor, $tipo, $categoriaId, $data_transacao);

            header('Location: ../app/painel.php?status=sucesso');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            header('Location: ../app/painel.php?status=invalido');
            exit;
        }
    }
}
