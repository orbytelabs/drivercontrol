// muda icone de acordo com select
  function updateBankImage() {
    var select = document.getElementById('bank_id');
    var selectedOption = select.options[select.selectedIndex];
    var bankImage = document.getElementById('bankImage').querySelector('img');
    bankImage.src = selectedOption.getAttribute('data-image');
  }
  function updateBankImageEdit() {
    var select = document.getElementById('bank_id_edit');
    var selectedOption = select.options[select.selectedIndex];
    var bankImage = document.getElementById('bankImageEdit').querySelector('img');
    bankImage.src = selectedOption.getAttribute('data-image');
  }

  //carrega cards
  $(document).ready(function(){
    loadCards();
    updateBankImage()
    updateBankImageEdit()
  })

  //Salvar conta
  $("#formStore").on("submit", function(event) {
    event.preventDefault();
    $.ajax({
      method: "POST",
      url: "/banks/store",
      data: $( this ).serialize()
    })
    .done(function( msg ) {
      toastr.success(msg);
      $('#accountModal').modal('hide');
        loadCards();
    }).fail(function(error){
      toastr.error(error.responseJSON.message);
    });
  });

  //Remover conta (softdelete)
  function removeBankAccount($id){
    $.ajax({
        method: "delete",
        url: "/banks/destroy/"+ $id,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         }
      })
      .done(function( msg ) {
        toastr.success('Conta removida com sucesso!');
        loadCards();
      });
  }

  
  //Carrega os cards das contas
  function loadCards(){
    $.ajax({
        method: "get",
        url: "/banks/showAll",
      })
      .done(function( msg ) {
        
        $('.row').html('')
        $('.row').html(msg)
      });
  }

  //Carrega infromações das contas para editar
  function getBankAccount(id){
    $.ajax({
      method: "get",
      url: "/banks/"+ id,
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
    })
    .done(function( account ) {
      // toastr.success('Conta removida com sucesso!');
      // loadCards();

      $('#bank_account_name_edit').val(account.bank_account_name)
      $('#bankAccountID').val(account.bank_account_id)
      $('#bank_account_type'+account.bank_account_type+'_edit').prop("checked", true);

      $('#accountModalEdit').modal('show');

    });
  }

  //Salva alterações
  
  $("#formEdit").on("submit", function(event) {
    event.preventDefault();
    $.ajax({
      method: "patch",
      url: "/banks/"+ $('#bankAccountID').val(),
      data: $( this ).serialize()
    })
    .done(function( msg ) {
      toastr.success(msg);
      $('#accountModalEdit').modal('hide');
        loadCards();
    }).fail(function(error){
      toastr.error(error.responseJSON.message);
    });
  });

  //Carrega infromações das contas para reajustar o saldo
  function getBankAccountR(id){
    $.ajax({
      method: "get",
      url: "/banks/"+ id,
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
    })
    .done(function( account ) {
      // toastr.success('Conta removida com sucesso!');
      // loadCards();
      $('#bank_account_name_reajuste').html(account.bank_account_name)
      $('#bankAccountIDR').val(account.bank_account_id)
      $('#bank_account_balance').html('Saldo atual: R$ ' + account.balance)
      $('#BankLogo').attr('src', account.bank_icon)
      $('#accountModalReajuste').modal('show');

    });
  }

  //Salva reajuste
  $("#formEditSaldo").on("submit", function(event) {
    event.preventDefault();
    
    if($("#type2").prop("checked")){
      $.ajax({
        method: "patch",
        url: "/banks/"+ $('#bankAccountIDR').val(),
        data: $( this ).serialize()
      })
      .done(function( msg ) {
        toastr.success(msg);
        $('#accountModalReajuste').modal('hide');
          loadCards();
      }).fail(function(error){
        toastr.error(error.responseJSON.message);
      });
    }
  });

  $(document).ready(function() {
    $('.modal').on('hidden.bs.modal', function() {
      $(this).find('input:text').val('');
      $(this).find(':input[type="number"]').val('');
    });
  });

  // $(document).ready(function() {
  //   function formatOption(option) {
  //     if (!option.id) {
  //       return option.text; // Retorna apenas o texto para o placeholder.
  //     }
  //     const image = $(option.element).data('image'); // Obtém o atributo data-image.
  //     return $(
  //       `<span><img src="${image}" style="width: 30px; height: 30px; margin-right: 10px;">${option.text}</span>`
  //     );
  //   }
  
  //   $('#mySelect').select2({
  //     templateResult: formatOption,
  //     templateSelection: formatOption,
  //     minimumResultsForSearch: -1 // Remove o campo de busca.
  //   });
  // });

