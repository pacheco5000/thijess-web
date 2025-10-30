<!-- Modal de Primeiro Acesso -->
<div class="modal fade" id="modalPrimeiroAcesso" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content bg-white rounded-2xl shadow-2xl">
      <form method="POST" action="" enctype="multipart/form-data">
        <div class="modal-header bg-purple-700 text-white">
          <h5 class="modal-title" id="modalLabel">Complete seu Cadastro</h5>
        </div>
        <div class="modal-body p-4">
          <input type="hidden" name="id_usuario" value="<?= $_SESSION['id_usuario'] ?>">

          <!-- Campos do usuário -->
          <div class="row g-3">
            <div class="col-md-6">
              <label>Data de Nascimento</label>
              <input type="date" name="data_nascimento" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label>Gênero</label>
              <select name="genero" class="form-control" required>
                <option value="">Selecione</option>
                <option value="Masculino">Masculino</option>
                <option value="Feminino">Feminino</option>
                <option value="Outro">Outro</option>
              </select>
            </div>
            <div class="col-md-6">
              <label>Telefone</label>
              <input type="text" name="telefone" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label>Foto de Perfil</label>
              <input type="file" name="foto_perfil" class="form-control">
            </div>
            <div class="col-md-6 d-flex align-items-center gap-3 mt-4">
              <div>
                <input type="checkbox" name="notificacoes_email" class="form-check-input" checked>
                <label class="form-check-label">Notificações por e-mail</label>
              </div>
              <div>
                <input type="checkbox" name="lembretes_agendamento" class="form-check-input" checked>
                <label class="form-check-label">Lembretes de agendamento</label>
              </div>
            </div>
          </div>

          <hr class="my-4">
          <h6 class="text-purple-700 font-semibold">Endereço</h6>

          <!-- Endereço com API ViaCEP -->
          <div class="row g-3 mt-3">
            <div class="col-md-4">
              <label>CEP</label>
              <input type="text" name="cep" id="cep" class="form-control" required>
            </div>
            <div class="col-md-8">
              <label>logradouro</label>
              <input type="text" name="rua" id="rua" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label>Número</label>
              <input type="text" name="numero" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label>Bairro</label>
              <input type="text" name="bairro" id="bairro" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label>Cidade</label>
              <input type="text" name="cidade" id="cidade" class="form-control" required>
            </div>
            <div class="col-md-2">
              <label>UF</label>
              <input type="text" name="estado" id="uf" class="form-control" required>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" name="completar_cadastro" class="btn btn-purple w-full">
            <i class="bi bi-check-circle me-2"></i>Salvar e Concluir
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ViaCEP script -->
<script>
document.getElementById('cep').addEventListener('blur', function () {
  const cep = this.value.replace(/\D/g, '');
  if (cep.length !== 8) return;

  fetch(`https://viacep.com.br/ws/${cep}/json/`)
    .then(response => response.json())
    .then(data => {
      if (!data.erro) {
        document.getElementById('rua').value = data.logradouro;
        document.getElementById('bairro').value = data.bairro;
        document.getElementById('cidade').value = data.localidade;
        document.getElementById('uf').value = data.uf;
      }
    });
});
</script>
