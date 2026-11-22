<?php
/**
 * Card do catálogo de campeões.
 * Variável: $campeao (array de data/campeoes.php).
 * Os data-* são usados pelo filtro em assets/js/main.js.
 */
?>
<li class="card-campeao"
    data-rotas="<?= e(implode(' ', $campeao['rotas'])) ?>"
    data-classes="<?= e(implode(' ', $campeao['classes'])) ?>">
    <a href="<?= url('campeao.php?id=' . urlencode($campeao['id'])) ?>">
        <img src="<?= e(img_campeao($campeao['id'])) ?>" alt="" width="120" height="120" loading="lazy">
        <span class="card-campeao__nome"><?= e($campeao['nome']) ?></span>
        <span class="card-campeao__info"><?= e(implode(' / ', $campeao['classes'])) ?></span>
    </a>
</li>
