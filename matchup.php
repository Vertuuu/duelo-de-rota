<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'matchup';
$titulo = 'Escolha a matchup';
$descricao = 'Escolha o seu campeão e o oponente para ver a win rate e as melhores builds do confronto.';
$scripts = ['matchup.js'];

// Permite chegar já com um campeão escolhido (ex.: vindo do perfil do campeão).
$campeaoInicial = campeao($_GET['campeao'] ?? null)['id'] ?? '';
$rotaInicial = array_key_exists($_GET['rota'] ?? '', rotas()) ? $_GET['rota'] : '';

require RAIZ . '/includes/head.php';
require RAIZ . '/includes/header.php';

componente('cabecalho-pagina', [
    'titulo' => 'Quem você vai enfrentar?',
    'texto' => 'Escolha o seu campeão e o do oponente. A rota é opcional e só filtra a lista.',
]);
?>

<section class="container secao">
    <form class="form-matchup" action="<?= url('comparativo.php') ?>" method="get">
        <fieldset class="form-matchup__rotas">
            <legend>Rota</legend>
            <label><input type="radio" name="rota" value="" <?= $rotaInicial === '' ? 'checked' : '' ?>> Todas</label>
            <?php foreach (rotas() as $chave => $nome): ?>
                <label>
                    <input type="radio" name="rota" value="<?= e($chave) ?>" <?= $rotaInicial === $chave ? 'checked' : '' ?>>
                    <?= e($nome) ?>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <div class="form-matchup__duelo">
            <?php componente('seletor-campeao', [
                'nome' => 'campeao',
                'rotulo' => 'Seu campeão',
                'lado' => 'azul',
                'selecionado' => $campeaoInicial,
            ]); ?>

            <span class="form-matchup__versus" aria-hidden="true">x</span>

            <?php componente('seletor-campeao', [
                'nome' => 'oponente',
                'rotulo' => 'Oponente',
                'lado' => 'vermelho',
            ]); ?>
        </div>

        <p class="form-matchup__erro" role="alert" hidden>Escolha dois campeões diferentes.</p>
        <button class="botao" type="submit">Ver comparativo</button>
    </form>
</section>

<?php require RAIZ . '/includes/footer.php'; ?>
