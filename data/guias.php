<?php
/**
 * Guias de fundamentos (conteúdo de exemplo da Etapa 1).
 * Na Etapa 4 os guias serão cadastrados e editados pelo painel administrativo (tabela `guias`).
 */

return [
    'controle-de-onda' => [
        'slug' => 'controle-de-onda',
        'titulo' => 'Controle de onda: quando empurrar, congelar ou deixar acumular',
        'categoria' => 'Fase de rota',
        'leitura' => 6,
        'resumo' => 'A posição da onda de minions decide quem pode trocar, quem pode voltar à base e quem fica exposto ao caçador.',
        'corpo' => [
            'Cada onda de minions que chega na rota é um recurso. Quem controla onde ela se encontra controla o ritmo da rota.',
            'Empurrar rápido serve para voltar à base sem perder ouro ou para ajudar outra rota. Congelar perto da sua torre deixa o inimigo longe da proteção dele e exposto ao seu caçador.',
            'Deixar acumular uma onda grande do seu lado prepara um mergulho: quando ela bate na torre inimiga, o oponente precisa escolher entre perder minions ou levar dano.',
            'Na dúvida, olhe para o mapa antes de decidir. Se o caçador inimigo apareceu do outro lado, você tem liberdade para empurrar.',
        ],
    ],
    'trocas-na-rota' => [
        'slug' => 'trocas-na-rota',
        'titulo' => 'Trocas na rota: leia o tempo de recarga do oponente',
        'categoria' => 'Fase de rota',
        'leitura' => 5,
        'resumo' => 'A melhor hora para trocar é logo depois que o inimigo gasta a habilidade principal dele.',
        'corpo' => [
            'Toda matchup tem uma habilidade que decide as trocas. Para o Garen é o Q; para a Ahri, o Encanto.',
            'Quando essa habilidade entra em recarga, você tem uma janela de alguns segundos em que o oponente não consegue responder.',
            'Use a página de comparativo para ver lado a lado os cooldowns dos dois campeões e descobrir quanto tempo dura essa janela em cada nível.',
        ],
    ],
    'visao-e-sentinelas' => [
        'slug' => 'visao-e-sentinelas',
        'titulo' => 'Visão: onde colocar sentinelas em cada fase do jogo',
        'categoria' => 'Mapa',
        'leitura' => 7,
        'resumo' => 'Sentinela boa é a que avisa antes do perigo chegar. Veja os pontos que mais rendem na rota, no meio e no fim de jogo.',
        'corpo' => [
            'No começo do jogo, a sentinela protege você do caçador. Coloque no arbusto do rio ou na entrada da selva do lado em que você está jogando.',
            'No meio do jogo, a visão prepara objetivos. Ilumine a área do dragão ou do Arauto um minuto antes de ele nascer.',
            'No fim do jogo, quem tem visão escolhe onde a luta começa. Ande em grupo e limpe as sentinelas inimigas antes de entrar.',
        ],
    ],
    'como-escolher-itens' => [
        'slug' => 'como-escolher-itens',
        'titulo' => 'Como escolher itens contra o seu oponente',
        'categoria' => 'Itens',
        'leitura' => 8,
        'resumo' => 'O item mais comprado nem sempre é o que mais vence. Entenda a diferença entre popularidade e taxa de vitória.',
        'corpo' => [
            'Na página de comparativo mostramos duas listas: os itens mais construídos naquela matchup e os itens com melhor taxa de vitória.',
            'Os mais construídos mostram o caminho seguro, o que a maioria dos jogadores faz. Os de maior taxa de vitória mostram respostas específicas que funcionam bem contra aquele oponente.',
            'Um item com taxa alta e poucos jogos pode ser sorte. Confira sempre a quantidade de partidas antes de mudar sua build.',
        ],
    ],
];
