<!-- Cartão de Crédito -->
<div class="col-lg-{{ $length }} col-md-{{ $length }} col-12 mb-4">
  <div class="card h-100 border-0 rounded-4 shadow-lg overflow-hidden" style="background: linear-gradient(135deg, {{ $bank_collor }}); color: white; border-radius: 15px; padding: 20px;">
      <div class="card-body p-0 d-flex flex-column position-relative">
          
          <!-- Logo do Banco, Nome do Banco e Menu de Contexto -->
          <div class="d-flex align-items-center mb-4">
              <!-- Logotipo do Banco -->
              <div class="me-3">
                  <img src="{{ $bank_icon }}" alt="Logotipo do Banco"
                      class="rounded-circle bg-white"
                      style="width: 50px; height: 50px; object-fit: contain" />
              </div>

              <!-- Nome do Banco -->
              <div class="flex-grow-1">
                  <h5 class="fw-bold m-5 ml-5 text-white">{{ $account_name }}</h5>
              </div>

              <!-- Menu de Contexto -->
              <div class="dropdown ms-auto">
                  <button class="btn p-0" type="button" id="cardOptions" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="bx bx-dots-vertical-rounded text-white fs-4"></i>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="cardOptions">
                      <li><a class="dropdown-item" href="javascript:void(0);">Reajustar Saldo</a></li>
                      <li><a class="dropdown-item" href="javascript:void(0);">Editar conta</a></li>
                      <li><a class="dropdown-item" href="javascript:void(0);" onclick="removeBankAccount({{ $bank_account_id }})">Remover conta</a></li>
                  </ul>
              </div>
          </div>

          <!-- Saldo Disponível com Opção de Ocultar/Mostrar -->
          <div class="mb-3 text-center">
              <p class="mb-1 small" style="opacity: 0.8;">Saldo Disponível</p>
              <div class="d-flex justify-content-center align-items-center">
                  <input type="checkbox" id="toggleBalance_{{ $bank_account_id }}" class="d-none">
                  <label for="toggleBalance_{{ $bank_account_id }}" class="btn p-0 m-0 text-white">
                      <i class="bx bx-show" style="font-size: 1.5rem;"></i>
                  </label>
                  <span id="accountBalance_{{ $bank_account_id }}" class="fw-bold">
                      <span class="real-balance">R$ 12.345,67</span>
                      <span class="masked-balance">R$ **********</span>
                  </span>
              </div>
          </div>

          <!-- Nome e Data de Validade -->
          <div class="d-flex justify-content-between">
              <div>
                  <p class="mb-1 small" style="opacity: 0.8;">Banco</p>
                  <h6 class="mb-0 text-white" style="font-size: 1.1rem; font-weight: bold;">{{ $bank_name }}</h6>
              </div>
              <div>
                  <p class="mb-1 small" style="opacity: 0.8;">Modalidade</p>
                  <h6 class="mb-0 text-white" style="font-size: 1.1rem; font-weight: bold;">Conta Corrente</h6>
              </div>
          </div>
      </div>
  </div>
</div>

<!-- CSS para controle de exibição do saldo -->
<style>
    /* Esconde o saldo real e exibe os asteriscos por padrão */
    #toggleBalance_{{ $bank_account_id }}:not(:checked) ~ #accountBalance_{{ $bank_account_id }} .real-balance {
        display: none;
    }
    #toggleBalance_{{ $bank_account_id }}:not(:checked) ~ #accountBalance_{{ $bank_account_id }} .masked-balance {
        display: inline;
    }
    
    /* Exibe o saldo real e esconde os asteriscos quando o checkbox está marcado */
    #toggleBalance_{{ $bank_account_id }}:checked ~ #accountBalance_{{ $bank_account_id }} .real-balance {
        display: inline;
    }
    #toggleBalance_{{ $bank_account_id }}:checked ~ #accountBalance_{{ $bank_account_id }} .masked-balance {
        display: none;
    }
</style>
