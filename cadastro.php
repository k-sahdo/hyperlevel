<?php
require 'includes/auth.php';
require 'includes/conexao.php';

// Quem já está logado não precisa se cadastrar
if (isset($_SESSION['usuario_id'])) {
    header("Location: jogos.php");
    exit;
}

$erros = [];
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $senha    = $_POST['senha'] ?? '';
    $confirma = $_POST['confirma'] ?? '';

    // Validação no servidor (a do navegador pode ser burlada)
    if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $usuario)) {
        $erros[] = 'O usuário deve ter de 3 a 20 caracteres (letras, números ou _).';
    }
    if (strlen($senha) < 6) {
        $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
    }
    if ($senha !== $confirma) {
        $erros[] = 'As senhas não conferem.';
    }

    // Verifica se o usuário já existe
    if (!$erros) {
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $erros[] = 'Esse usuário já existe. Escolha outro.';
        }
    }

    // Tudo certo: criptografa a senha e salva
    if (!$erros) {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO usuarios (usuario, senha) VALUES (?, ?)");
        $stmt->bind_param("ss", $usuario, $hash);
        $stmt->execute();

        $_SESSION['msg'] = ['tipo' => 'success', 'texto' => 'Conta criada com sucesso! Faça login para entrar.'];
        header("Location: login.php");
        exit;
    }
}

$tituloPagina = 'Cadastro';
$paginaAtual  = 'cadastro';
require 'includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-4">
    <div class="card card-hl p-4">
      <h1 class="titulo-pagina h3 mb-4 text-center">Criar conta</h1>

      <?php foreach ($erros as $erro): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($erro) ?></div>
      <?php endforeach; ?>

      <form method="post" class="needs-validation" novalidate>
        <div class="mb-3">
          <label for="usuario" class="form-label">Usuário</label>
          <input type="text" class="form-control" id="usuario" name="usuario"
                 required pattern="[A-Za-z0-9_]{3,20}" value="<?= htmlspecialchars($usuario) ?>">
          <div class="invalid-feedback">Use de 3 a 20 caracteres: letras, números ou _.</div>
        </div>
        <div class="mb-3">
          <label for="senha" class="form-label">Senha</label>
          <input type="password" class="form-control" id="senha" name="senha" required minlength="6">
          <div class="invalid-feedback">A senha precisa de pelo menos 6 caracteres.</div>
        </div>
        <div class="mb-4">
          <label for="confirma" class="form-label">Confirmar senha</label>
          <input type="password" class="form-control" id="confirma" name="confirma" required>
          <div class="invalid-feedback">As senhas precisam ser iguais.</div>
        </div>
        <button type="submit" class="btn btn-hl w-100">Cadastrar</button>
      </form>

      <p class="text-center mt-3 mb-0">Já tem conta? <a href="login.php">Entrar</a></p>
    </div>
  </div>
</div>

<?php require 'includes/footer.php'; ?>