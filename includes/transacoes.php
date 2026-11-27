<?php

// busca as movimentações para fazer o resumo mensal
function buscarResumoMensal($pdo, $usuarioId)
{

    $sql = "SELECT
                COALESCE(SUM(CASE WHEN tipo = 'entrada' THEN valor END), 0) AS entradas,
                COALESCE(SUM(CASE WHEN tipo = 'saida' THEN valor END), 0) AS saidas,
                COALESCE(SUM(CASE WHEN tipo = 'investimento' THEN valor END), 0) AS investimentos
            FROM transacoes
            WHERE usuario_id = :usuario_id
            AND MONTH(data_transacao) = MONTH(CURRENT_DATE())
            AND YEAR(data_transacao) = YEAR(CURRENT_DATE())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['usuario_id' => $usuarioId]);
    return $stmt->fetch();
}

// Busca as últimas movimentações do mês atual
function buscarUltimasMovimentacoes($pdo, $usuarioId)
{
    $sql = "SELECT t.id, t.descricao, t.valor, t.tipo, t.data_transacao, c.nome AS categoria_nome
            FROM transacoes t
            LEFT JOIN categorias c ON c.id = t.categoria_id
            WHERE t.usuario_id = :usuario_id
            AND MONTH(t.data_transacao) = MONTH(CURRENT_DATE())
            AND YEAR(t.data_transacao) = YEAR(CURRENT_DATE())
            ORDER BY t.data_transacao DESC, t.id DESC
            LIMIT 5";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['usuario_id' => $usuarioId]);
    return $stmt->fetchAll();
}

// Busca as movimentações de um período, com filtro opcional de tipo.
function buscarExtrato($pdo, $usuarioId, $dataInicio, $dataFim, $tipo)
{
    $sql = "SELECT t.id, t.descricao, t.valor, t.tipo, t.data_transacao, t.categoria_id,
                   c.nome AS categoria_nome
            FROM transacoes t
            LEFT JOIN categorias c ON c.id = t.categoria_id
            WHERE t.usuario_id = :usuario_id
            AND t.data_transacao BETWEEN :data_inicio AND :data_fim";
    $parametros = [
        'usuario_id'  => $usuarioId,
        'data_inicio' => $dataInicio,
        'data_fim'    => $dataFim,
    ];

    // se escolheu um tipo, acrescenta o filtro
    if (in_array($tipo, ['entrada', 'saida', 'investimento'])) {
        $sql .= " AND t.tipo = :tipo";
        $parametros['tipo'] = $tipo;
    }

    $sql .= " ORDER BY t.data_transacao DESC, t.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametros);
    return $stmt->fetchAll();
}

// Grava uma nova movimentação
function criarTransacao($pdo, $usuarioId, $descricao, $valor, $tipo, $categoriaId, $data)
{
    $sql = "INSERT INTO transacoes (usuario_id, descricao, valor, tipo, categoria_id, data_transacao)
            VALUES (:usuario_id, :descricao, :valor, :tipo, :categoria_id, :data_transacao)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'usuario_id'     => $usuarioId,
        'descricao'      => $descricao,
        'valor'          => $valor,
        'tipo'           => $tipo,
        'categoria_id'   => $categoriaId,
        'data_transacao' => $data,
    ]);
}

// Atualiza uma movimentação (só se ela for do usuário).
function editarTransacao($pdo, $usuarioId, $id, $descricao, $valor, $tipo, $categoriaId, $data)
{
    $sql = "UPDATE transacoes
            SET descricao = :descricao, valor = :valor, tipo = :tipo,
                categoria_id = :categoria_id, data_transacao = :data_transacao
            WHERE id = :id AND usuario_id = :usuario_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'descricao'      => $descricao,
        'valor'          => $valor,
        'tipo'           => $tipo,
        'categoria_id'   => $categoriaId,
        'data_transacao' => $data,
        'id'             => $id,
        'usuario_id'     => $usuarioId,
    ]);
}

// Apaga uma movimentação (só se ela for do usuário).
// Devolve quantas linhas foram apagadas: 1 se apagou, 0 se não achou.
function excluirTransacao($pdo, $usuarioId, $id)
{
    $sql = "DELETE FROM transacoes WHERE id = :id AND usuario_id = :usuario_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id, 'usuario_id' => $usuarioId]);
    return $stmt->rowCount();
}