<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'campeoes';
$titulo = 'Campeões';
$descricao = 'Catálogo de campeões de League of Legends com filtro por rota e classe.';

require RAIZ . '/includes/head.php';
require RAIZ . '/includes/header.php';

componente('cabecalho-pagina', [
    'titulo' => 'Campeões',
    'texto' => 'Filtre por rota ou classe e abra o perfil para ver habilidades, build e matchups.',
]);
?>

<section class="container secao">
    <form class="filtros" data-filtro-campeoes aria-label="Filtrar campeões">
        <label>
            Rota
            <select name="rota">
                <option value="">Todas</option>
                <?php foreach (rotas() as $chave => $nome): ?>
                    <option value="<?= e($chave) ?>"><?= e($nome) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Classe
            <select name="classe">
                <option value="">Todas</option>
                <?php foreach (classes() as $classe): ?>
                    <option value="<?= e($classe) ?>"><?= e($classe) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="filtros__busca">
            Nome
            <input type="search" name="nome" placeholder="Buscar campeão" autocomplete="off">
        </label>
        <p class="filtros__contagem" aria-live="polite"></p>
    </form>

    <ul class="grade-campeoes">
        <?php foreach (campeoes() as $c) {
            componente('card-campeao', ['campeao' => $c]);
        } ?>
    </ul>
    <p class="vazio-filtro" hidden>Nenhum campeão nesta combinação. Troque a rota ou a classe.</p>
</section>

<?php require RAIZ . '/includes/footer.php'; ?>
