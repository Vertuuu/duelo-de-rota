<?php
/**
 * Card de guia.
 * Variável: $guia (array de data/guias.php).
 */
?>
<li class="card-guia">
    <a href="<?= url('guia.php?slug=' . urlencode($guia['slug'])) ?>">
        <span class="card-guia__categoria"><?= e($guia['categoria']) ?></span>
        <span class="card-guia__titulo"><?= e($guia['titulo']) ?></span>
        <span class="card-guia__resumo"><?= e($guia['resumo']) ?></span>
        <span class="card-guia__leitura"><?= (int) $guia['leitura'] ?> min de leitura</span>
    </a>
</li>
