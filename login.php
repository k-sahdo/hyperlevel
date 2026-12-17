<?php
require 'includes/auth.php';
require 'includes/conexao.php';

if (isset($_SESSION['usuario_id'])) {
    header("Location: jogos.php");
    exit;
}

$erro = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha   = $_POST['senha'] ?? '';

    if ($usuario === '' || $senha === '') {
        $erro = 'Preencha usuário e senha.';
    } else {
        $stmt = $conn->prepare("SELECT id, usuario, senha FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $dados = $stmt->get_result()->fetch_assoc();

        // password_verify compara a senha digitada com a criptografada do banco
        if ($dados && password_verify($senha, $dados['senha'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id']   = $dados['id'];
            $_SESSION['usuario_nome'] = $dados['usuario'];
            header("Location: jogos.php");
            exit;
        }
        $erro = 'Usuário ou senha inválidos.';
    }
}

$tituloPagina = 'Entrar';
$paginaAtual  = 'login';
require 'includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-4">
    <div class="card card-hl p-4">
      <h1 class="titulo-pagina h3 mb-4 text-center">Entrar</h1>

      <?php if ($erro): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($erro) ?></div>
      <?php endif; ?>
      <?php if (isset($_GET['saiu'])): ?>
        <div class="alert alert-info py-2">Você saiu da sua conta.</div>
      <?php endif; ?>

      <form method="post" class="needs-validation" novalidate>
        <div class="mb-3">
          <label for="usuario" class="form-label">Usuário</label>
          <input type="text" class="form-control" id="usuario" name="usuario" required
                 value="<?= htmlspecialchars($usuario) ?>">
          <div class="invalid-feedback">Informe seu usuário.</div>
        </div>
        <div class="mb-4">
          <label for="senha" class="form-label">Senha</label>
          <input type="password" class="form-control" id="senha" name="senha" required>
          <div class="invalid-feedback">Informe sua senha.</div>
        </div>
        <button type="submit" class="btn btn-hl w-100">Entrar</button>
      </form>

      <p class="text-center mt-3 mb-0">Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </div>
  </div>
</div>

<?php require 'includes/footer.php'; ?>