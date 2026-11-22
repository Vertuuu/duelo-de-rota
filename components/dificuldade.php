<?php
/**
 * Indicador de dificuldade de 1 a 3.
 * Variáveis: $nivel (int), $rotulo (texto antes do valor, opcional).
 */
$nivel = max(1, min(3, (int) $nivel));
?>
<span class="dificuldade dificuldade--<?= $nivel ?>">
    <span class="dificuldade__marcas" aria-hidden="true"><?= str_repeat('<i></i>', 3) ?></span>
    <?= e(($rotulo ?? 'Dificuldade') . ': ' . nome_dificuldade($nivel)) ?>
</span>
