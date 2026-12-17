<?php
// Cabeçalho padrão: menu e mensagens de aviso de todas as páginas
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$logado       = isset($_SESSION['usuario_id']);
$tituloPagina = $tituloPagina ?? 'Hyper Level';
$paginaAtual  = $paginaAtual ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($tituloPagina) ?> | Hyper Level</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&family=Rajdhani:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="css/estilo.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-hl">
  <div class="container">
    <a class="navbar-brand" href="<?= $logado ? 'jogos.php' : 'index.html' ?>">
      <i class="bi bi-controller"></i> HYPER <span>LEVEL</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <?php if ($logado): ?>
          <li class="nav-item"><a class="nav-link <?= $paginaAtual === 'jogos' ? 'active' : '' ?>" href="jogos.php">Meus Jogos</a></li>
          <li class="nav-item"><a class="nav-link <?= $paginaAtual === 'novo' ? 'active' : '' ?>" href="jogo_form.php">Novo Jogo</a></li>
          <li class="nav-item"><span class="nav-link text-secondary"><i class="bi bi-person-fill"></i> <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span></li>
          <li class="nav-item"><a class="btn btn-outline-hl btn-sm" href="logout.php">Sair</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="index.html">Início</a></li>
          <li class="nav-item"><a class="nav-link <?= $paginaAtual === 'login' ? 'active' : '' ?>" href="login.php">Entrar</a></li>
          <li class="nav-item"><a class="nav-link <?= $paginaAtual === 'cadastro' ? 'active' : '' ?>" href="cadastro.php">Cadastrar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-4">
<?php if (!empty($_SESSION['msg'])): ?>
  <div class="alert alert-<?= $_SESSION['msg']['tipo'] ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($_SESSION['msg']['texto']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php unset($_SESSION['msg']); ?>
<?php endif; ?>