<?php
/**
 * Seleção de matchup no formato de "draft": grade de campeões no centro
 * e a escolha de cada lado nos painéis azul (seu campeão) e vermelho (oponente).
 * O comparativo detalhado fica em comparativo.php.
 */
require_once __DIR__ . '/includes/config.php';

$pagina = 'matchup';
$titulo = 'Escolha a matchup';
$descricao = 'Escolha o seu campeão e o oponente para ver a win rate e as melhores builds do confronto.';
$scripts = ['matchup.js'];

// Permite chegar com os campeões já escolhidos (ex.: vindo do perfil ou de "Trocar campeões").
$campeaoInicial = campeao($_GET['campeao'] ?? null)['id'] ?? '';
$oponenteInicial = campeao($_GET['oponente'] ?? null)['id'] ?? '';
if ($oponenteInicial === $campeaoInicial) {
    $oponenteInicial = '';
}
$rotaInicial = array_key_exists($_GET['rota'] ?? '', rotas()) ? $_GET['rota'] : '';

$lista = campeoes();
uasort($lista, fn($a, $b) => strcoll($a['nome'], $b['nome']));

require RAIZ . '/includes/head.php';
require RAIZ . '/includes/header.php';
?>

<section class="draft" aria-labelledby="draft-titulo">
    <form class="container draft__form" action="<?= url('comparativo.php') ?>" method="get">
        <?php componente('draft-lado', [
            'nome' => 'campeao',
            'rotulo' => 'Seu campeão',
            'lado' => 'azul',
            'selecionado' => $campeaoInicial,
        ]); ?>

        <div class="draft__centro">
            <header class="draft__topo">
                <h1 id="draft-titulo">Quem você vai enfrentar?</h1>
                <p class="draft__status" aria-live="polite">
                    Escolhendo: <strong data-status>seu campeão</strong>
                </p>
            </header>

            <div class="draft__filtros">
                <fieldset class="draft__rotas">
                    <legend class="sr-only">Filtrar por rota</legend>
                    <label><input type="radio" name="rota" value="" <?= $rotaInicial === '' ? 'checked' : '' ?>> Todas</label>
                    <?php foreach (rotas() as $chave => $nome): ?>
                        <label>
                            <input type="radio" name="rota" value="<?= e($chave) ?>" <?= $rotaInicial === $chave ? 'checked' : '' ?>>
                            <?= e($nome) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <label class="draft__busca">
                    <span class="sr-only">Buscar campeão</span>
                    <input type="search" placeholder="Buscar campeão" autocomplete="off" data-busca>
                </label>
            </div>

            <ul class="draft__grade" aria-label="Campeões">
                <li>
                    <button class="draft__opcao draft__opcao--aleatorio" type="button" data-aleatorio>
                        <span class="draft__icone" aria-hidden="true">?</span>
                        <span class="draft__nome">Aleatório</span>
                    </button>
                </li>
                <?php foreach ($lista as $c): ?>
                    <li data-rotas="<?= e(implode(' ', $c['rotas'])) ?>" data-busca-nome="<?= e(mb_strtolower($c['nome'])) ?>">
                        <button class="draft__opcao" type="button"
                                data-id="<?= e($c['id']) ?>"
                                data-nome="<?= e($c['nome']) ?>"
                                data-titulo="<?= e($c['titulo']) ?>"
                                data-splash="<?= e(img_splash($c['id'])) ?>">
                            <img src="<?= e(img_campeao($c['id'])) ?>" alt="" width="80" height="80" loading="lazy">
                            <span class="draft__nome"><?= e($c['nome']) ?></span>
                        </button>
                    </li>
                <?php endforeach; ?>
                <li class="draft__vazio" data-vazio hidden>Nenhum campeão encontrado com esse filtro.</li>
            </ul>

            <div class="draft__confirmar">
                <p class="form-matchup__erro" role="alert" data-erro>Escolha o seu campeão e o oponente.</p>
                <button class="botao draft__botao" type="submit">Ver comparativo</button>
            </div>
        </div>

        <?php componente('draft-lado', [
            'nome' => 'oponente',
            'rotulo' => 'Oponente',
            'lado' => 'vermelho',
            'selecionado' => $oponenteInicial,
        ]); ?>
    </form>
</section>

<?php require RAIZ . '/includes/footer.php'; ?>
