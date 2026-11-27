<?php
/**
 * Inserir (sem ?id) e editar (com ?id=) usuário do painel, com upload de foto (Etapa 3).
 * Na edição, a senha só muda se o campo for preenchido, e a foto pode ser trocada ou removida.
 */
require_once __DIR__ . '/../includes/config.php';
require_once RAIZ . '/includes/auth.php';
$logado = exigir_login();

$id = (int) ($_GET['id'] ?? 0);
$editando = $id > 0;
$usuario = $editando ? buscar_usuario($id) : null;

if ($editando && !$usuario) {
    aviso('erro', 'Usuário não encontrado.');
    redirecionar('admin/usuarios.php');
}

$dados = [
    'nome' => $usuario['nome'] ?? '',
    'email' => $usuario['email'] ?? '',
];
$erros = [];

if (eh_post()) {
    conferir_csrf();
    $dados['nome'] = trim((string) ($_POST['nome'] ?? ''));
    $dados['email'] = trim((string) ($_POST['email'] ?? ''));
    $senha = (string) ($_POST['senha'] ?? '');
    $confirmacao = (string) ($_POST['senha_confirmacao'] ?? '');
    $removerFoto = !empty($_POST['remover_foto']);

    if (mb_strlen($dados['nome']) < 3 || mb_strlen($dados['nome']) > 100) {
        $erros['nome'] = 'Informe o nome com 3 a 100 caracteres.';
    }
    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($dados['email']) > 150) {
        $erros['email'] = 'Informe um e-mail válido.';
    } elseif (email_em_uso($dados['email'], $id)) {
        $erros['email'] = 'Já existe um usuário com este e-mail.';
    }
    if (!$editando || $senha !== '') {
        if (mb_strlen($senha) < 6) {
            $erros['senha'] = 'A senha precisa ter pelo menos 6 caracteres.';
        } elseif ($senha !== $confirmacao) {
            $erros['senha_confirmacao'] = 'A confirmação não é igual à senha.';
        }
    }

    // A foto só é gravada no disco se o resto do formulário estiver certo.
    $novaFoto = null;
    if (!$erros) {
        try {
            $novaFoto = salvar_foto('foto');
        } catch (InvalidArgumentException $erro) {
            $erros['foto'] = $erro->getMessage();
        }
    }

    if (!$erros) {
        $fotoAntiga = $usuario['foto'] ?? null;
        $foto = $novaFoto ?? ($removerFoto ? null : $fotoAntiga);

        try {
            if ($editando) {
                $campos = 'nome = ?, email = ?, foto = ?';
                $valores = [$dados['nome'], $dados['email'], $foto];
                if ($senha !== '') {
                    $campos .= ', senha = ?';
                    $valores[] = password_hash($senha, PASSWORD_DEFAULT);
                }
                $valores[] = $id;
                db()->prepare("UPDATE usuarios SET $campos WHERE id = ?")->execute($valores);
            } else {
                db()->prepare('INSERT INTO usuarios (nome, email, senha, foto) VALUES (?, ?, ?, ?)')
                    ->execute([$dados['nome'], $dados['email'], password_hash($senha, PASSWORD_DEFAULT), $foto]);
            }
        } catch (PDOException $erro) {
            apagar_foto($novaFoto); // não deixa arquivo órfão se o banco recusar
            throw $erro;
        }

        // A foto antiga sai do disco quando foi trocada ou removida.
        if ($fotoAntiga && $fotoAntiga !== $foto) {
            apagar_foto($fotoAntiga);
        }

        aviso('sucesso', $editando ? 'Dados de ' . $dados['nome'] . ' atualizados.' : $dados['nome'] . ' foi cadastrado.');
        redirecionar('admin/usuarios.php');
    }
}

$fotoAtual = $usuario ? foto_usuario($usuario) : null;
$ehVoce = $editando && $id === (int) $logado['id'];

$titulo = $editando ? 'Editar usuário' : 'Novo usuário';
$paginaAdmin = 'usuarios';
require RAIZ . '/includes/admin-topo.php';

/** Atributos de erro de um campo: aria-invalid e ligação com a mensagem. */
$invalido = fn(string $campo) => isset($erros[$campo]) ? 'aria-invalid="true" aria-describedby="erro-' . $campo . '"' : '';
$mensagem = fn(string $campo) => isset($erros[$campo])
    ? '<p class="form__erro" id="erro-' . $campo . '">' . e($erros[$campo]) . '</p>' : '';
?>

<header class="admin__cabecalho">
    <div>
        <p class="admin__sobretitulo"><a href="<?= url('admin/usuarios.php') ?>">Usuários</a></p>
        <h1><?= $editando ? ($ehVoce ? 'Editar meu perfil' : 'Editar ' . e($usuario['nome'])) : 'Novo usuário' ?></h1>
    </div>
</header>

<?php if ($erros): ?>
    <p class="aviso aviso--erro" role="alert">Corrija os campos destacados abaixo.</p>
<?php endif; ?>

<form class="painel form form-usuario" action="" method="post" enctype="multipart/form-data" novalidate>
    <?= campo_csrf() ?>

    <fieldset class="form-usuario__foto">
        <legend>Foto</legend>
        <div class="form-usuario__previa">
            <?php if ($fotoAtual): ?>
                <img class="avatar avatar--grande" id="previa-foto" src="<?= e($fotoAtual) ?>" alt="Foto atual" width="96" height="96">
            <?php else: ?>
                <span class="avatar avatar--grande avatar--iniciais" id="previa-foto" aria-hidden="true"><?= e(iniciais($dados['nome'] ?: '?')) ?></span>
            <?php endif; ?>
        </div>
        <div class="form__campo">
            <label for="foto"><?= $fotoAtual ? 'Trocar foto' : 'Enviar foto' ?> <span class="texto-pequeno">(opcional)</span></label>
            <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp,image/gif" <?= $invalido('foto') ?>>
            <p class="texto-pequeno">JPG, PNG, WEBP ou GIF, até 2 MB.</p>
            <?= $mensagem('foto') ?>
        </div>
        <?php if ($fotoAtual): ?>
            <label class="form__check">
                <input type="checkbox" name="remover_foto" value="1"> Remover a foto atual
            </label>
        <?php endif; ?>
    </fieldset>

    <div class="form__campo">
        <label for="nome">Nome</label>
        <input id="nome" name="nome" type="text" maxlength="100" value="<?= e($dados['nome']) ?>" required <?= $invalido('nome') ?>>
        <?= $mensagem('nome') ?>
    </div>

    <div class="form__campo">
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" maxlength="150" autocomplete="off" value="<?= e($dados['email']) ?>" required <?= $invalido('email') ?>>
        <?= $mensagem('email') ?>
    </div>

    <div class="form__dupla">
        <div class="form__campo">
            <label for="senha"><?= $editando ? 'Nova senha' : 'Senha' ?></label>
            <input id="senha" name="senha" type="password" minlength="6" autocomplete="new-password" <?= $editando ? '' : 'required' ?> <?= $invalido('senha') ?>>
            <?php if ($editando): ?><p class="texto-pequeno">Deixe em branco para manter a senha atual.</p><?php endif; ?>
            <?= $mensagem('senha') ?>
        </div>
        <div class="form__campo">
            <label for="senha_confirmacao">Confirmar senha</label>
            <input id="senha_confirmacao" name="senha_confirmacao" type="password" autocomplete="new-password" <?= $invalido('senha_confirmacao') ?>>
            <?= $mensagem('senha_confirmacao') ?>
        </div>
    </div>

    <div class="form__botoes">
        <button class="botao" type="submit"><?= $editando ? 'Salvar alterações' : 'Cadastrar usuário' ?></button>
        <a class="botao botao--contorno" href="<?= url('admin/usuarios.php') ?>">Cancelar</a>
    </div>
</form>

<script>
// Prévia da foto escolhida antes de enviar.
document.getElementById('foto').addEventListener('change', function () {
    const arquivo = this.files[0];
    const atual = document.getElementById('previa-foto');
    if (!arquivo || !arquivo.type.startsWith('image/')) return;
    const img = document.createElement('img');
    img.className = 'avatar avatar--grande';
    img.id = 'previa-foto';
    img.alt = 'Prévia da nova foto';
    img.width = img.height = 96;
    img.src = URL.createObjectURL(arquivo);
    atual.replaceWith(img);
});
</script>

<?php require RAIZ . '/includes/admin-rodape.php'; ?>
