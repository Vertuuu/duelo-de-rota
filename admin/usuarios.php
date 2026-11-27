<?php
/**
 * Lista de todos os usuários com acesso ao painel (Etapa 3),
 * com atalhos para inserir, editar e excluir.
 */
require_once __DIR__ . '/../includes/config.php';
require_once RAIZ . '/includes/auth.php';
$logado = exigir_login();

$usuarios = db()->query('SELECT id, nome, email, foto, criado_em FROM usuarios ORDER BY nome')->fetchAll();

$titulo = 'Usuários';
$paginaAdmin = 'usuarios';
require RAIZ . '/includes/admin-topo.php';
?>

<header class="admin__cabecalho">
    <div>
        <p class="admin__sobretitulo">Área administrativa</p>
        <h1>Usuários</h1>
        <p class="painel__nota"><?= numero(count($usuarios)) ?> <?= count($usuarios) === 1 ? 'pessoa tem' : 'pessoas têm' ?> acesso ao painel.</p>
    </div>
    <a class="botao" href="<?= url('admin/usuario.php') ?>">Novo usuário</a>
</header>

<div class="tabela-rolagem">
    <table class="tabela">
        <thead>
            <tr>
                <th scope="col">Usuário</th>
                <th scope="col">E-mail</th>
                <th scope="col">Cadastro</th>
                <th scope="col"><span class="sr-only">Ações</span></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): $foto = foto_usuario($u); $ehVoce = (int) $u['id'] === (int) $logado['id']; ?>
                <tr>
                    <td>
                        <span class="tabela__usuario">
                            <?php if ($foto): ?>
                                <img class="avatar" src="<?= e($foto) ?>" alt="" width="40" height="40">
                            <?php else: ?>
                                <span class="avatar avatar--iniciais" aria-hidden="true"><?= e(iniciais($u['nome'])) ?></span>
                            <?php endif; ?>
                            <strong><?= e($u['nome']) ?></strong>
                            <?php if ($ehVoce): ?><span class="etiqueta">você</span><?php endif; ?>
                        </span>
                    </td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e(date('d/m/Y', strtotime($u['criado_em']))) ?></td>
                    <td>
                        <div class="tabela__acoes">
                            <a class="botao botao--pequeno botao--contorno" href="<?= url('admin/usuario.php?id=' . $u['id']) ?>">
                                Editar<span class="sr-only"> <?= e($u['nome']) ?></span>
                            </a>
                            <?php if (!$ehVoce): ?>
                                <form action="<?= url('admin/usuario-excluir.php') ?>" method="post"
                                      onsubmit="return confirm('Excluir <?= e(addslashes($u['nome'])) ?>? A foto também será apagada.');">
                                    <?= campo_csrf() ?>
                                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                    <button class="botao botao--pequeno botao--perigo" type="submit">
                                        Excluir<span class="sr-only"> <?= e($u['nome']) ?></span>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require RAIZ . '/includes/admin-rodape.php'; ?>
