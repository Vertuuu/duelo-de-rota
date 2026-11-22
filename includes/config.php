<?php
/**
 * Configurações gerais do site.
 * Todas as páginas incluem este arquivo primeiro (require_once).
 * Para trocar o patch, o nome do site ou o banco, altere só aqui.
 */

define('SITE_NOME', 'Duelo de Rota');
define('SITE_DESCRICAO', 'Win rate de matchups, builds e guias de League of Legends.');

// Patch exibido no site e versão do Data Dragon (CDN oficial da Riot com imagens dos campeões e itens).
define('PATCH_ATUAL', '16.23');
define('DDRAGON_VERSAO', '16.23.1');
define('DDRAGON_URL', 'https://ddragon.leagueoflegends.com/cdn/' . DDRAGON_VERSAO . '/img');

// Banco de dados MySQL do XAMPP (usado a partir da Etapa 2).
define('DB_HOST', 'localhost');
define('DB_USUARIO', 'root');
define('DB_SENHA', '');
define('DB_NOME', 'duelo_de_rota');

// Pasta raiz do projeto no disco e na URL.
// Funciona em http://localhost/duelo-de-rota/ e em qualquer outra subpasta do htdocs.
define('RAIZ', dirname(__DIR__));
$raizWeb = str_replace('\\', '/', RAIZ);
$docRoot = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
define('BASE_URL', $docRoot !== '' && stripos($raizWeb, $docRoot) === 0
    ? rtrim(substr($raizWeb, strlen($docRoot)), '/')
    : '');

require_once __DIR__ . '/funcoes.php';
