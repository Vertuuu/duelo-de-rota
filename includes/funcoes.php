<?php
/**
 * Funções auxiliares usadas por todas as páginas.
 * Concentrar a lógica aqui deixa as páginas só com o HTML.
 */

/** Escapa texto para exibir com segurança no HTML. */
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/** Monta um link a partir da raiz do projeto: url('campeoes.php'). */
function url(string $caminho = ''): string
{
    return BASE_URL . '/' . ltrim($caminho, '/');
}

/** Caminho de um arquivo em assets/. */
function asset(string $caminho): string
{
    $caminho = 'assets/' . ltrim($caminho, '/');
    // ?v=data de modificação: o navegador baixa de novo o CSS/JS sempre que o arquivo muda.
    $arquivo = RAIZ . '/' . $caminho;
    $versao = is_file($arquivo) ? '?v=' . filemtime($arquivo) : '';
    return url($caminho) . $versao;
}

/**
 * Inclui um componente de components/ passando variáveis para ele.
 * Ex.: componente('card-campeao', ['campeao' => $c]);
 */
function componente(string $componente, array $dados = []): void
{
    // O caminho é montado antes do extract() para que uma variável $componente
    // passada em $dados não troque o arquivo incluído.
    $arquivoDoComponente = RAIZ . '/components/' . $componente . '.php';
    extract($dados, EXTR_SKIP);
    include $arquivoDoComponente;
}

/* ---------- Imagens do Data Dragon ---------- */

function img_campeao(string $id): string
{
    return DDRAGON_URL . '/champion/' . rawurlencode($id) . '.png';
}

/** Arte de fundo (splash) do campeão. Fica fora da pasta versionada do Data Dragon. */
function img_splash(string $id): string
{
    return 'https://ddragon.leagueoflegends.com/cdn/img/champion/splash/' . rawurlencode($id) . '_0.jpg';
}

/**
 * Arte de fundo de cada lado do placar no comparativo.
 * Hoje é sempre a splash padrão do campeão. Na Etapa 4 passa a ser configurável
 * pelo painel (lida do banco); como as páginas só chamam esta função, nada mais muda.
 */
function fundo_comparativo(string $idCampeao): string
{
    return img_splash($idCampeao);
}

function img_habilidade(string $arquivo): string
{
    return DDRAGON_URL . '/spell/' . rawurlencode($arquivo);
}

function img_passiva(string $arquivo): string
{
    return DDRAGON_URL . '/passive/' . rawurlencode($arquivo);
}

function img_item(int $id): string
{
    return DDRAGON_URL . '/item/' . $id . '.png';
}

/* ---------- Acesso aos dados (na Etapa 4 estas funções passam a consultar o MySQL) ---------- */

function campeoes(): array
{
    static $lista = null;
    return $lista ??= require RAIZ . '/data/campeoes.php';
}

function campeao(?string $id): ?array
{
    return campeoes()[$id ?? ''] ?? null;
}

function dados_itens(): array
{
    static $dados = null;
    return $dados ??= require RAIZ . '/data/itens.php';
}

function item(int $id): array
{
    return ['id' => $id] + dados_itens()['itens'][$id];
}

function guias(): array
{
    static $lista = null;
    return $lista ??= require RAIZ . '/data/guias.php';
}

function guia(?string $slug): ?array
{
    return guias()[$slug ?? ''] ?? null;
}

function dados_matchups(): array
{
    static $dados = null;
    return $dados ??= require RAIZ . '/data/matchups.php';
}

/** Rotas do jogo com o nome exibido no site. */
function rotas(): array
{
    return [
        'topo' => 'Topo',
        'selva' => 'Selva',
        'meio' => 'Meio',
        'atirador' => 'Atirador',
        'suporte' => 'Suporte',
    ];
}

function nome_rota(string $rota): string
{
    return rotas()[$rota] ?? ucfirst($rota);
}

/** Lista de classes presentes no catálogo, sem repetição. */
function classes(): array
{
    $todas = [];
    foreach (campeoes() as $c) {
        $todas = array_merge($todas, $c['classes']);
    }
    $todas = array_unique($todas);
    sort($todas);
    return $todas;
}

function nome_dificuldade(int $nivel): string
{
    return [1 => 'Fácil', 2 => 'Média', 3 => 'Difícil'][$nivel] ?? 'Média';
}

/** Build padrão: três primeiros itens do perfil + botas. */
function build_padrao(string $idCampeao): array
{
    $dados = dados_itens();
    $perfil = $dados['perfis'][$dados['perfil_campeao'][$idCampeao] ?? 'lutador'];
    $ids = array_slice($perfil['itens'], 0, 3);
    $ids[] = $perfil['botas'];
    return array_map('item', $ids);
}

/**
 * Estatísticas da matchup (simuladas na Etapa 1).
 * Os números são gerados a partir dos nomes, então a mesma matchup sempre mostra
 * os mesmos valores, e A x B é o espelho de B x A.
 */
function matchup(string $a, string $b): array
{
    $par = [$a, $b];
    sort($par);
    mt_srand(crc32(implode('|', $par)));
    $taxaPrimeiro = mt_rand(4420, 5580) / 100;
    $jogos = mt_rand(1800, 24000);
    $taxa = $par[0] === $a ? $taxaPrimeiro : round(100 - $taxaPrimeiro, 2);

    mt_srand(crc32($a . '>' . $b));
    $dados = dados_itens();
    $perfil = $dados['perfis'][$dados['perfil_campeao'][$a] ?? 'lutador'];
    $pool = $perfil['itens'];

    $populares = [];
    foreach (array_slice($pool, 0, 5) as $i => $id) {
        $populares[] = item($id) + [
            'escolha' => round(max(8, 72 - $i * 13 - mt_rand(0, 6)), 1),
            'vitoria' => mt_rand(4600, 5500) / 100,
        ];
    }

    $melhores = [];
    foreach ($pool as $id) {
        $melhores[] = item($id) + [
            'vitoria' => mt_rand(4800, 5900) / 100,
            'jogos' => mt_rand(300, (int) ($jogos * 0.6)),
        ];
    }
    usort($melhores, fn($x, $y) => $y['vitoria'] <=> $x['vitoria']);

    $diferenca = $taxa - 50;
    $dificuldade = $diferenca > 2 ? 1 : ($diferenca < -2 ? 3 : 2);

    $chave = $a . '|' . $b;
    $dicas = dados_matchups()['dicas'][$chave] ?? dicas_genericas($a, $b);

    mt_srand();
    return [
        'campeao' => $a,
        'oponente' => $b,
        'vitoria' => $taxa,
        'jogos' => $jogos,
        'dificuldade' => $dificuldade,
        'populares' => $populares,
        'melhores' => array_slice($melhores, 0, 5),
        'dicas' => $dicas,
    ];
}

/** Dicas montadas a partir da classe do oponente, para matchups sem texto próprio. */
function dicas_genericas(string $a, string $b): array
{
    $voce = campeao($a);
    $ele = campeao($b);
    $porClasse = [
        'Assassino' => $ele['nome'] . ' quer uma única troca decisiva. Fique perto da sua torre quando ele tiver a ultimate pronta.',
        'Mago' => $ele['nome'] . ' cutuca de longe. Ande pelos lados da onda para desviar das habilidades e entre quando ele errar.',
        'Lutador' => $ele['nome'] . ' vence trocas longas. Prefira trocas curtas e saia antes que ele acumule dano.',
        'Tanque' => $ele['nome'] . ' aguenta muito dano. Ganhe a rota em ouro e experiência em vez de tentar abatê-lo cedo.',
        'Atirador' => $ele['nome'] . ' depende do dano por ataque básico. Puna quando ele se aproximar para pegar um minion.',
        'Suporte' => $ele['nome'] . ' cria as jogadas da dupla. Fique atrás dos minions para não ser pego pelo controle de grupo.',
    ];
    return [
        $porClasse[$ele['classes'][0]] ?? $porClasse['Lutador'],
        'Compare os cooldowns abaixo: a janela para trocar abre logo depois que ' . $ele['nome'] . ' usa a habilidade principal.',
        $voce['como_jogar'],
    ];
}

/** Melhores e piores matchups de um campeão contra os outros do catálogo. */
function matchups_do_campeao(string $id, int $quantidade = 3): array
{
    $lista = [];
    foreach (campeoes() as $outro) {
        if ($outro['id'] !== $id) {
            $m = matchup($id, $outro['id']);
            $lista[] = ['oponente' => $outro, 'vitoria' => $m['vitoria']];
        }
    }
    usort($lista, fn($x, $y) => $y['vitoria'] <=> $x['vitoria']);
    return [
        'melhores' => array_slice($lista, 0, $quantidade),
        'piores' => array_reverse(array_slice($lista, -$quantidade)),
    ];
}

/** Formata número no padrão brasileiro: 51,32%. */
function porcentagem(float $valor): string
{
    return number_format($valor, 1, ',', '.') . '%';
}

function numero(int $valor): string
{
    return number_format($valor, 0, ',', '.');
}

/** Link para o comparativo de dois campeões. */
function link_comparativo(string $a, string $b, string $rota = ''): string
{
    $params = ['campeao' => $a, 'oponente' => $b];
    if ($rota !== '') {
        $params['rota'] = $rota;
    }
    return url('comparativo.php?' . http_build_query($params));
}
