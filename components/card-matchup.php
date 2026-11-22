<?php
/**
 * Card de matchup (campeão azul x oponente vermelho).
 * Variáveis: $campeao e $oponente (arrays), $rota (string, opcional).
 */
$m = matchup($campeao['id'], $oponente['id']);
?>
<li class="card-matchup">
    <a href="<?= e(link_comparativo($campeao['id'], $oponente['id'], $rota ?? '')) ?>">
        <span class="card-matchup__lado card-matchup__lado--azul">
            <img src="<?= e(img_campeao($campeao['id'])) ?>" alt="" width="64" height="64" loading="lazy">
            <?= e($campeao['nome']) ?>
        </span>
        <span class="card-matchup__taxa">
            <strong><?= porcentagem($m['vitoria']) ?></strong>
            <small>vitórias</small>
        </span>
        <span class="card-matchup__lado card-matchup__lado--vermelho">
            <img src="<?= e(img_campeao($oponente['id'])) ?>" alt="" width="64" height="64" loading="lazy">
            <?= e($oponente['nome']) ?>
        </span>
        <?php if (!empty($rota)): ?>
            <span class="card-matchup__rota"><?= e(nome_rota($rota)) ?></span>
        <?php endif; ?>
    </a>
</li>
