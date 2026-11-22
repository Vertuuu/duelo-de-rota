<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'inicio';
$destaques = dados_matchups()['destaques'];
$principal = $destaques[0];
$azul = campeao($principal['campeao']);
$vermelho = campeao($principal['oponente']);
$mPrincipal = matchup($azul['id'], $vermelho['id']);

require RAIZ . '/includes/head.php';
require RAIZ . '/includes/header.php';
?>

<section class="duelo" aria-labelledby="duelo-titulo">
    <div class="duelo__lado duelo__lado--azul" style="--splash: url('<?= e(img_splash($azul['id'])) ?>')"></div>
    <div class="duelo__lado duelo__lado--vermelho" style="--splash: url('<?= e(img_splash($vermelho['id'])) ?>')"></div>

    <div class="container duelo__conteudo">
        <h1 id="duelo-titulo">Antes da tela de carregamento acabar, saiba quem vence a rota.</h1>
        <p>Win rate do confronto, os itens que mais vencem contra aquele oponente e as habilidades dos dois lado a lado.</p>
        <a class="botao" href="<?= url('matchup.php') ?>">Comparar dois campeões</a>
    </div>

    <a class="duelo__placar" href="<?= e(link_comparativo($azul['id'], $vermelho['id'], $principal['rota'])) ?>">
        <span class="duelo__nome duelo__nome--azul"><?= e($azul['nome']) ?></span>
        <strong><?= porcentagem($mPrincipal['vitoria']) ?></strong>
        <span class="duelo__nome duelo__nome--vermelho"><?= e($vermelho['nome']) ?></span>
        <small>no <?= e(nome_rota($principal['rota'])) ?>, patch <?= e(PATCH_ATUAL) ?>. Ver o comparativo completo</small>
    </a>
</section>

<section class="secao container" aria-labelledby="destaques-titulo">
    <div class="secao__topo">
        <h2 id="destaques-titulo">Matchups em destaque neste patch</h2>
        <a href="<?= url('matchup.php') ?>">Escolher outra matchup</a>
    </div>
    <ul class="grade-matchups">
        <?php foreach ($destaques as $d) {
            componente('card-matchup', [
                'campeao' => campeao($d['campeao']),
                'oponente' => campeao($d['oponente']),
                'rota' => $d['rota'],
            ]);
        } ?>
    </ul>
</section>

<section class="secao secao--faixa" aria-labelledby="campeoes-titulo">
    <div class="container chamada">
        <div>
            <h2 id="campeoes-titulo">Conheça cada campeão antes de enfrentá-lo</h2>
            <p>Habilidades com recarga por nível, build padrão e as matchups em que cada um vai melhor e pior.</p>
            <a class="botao botao--contorno" href="<?= url('campeoes.php') ?>">Ver os <?= count(campeoes()) ?> campeões</a>
        </div>
        <ul class="chamada__retratos" aria-hidden="true">
            <?php foreach (array_slice(campeoes(), 0, 8) as $c): ?>
                <li><img src="<?= e(img_campeao($c['id'])) ?>" alt="" width="72" height="72" loading="lazy"></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="secao container" aria-labelledby="guias-titulo">
    <div class="secao__topo">
        <h2 id="guias-titulo">Guias para subir de elo</h2>
        <a href="<?= url('guias.php') ?>">Todos os guias</a>
    </div>
    <ul class="grade-guias">
        <?php foreach (array_slice(guias(), 0, 3) as $g) {
            componente('card-guia', ['guia' => $g]);
        } ?>
    </ul>
</section>

<?php require RAIZ . '/includes/footer.php'; ?>
