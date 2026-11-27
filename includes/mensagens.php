<?php

function mensagemDoStatus($status)
{
    $mensagens = [
        'sucesso'            => 'Registro incluído com sucesso!',
        'invalido'           => 'Registro não incluído.',
        'excluir_sucesso'    => 'Registro excluído com sucesso!',
        'editar_sucesso'     => 'Alteração realizada com sucesso!',
        'erro'               => 'Não foi possível realizar a solicitação.',
        'cadastro_sucesso'   => 'Usuário cadastrado com sucesso!',
        'logout'             => 'Sessão encerrada com sucesso.',
        'conta_excluida'     => 'Sua conta foi apagada com sucesso.',
        'senha_incorreta'    => 'Senha incorreta. Sua conta não foi apagada.',
        'login_incorreto'    => 'E-mail ou senha incorretos.',
        'erro_sistema'       => 'Erro no sistema. Tente novamente mais tarde.',
        'campos_incompletos' => 'Preencha todos os campos.',
    ];

    return $mensagens[$status] ?? '';
}