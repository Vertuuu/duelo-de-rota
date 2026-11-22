<?php
/**
 * Campo de seleção de campeão com retrato.
 * Variáveis: $nome (name do campo), $rotulo, $lado ('azul' ou 'vermelho'), $selecionado (id, opcional).
 */
$selecionado = $selecionado ?? '';
$atual = campeao($selecionado);
?>
<div class="seletor seletor--<?= e($lado) ?>">
    <img class="seletor__retrato" data-retrato-de="<?= e($nome) ?>"
         src="<?= $atual ? e(img_campeao($atual['id'])) : asset('img/vazio.svg') ?>"
         data-vazio="<?= asset('img/vazio.svg') ?>"
         alt="" width="120" height="120">
    <label for="<?= e($nome) ?>"><?= e($rotulo) ?></label>
    <select id="<?= e($nome) ?>" name="<?= e($nome) ?>" required data-ddragon="<?= e(DDRAGON_URL) ?>">
        <option value="">Escolha um campeão</option>
        <?php foreach (campeoes() as $c): ?>
            <option value="<?= e($c['id']) ?>" data-rotas="<?= e(implode(' ', $c['rotas'])) ?>"
                <?= $c['id'] === $selecionado ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
        <?php endforeach; ?>
    </select>
</div>
