<?php
/**
 * Rodapé, scripts e fechamento do documento.
 * $scripts (opcional) adiciona JS extras de assets/js.
 */
?>
</main>
<footer class="rodape">
    <div class="container rodape__grade">
        <div>
            <p class="rodape__marca"><?= e(SITE_NOME) ?></p>
            <p><?= e(SITE_DESCRICAO) ?></p>
        </div>
        <nav aria-label="Rodapé">
            <ul>
                <li><a href="<?= url('matchup.php') ?>">Comparar matchup</a></li>
                <li><a href="<?= url('campeoes.php') ?>">Campeões</a></li>
                <li><a href="<?= url('guias.php') ?>">Guias</a></li>
                <li><a href="<?= url('sobre.php#contato') ?>">Contato</a></li>
                <li><a href="<?= url('admin/login.php') ?>">Área restrita</a></li>
            </ul>
        </nav>
        <p class="rodape__aviso">
            <?= e(SITE_NOME) ?> não é endossado pela Riot Games e não reflete as opiniões da Riot Games.
            League of Legends e as imagens de campeões e itens são marcas da Riot Games, Inc.
            Trabalho acadêmico de Programação para Web, <?= date('Y') ?>.
        </p>
    </div>
</footer>
<script src="<?= asset('js/main.js') ?>"></script>
<?php foreach ($scripts ?? [] as $js): ?>
<script src="<?= asset('js/' . $js) ?>"></script>
<?php endforeach; ?>
</body>
</html>
