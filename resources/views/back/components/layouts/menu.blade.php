<!-- Menu -->

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    @include('back.components.menu.logo')
    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
      {{-- Adicionar aqui componete intes de menu --}}
      @include('back.components.menu.singleItens', ['name' => 'Dashboard', 'icon' => 'bx bx-home-smile', 'link' => 'dashboard'])

      {{-- exemplo de item com submenu --}}
      {{-- @include('components.menu.multiItens', 
      [
        'name' => 'Home', 
        'icon' => 'menu-icon tf-icons bx bx-home-smile',
        'bagde' => '8',
        'subitens'=>[
            ['name'=> 'teste','route' =>'home'],
            ['name'=> 'teste2','route' =>'home']
          ]
        ]) --}}
       @include('back.components.menu.divider', ['name' => 'Financeiro'])
       @include('back.components.menu.multiItens', [
          'name' => 'Receitas', 
          'icon' => 'menu-icon bx bx-bookmark-alt-plus',
          'bagde' => '8',
          'subitens'=>[
              ['name'=> 'Fixas','route' =>'dashboard'],
              ['name'=> 'Variaveis','route' =>'dashboard']
            ]
        ])
       @include('back.components.menu.multiItens', [
          'name' => 'Despesas', 
          'icon' => 'menu-icon bx bx-bookmark-alt-minus',
          'bagde' => '8',
          'subitens'=>[
              ['name'=> 'Fixas','route' =>'dashboard'],
              ['name'=> 'Variaveis','route' =>'dashboard']
            ]
        ])
        @include('back.components.menu.singleItens', ['name' => 'Transferências', 'icon' => ' bx bx-transfer-alt', 'link' => 'banks'])
        @include('back.components.menu.singleItens', ['name' => 'Cartões de Crédito', 'icon' => ' bx bx-credit-card', 'link' => 'banks'])
        {{-- @include('back.components.menu.singleItens', ['name' => 'Boletos Bancarios', 'icon' => ' bx bx-barcode', 'link' => 'banks']) --}}


       @include('back.components.menu.divider', ['name' => 'Relatórios'])


       @include('back.components.menu.divider', ['name' => 'Gerenciar'])

       @include('back.components.menu.singleItens', ['name' => 'Contas Bancárias', 'icon' => ' bx bx-wallet', 'link' => 'banks'])
       {{-- @include('back.components.menu.singleItens', ['name' => 'Clientes', 'icon' => ' bx bx-face', 'link' => 'banks']) --}}
       {{-- @include('back.components.menu.singleItens', ['name' => 'Fornecedores', 'icon' => ' bx bx-box', 'link' => 'banks']) --}}
       
       @include('back.components.menu.multiItens', [
         'name' => 'Categorias', 
         'icon' => 'menu-icon bx bx-category',
         'bagde' => '8',
         'subitens'=>[
           ['name'=> 'Receitas','route' =>'dashboard'],
           ['name'=> 'Despesas','route' =>'dashboard']
           ]
           ])
        @include('back.components.menu.singleItens', ['name' => 'Tags', 'icon' => ' bx bx-purchase-tag-alt', 'link' => 'banks'])
        @include('back.components.menu.singleItens', ['name' => 'Usuários', 'icon' => ' bx bx-user', 'link' => 'banks'])
        
       {{-- @include('back.components.menu.singleItens', ['name' => 'Despesas Fixas', 'icon' => ' bx bxs-bank', 'link' => 'expenses']) --}}

       {{-- @include('components.menu.divider', ['name' => 'Acompanhar']) --}}

       @include('back.components.menu.divider', ['name' => 'Comfigurações'])
       @include('back.components.menu.singleItens', ['name' => 'Empresa', 'icon' => ' bx bx-buildings', 'link' => 'banks'])
       @include('back.components.menu.singleItens', ['name' => 'Sistema', 'icon' => ' bx bx-desktop', 'link' => 'banks'])
       @include('back.components.menu.singleItens', ['name' => 'Integrações', 'icon' => ' bx bx-link-external', 'link' => 'banks'])

       {{-- @include('components.menu.divider', ['name' => 'Super Admin']) --}}


    </ul>
  </aside>
  <!-- / Menu -->