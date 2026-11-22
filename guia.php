<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'guias';

// Recebe o guia por parâmetro: guia.php?slug=controle-de-onda
$g = guia($_GET['slug'] ?? null);

if (!$g) {
    http_response_code(404);
    $titulo = 'Guia não encontrado';
} else {
    $titulo = $g['titulo'];
    $descricao = $g['resumo'];
}

require RAIZ . '/includes/head.php';
require RAIZ . '/includes/header.php';
?>

<?php if (!$g): ?>
    <section class="container secao vazio">
        <h1>Este guia não existe ou foi removido</h1>
        <a class="botao" href="<?= url('guias.php') ?>">Ver todos os guias</a>
    </section>
<?php else: ?>
    <article class="container secao artigo">
        <a class="artigo__voltar" href="<?= url('guias.php') ?>">Todos os guias</a>
        <p class="artigo__categoria"><?= e($g['categoria']) ?>, <?= (int) $g['leitura'] ?> min de leitura</p>
        <h1><?= e($g['titulo']) ?></h1>
        <p class="artigo__resumo"><?= e($g['resumo']) ?></p>
        <?php foreach ($g['corpo'] as $paragrafo): ?>
            <p><?= e($paragrafo) ?></p>
        <?php endforeach; ?>
    </article>
<?php endif; ?>

<?php require RAIZ . '/includes/footer.php'; ?>
