<?php
/**
 * Painel de um lado do draft em matchup.php: mostra a arte e o nome do campeão escolhido.
 * Clicar no painel faz a grade passar a escolher para este lado.
 * Variáveis: $nome (name do campo enviado), $rotulo, $lado ('azul' ou 'vermelho'), $selecionado (id, opcional).
 */
$atual = campeao($selecionado ?? '');
?>
<div class="draft-lado draft-lado--<?= e($lado) ?><?= $atual ? ' draft-lado--escolhido' : '' ?>" data-lado="<?= e($nome) ?>"
     style="<?= $atual ? "--splash: url('" . e(img_splash($atual['id'])) . "')" : '' ?>">
    <input type="hidden" name="<?= e($nome) ?>" value="<?= e($atual['id'] ?? '') ?>">

    <button class="draft-lado__botao" type="button" aria-pressed="false">
        <span class="draft-lado__rotulo"><?= e($rotulo) ?></span>
        <span class="draft-lado__estado">Escolhendo…</span>
        <span class="draft-lado__info">
            <strong class="draft-lado__nome" data-nome><?= e($atual['nome'] ?? 'A escolher') ?></strong>
            <span class="draft-lado__titulo" data-titulo><?= e($atual['titulo'] ?? 'Clique em um campeão da grade') ?></span>
        </span>
    </button>
</div>
