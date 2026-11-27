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
// Quem usa outra senha no MySQL cria includes/config.local.php (fora do git, veja o .example)
// com os próprios define(); os valores abaixo valem só para o que não foi definido lá.
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}
defined('DB_HOST') || define('DB_HOST', 'localhost');
defined('DB_USUARIO') || define('DB_USUARIO', 'root');
defined('DB_SENHA') || define('DB_SENHA', '');
defined('DB_NOME') || define('DB_NOME', 'duelo_de_rota');

// Fotos dos usuários do painel (Etapa 3).
define('FOTO_TAMANHO_MAX', 2 * 1024 * 1024); // 2 MB
define('FOTO_PASTA', 'uploads/usuarios');

// Pasta raiz do projeto no disco e na URL.
// Funciona em http://localhost/duelo-de-rota/ e em qualquer outra subpasta do htdocs.
define('RAIZ', dirname(__DIR__));
$raizWeb = str_replace('\\', '/', RAIZ);
$docRoot = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
define('BASE_URL', $docRoot !== '' && stripos($raizWeb, $docRoot) === 0
    ? rtrim(substr($raizWeb, strlen($docRoot)), '/')
    : '');

require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/conexao.php';
