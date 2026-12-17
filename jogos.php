<?php
require 'includes/auth.php';
exigeLogin();
require 'includes/conexao.php';

// Filtros vindos da barra de busca
$busca        = trim($_GET['q'] ?? '');
$generoFiltro = (int)($_GET['genero'] ?? 0);

// JOIN junta cada jogo ao nome do seu gênero
$sql   = "SELECT j.id, j.titulo, j.nota, j.status, j.descricao, j.capa_url, g.nome AS genero
          FROM jogos j
          INNER JOIN generos g ON g.id = j.genero_id
          WHERE 1=1";
$tipos  = '';
$params = [];

if ($busca !== '') {
    $sql .= " AND j.titulo LIKE ?";
    $tipos .= 's';
    $params[] = "%$busca%";
}
if ($generoFiltro > 0) {
    $sql .= " AND j.genero_id = ?";
    $tipos .= 'i';
    $params[] = $generoFiltro;
}
$sql .= " ORDER BY j.titulo";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($tipos, ...$params);
}
$stmt->execute();
$jogos = $stmt->get_result();

$generos = $conn->query("SELECT id, nome FROM generos ORDER BY nome");

$tituloPagina = 'Meus Jogos';
$paginaAtual  = 'jogos';
require 'includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
  <h1 class="titulo-pagina h2 mb-0">Meus Jogos</h1>
  <a href="jogo_form.php" class="btn btn-hl"><i class="bi bi-plus-lg"></i> Novo jogo</a>
</div>

<form class="row g-2 mb-4" method="get">
  <div class="col-md-5">
    <input type="text" name="q" class="form-control" placeholder="Buscar por título..."
           value="<?= htmlspecialchars($busca) ?>">
  </div>
  <div class="col-md-4">
    <select name="genero" class="form-select">
      <option value="0">Todos os gêneros</option>
      <?php while ($g = $generos->fetch_assoc()): ?>
        <option value="<?= $g['id'] ?>" <?= $generoFiltro === (int)$g['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($g['nome']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="col-md-3 d-flex gap-2">
    <button class="btn btn-hl" type="submit"><i class="bi bi-search"></i> Filtrar</button>
    <a href="jogos.php" class="btn btn-outline-hl">Limpar</a>
  </div>
</form>

<p class="text-secondary"><?= $jogos->num_rows ?> jogo(s) encontrado(s)</p>

<?php if ($jogos->num_rows === 0): ?>
  <div class="card card-hl p-5 text-center">
    <i class="bi bi-emoji-frown fs-1 text-danger"></i>
    <p class="mt-3 mb-0">Nenhum jogo encontrado. Que tal cadastrar o primeiro?</p>
  </div>
<?php else: ?>
  <div class="row g-4">
    <?php while ($j = $jogos->fetch_assoc()): ?>
      <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="card card-hl card-jogo h-100">
          <div class="capa">
            <i class="bi bi-controller"></i>
            <?php if ($j['capa_url']): ?>
              <img src="<?= htmlspecialchars($j['capa_url']) ?>"
                   alt="Capa de <?= htmlspecialchars($j['titulo']) ?>" onerror="this.remove()">
            <?php endif; ?>
            <span class="badge badge-status status-<?= str_replace(' ', '-', strtolower($j['status'])) ?>">
              <?= htmlspecialchars($j['status']) ?>
            </span>
          </div>
          <div class="card-body d-flex flex-column">
            <span class="text-danger text-uppercase small fw-bold"><?= htmlspecialchars($j['genero']) ?></span>
            <h2 class="h5 mb-2"><?= htmlspecialchars($j['titulo']) ?></h2>
            <p class="text-secondary small flex-grow-1"><?= htmlspecialchars($j['descricao'] ?? '') ?></p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="nota"><i class="bi bi-star-fill"></i> <?= number_format($j['nota'], 1, ',', '') ?></span>
              <div class="d-flex gap-2">
                <a href="jogo_form.php?id=<?= $j['id'] ?>" class="btn btn-outline-hl btn-sm" title="Editar">
                  <i class="bi bi-pencil"></i>
                </a>
                <button type="button" class="btn btn-outline-danger btn-sm" title="Excluir"
                        data-bs-toggle="modal" data-bs-target="#modalExcluir"
                        data-id="<?= $j['id'] ?>" data-titulo="<?= htmlspecialchars($j['titulo']) ?>">
                  <i class="bi bi-trash"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
<?php endif; ?>

<!-- Modal de confirmação de exclusão -->
<div class="modal fade" id="modalExcluir" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="post" action="jogo_excluir.php">
      <div class="modal-header">
        <h5 class="modal-title">Excluir jogo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Tem certeza que quer excluir <strong id="excluirTitulo"></strong>? Essa ação não pode ser desfeita.
        <input type="hidden" name="id" id="excluirId">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-hl">Excluir</button>
      </div>
    </form>
  </div>
</div>

<?php require 'includes/footer.php'; ?>