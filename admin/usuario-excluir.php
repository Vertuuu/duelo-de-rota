<?php
/** Exclui um usuário e a foto dele (Etapa 3). Só por POST, com token. */
require_once __DIR__ . '/../includes/config.php';
require_once RAIZ . '/includes/auth.php';
$logado = exigir_login();

if (!eh_post()) {
    redirecionar('admin/usuarios.php');
}
conferir_csrf();

$usuario = buscar_usuario((int) ($_POST['id'] ?? 0));

if (!$usuario) {
    aviso('erro', 'Usuário não encontrado.');
} elseif ((int) $usuario['id'] === (int) $logado['id']) {
    // Impede que o painel fique sem ninguém e que alguém se tranque para fora sem querer.
    aviso('erro', 'Você não pode excluir a própria conta.');
} else {
    db()->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$usuario['id']]);
    apagar_foto($usuario['foto']);
    aviso('sucesso', $usuario['nome'] . ' foi excluído.');
}

redirecionar('admin/usuarios.php');
