<?php

// conferir se o usuário está logado

function exigirLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ../login.php');
        exit;
    }

    return $_SESSION['usuario_id'];
}