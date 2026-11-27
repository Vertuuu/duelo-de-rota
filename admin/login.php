<?php
/**
 * Login da área administrativa (Etapa 2).
 * Só entra quem já está cadastrado na tabela `usuarios` do MySQL.
 */
require_once __DIR__ . '/../includes/config.php';
require_once RAIZ . '/includes/auth.php';

if (usuario_logado()) {
    redirecionar('admin/index.php');
}

$email = '';
$erro = null;

if (eh_post()) {
    conferir_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $senha = (string) ($_POST['senha'] ?? '');

    $usuario = ($email !== '' && $senha !== '') ? autenticar($email, $senha) : null;
    if ($usuario) {
        entrar($usuario);
        aviso('sucesso', 'Bem-vindo, ' . $usuario['nome'] . '!');
        redirecionar('admin/index.php');
    }
    // Mesma mensagem para e-mail inexistente e senha errada: não revela quem tem conta.
    $erro = 'E-mail ou senha incorretos.';
}

$aviso = pegar_aviso();

$titulo = 'Entrar no painel';
$estilos = ['admin.css'];
$classeBody = 'pagina-login';

require RAIZ . '/includes/head.php';
?>

<main class="login">
    <a class="marca" href="<?= url('index.php') ?>">
        <img src="<?= asset('img/favicon.svg') ?>" alt="" width="32" height="32">
        <span><?= e(SITE_NOME) ?></span>
    </a>

    <form class="login__caixa form" action="" method="post" novalidate>
        <h1>Entrar no painel</h1>
        <p class="painel__nota">Acesso restrito à equipe que publica guias e dados.</p>

        <?php if ($erro): ?>
            <p class="aviso aviso--erro" role="alert"><?= e($erro) ?></p>
        <?php elseif ($aviso): ?>
            <p class="aviso aviso--<?= e($aviso['tipo']) ?>" role="status"><?= e($aviso['texto']) ?></p>
        <?php endif; ?>

        <?= campo_csrf() ?>
        <div class="form__campo">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" autocomplete="username" value="<?= e($email) ?>"
                   required <?= $erro ? 'aria-invalid="true"' : 'autofocus' ?>>
        </div>
        <div class="form__campo">
            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" autocomplete="current-password" required
                   <?= $erro ? 'aria-invalid="true" autofocus' : '' ?>>
        </div>

        <button class="botao" type="submit">Entrar</button>
    </form>

    <a class="login__voltar" href="<?= url('index.php') ?>">Voltar ao site</a>
</main>

</body>
</html>
