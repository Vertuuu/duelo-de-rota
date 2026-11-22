<?php
/**
 * Cabeçalho com o menu principal.
 * $pagina (definida na página) marca o item ativo do menu.
 * Para adicionar uma página ao menu, basta incluir uma linha em $menu.
 */
$menu = [
    'inicio' => ['Início', 'index.php'],
    'matchup' => ['Matchups', 'matchup.php'],
    'campeoes' => ['Campeões', 'campeoes.php'],
    'guias' => ['Guias', 'guias.php'],
    'sobre' => ['Sobre e contato', 'sobre.php'],
];
$paginaAtual = $pagina ?? '';
?>
<a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>
<header class="topo">
    <div class="container topo__linha">
        <a class="marca" href="<?= url('index.php') ?>" aria-label="<?= e(SITE_NOME) ?>, página inicial">
            <img src="<?= asset('img/favicon.svg') ?>" alt="" width="32" height="32">
            <span><?= e(SITE_NOME) ?></span>
        </a>

        <button class="topo__menu-botao" type="button" aria-expanded="false" aria-controls="menu-principal">
            Menu
        </button>

        <nav id="menu-principal" class="menu" aria-label="Principal">
            <ul>
                <?php foreach ($menu as $chave => [$rotulo, $link]): ?>
                    <li>
                        <a href="<?= url($link) ?>" <?= $chave === $paginaAtual ? 'aria-current="page"' : '' ?>><?= e($rotulo) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <span class="patch" title="Dados do patch <?= e(PATCH_ATUAL) ?>">Patch <?= e(PATCH_ATUAL) ?></span>
    </div>
</header>
<main id="conteudo">
