// ===== Validação dos formulários (usa as classes do Bootstrap) =====
document.querySelectorAll('.needs-validation').forEach(function (form) {
  const senha = form.querySelector('#senha');
  const confirma = form.querySelector('#confirma');

  // Confere se as duas senhas são iguais (só existe no cadastro)
  function conferirSenhas() {
    if (senha && confirma) {
      confirma.setCustomValidity(senha.value !== confirma.value ? 'As senhas não conferem' : '');
    }
  }
  if (senha && confirma) {
    senha.addEventListener('input', conferirSenhas);
    confirma.addEventListener('input', conferirSenhas);
  }

  form.addEventListener('submit', function (e) {
    conferirSenhas();
    if (!form.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
    }
    form.classList.add('was-validated');
  });
});

// ===== Contador de caracteres da descrição =====
const descricao = document.getElementById('descricao');
const contador = document.getElementById('contador');
if (descricao && contador) {
  const atualizar = () => contador.textContent = descricao.value.length;
  descricao.addEventListener('input', atualizar);
  atualizar();
}

// ===== Pré-visualização da capa =====
const capaUrl = document.getElementById('capa_url');
const preview = document.getElementById('previewCapa');
if (capaUrl && preview) {
  const mostrar = () => {
    preview.src = capaUrl.value;
    preview.classList.toggle('d-none', capaUrl.value.trim() === '');
  };
  capaUrl.addEventListener('input', mostrar);
  preview.addEventListener('error', () => preview.classList.add('d-none'));
  mostrar();
}

// ===== Modal de exclusão: preenche id e título do jogo clicado =====
const modalExcluir = document.getElementById('modalExcluir');
if (modalExcluir) {
  modalExcluir.addEventListener('show.bs.modal', function (e) {
    const botao = e.relatedTarget;
    document.getElementById('excluirId').value = botao.dataset.id;
    document.getElementById('excluirTitulo').textContent = botao.dataset.titulo;
  });
}