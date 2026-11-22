<?php
/**
 * Passiva + habilidades Q, W, E, R de um campeão com cooldowns.
 * Variáveis: $campeao (array), $compacto (bool, opcional: esconde as descrições).
 */
$compacto = $compacto ?? false;
?>
<ul class="habilidades <?= $compacto ? 'habilidades--compacto' : '' ?>">
    <li class="habilidade">
        <img src="<?= e(img_passiva($campeao['passiva']['imagem'])) ?>" alt="" width="48" height="48" loading="lazy">
        <div>
            <p class="habilidade__nome"><span class="tecla">P</span> <?= e($campeao['passiva']['nome']) ?></p>
            <?php if (!$compacto): ?>
                <p class="habilidade__descricao"><?= e($campeao['passiva']['descricao']) ?></p>
            <?php endif; ?>
        </div>
    </li>
    <?php foreach ($campeao['habilidades'] as $h): ?>
        <li class="habilidade">
            <img src="<?= e(img_habilidade($h['imagem'])) ?>" alt="" width="48" height="48" loading="lazy">
            <div>
                <p class="habilidade__nome"><span class="tecla"><?= e($h['tecla']) ?></span> <?= e($h['nome']) ?></p>
                <p class="habilidade__cooldown">Recarga: <?= e(str_replace('/', ' / ', $h['cooldown'])) ?> s</p>
                <?php if (!$compacto): ?>
                    <p class="habilidade__descricao"><?= e($h['descricao']) ?></p>
                <?php endif; ?>
            </div>
        </li>
    <?php endforeach; ?>
</ul>
