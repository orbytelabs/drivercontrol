@include('back.components.layouts.header')

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        
            @include('back.components.layouts.menu')

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

            @include('back.components.layouts.nav')

            <!-- Content wrapper -->
            <div class="content-wrapper">
                @yield('content')

            @include('back.components.layouts.footer')

            <div class="content-backdrop fade"></div>
        </div>
        <!-- Content wrapper -->
      </div>
      <!-- / Layout page -->
    </div>

    @yield('modal')

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>
  <!-- / Layout wrapper -->

   <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script  src="https://code.jquery.com/jquery-3.7.1.min.js"  integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="  crossorigin="anonymous"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../assets/vendor/js/menu.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
      

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    @stack('js')     
    
    {{-- Script que marca item do menu como ativo somente para single itens por enquanto --}}
    <script>
      $(document).ready(function() {
          // Obtém a URL atual
          const currentUrl = window.location.href;
    
          // Remove o domínio e divide a URL em partes
          const path = new URL(currentUrl).pathname; // Obtém apenas o caminho após o domínio
          const segments = path.split('/').filter(Boolean); // Divide e remove elementos vazios
          
          // Pega a primeira palavra após a barra
          const firstWord = segments[0];

          $(`.menu-item-${firstWord}`).addClass('active');
          // Você pode executar ações específicas com base na `firstWord`
        });
    </script>
    
  </body>
</html>