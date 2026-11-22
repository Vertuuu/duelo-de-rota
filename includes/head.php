<?php
/**
 * <head> do documento. Cada página define antes de incluir:
 *   $titulo     título da aba (opcional)
 *   $descricao  meta description (opcional)
 *   $estilos    CSS extras em assets/css (opcional, ex.: ['admin.css'])
 *   $classeBody classe do <body> (opcional)
 */
$tituloAba = isset($titulo) ? $titulo . ' | ' . SITE_NOME : SITE_NOME . ' | Matchups de League of Legends';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tituloAba) ?></title>
    <meta name="description" content="<?= e($descricao ?? SITE_DESCRICAO) ?>">
    <link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Saira+Condensed:wght@500;600;700&family=Source+Sans+3:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <?php foreach ($estilos ?? [] as $css): ?>
    <link rel="stylesheet" href="<?= asset('css/' . $css) ?>">
    <?php endforeach; ?>
</head>
<body class="<?= e($classeBody ?? '') ?>">
