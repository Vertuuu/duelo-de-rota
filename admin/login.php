<?php
/**
 * Login da área administrativa.
 * Etapa 1: só o layout. Na Etapa 2 o formulário valida usuário e senha na tabela `usuarios`
 * e abre a sessão que protege as páginas de admin/.
 */
require_once __DIR__ . '/../includes/config.php';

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

    <form class="login__caixa form" action="" method="post">
        <h1>Entrar no painel</h1>
        <p class="painel__nota">Acesso restrito à equipe que publica guias e dados.</p>

        <div class="form__campo">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" autocomplete="username" required>
        </div>
        <div class="form__campo">
            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" autocomplete="current-password" required>
        </div>

        <button class="botao" type="submit">Entrar</button>
    </form>

    <a class="login__voltar" href="<?= url('index.php') ?>">Voltar ao site</a>
</main>

</body>
</html>
