<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'sobre';
$titulo = 'Sobre e contato';
$descricao = 'Quem faz o ' . SITE_NOME . ', fontes dos dados e formulário de contato.';

$equipe = [
    ['nome' => 'Éverton', 'papel' => 'Front-end e layout'],
    ['nome' => 'Lorenzo Maciel Cardoso', 'papel' => 'Back-end e banco de dados'],
];

$fontes = [
    ['nome' => 'Riot Games, Data Dragon', 'url' => 'https://developer.riotgames.com/docs/lol#data-dragon', 'uso' => 'Nomes, habilidades, recargas e imagens de campeões e itens.'],
    ['nome' => 'Courtesy', 'url' => 'https://courtesy.com.br', 'uso' => 'Principal inspiração de organização e navegação.'],
    ['nome' => 'Mobalytics', 'url' => 'https://mobalytics.gg/lol', 'uso' => 'Referência para perfis de campeão e guias.'],
    ['nome' => 'Shyv', 'url' => 'https://shyv.net/stats', 'uso' => 'Referência para a apresentação de estatísticas.'],
    ['nome' => 'OP.GG', 'url' => 'https://op.gg/', 'uso' => 'Referência para matchups e builds.'],
];

// Formulário de contato. Na Etapa 4 a mensagem passa a ser gravada na tabela `mensagens`.
$campos = ['nome' => '', 'telefone' => '', 'email' => '', 'mensagem' => ''];
$erros = [];
$enviado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($campos as $campo => $_) {
        $campos[$campo] = trim($_POST[$campo] ?? '');
    }
    if ($campos['nome'] === '') {
        $erros['nome'] = 'Informe seu nome.';
    }
    if (strlen(preg_replace('/\D/', '', $campos['telefone'])) < 10) {
        $erros['telefone'] = 'Informe o telefone com DDD.';
    }
    if (!filter_var($campos['email'], FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'Informe um e-mail válido, como nome@exemplo.com.';
    }
    if (mb_strlen($campos['mensagem']) < 10) {
        $erros['mensagem'] = 'Escreva a mensagem com pelo menos 10 caracteres.';
    }
    if (!$erros) {
        $enviado = true;
        $campos = array_map(fn() => '', $campos);
    }
}

require RAIZ . '/includes/head.php';
require RAIZ . '/includes/header.php';

componente('cabecalho-pagina', [
    'titulo' => 'Sobre o ' . SITE_NOME,
    'texto' => 'Um projeto de dois jogadores que queriam responder rápido a uma pergunta: dá para ganhar essa rota?',
]);
?>

<div class="container secao grade-sobre">
    <section aria-labelledby="equipe-titulo">
        <h2 id="equipe-titulo">Equipe</h2>
        <ul class="equipe">
            <?php foreach ($equipe as $pessoa): ?>
                <li>
                    <span class="equipe__inicial" aria-hidden="true"><?= e(mb_substr($pessoa['nome'], 0, 1)) ?></span>
                    <span>
                        <strong><?= e($pessoa['nome']) ?></strong>
                        <small><?= e($pessoa['papel']) ?></small>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>

        <h2 id="fontes-titulo">Fontes e créditos</h2>
        <ul class="fontes" aria-labelledby="fontes-titulo">
            <?php foreach ($fontes as $f): ?>
                <li>
                    <a href="<?= e($f['url']) ?>" target="_blank" rel="noopener"><?= e($f['nome']) ?></a>
                    <span><?= e($f['uso']) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="texto-pequeno">As taxas de vitória exibidas nesta versão são simuladas para fins acadêmicos.</p>
    </section>

    <section id="contato" class="painel" aria-labelledby="contato-titulo">
        <h2 id="contato-titulo">Fale com a gente</h2>
        <p class="painel__nota">Sugestões de matchup, erros nos dados ou ideias de guia.</p>

        <?php if ($enviado): ?>
            <p class="aviso aviso--sucesso" role="status">Mensagem enviada. Respondemos pelo e-mail informado.</p>
        <?php elseif ($erros): ?>
            <p class="aviso aviso--erro" role="alert">Corrija os campos marcados para enviar.</p>
        <?php endif; ?>

        <form class="form" action="<?= url('sobre.php#contato') ?>" method="post" novalidate>
            <?php
            $definicoes = [
                'nome' => ['Nome', 'text', 'name'],
                'telefone' => ['Telefone', 'tel', 'tel'],
                'email' => ['E-mail', 'email', 'email'],
            ];
            foreach ($definicoes as $campo => [$rotulo, $tipo, $auto]): ?>
                <div class="form__campo">
                    <label for="<?= $campo ?>"><?= e($rotulo) ?></label>
                    <input id="<?= $campo ?>" name="<?= $campo ?>" type="<?= $tipo ?>" autocomplete="<?= $auto ?>" required
                           value="<?= e($campos[$campo]) ?>"
                           <?= isset($erros[$campo]) ? 'aria-invalid="true" aria-describedby="erro-' . $campo . '"' : '' ?>>
                    <?php if (isset($erros[$campo])): ?>
                        <span class="form__erro" id="erro-<?= $campo ?>"><?= e($erros[$campo]) ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="form__campo">
                <label for="mensagem">Mensagem</label>
                <textarea id="mensagem" name="mensagem" rows="5" required
                    <?= isset($erros['mensagem']) ? 'aria-invalid="true" aria-describedby="erro-mensagem"' : '' ?>><?= e($campos['mensagem']) ?></textarea>
                <?php if (isset($erros['mensagem'])): ?>
                    <span class="form__erro" id="erro-mensagem"><?= e($erros['mensagem']) ?></span>
                <?php endif; ?>
            </div>

            <button class="botao" type="submit">Enviar mensagem</button>
        </form>
    </section>
</div>

<?php require RAIZ . '/includes/footer.php'; ?>
