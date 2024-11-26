@extends('back.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- DataTable with Buttons -->
    <div class="card">
        <h5 class="card-header">Despesas Fixas</h5>
        <div class="table-responsive text-nowrap">
          <table class="table table-striped " id="tabela1">
            <thead>
              <tr>
                <th>Data</th>
                <th>Valor</th>
                <th>Horas Trabalhadas</th>
                <th>Aplicativo</th>
                <th>Conta Bancaria</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody class="table-border-bottom-0">
            </tbody>
          </table>
        </div>
      </div>
  </div>
@endsection


{{-- Scripts Js da pagina --}}
@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/v/bs5/jszip-3.10.1/dt-2.1.8/b-3.2.0/b-html5-3.2.0/b-print-3.2.0/date-1.5.4/r-3.0.3/datatables.min.js"></script>
<script>
  $(function(){
      listClients();
  });

  function listClients(){
    $('#tabela1').DataTable( {
      layout: {
        topStart: {
            buttons: [
              {
                  extend: 'print',
                  text: '<i class="bx bxs-printer"></i>', // Ícone no botão PDF
                  className: 'btn btn-primary ', // Estilo customizado
                  title: 'Relatótio de Ganhos' // Título do PDF
              },  
              {
                  extend: 'excel',
                  text: '<i class="bx bxs-spreadsheet" ></i>', // Ícone no botão PDF
                  className: 'btn btn-success ', // Estilo customizado
                  title: 'Relatótio de Ganhos' // Título do PDF
              }, 
              {
                  extend: 'pdf',
                  text: '<i class="bx bxs-file-pdf" ></i>', // Ícone no botão PDF
                  className: 'btn btn-danger ', // Estilo customizado
                  title: 'Relatótio de Ganhos' // Título do PDF
              }, 
            ]
        }
      },
        processing: true,
        // serverSide: true,
        autoWidth: true,
        responsive: true,
        "language": {
              "lengthMenu": "Exibindo _MENU_ registros por página",
              "zeroRecords": "Nenhum registro",
              "info": "Exibindo a página _PAGE_ de _PAGES_",
              "infoEmpty": "Nenhum registro",
              "infoFiltered": "(Exibindo _MAX_ resultados)",
              "sSearch":       	"Pesquisar",
              "oPaginate": {
              },
        },
        columnDefs: [
          { className: 'text-center', targets: '_all' } // Centraliza todas as colunas
        ],
        ajax: {
          url: "{{route('profits.list')}}",
          dataSrc: ''
        },
        columns: [
            { data: 'profit_date'},
            { data: null, render: function(data, idx, tp){
              return 'R$ ' + Number(data.profit_value).toLocaleString('pt-BR', {currency: 'BRL', minimumFractionDigits: 2 })
            }},
            { data: 'profit_time' },
            { data: null, render: function(){
              return '<td>'
                  +'<ul class="list-unstyled m-0 avatar-group d-flex align-items-center">'
                    +'<li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" aria-label="Christina Parker" data-bs-original-title="Christina Parker">'
                      +'<img src="../assets/img/avatars/7.png" alt="Avatar" class="rounded-circle">App da puta'
                    +'</li>'
                  +'</ul>'
               +'</td>'
            }},
            { data: null, render: function(){
              return '<td>'
                  +'<ul class="list-unstyled m-0 avatar-group d-flex align-items-center">'
                    +'<li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" aria-label="Christina Parker" data-bs-original-title="Christina Parker">'
                      +'<img src="../assets/img/avatars/7.png" alt="Avatar" class="rounded-circle"> Fulano da puta'
                    +'</li>'
                  +'</ul>'
               +'</td>'
            }},
            { data: null, render: function(data, idx, tp){
              return '<td>'
                    +'<div class="">'
                      +'<a class="btn btn-link me-1 " href="javascript:void(0);"><i class="bx bx-edit-alt text-warning"></i> </a>'
                      +'<a class="btn btn-link me-1" href="javascript:void(0);"><i class="bx bx-trash text-danger"></i> </a>'
                    +'</div>'
                +'</td>'
            } }
        ]
    });
  }
</script>

@endpush
{{-- Aqruivos de estilo da pagina --}}
@push('css')
    <link rel="stylesheet" href="../assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css">
    <link href="https://cdn.datatables.net/v/bs5/jszip-3.10.1/dt-2.1.8/b-3.2.0/b-html5-3.2.0/b-print-3.2.0/date-1.5.4/r-3.0.3/datatables.min.css" rel="stylesheet">
@endpush

 
