<?php
/**
 * Início do layout do painel: <head>, menu lateral com o usuário logado e aviso pendente.
 * A página define antes: $titulo e $paginaAdmin (item ativo do menu).
 * Exige $logado (resultado de exigir_login()).
 */
$estilos = array_merge(['admin.css'], $estilos ?? []);
$classeBody = 'pagina-admin';

$menuAdmin = [
    'painel' => ['Painel', 'admin/index.php'],
    'usuarios' => ['Usuários', 'admin/usuarios.php'],
];
$avisoPendente = pegar_aviso();
$fotoLogado = foto_usuario($logado);

require RAIZ . '/includes/head.php';
?>
<a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>
<div class="admin">
    <aside class="admin__lateral">
        <a class="marca" href="<?= url('admin/index.php') ?>">
            <img src="<?= asset('img/favicon.svg') ?>" alt="" width="28" height="28">
            <span><?= e(SITE_NOME) ?></span>
        </a>

        <div class="admin__logado">
            <?php if ($fotoLogado): ?>
                <img class="avatar" src="<?= e($fotoLogado) ?>" alt="" width="44" height="44">
            <?php else: ?>
                <span class="avatar avatar--iniciais" aria-hidden="true"><?= e(iniciais($logado['nome'])) ?></span>
            <?php endif; ?>
            <div>
                <strong><?= e($logado['nome']) ?></strong>
                <span><?= e($logado['email']) ?></span>
            </div>
        </div>

        <nav class="admin__menu" aria-label="Painel">
            <ul>
                <?php foreach ($menuAdmin as $chave => [$rotulo, $link]): ?>
                    <li>
                        <a href="<?= url($link) ?>" <?= ($paginaAdmin ?? '') === $chave ? 'aria-current="page"' : '' ?>>
                            <?= e($rotulo) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
                <li><a href="<?= url('index.php') ?>" target="_blank" rel="noopener">Ver o site ↗</a></li>
            </ul>
        </nav>

        <form class="admin__sair" action="<?= url('admin/logout.php') ?>" method="post">
            <?= campo_csrf() ?>
            <button class="botao botao--contorno" type="submit">Sair</button>
        </form>
    </aside>

    <main id="conteudo" class="admin__conteudo">
        <?php if ($avisoPendente): ?>
            <p class="aviso aviso--<?= e($avisoPendente['tipo']) ?>" role="status"><?= e($avisoPendente['texto']) ?></p>
        <?php endif; ?>
