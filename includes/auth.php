<?php
/**
 * Sessão, login e proteção da área administrativa (Etapas 2 e 3).
 * Toda página de admin/ inclui este arquivo depois do config.php.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'path' => BASE_URL . '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('duelo_admin');
    session_start();
}

/* ---------- Login ---------- */

/** Confere e-mail e senha na tabela usuarios. Devolve o usuário ou null. */
function autenticar(string $email, string $senha): ?array
{
    $consulta = db()->prepare('SELECT * FROM usuarios WHERE email = ?');
    $consulta->execute([$email]);
    $usuario = $consulta->fetch();

    if (!$usuario || !password_verify($senha, $usuario['senha'])) {
        return null;
    }
    return $usuario;
}

function entrar(array $usuario): void
{
    // Novo id de sessão a cada login evita que alguém reaproveite uma sessão anterior.
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int) $usuario['id'];
}

function sair(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/**
 * Usuário logado, lido do banco a cada página: se ele for excluído ou tiver
 * o nome trocado, a mudança aparece na hora.
 */
function usuario_logado(): ?array
{
    static $usuario = false;
    if ($usuario !== false) {
        return $usuario;
    }
    $usuario = isset($_SESSION['usuario_id']) ? buscar_usuario((int) $_SESSION['usuario_id']) : null;
    return $usuario;
}

/** Bloqueia a página para quem não está logado. */
function exigir_login(): array
{
    $usuario = usuario_logado();
    if ($usuario === null) {
        unset($_SESSION['usuario_id']);
        aviso('erro', 'Entre com seu e-mail e senha para acessar o painel.');
        redirecionar('admin/login.php');
    }
    return $usuario;
}

/* ---------- Usuários ---------- */

function buscar_usuario(int $id): ?array
{
    $consulta = db()->prepare('SELECT * FROM usuarios WHERE id = ?');
    $consulta->execute([$id]);
    return $consulta->fetch() ?: null;
}

function email_em_uso(string $email, int $ignorarId = 0): bool
{
    $consulta = db()->prepare('SELECT COUNT(*) FROM usuarios WHERE email = ? AND id <> ?');
    $consulta->execute([$email, $ignorarId]);
    return (int) $consulta->fetchColumn() > 0;
}

/** URL da foto do usuário, ou null se ele não tiver foto. */
function foto_usuario(array $usuario): ?string
{
    $foto = $usuario['foto'] ?? '';
    return $foto !== '' && is_file(RAIZ . '/' . $foto) ? url($foto) : null;
}

/** Iniciais para o avatar de quem não tem foto: "Éverton Lopes" → "ÉL". */
function iniciais(string $nome): string
{
    $partes = preg_split('/\s+/u', trim($nome)) ?: [''];
    $letras = mb_substr($partes[0], 0, 1);
    if (count($partes) > 1) {
        $letras .= mb_substr(end($partes), 0, 1);
    }
    return mb_strtoupper($letras);
}

/**
 * Valida e salva a foto enviada no campo $campo.
 * Devolve o caminho relativo salvo, null se nenhum arquivo foi enviado,
 * ou lança InvalidArgumentException com a mensagem para o usuário.
 */
function salvar_foto(string $campo): ?string
{
    $arquivo = $_FILES[$campo] ?? null;
    if (!$arquivo || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (in_array($arquivo['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
        || $arquivo['size'] > FOTO_TAMANHO_MAX) {
        throw new InvalidArgumentException('A foto deve ter no máximo 2 MB.');
    }
    if ($arquivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($arquivo['tmp_name'])) {
        throw new InvalidArgumentException('Não foi possível receber a foto. Tente de novo.');
    }

    // O tipo é conferido pelo conteúdo do arquivo, não pela extensão do nome.
    $extensoes = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    $info = @getimagesize($arquivo['tmp_name']);
    if ($info === false || !isset($extensoes[$info[2]])) {
        throw new InvalidArgumentException('Envie uma imagem JPG, PNG, WEBP ou GIF.');
    }

    $pasta = RAIZ . '/' . FOTO_PASTA;
    if (!is_dir($pasta)) {
        mkdir($pasta, 0775, true);
    }
    // Nome aleatório: não sobrescreve outra foto nem expõe o nome original.
    $nome = bin2hex(random_bytes(12)) . '.' . $extensoes[$info[2]];
    if (!move_uploaded_file($arquivo['tmp_name'], $pasta . '/' . $nome)) {
        throw new InvalidArgumentException('Não foi possível salvar a foto no servidor.');
    }
    return FOTO_PASTA . '/' . $nome;
}

/** Apaga do disco uma foto salva por salvar_foto(). */
function apagar_foto(?string $caminho): void
{
    if (!$caminho) {
        return;
    }
    // Só apaga dentro da pasta de fotos, mesmo que o banco tenha um caminho estranho.
    $arquivo = realpath(RAIZ . '/' . $caminho);
    $pasta = realpath(RAIZ . '/' . FOTO_PASTA);
    if ($arquivo && $pasta && str_starts_with($arquivo, $pasta . DIRECTORY_SEPARATOR)) {
        unlink($arquivo);
    }
}

/* ---------- Formulários: proteção CSRF, avisos e redirecionamento ---------- */

function token_csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(token_csrf()) . '">';
}

/** Recusa POST sem o token da sessão (formulário enviado de outro site). */
function conferir_csrf(): void
{
    if (!hash_equals(token_csrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Formulário expirado. Volte, recarregue a página e tente de novo.');
    }
}

/** Guarda um aviso para mostrar na próxima página (depois de um redirecionamento). */
function aviso(string $tipo, string $texto): void
{
    $_SESSION['aviso'] = ['tipo' => $tipo, 'texto' => $texto];
}

function pegar_aviso(): ?array
{
    $aviso = $_SESSION['aviso'] ?? null;
    unset($_SESSION['aviso']);
    return $aviso;
}

function redirecionar(string $caminho): never
{
    header('Location: ' . url($caminho));
    exit;
}

function eh_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}
