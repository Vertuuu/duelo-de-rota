<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'guias';
$titulo = 'Guias';
$descricao = 'Guias de fundamentos de League of Legends: fase de rota, visão, itens e mapa.';

require RAIZ . '/includes/head.php';
require RAIZ . '/includes/header.php';

componente('cabecalho-pagina', [
    'titulo' => 'Guias',
    'texto' => 'Fundamentos que valem para qualquer campeão. Os guias são escritos pela equipe e publicados pelo painel.',
]);
?>

<section class="container secao">
    <ul class="grade-guias">
        <?php foreach (guias() as $g) {
            componente('card-guia', ['guia' => $g]);
        } ?>
    </ul>
</section>

<?php require RAIZ . '/includes/footer.php'; ?>
