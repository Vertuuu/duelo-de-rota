<?php
/**
 * Lista de itens com uma métrica ao lado.
 * Variáveis: $itens (array), $metrica ('escolha' ou 'vitoria'), $rotulo (texto da métrica).
 */
?>
<ol class="lista-itens">
    <?php foreach ($itens as $item): ?>
        <li>
            <img src="<?= e(img_item($item['id'])) ?>" alt="" width="40" height="40" loading="lazy">
            <span class="lista-itens__nome"><?= e($item['nome']) ?></span>
            <span class="lista-itens__valor">
                <?= porcentagem($item[$metrica]) ?>
                <small><?= e($rotulo) ?></small>
            </span>
            <span class="lista-itens__barra" style="--valor: <?= (float) $item[$metrica] ?>%" aria-hidden="true"></span>
        </li>
    <?php endforeach; ?>
</ol>
