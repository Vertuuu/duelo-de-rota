<?php
/**
 * Conexão com o MySQL via PDO (Etapa 2).
 * A conexão só é aberta na primeira chamada de db(), então as páginas públicas
 * que ainda leem de data/ continuam funcionando mesmo com o MySQL desligado.
 */

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NOME . ';charset=utf8mb4',
            DB_USUARIO,
            DB_SENHA,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    } catch (PDOException $erro) {
        http_response_code(500);
        // Mensagem amigável: o detalhe técnico fica só no log do Apache.
        error_log('Falha ao conectar no MySQL: ' . $erro->getMessage());
        exit('<p style="font-family:sans-serif;padding:24px">Não foi possível conectar ao banco de dados. '
            . 'Confira se o MySQL está ligado no XAMPP e se <code>database/schema.sql</code> foi importado.</p>');
    }

    return $pdo;
}
