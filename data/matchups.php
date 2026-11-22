<?php
/**
 * Matchups em destaque e dicas escritas à mão para alguns confrontos.
 * As demais combinações têm números gerados por funcoes.php (dados simulados da Etapa 1).
 * Na Etapa 4 estes dados passam para a tabela `matchups`.
 */

return [
    'destaques' => [
        ['campeao' => 'Ahri', 'oponente' => 'Zed', 'rota' => 'meio'],
        ['campeao' => 'Darius', 'oponente' => 'Garen', 'rota' => 'topo'],
        ['campeao' => 'Yasuo', 'oponente' => 'Yone', 'rota' => 'meio'],
        ['campeao' => 'Jinx', 'oponente' => 'Caitlyn', 'rota' => 'atirador'],
    ],

    // Chave: "Campeao|Oponente". Dicas do ponto de vista do primeiro campeão.
    'dicas' => [
        'Ahri|Zed' => [
            'Guarde o Encanto (E) para quando o Zed avançar até você com a sombra. Se ele chegar sem ser encantado, você perde a troca.',
            'Compre a Ampulheta de Zhonya cedo: ela anula a Marca da Morte (R) inteira se você ativar logo após a marca aparecer.',
            'Até o nível 6 a rota é sua. Empurre a onda e use a vantagem para ajudar a selva.',
        ],
        'Darius|Garen' => [
            'Não troque quando o Garen tiver o Q pronto: o silêncio impede você de usar o Q para curar.',
            'Sua força está nas trocas longas. Acerte a borda do Q e continue atacando para acumular o sangramento.',
            'Cuidado com a ultimate do Garen quando estiver com pouca vida: ela executa e causa dano verdadeiro.',
        ],
    ],
];
