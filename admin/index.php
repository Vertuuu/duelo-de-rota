<?php
/**
 * Painel administrativo (Etapa 2). Só abre para quem está logado
 * e mostra o nome e o e-mail do usuário da sessão.
 */
require_once __DIR__ . '/../includes/config.php';
require_once RAIZ . '/includes/auth.php';
$logado = exigir_login();

$totalUsuarios = (int) db()->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
$recentes = db()->query('SELECT id, nome, email, foto, criado_em FROM usuarios ORDER BY criado_em DESC, id DESC LIMIT 4')->fetchAll();

$titulo = 'Painel';
$paginaAdmin = 'painel';
require RAIZ . '/includes/admin-topo.php';
?>

<header class="admin__cabecalho">
    <div>
        <p class="admin__sobretitulo">Área administrativa</p>
        <h1>Olá, <?= e(strtok($logado['nome'], ' ')) ?></h1>
    </div>
</header>

<section class="painel perfil-logado" aria-labelledby="titulo-sessao">
    <?php if ($fotoLogado): ?>
        <img class="avatar avatar--grande" src="<?= e($fotoLogado) ?>" alt="Foto de <?= e($logado['nome']) ?>" width="96" height="96">
    <?php else: ?>
        <span class="avatar avatar--grande avatar--iniciais" aria-hidden="true"><?= e(iniciais($logado['nome'])) ?></span>
    <?php endif; ?>
    <div>
        <h2 id="titulo-sessao">Você está logado como</h2>
        <dl class="perfil-logado__dados">
            <dt>Nome</dt>
            <dd><?= e($logado['nome']) ?></dd>
            <dt>E-mail</dt>
            <dd><?= e($logado['email']) ?></dd>
            <dt>Cadastrado em</dt>
            <dd><?= e(date('d/m/Y', strtotime($logado['criado_em']))) ?></dd>
        </dl>
        <a class="botao botao--contorno" href="<?= url('admin/usuario.php?id=' . $logado['id']) ?>">Editar meu perfil</a>
    </div>
</section>

<div class="admin__grade">
    <section class="painel">
        <p class="numero-destaque"><?= numero($totalUsuarios) ?></p>
        <h2><?= $totalUsuarios === 1 ? 'usuário com acesso' : 'usuários com acesso' ?></h2>
        <p class="painel__nota">Pessoas que podem entrar neste painel.</p>
        <a href="<?= url('admin/usuarios.php') ?>">Gerenciar usuários</a>
    </section>

    <section class="painel">
        <h2>Cadastrados recentemente</h2>
        <ul class="lista-usuarios">
            <?php foreach ($recentes as $u): $foto = foto_usuario($u); ?>
                <li>
                    <?php if ($foto): ?>
                        <img class="avatar" src="<?= e($foto) ?>" alt="" width="36" height="36">
                    <?php else: ?>
                        <span class="avatar avatar--iniciais" aria-hidden="true"><?= e(iniciais($u['nome'])) ?></span>
                    <?php endif; ?>
                    <span><?= e($u['nome']) ?> <small><?= e($u['email']) ?></small></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <a class="botao" href="<?= url('admin/usuario.php') ?>">Novo usuário</a>
    </section>
</div>

<?php require RAIZ . '/includes/admin-rodape.php'; ?>
