<?php
/**
 * Itens usados nas builds (IDs e nomes do Data Dragon, pt_BR).
 * 'perfis' define quais itens fazem sentido para cada estilo de campeão;
 * 'perfil_campeao' liga cada campeão a um perfil.
 */

return [
    'itens' => [
        3031 => ['nome' => 'Gume do Infinito', 'custo' => 3500],
        3046 => ['nome' => 'Dançarina Fantasma', 'custo' => 2650],
        3087 => ['nome' => 'Faca de Statikk', 'custo' => 3000],
        3153 => ['nome' => 'Espada do Rei Destruído', 'custo' => 3200],
        6672 => ['nome' => 'Mata-Cráquens', 'custo' => 3000],
        3094 => ['nome' => 'Canhão Fumegante', 'custo' => 2650],
        3036 => ['nome' => 'Lembranças do Lorde Dominik', 'custo' => 3300],
        3006 => ['nome' => 'Grevas do Berserker', 'custo' => 1100],
        6655 => ['nome' => 'Eco de Luden', 'custo' => 2750],
        3157 => ['nome' => 'Ampulheta de Zhonya', 'custo' => 3250],
        3089 => ['nome' => 'Capuz da Morte de Rabadon', 'custo' => 3500],
        3135 => ['nome' => 'Cajado do Vazio', 'custo' => 3000],
        6653 => ['nome' => 'Tormento de Liandry', 'custo' => 3000],
        3165 => ['nome' => 'Morellonomicon', 'custo' => 2850],
        4645 => ['nome' => 'Chama Sombria', 'custo' => 3200],
        3102 => ['nome' => 'Véu da Banshee', 'custo' => 3000],
        3020 => ['nome' => 'Sapatos do Feiticeiro', 'custo' => 1100],
        3142 => ['nome' => 'Lâmina Fantasma de Youmuu', 'custo' => 2800],
        6692 => ['nome' => 'Eclipse', 'custo' => 2900],
        3814 => ['nome' => 'Limiar da Noite', 'custo' => 3000],
        6333 => ['nome' => 'Dança da Morte', 'custo' => 3300],
        3071 => ['nome' => 'Cutelo Negro', 'custo' => 3000],
        3078 => ['nome' => 'Força da Trindade', 'custo' => 3333],
        3053 => ['nome' => 'Sinal de Sterak', 'custo' => 3200],
        3074 => ['nome' => 'Hidra Raivosa', 'custo' => 3300],
        3748 => ['nome' => 'Hidra Titânica', 'custo' => 3300],
        6610 => ['nome' => 'Céu Dividido', 'custo' => 3100],
        6631 => ['nome' => 'Quebrapassos', 'custo' => 3300],
        3065 => ['nome' => 'Semblante Espiritual', 'custo' => 2700],
        3075 => ['nome' => 'Armadura de Espinhos', 'custo' => 2450],
        3143 => ['nome' => 'Presságio de Randuin', 'custo' => 2700],
        3110 => ['nome' => 'Coração Congelado', 'custo' => 2500],
        3047 => ['nome' => 'Botas Galvanizadas de Aço', 'custo' => 1200],
        3111 => ['nome' => 'Passos de Mercúrio', 'custo' => 1250],
        3190 => ['nome' => 'Medalhão dos Solari de Ferro', 'custo' => 2200],
        3109 => ['nome' => 'Juramento do Cavaleiro', 'custo' => 2300],
        3107 => ['nome' => 'Redenção', 'custo' => 2300],
        3504 => ['nome' => 'Turíbulo Ardente', 'custo' => 2200],
        3009 => ['nome' => 'Botas da Rapidez', 'custo' => 1000],
    ],

    // A ordem importa: os três primeiros itens + botas formam a build padrão.
    'perfis' => [
        'critico'    => ['botas' => 3006, 'itens' => [3031, 3087, 3046, 3036, 3153, 6672, 3094, 6333, 3053]],
        'mago'       => ['botas' => 3020, 'itens' => [6655, 3157, 3089, 3135, 6653, 4645, 3165, 3102]],
        'letalidade' => ['botas' => 3047, 'itens' => [3142, 6692, 3814, 6333, 3036, 3071, 3053]],
        'lutador'    => ['botas' => 3047, 'itens' => [3071, 3053, 6333, 3078, 6610, 3074, 6631, 3065, 3075]],
        'suporte'    => ['botas' => 3111, 'itens' => [3190, 3109, 3107, 3075, 3110, 3143, 3504]],
    ],

    'perfil_campeao' => [
        'Ahri' => 'mago', 'Lux' => 'mago',
        'Zed' => 'letalidade',
        'Yasuo' => 'critico', 'Yone' => 'critico', 'Jinx' => 'critico', 'Caitlyn' => 'critico',
        'Darius' => 'lutador', 'Garen' => 'lutador', 'Sett' => 'lutador', 'LeeSin' => 'lutador',
        'Thresh' => 'suporte',
    ],
];
