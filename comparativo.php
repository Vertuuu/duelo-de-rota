<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'matchup';

// Recebe os dois campeões por parâmetro: comparativo.php?campeao=Ahri&oponente=Zed&rota=meio
$azul = campeao($_GET['campeao'] ?? null);
$vermelho = campeao($_GET['oponente'] ?? null);
$rota = array_key_exists($_GET['rota'] ?? '', rotas()) ? $_GET['rota'] : '';
$valido = $azul && $vermelho && $azul['id'] !== $vermelho['id'];

if ($valido) {
    $m = matchup($azul['id'], $vermelho['id']);
    $titulo = $azul['nome'] . ' x ' . $vermelho['nome'];
    $descricao = 'Win rate, itens e dicas de ' . $azul['nome'] . ' contra ' . $vermelho['nome'] . '.';
} else {
    $titulo = 'Comparativo de matchup';
}

require RAIZ . '/includes/head.php';
require RAIZ . '/includes/header.php';
?>

<?php if (!$valido): ?>
    <section class="container secao vazio">
        <h1>Escolha dois campeões diferentes para comparar</h1>
        <p>O link que você abriu não tem os dois campeões ou repete o mesmo campeão nos dois lados.</p>
        <a class="botao" href="<?= url('matchup.php') ?>">Escolher a matchup</a>
    </section>
<?php else: ?>

    <section class="placar" aria-label="Resultado da matchup">
        <div class="placar__fundo placar__fundo--azul" style="--splash: url('<?= e(fundo_comparativo($azul['id'])) ?>')"></div>
        <div class="placar__fundo placar__fundo--vermelho" style="--splash: url('<?= e(fundo_comparativo($vermelho['id'])) ?>')"></div>

        <div class="container placar__grade">
            <a class="placar__campeao placar__campeao--azul" href="<?= url('campeao.php?id=' . urlencode($azul['id'])) ?>">
                <img src="<?= e(img_campeao($azul['id'])) ?>" alt="" width="96" height="96">
                <span><?= e($azul['nome']) ?></span>
            </a>

            <div class="placar__centro">
                <h1 class="placar__taxa"><?= porcentagem($m['vitoria']) ?></h1>
                <p>de vitórias de <?= e($azul['nome']) ?> contra <?= e($vermelho['nome']) ?></p>
                <div class="placar__barra" style="--taxa: <?= (float) $m['vitoria'] ?>%" aria-hidden="true"></div>
                <p class="placar__meta">
                    <?= numero($m['jogos']) ?> partidas no patch <?= e(PATCH_ATUAL) ?><?= $rota ? ', rota ' . e(nome_rota($rota)) : '' ?>
                </p>
                <?php componente('dificuldade', ['nivel' => $m['dificuldade'], 'rotulo' => 'Matchup']); ?>
            </div>

            <a class="placar__campeao placar__campeao--vermelho" href="<?= url('campeao.php?id=' . urlencode($vermelho['id'])) ?>">
                <img src="<?= e(img_campeao($vermelho['id'])) ?>" alt="" width="96" height="96">
                <span><?= e($vermelho['nome']) ?></span>
            </a>
        </div>
        <div class="container placar__acoes">
            <a href="<?= e(link_comparativo($vermelho['id'], $azul['id'], $rota)) ?>">Inverter os lados</a>
            <a href="<?= url('matchup.php?' . http_build_query(['campeao' => $azul['id'], 'oponente' => $vermelho['id'], 'rota' => $rota])) ?>">Trocar campeões</a>
        </div>
    </section>

    <div class="container secao grade-comparativo">
        <section class="painel" aria-labelledby="populares-titulo">
            <h2 id="populares-titulo">Itens mais construídos</h2>
            <p class="painel__nota">O que a maioria dos jogadores de <?= e($azul['nome']) ?> compra nesta matchup.</p>
            <?php componente('lista-itens', ['itens' => $m['populares'], 'metrica' => 'escolha', 'rotulo' => 'das partidas']); ?>
        </section>

        <section class="painel" aria-labelledby="melhores-titulo">
            <h2 id="melhores-titulo">Itens com melhor taxa de vitória</h2>
            <p class="painel__nota">Os itens que mais vencem contra <?= e($vermelho['nome']) ?>, entre os construídos.</p>
            <?php componente('lista-itens', ['itens' => $m['melhores'], 'metrica' => 'vitoria', 'rotulo' => 'vitórias']); ?>
        </section>

        <section class="painel painel--largo" aria-labelledby="dicas-titulo">
            <h2 id="dicas-titulo">Dicas para a fase de rota</h2>
            <ul class="dicas">
                <?php foreach ($m['dicas'] as $dica): ?>
                    <li><?= e($dica) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>

    <section class="container secao" aria-labelledby="habilidades-titulo">
        <h2 id="habilidades-titulo">Habilidades e recargas lado a lado</h2>
        <div class="lado-a-lado">
            <div class="lado-a-lado__coluna lado-a-lado__coluna--azul">
                <h3><?= e($azul['nome']) ?></h3>
                <?php componente('habilidades', ['campeao' => $azul, 'compacto' => true]); ?>
            </div>
            <div class="lado-a-lado__coluna lado-a-lado__coluna--vermelho">
                <h3><?= e($vermelho['nome']) ?></h3>
                <?php componente('habilidades', ['campeao' => $vermelho, 'compacto' => true]); ?>
            </div>
        </div>
    </section>

<?php endif; ?>

<?php require RAIZ . '/includes/footer.php'; ?>
