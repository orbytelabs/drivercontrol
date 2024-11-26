@extends('back.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
      {{-- aqui entra via JS os dados das contas que vem do banco de dados --}}
        
    </div>
</div>

@endsection




@section('modal')
<!-- Modal para Cadastrar Nova Conta -->
<div class="modal fade" id="accountModal" tabindex="-1" aria-labelledby="accountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 shadow-lg">
        
        <!-- Cabeçalho -->
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title text-white h3" id="accountModalLabel">Cadastrar Conta</h5>
          <!-- Botão de Fechar Modernizado -->
        </div>
  
        <div class="modal-body">
  
          <form id='formStore'>
            @csrf
            <!-- Campo para Nome da Conta -->
            <div class="mb-3">
              <label for="bank_account_name" class="form-label">Nome da Conta</label>
              <input type="text" class="form-control" id="bank_account_name" name="bank_account_name" placeholder="Digite o nome da conta" required>
            </div>
  
            <!-- Selecção de Banco com Imagem -->
            <div class="mb-3">
              <label class="form-label">Selecione o Banco</label>
              <div class="d-flex justify-content-between align-items-center">
                <!-- Área para Exibir a Imagem do Banco -->
                <div id="bankImage" class="avatar" style="width: 50px; height: 50px; ">
                  <img src="https://via.placeholder.com/50" alt="Banco Selecionado" style="object-fit:contain" class="rounded-circle">
                </div>
                <select class="form-select" id="bank_id" name="bank_id" onchange="updateBankImage()" required>
                  <option value="1" data-img="https://static.bancointer.com.br/blog/images/0234e7aa235244759b77f4f5c444fdbd_inter-logo.jpg">Banco 1</option>
                  <option value="2" data-img="https://static.bancointer.com.br/blog/images/0234e7aa235244759b77f4f5c444fdbd_inter-logo.jpg">Banco 2</option>
                  <option value="3" data-img="https://static.bancointer.com.br/blog/images/0234e7aa235244759b77f4f5c444fdbd_inter-logo.jpg">Banco 3</option>
                  <option value="4" data-img="https://static.bancointer.com.br/blog/images/0234e7aa235244759b77f4f5c444fdbd_inter-logo.jpg">Banco 4</option>
                  <option value="5" data-img="https://static.bancointer.com.br/blog/images/0234e7aa235244759b77f4f5c444fdbd_inter-logo.jpg">Banco 5</option>
                </select>
              </div>
            </div>
  
            <!-- Campo para Saldo Inicial -->
            <div class="mb-3">
              <label for="bank_account_first_balance" class="form-label">Saldo Inicial</label>
              <input type="number" class="form-control" id="bank_account_first_balance" name="bank_account_first_balance" placeholder="Digite o saldo inicial" step="0.01" min="0" required>
            </div>
  
            <!-- Radio Buttons para Tipo de Conta -->
            <div class="mb-3">
              <label class="form-label">Tipo de Conta</label>
              <div id="accountTypes">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="bank_account_type" id="bank_account_type1" value="1" checked required>
                  <label class="form-check-label" for="bank_account_type1">
                    Conta Corrente
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="bank_account_type" id="bank_account_type2" value="2" required>
                  <label class="form-check-label" for="bank_account_type2">
                    Conta Poupança
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="bank_account_type" id="bank_account_type3" value="3" required>
                  <label class="form-check-label" for="bank_account_type3">
                    Conta Salário
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="bank_account_type" id="bank_account_type4" value="4" required>
                  <label class="form-check-label" for="bank_account_type4">
                    Conta Investimento
                  </label>
                </div>
              </div>
            </div>
  
            <!-- Botões de Ação -->
            <div class="d-flex justify-content-between mt-4">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Cadastrar</button>
            </div>
  
          </form>
  
        </div>
      </div>
    </div>
  </div>
  <!-- Estilos customizados -->

  <!-- Modal para Editar Conta -->
  <div class="modal fade" id="accountModalEdit" tabindex="-1" aria-labelledby="accountModalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 shadow-lg">
        
        <!-- Cabeçalho -->
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title text-white h3" id="accountModalEditLabel">Editar Conta</h5>
          <!-- Botão de Fechar Modernizado -->
        </div>

        <div class="modal-body">

          <form id='formEdit'>
            @csrf
            <input type="hidden" id="bankAccountID" value="">

            <!-- Campo para Nome da Conta -->
            <div class="mb-3">
              <label for="bank_account_name_edit" class="form-label">Nome da Conta</label>
              <input type="text" class="form-control" id="bank_account_name_edit" name="bank_account_name" placeholder="Digite o nome da conta" required>
            </div>

            <!-- Selecção de Banco com Imagem -->
            <div class="mb-3">
              <label class="form-label">Selecione o Banco</label>
              <div class="d-flex justify-content-between align-items-center">
                <!-- Área para Exibir a Imagem do Banco -->
                <div id="bankImageEdit" class="avatar" style="width: 50px; height: 50px; ">
                  <img src="https://via.placeholder.com/50" alt="Banco Selecionado" style="object-fit:contain" class="rounded-circle">
                </div>
                <select class="form-select" id="bank_id_edit" name="bank_id" onchange="updateBankImageEdit()" required>
                  <option value="1" data-img="https://static.bancointer.com.br/blog/images/0234e7aa235244759b77f4f5c444fdbd_inter-logo.jpg">Banco 1</option>
                  <option value="2" data-img="https://static.bancointer.com.br/blog/images/0234e7aa235244759b77f4f5c444fdbd_inter-logo.jpg">Banco 2</option>
                  <option value="3" data-img="https://static.bancointer.com.br/blog/images/0234e7aa235244759b77f4f5c444fdbd_inter-logo.jpg">Banco 3</option>
                  <option value="4" data-img="https://static.bancointer.com.br/blog/images/0234e7aa235244759b77f4f5c444fdbd_inter-logo.jpg">Banco 4</option>
                  <option value="5" data-img="https://static.bancointer.com.br/blog/images/0234e7aa235244759b77f4f5c444fdbd_inter-logo.jpg">Banco 5</option>
                </select>
              </div>
            </div>

            <!-- Radio Buttons para Tipo de Conta -->
            <div class="mb-3">
              <label class="form-label">Tipo de Conta</label>
              <div id="accountTypes">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="bank_account_type" id="bank_account_type1_edit" value="1" checked required>
                  <label class="form-check-label" for="bank_account_type1_edit">
                    Conta Corrente
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="bank_account_type" id="bank_account_type2_edit" value="2" required>
                  <label class="form-check-label" for="bank_account_type2_edit">
                    Conta Poupança
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="bank_account_type" id="bank_account_type3_edit" value="3" required>
                  <label class="form-check-label" for="bank_account_type3_edit">
                    Conta Salário
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="bank_account_type" id="bank_account_type4_edit" value="4" required>
                  <label class="form-check-label" for="bank_account_type4_edit">
                    Conta Investimento
                  </label>
                </div>
              </div>
            </div>

            <!-- Botões de Ação -->
            <div class="d-flex justify-content-between mt-4">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Editar</button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>

  {{-- Modal Reajuste de saldo --}}
  <div class="modal fade" id="accountModalReajuste" tabindex="-1" aria-labelledby="accountModalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 shadow-lg">
        
        <!-- Cabeçalho -->
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title text-white h3" id="accountModalEditLabel">Editar Conta</h5>
          <!-- Botão de Fechar Modernizado -->
        </div>

        <div class="modal-body">

          <form id='formEditSaldo'>
            @csrf
            <input type="hidden" id="bankAccountIDR" value="">
              <!-- Área para Exibir a Imagem do Banco -->
              <div class="mb-3">
                <!-- Flexbox para Centralizar -->
                <div class="d-flex justify-content-center">
                  <div class="avatar" style="width: 50px; height: 50px;">
                    <img id="BankLogo" src="" style="object-fit: contain;" class="rounded-circle">
                  </div>
                </div>
              </div>
            <!-- Campo para Nome da Conta -->
            <div class="mb-3">
              <h5 class="text-center" id="bank_account_name_reajuste">Nome da Conta</h5>
            </div>
            
            <!-- Campo para Saldo Atual -->
            <div class="mb-3 justify-between">
              <h6 class="text-center" id="bank_account_balance">-</h6>
            </div>

            {{-- Campo para selecionar valor atual da conta --}}
            <div class="mb-3">
              <label class="form-label">Novo Saldo</label>
              <div class="input-group">
                <span class="input-group-text">R$</span>
                <input type="number" class="form-control" placeholder="valor" name="bank_account_first_balance" step="0.01">
              </div>
            </div>
            <!-- Radio Buttons para Tipo de Conta -->
            <div class="mb-3">
              <label class="form-label">Tipo de Conta</label>
              <div id="accountTypes">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="type" id="type1" value="1" checked required>
                  <label class="form-check-label" for="type1">
                    Lançamento de Ajuste
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="type" id="type2" value="2" required>
                  <label class="form-check-label" for="btype2">
                    Ajustar Saldo inicial
                  </label>
                </div>
              </div>
            </div>

            <!-- Botões de Ação -->
            <div class="d-flex justify-content-between mt-4">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Editar</button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>
  <style>
  
    /* Imagem do Banco em círculo */
    .avatar img {
      width: 50px;
      height: 50px;
      object-fit: cover;
    }
  
    /* Melhorando a visibilidade do Select */
    .form-select {
      flex-grow: 1;
      margin-left: 10px;
    }
  </style>
@endsection

@push('js')
  <script src="{{ asset('assets/js/BankAccounts.js') }}"></script>
@endpush