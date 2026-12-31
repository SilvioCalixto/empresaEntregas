<?php
// Layout compartilhado: abertura do documento e <head>.
// Antes de incluir, a tela define:
//   $titulo   título da aba (obrigatório)
//   $base     prefixo até a raiz do projeto ('' no index, '../../' nas telas)
//   $cssExtra caminho de um CSS específico da tela, relativo à raiz (opcional)
$base = $base ?? '';
?>
<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo ?? 'CargoTech', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
<?php if (!empty($cssExtra)) { ?>
    <link rel="stylesheet" href="<?= $base . htmlspecialchars($cssExtra, ENT_QUOTES, 'UTF-8') ?>">
<?php } ?>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet"/>
    <link rel="shortcut icon" href="<?= $base ?>img/favicon.png" type="image/x-icon">
  </head>
  <body>
