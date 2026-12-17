<?php
require 'includes/auth.php';
exigeLogin();
require 'includes/conexao.php';

$statusValidos = ['Zerado', 'Jogando', 'Na fila'];
$id    = (int)($_GET['id'] ?? $_POST['id'] ?? 0);   // id > 0 = edição
$erros = [];
$jogo  = ['titulo' => '', 'genero_id' => '', 'nota' => '', 'status' => 'Na fila', 'descricao' => '', 'capa_url' => ''];

// Edição: carrega os dados atuais do jogo para preencher o formulário
if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $conn->prepare("SELECT titulo, genero_id, nota, status, descricao, capa_url FROM jogos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $encontrado = $stmt->get_result()->fetch_assoc();

    if (!$encontrado) {
        $_SESSION['msg'] = ['tipo' => 'danger', 'texto' => 'Jogo não encontrado.'];
        header("Location: jogos.php");
        exit;
    }
    $jogo = $encontrado;
}

// Envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jogo['titulo']    = trim($_POST['titulo'] ?? '');
    $jogo['genero_id'] = (int)($_POST['genero_id'] ?? 0);
    $jogo['nota']      = str_replace(',', '.', trim($_POST['nota'] ?? ''));
    $jogo['status']    = $_POST['status'] ?? '';
    $jogo['descricao'] = trim($_POST['descricao'] ?? '');
    $jogo['capa_url']  = trim($_POST['capa_url'] ?? '');

    // Validações
    if ($jogo['titulo'] === '' || strlen($jogo['titulo']) > 100) {
        $erros[] = 'Informe o título (máximo 100 caracteres).';
    }
    if ($jogo['genero_id'] <= 0) {
        $erros[] = 'Escolha um gênero.';
    }
    if (!is_numeric($jogo['nota']) || $jogo['nota'] < 0 || $jogo['nota'] > 10) {
        $erros[] = 'A nota deve ser um número de 0 a 10.';
    }
    if (!in_array($jogo['status'], $statusValidos, true)) {
        $erros[] = 'Escolha um status válido.';
    }
    if (strlen($jogo['descricao']) > 255) {
        $erros[] = 'A descrição pode ter no máximo 255 caracteres.';
    }
    if ($jogo['capa_url'] !== '' && !filter_var($jogo['capa_url'], FILTER_VALIDATE_URL)) {
        $erros[] = 'O link da capa não é uma URL válida.';
    }

    if (!$erros) {
        // Campos opcionais vazios viram NULL no banco
        $descricao = $jogo['descricao'] === '' ? null : $jogo['descricao'];
        $capa      = $jogo['capa_url'] === '' ? null : $jogo['capa_url'];
        $nota      = (float)$jogo['nota'];

        try {
            if ($id > 0) {
                $stmt = $conn->prepare("UPDATE jogos SET titulo = ?, genero_id = ?, nota = ?, status = ?, descricao = ?, capa_url = ? WHERE id = ?");
                $stmt->bind_param("sidsssi", $jogo['titulo'], $jogo['genero_id'], $nota, $jogo['status'], $descricao, $capa, $id);
                $texto = 'Jogo atualizado com sucesso!';
            } else {
                $stmt = $conn->prepare("INSERT INTO jogos (titulo, genero_id, nota, status, descricao, capa_url) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sidsss", $jogo['titulo'], $jogo['genero_id'], $nota, $jogo['status'], $descricao, $capa);
                $texto = 'Jogo cadastrado com sucesso!';
            }
            $stmt->execute();

            $_SESSION['msg'] = ['tipo' => 'success', 'texto' => $texto];
            header("Location: jogos.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            $erros[] = 'Erro ao salvar no banco de dados. Tente novamente.';
        }
    }
}

$generos = $conn->query("SELECT id, nome FROM generos ORDER BY nome");

$tituloPagina = $id > 0 ? 'Editar jogo' : 'Novo jogo';
$paginaAtual  = $id > 0 ? 'jogos' : 'novo';
require 'includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card card-hl p-4">
      <h1 class="titulo-pagina h3 mb-4"><?= $id > 0 ? 'Editar jogo' : 'Novo jogo' ?></h1>

      <?php foreach ($erros as $erro): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($erro) ?></div>
      <?php endforeach; ?>

      <form method="post" class="needs-validation" novalidate>
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="mb-3">
          <label for="titulo" class="form-label">Título</label>
          <input type="text" class="form-control" id="titulo" name="titulo" required maxlength="100"
                 value="<?= htmlspecialchars($jogo['titulo']) ?>">
          <div class="invalid-feedback">Informe o título do jogo.</div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="genero_id" class="form-label">Gênero</label>
            <select class="form-select" id="genero_id" name="genero_id" required>
              <option value="">Selecione...</option>
              <?php while ($g = $generos->fetch_assoc()): ?>
                <option value="<?= $g['id'] ?>" <?= (int)$jogo['genero_id'] === (int)$g['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($g['nome']) ?>
                </option>
              <?php endwhile; ?>
            </select>
            <div class="invalid-feedback">Escolha um gênero.</div>
          </div>
          <div class="col-md-3 mb-3">
            <label for="nota" class="form-label">Nota (0 a 10)</label>
            <input type="number" class="form-control" id="nota" name="nota" required min="0" max="10" step="0.1"
                   value="<?= htmlspecialchars($jogo['nota']) ?>">
            <div class="invalid-feedback">Nota de 0 a 10.</div>
          </div>
          <div class="col-md-3 mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
              <?php foreach ($statusValidos as $s): ?>
                <option value="<?= $s ?>" <?= $jogo['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label for="descricao" class="form-label">Descrição curta</label>
          <textarea class="form-control" id="descricao" name="descricao" rows="3" maxlength="255"><?= htmlspecialchars($jogo['descricao'] ?? '') ?></textarea>
          <div class="form-text"><span id="contador">0</span>/255 caracteres</div>
        </div>

        <div class="mb-4">
          <label for="capa_url" class="form-label">Link da imagem de capa (opcional)</label>
          <input type="url" class="form-control" id="capa_url" name="capa_url"
                 placeholder="https://..." value="<?= htmlspecialchars($jogo['capa_url'] ?? '') ?>">
          <div class="invalid-feedback">Informe uma URL válida (começando com http:// ou https://).</div>
          <img id="previewCapa" class="mt-2 rounded d-none" alt="Pré-visualização da capa">
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-hl"><i class="bi bi-check-lg"></i> Salvar</button>
          <a href="jogos.php" class="btn btn-outline-secondary">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require 'includes/footer.php'; ?>