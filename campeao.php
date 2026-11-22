<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'campeoes';

// Recebe o campeão por parâmetro: campeao.php?id=Ahri
$c = campeao($_GET['id'] ?? null);

if (!$c) {
    http_response_code(404);
    $titulo = 'Campeão não encontrado';
} else {
    $titulo = $c['nome'];
    $descricao = $c['nome'] . ', ' . $c['titulo'] . ': habilidades, build padrão e matchups.';
    $build = build_padrao($c['id']);
    $matchups = matchups_do_campeao($c['id']);
    $rotaPrincipal = $c['rotas'][0];
}

require RAIZ . '/includes/head.php';
require RAIZ . '/includes/header.php';
?>

<?php if (!$c): ?>
    <section class="container secao vazio">
        <h1>Este campeão não está no catálogo</h1>
        <p>Confira o nome no link ou escolha um campeão da lista.</p>
        <a class="botao" href="<?= url('campeoes.php') ?>">Ver campeões</a>
    </section>
<?php else: ?>

    <section class="perfil" style="--splash: url('<?= e(img_splash($c['id'])) ?>')">
        <div class="container perfil__conteudo">
            <img class="perfil__retrato" src="<?= e(img_campeao($c['id'])) ?>" alt="" width="120" height="120">
            <div>
                <h1><?= e($c['nome']) ?></h1>
                <p class="perfil__titulo"><?= e($c['titulo']) ?></p>
                <ul class="etiquetas">
                    <?php foreach ($c['classes'] as $classe): ?>
                        <li><?= e($classe) ?></li>
                    <?php endforeach; ?>
                    <?php foreach ($c['rotas'] as $r): ?>
                        <li class="etiquetas__rota"><?= e(nome_rota($r)) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php componente('dificuldade', ['nivel' => $c['dificuldade'], 'rotulo' => 'Para aprender']); ?>
            </div>
            <a class="botao" href="<?= url('matchup.php?campeao=' . urlencode($c['id']) . '&rota=' . urlencode($rotaPrincipal)) ?>">
                Comparar <?= e($c['nome']) ?> com um oponente
            </a>
        </div>
    </section>

    <div class="container secao grade-perfil">
        <div class="grade-perfil__principal">
            <section aria-labelledby="historia-titulo">
                <h2 id="historia-titulo">Quem é</h2>
                <p class="texto"><?= e($c['resumo']) ?></p>
            </section>

            <section aria-labelledby="como-jogar-titulo">
                <h2 id="como-jogar-titulo">Como jogar</h2>
                <p class="texto"><?= e($c['como_jogar']) ?></p>
            </section>

            <section aria-labelledby="habilidades-titulo">
                <h2 id="habilidades-titulo">Habilidades</h2>
                <?php componente('habilidades', ['campeao' => $c]); ?>
            </section>
        </div>

        <aside class="grade-perfil__lateral">
            <section class="painel" aria-labelledby="build-titulo">
                <h2 id="build-titulo">Build padrão</h2>
                <ol class="build">
                    <?php foreach ($build as $item): ?>
                        <li>
                            <img src="<?= e(img_item($item['id'])) ?>" alt="" width="40" height="40" loading="lazy">
                            <span><?= e($item['nome']) ?></span>
                            <small><?= numero($item['custo']) ?> de ouro</small>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <?php foreach (['melhores' => 'Vai melhor contra', 'piores' => 'Sofre contra'] as $tipo => $rotulo): ?>
                <section class="painel" aria-labelledby="<?= $tipo ?>-titulo">
                    <h2 id="<?= $tipo ?>-titulo"><?= e($rotulo) ?></h2>
                    <ul class="lista-matchups">
                        <?php foreach ($matchups[$tipo] as $mu): ?>
                            <li>
                                <a href="<?= e(link_comparativo($c['id'], $mu['oponente']['id'])) ?>">
                                    <img src="<?= e(img_campeao($mu['oponente']['id'])) ?>" alt="" width="36" height="36" loading="lazy">
                                    <span><?= e($mu['oponente']['nome']) ?></span>
                                    <strong class="<?= $mu['vitoria'] >= 50 ? 'positivo' : 'negativo' ?>"><?= porcentagem($mu['vitoria']) ?></strong>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
        </aside>
    </div>

<?php endif; ?>

<?php require RAIZ . '/includes/footer.php'; ?>
