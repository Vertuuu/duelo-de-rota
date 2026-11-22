<?php
/**
 * Faixa de título das páginas internas.
 * Variáveis: $titulo (obrigatória), $texto (opcional).
 */
?>
<section class="cabecalho-pagina">
    <div class="container">
        <h1><?= e($titulo) ?></h1>
        <?php if (!empty($texto)): ?>
            <p><?= e($texto) ?></p>
        <?php endif; ?>
    </div>
</section>
