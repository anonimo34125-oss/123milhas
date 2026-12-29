document.addEventListener('DOMContentLoaded', function() {
    // Obter referências aos elementos do formulário
    var form = document.querySelector('form');
    var idaEVoltaButton = document.querySelector('.styles__Button-sc-1kmoq72-0');
    var somenteIdaButton = document.querySelector('.styles__Button-sc-1kmoq72-0');
    
    // Adicionar evento de clique ao botão "Ida e volta"
    idaEVoltaButton.addEventListener('click', function() {
      // Lógica para o botão "Ida e volta" aqui
      console.log('Clicou em "Ida e volta"');
    });
    
    // Adicionar evento de clique ao botão "Somente ida"
    somenteIdaButton.addEventListener('click', function() {
      // Lógica para o botão "Somente ida" aqui
      console.log('Clicou em "Somente ida"');
    });
    
    // Adicionar evento de envio ao formulário
    form.addEventListener('submit', function(event) {
      event.preventDefault(); // Impedir o envio do formulário
        
      // Lógica para o envio do formulário aqui
      console.log('Formulário enviado');
    });
  });
  