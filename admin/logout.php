<?php
/** Encerra a sessão. Só aceita POST com token, para um link externo não deslogar ninguém. */
require_once __DIR__ . '/../includes/config.php';
require_once RAIZ . '/includes/auth.php';

if (!eh_post()) {
    redirecionar('admin/index.php');
}
conferir_csrf();
sair();

// Sessão nova só para levar o aviso até a tela de login.
session_start();
aviso('sucesso', 'Você saiu do painel.');
redirecionar('admin/login.php');
