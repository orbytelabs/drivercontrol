<?php

namespace App\Http\Controllers;

use App\Models\BankAccounts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BankAccountsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {


        return view('back.banks.listAccounts');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $bank_account = $request->all();

        $bank_account['user_id'] = Auth::user()->user_id;

        BankAccounts::create($bank_account);


        return 'Conta cadastrada com sucesso!';
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return BankAccounts::find($id);
    }

    public function showAll()
    {
        //
        $bank_accounts = BankAccounts::join('banks', 'banks.bank_id', '=', 'bank_accounts.bank_id')->get();

        $cards = BankAccountsController::generateCards($bank_accounts);

       return $cards;

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if(!$BanckAccount = BankAccounts::find($id)){
           return abort(400 , 'A conta que você está tentando editar não existe');
        }

        if($BanckAccount->update($request->all())){
            return 'Conta editada com sucesso!';
        }

        return abort(400 , 'Erro Inesperado!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        //
        BankAccounts::destroy($id);

        return true;
    }

    private static function generateCards($itens){
        $cards ='<div class="col-lg-4 col-md-6 col-6 mb-6 " data-bs-toggle="modal" data-bs-target="#accountModal">
                    <div class="card h-100 add-item-card" style="transition: box-shadow 0.3s;">
                        <div class="card-body d-flex align-items-center justify-content-center">
                            <a href="#" class="btn btn-icon" style="background-color: transparent; border: none; text-decoration: none;">
                                <i class="bx bx-plus-medical" style="font-size: 2rem;"></i>
                            </a>
                        </div>
                    </div>
                </div>';
        foreach($itens as $i){

          $cards = $cards.'<!-- Cartão de Crédito -->
            <div class="col-lg-4 col-md-4 col-12 mb-4">
            <div class="card h-100 border-0 rounded-4 shadow-lg overflow-hidden" style="background: linear-gradient(135deg, '.$i->bank_collor.'); color: white; border-radius: 15px; padding: 20px;">
                <div class="card-body p-0 d-flex flex-column position-relative">
                    
                    <!-- Logo do Banco, Nome do Banco e Menu de Contexto -->
                    <div class="d-flex align-items-center mb-4">
                        <!-- Logotipo do Banco -->
                        <div class="me-3">
                            <img src="'.$i->bank_icon.'" alt="Logotipo do Banco"
                                class="rounded-circle bg-white"
                                style="width: 50px; height: 50px; object-fit: contain" />
                        </div>

                        <!-- Nome do Banco -->
                        <div class="flex-grow-1">
                            <h5 class="fw-bold m-5 ml-5 text-white">'.$i->bank_account_name.'</h5>
                        </div>

                        <!-- Menu de Contexto -->
                        <div class="dropdown ms-auto">
                            <button class="btn p-0" type="button" id="cardOptions" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded text-white fs-4"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="cardOptions">
                                <li><a class="dropdown-item" href="javascript:void(0);">Reajustar Saldo</a></li>
                                <li><a class="dropdown-item" href="javascript:void(0);" onclick="getBankAccount('.$i->bank_account_id.')">Editar conta</a></li>
                                <li><a class="dropdown-item" href="javascript:void(0);" onclick="removeBankAccount('.$i->bank_account_id.')">Remover conta</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Saldo Disponível com Opção de Ocultar/Mostrar -->
                    <div class="mb-3 text-center">
                        <p class="mb-1 small" style="opacity: 0.8;">Saldo Disponível</p>
                        <div class="d-flex justify-content-center align-items-center">
                            <input type="checkbox" id="toggleBalance_'.$i->bank_account_id.'" class="d-none">
                            <label for="toggleBalance_'.$i->bank_account_id.'" class="btn p-0 m-0 text-white">
                                <i class="bx bx-show" style="font-size: 1.5rem;"></i>
                            </label>
                            <span id="accountBalance_'.$i->bank_account_id.'" class="fw-bold">
                                <span class="real-balance">R$ 12.345,67</span>
                                <span class="masked-balance">R$ **********</span>
                            </span>
                        </div>
                    </div>

                    <!-- Nome e Data de Validade -->
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 small" style="opacity: 0.8;">Banco</p>
                            <h6 class="mb-0 text-white" style="font-size: 1.1rem; font-weight: bold;">'.$i->bank_name.'</h6>
                        </div>
                        <div>
                            <p class="mb-1 small" style="opacity: 0.8;">Modalidade</p>
                            <h6 class="mb-0 text-white" style="font-size: 1.1rem; font-weight: bold;">'.$i->bank_account_type.'</h6>
                        </div>
                    </div>
                </div>
            </div>
            </div>

            <!-- CSS para controle de exibição do saldo -->
            <style>
                /* Esconde o saldo real e exibe os asteriscos por padrão */
                #toggleBalance_'.$i->bank_account_id.':not(:checked) ~ #accountBalance_'.$i->bank_account_id.' .real-balance {
                    display: none;
                }
                #toggleBalance_'.$i->bank_account_id.':not(:checked) ~ #accountBalance_'.$i->bank_account_id.' .masked-balance {
                    display: inline;
                }
                
                /* Exibe o saldo real e esconde os asteriscos quando o checkbox está marcado */
                #toggleBalance_'.$i->bank_account_id.':checked ~ #accountBalance_'.$i->bank_account_id.' .real-balance {
                    display: inline;
                }
                #toggleBalance_'.$i->bank_account_id.':checked ~ #accountBalance_'.$i->bank_account_id.' .masked-balance {
                    display: none;
                }
            </style>';
        }
        

        return $cards;
    }
}
