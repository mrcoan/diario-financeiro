<?php

function listarCategorias($pdo)
{
    $sql = "SELECT id, nome FROM categorias ORDER BY nome = 'Outros', nome";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}