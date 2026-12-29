<?php
// Verificar se as variáveis estão vazias
if (empty($_POST['origem']) || empty($_POST['destino']) || empty($_POST['datepickerida']) || empty($_POST['datepickervolta']) || empty($_POST['npass'])) {
    // Redirecionar para a página de erro
    header("Location: index.html");
    exit();
}

// Continuar com o processamento normal da página
// ...
?>



<html lang="pt" ng-app="123Milhas" ng-strict-di="">
    <head>
        <style type="text/css">
            @charset "UTF-8";
            [ng\:cloak],
            [ng-cloak],
            [data-ng-cloak],
            [x-ng-cloak],
            .ng-cloak,
            .x-ng-cloak,
            .ng-hide:not(.ng-hide-animate) {
                display: none !important;
            }
            ng\:form {
                display: block;
            }
            .ng-animate-shim {
                visibility: hidden;
            }
            .ng-anchor {
                position: absolute;
            }
        </style>
        <title>Busca | 123Milhas</title>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
       














        <link rel="apple-touch-icon" sizes="57x57" href="/apple-icon-57x57.png" />
        <link rel="apple-touch-icon" sizes="60x60" href="/apple-icon-60x60.png" />
        <link rel="apple-touch-icon" sizes="72x72" href="/apple-icon-72x72.png" />
        <link rel="apple-touch-icon" sizes="76x76" href="/apple-icon-76x76.png" />
        <link rel="apple-touch-icon" sizes="114x114" href="/apple-icon-114x114.png" />
        <link rel="apple-touch-icon" sizes="120x120" href="/apple-icon-120x120.png" />
        <link rel="apple-touch-icon" sizes="144x144" href="/apple-icon-144x144.png" />
        <link rel="apple-touch-icon" sizes="152x152" href="/apple-icon-152x152.png" />
        <link rel="apple-touch-icon" sizes="180x180" href="/apple-icon-180x180.png" />
        <link rel="icon" type="image/png" sizes="192x192" href="/android-icon-192x192.png" />
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png" />
        <link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png" />
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png" />
  
        <link href="css/v2-0ce2e4cbf0.css" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.gstatic.com" />
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&amp;family=Nunito:ital,wght@0,400;0,700;1,400&amp;display=swap" />
     
      
        <style type="text/css" data-href="node_modules/angularjs-slider/dist/rzslider.css">
            /*! angularjs-slider - v6.2.0 - 
 (c) Rafal Zajac <rzajac@gmail.com>, Valentin Hervieu <valentin@hervieu.me>, Jussi Saarivirta <jusasi@gmail.com>, Angelin Sirbu <angelin.sirbu@gmail.com> - 
 https://github.com/angular-slider/angularjs-slider - 
 2017-05-25 */
            .rzslider {
                position: relative;
                display: inline-block;
                width: 100%;
                height: 4px;
                margin: 35px 0 15px 0;
                vertical-align: middle;
                -webkit-user-select: none;
                -moz-user-select: none;
                -ms-user-select: none;
                user-select: none;
            }
            .rzslider.with-legend {
                margin-bottom: 40px;
            }
            .rzslider[disabled] {
                cursor: not-allowed;
            }
            .rzslider[disabled] .rz-pointer {
                cursor: not-allowed;
                background-color: #d8e0f3;
            }
            .rzslider[disabled] .rz-draggable {
                cursor: not-allowed;
            }
            .rzslider[disabled] .rz-selection {
                background: #8b91a2;
            }
            .rzslider[disabled] .rz-tick {
                cursor: not-allowed;
            }
            .rzslider[disabled] .rz-tick.rz-selected {
                background: #8b91a2;
            }
            .rzslider span {
                position: absolute;
                display: inline-block;
                white-space: nowrap;
            }
            .rzslider .rz-base {
                width: 100%;
                height: 100%;
                padding: 0;
            }
            .rzslider .rz-bar-wrapper {
                left: 0;
                z-index: 1;
                width: 100%;
                height: 32px;
                padding-top: 16px;
                margin-top: -16px;
                box-sizing: border-box;
            }
            .rzslider .rz-draggable {
                cursor: move;
            }
            .rzslider .rz-bar {
                left: 0;
                z-index: 1;
                width: 100%;
                height: 4px;
                background: #d8e0f3;
                border-radius: 2px;
            }
            .rzslider .rz-selection {
                z-index: 2;
                background: #0db9f0;
                border-radius: 2px;
            }
            .rzslider .rz-pointer {
                top: -14px;
                z-index: 3;
                width: 32px;
                height: 32px;
                cursor: pointer;
                background-color: #0db9f0;
                border-radius: 16px;
            }
            .rzslider .rz-pointer:after {
                position: absolute;
                top: 12px;
                left: 12px;
                width: 8px;
                height: 8px;
                background: #fff;
                border-radius: 4px;
                content: "";
            }
            .rzslider .rz-pointer:hover:after {
                background-color: #fff;
            }
            .rzslider .rz-pointer.rz-active {
                z-index: 4;
            }
            .rzslider .rz-pointer.rz-active:after {
                background-color: #451aff;
            }
            .rzslider .rz-bubble {
                bottom: 16px;
                padding: 1px 3px;
                color: #55637d;
                cursor: default;
            }
            .rzslider .rz-bubble.rz-limit {
                color: #55637d;
            }
            .rzslider .rz-ticks {
                position: absolute;
                top: -3px;
                left: 0;
                z-index: 1;
                width: 100%;
                height: 0;
                margin: 0;
                list-style: none;
                box-sizing: border-box;
            }
            .rzslider .rz-ticks-values-under .rz-tick-value {
                top: auto;
                bottom: -32px;
            }
            .rzslider .rz-tick {
                position: absolute;
                top: 0;
                left: 0;
                width: 10px;
                height: 10px;
                margin-left: 11px;
                text-align: center;
                cursor: pointer;
                background: #d8e0f3;
                border-radius: 50%;
            }
            .rzslider .rz-tick.rz-selected {
                background: #0db9f0;
            }
            .rzslider .rz-tick-value {
                position: absolute;
                top: -30px;
                -webkit-transform: translate(-50%, 0);
                transform: translate(-50%, 0);
            }
            .rzslider .rz-tick-legend {
                position: absolute;
                top: 24px;
                max-width: 50px;
                white-space: normal;
                -webkit-transform: translate(-50%, 0);
                transform: translate(-50%, 0);
            }
            .rzslider.rz-vertical {
                position: relative;
                width: 4px;
                height: 100%;
                padding: 0;
                margin: 0 20px;
                vertical-align: baseline;
            }
            .rzslider.rz-vertical .rz-base {
                width: 100%;
                height: 100%;
                padding: 0;
            }
            .rzslider.rz-vertical .rz-bar-wrapper {
                top: auto;
                left: 0;
                width: 32px;
                height: 100%;
                padding: 0 0 0 16px;
                margin: 0 0 0 -16px;
            }
            .rzslider.rz-vertical .rz-bar {
                bottom: 0;
                left: auto;
                width: 4px;
                height: 100%;
            }
            .rzslider.rz-vertical .rz-pointer {
                top: auto;
                bottom: 0;
                left: -14px !important;
            }
            .rzslider.rz-vertical .rz-bubble {
                bottom: 0;
                left: 16px !important;
                margin-left: 3px;
            }
            .rzslider.rz-vertical .rz-ticks {
                top: 0;
                left: -3px;
                z-index: 1;
                width: 0;
                height: 100%;
            }
            .rzslider.rz-vertical .rz-tick {
                margin-top: 11px;
                margin-left: auto;
                vertical-align: middle;
            }
            .rzslider.rz-vertical .rz-tick-value {
                top: auto;
                left: 24px;
                -webkit-transform: translate(0, -28%);
                transform: translate(0, -28%);
            }
            .rzslider.rz-vertical .rz-tick-legend {
                top: auto;
                right: 24px;
                max-width: none;
                white-space: nowrap;
                -webkit-transform: translate(0, -28%);
                transform: translate(0, -28%);
            }
            .rzslider.rz-vertical .rz-ticks-values-under .rz-tick-value {
                right: 24px;
                bottom: auto;
                left: auto;
            }













            




        </style>
        <style type="text/css" data-href="node_modules/angular-ui-bootstrap/src/position/position.css">
            .uib-position-measure {
                display: block !important;
                visibility: hidden !important;
                position: absolute !important;
                top: -9999px !important;
                left: -9999px !important;
            }
            .uib-position-scrollbar-measure {
                position: absolute !important;
                top: -9999px !important;
                width: 50px !important;
                height: 50px !important;
                overflow: scroll !important;
            }
            .uib-position-body-scrollbar-measure {
                overflow: scroll !important;
            }

            
        </style>
        <style type="text/css" data-href="node_modules/angular-ui-bootstrap/src/tooltip/tooltip.css">
            [uib-popover-html-popup].popover.bottom-left > .arrow,
            [uib-popover-html-popup].popover.bottom-right > .arrow,
            [uib-popover-html-popup].popover.left-bottom > .arrow,
            [uib-popover-html-popup].popover.left-top > .arrow,
            [uib-popover-html-popup].popover.right-bottom > .arrow,
            [uib-popover-html-popup].popover.right-top > .arrow,
            [uib-popover-html-popup].popover.top-left > .arrow,
            [uib-popover-html-popup].popover.top-right > .arrow,
            [uib-popover-popup].popover.bottom-left > .arrow,
            [uib-popover-popup].popover.bottom-right > .arrow,
            [uib-popover-popup].popover.left-bottom > .arrow,
            [uib-popover-popup].popover.left-top > .arrow,
            [uib-popover-popup].popover.right-bottom > .arrow,
            [uib-popover-popup].popover.right-top > .arrow,
            [uib-popover-popup].popover.top-left > .arrow,
            [uib-popover-popup].popover.top-right > .arrow,
            [uib-popover-template-popup].popover.bottom-left > .arrow,
            [uib-popover-template-popup].popover.bottom-right > .arrow,
            [uib-popover-template-popup].popover.left-bottom > .arrow,
            [uib-popover-template-popup].popover.left-top > .arrow,
            [uib-popover-template-popup].popover.right-bottom > .arrow,
            [uib-popover-template-popup].popover.right-top > .arrow,
            [uib-popover-template-popup].popover.top-left > .arrow,
            [uib-popover-template-popup].popover.top-right > .arrow,
            [uib-tooltip-html-popup].tooltip.bottom-left > .tooltip-arrow,
            [uib-tooltip-html-popup].tooltip.bottom-right > .tooltip-arrow,
            [uib-tooltip-html-popup].tooltip.left-bottom > .tooltip-arrow,
            [uib-tooltip-html-popup].tooltip.left-top > .tooltip-arrow,
            [uib-tooltip-html-popup].tooltip.right-bottom > .tooltip-arrow,
            [uib-tooltip-html-popup].tooltip.right-top > .tooltip-arrow,
            [uib-tooltip-html-popup].tooltip.top-left > .tooltip-arrow,
            [uib-tooltip-html-popup].tooltip.top-right > .tooltip-arrow,
            [uib-tooltip-popup].tooltip.bottom-left > .tooltip-arrow,
            [uib-tooltip-popup].tooltip.bottom-right > .tooltip-arrow,
            [uib-tooltip-popup].tooltip.left-bottom > .tooltip-arrow,
            [uib-tooltip-popup].tooltip.left-top > .tooltip-arrow,
            [uib-tooltip-popup].tooltip.right-bottom > .tooltip-arrow,
            [uib-tooltip-popup].tooltip.right-top > .tooltip-arrow,
            [uib-tooltip-popup].tooltip.top-left > .tooltip-arrow,
            [uib-tooltip-popup].tooltip.top-right > .tooltip-arrow,
            [uib-tooltip-template-popup].tooltip.bottom-left > .tooltip-arrow,
            [uib-tooltip-template-popup].tooltip.bottom-right > .tooltip-arrow,
            [uib-tooltip-template-popup].tooltip.left-bottom > .tooltip-arrow,
            [uib-tooltip-template-popup].tooltip.left-top > .tooltip-arrow,
            [uib-tooltip-template-popup].tooltip.right-bottom > .tooltip-arrow,
            [uib-tooltip-template-popup].tooltip.right-top > .tooltip-arrow,
            [uib-tooltip-template-popup].tooltip.top-left > .tooltip-arrow,
            [uib-tooltip-template-popup].tooltip.top-right > .tooltip-arrow {
                top: auto;
                bottom: auto;
                left: auto;
                right: auto;
                margin: 0;
            }
            [uib-popover-html-popup].popover,
            [uib-popover-popup].popover,
            [uib-popover-template-popup].popover {
                display: block !important;
            }
        </style>
        <style type="text/css" data-href="node_modules/angular-ui-bootstrap/src/typeahead/typeahead.css">
            [uib-typeahead-popup].dropdown-menu {
                display: block;
            }
        </style>
        <style type="text/css" data-href="node_modules/angular-ui-bootstrap/src/timepicker/timepicker.css">
            .uib-time input {
                width: 50px;
            }
        </style>
        <style type="text/css" data-href="resources/assets/js/components/datepicker/datepicker.css">
            .uib-datepicker .uib-title {
                width: 100%;
            }
            .uib-day button,
            .uib-month button,
            .uib-year button {
                min-width: 100%;
            }
            .uib-left,
            .uib-right {
                width: 100%;
            }
        </style>
        <style type="text/css" data-href="resources/assets/js/components/datepickerPopup/popup.css">
            .uib-datepicker-popup.dropdown-menu {
                display: block;
                float: none;
                margin: 0;
            }
            .uib-button-bar {
                padding: 10px 9px 2px;
            }
        </style>
        <style type="text/css" data-href="resources/assets/js/components/label-placeholder/label-placeholder.css">
            .label-placeholder-wrapper {
                position: relative;
            }
            .label-placeholder-wrapper label {
                position: absolute;
            }
        </style>
        <style type="text/css" data-href="resources/assets/js/components/queue-panel/queue-panel.css">
            .bg-white {
                background-color: #fff;
            }
            .table tbody,
            .table th {
                font-size: 13px;
            }
            .log-list:first-child {
                background-color: #f75b24;
                border-color: #f75b24;
                color: #fff;
            }
            .box-jobs {
                cursor: pointer;
                width: 20% !important;
                height: 72px;
            }
            .box-jobs h5 {
                height: 28px;
            }
            .queues th {
                text-align: right;
            }










            
        </style>
	 <style>
    .fa-inverse {
      color: black;
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">


    </head>
	<?php 


		$origem = $_POST['origem'];
		$destino = $_POST['destino'];
		$datepickerida = $_POST['datepickerida'];
		$datepickervolta = $_POST['datepickervolta'];
		$passageiros = $_POST['npass'];




        $tax = $passageiros * 45 ;






   
$padrao = "/\((.*?)\)/";

// Extrair código IATA da variável $origem
preg_match($padrao, $origem, $matchesOrigem);
if (isset($matchesOrigem[1])) {
    $origemIata = substr($matchesOrigem[1], 0, 3);
} else {
    echo "Código IATA não encontrado em \$origem.";
}

// Extrair código IATA da variável $destino
preg_match($padrao, $destino, $matchesDestino);
if (isset($matchesDestino[1])) {
    $destinoIata = substr($matchesDestino[1], 0, 3);
} else {
    echo "Código IATA não encontrado em \$destino.";
}




      $json = file_get_contents('aeroporto.json'); // Lê o conteúdo do arquivo JSON

      $data = json_decode($json, true); // Decodifica o JSON para um array associativo
      
     
      $origemLat = null;
      $origemLng = null;
      $destinoLat = null;
      $destinoLng = null;
      
      foreach ($data as $item) {
          if (isset($item['iata_code'])) {
              if ($item['iata_code'] === $origemIata) {
                  $origemLat = $item['_geoloc']['lat'];
                  $origemLng = $item['_geoloc']['lng'];
              } elseif ($item['iata_code'] === $destinoIata) {
                  $destinoLat = $item['_geoloc']['lat'];
                  $destinoLng = $item['_geoloc']['lng'];
              }
          }
      }
      
 
      

// formula para calcular distancia 

      function calcularDistancia($lat1, $lng1, $lat2, $lng2) {
        $raioTerra = 6371; // Raio médio da Terra em quilômetros
    
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
    
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    
        $distancia = $raioTerra * $c;
    
        return $distancia;
    }
    // colocar uma varivel que puxa da db um valor para substituir uma % a menos assim ganhando controle da situacao por um painel admin

    $distanciaab = calcularDistancia($origemLat, $origemLng, $destinoLat, $destinoLng);
    

    $velocidade_mpm = 0.26 * 1000 / 60; // Velocidade em metros por minuto
    $velocidade_mpm2 = 0.28 * 1000 / 60; // Velocidade em metros por minuto
    $velocidade_mpm3 = 0.30 * 1000 / 60; // Velocidade em metros por minuto
    $velocidade_mpm4 = 0.32 * 1000 / 60; // Velocidade em metros por minuto

    $tempo_em_minutos = $distanciaab / $velocidade_mpm; // Tempo em minutos
    $horas = floor($tempo_em_minutos / 60); // Parte inteira das horas
    $minutos = $tempo_em_minutos % 60; // Minutos restantes
    
    $tempo_em_minutos2 = $distanciaab / $velocidade_mpm2; // Tempo em minutos
    $horas2 = floor($tempo_em_minutos2 / 60); // Parte inteira das horas
    $minutos2 = $tempo_em_minutos2 % 60; // Minutos restantes
    
    $tempo_em_minutos3 = $distanciaab / $velocidade_mpm3; // Tempo em minutos
    $horas3 = floor($tempo_em_minutos3 / 60); // Parte inteira das horas
    $minutos3 = $tempo_em_minutos3 % 60; // Minutos restantes
    
    $tempo_em_minutos4 = $distanciaab / $velocidade_mpm4; // Tempo em minutos
    $horas4 = floor($tempo_em_minutos4 / 60); // Parte inteira das horas
    $minutos4 = $tempo_em_minutos4 % 60; // Minutos restantes
    


?>



<?php


// Derivadas do destino
$destino_formatado = preg_replace('/\([^)]+\)/', '', $destino);
$destino_tres_letras = substr($destino, 3);

// Derivadas da origem
$origem_formatada = preg_replace('/\([^)]+\)/', '', $origem);
$origem_tres_letras = substr($origem, 3);


?>










    <body
        id="app-layout"
        logged-user="null"
        class="search"
        ng-init="menu.opened = ''"
        ng-class="{'menu-opened': menu.opened, 'scroll-page-blocked' : pageIsBlocked}"
        config='{
        offerCarOnConfirmationActive: true,
        localizaUrl: "https:\/\/api-carros.123milhas.com\/api\/",
        bannerConciergeFlightsNational: true,
        bannerConciergeFlightsInternational: true,
        bannerConciergeExhibition: true,
        loyaltyExhibitionHotels: true,
        loyaltyAccrualHotels: true,
        hotelRetroactiveDays: 90,
        neighbourhoodFilterIsActive: &apos;&apos;,
        bannerSearchHotelsDesktopActive: &apos;1&apos;,
        bannerSearchHotelsMobileActive: &apos;1&apos;,
        searchGlobalTabActive: &apos;1&apos;,
        searchDesktopTabActive: &apos;1&apos;,
        searchMobileTabActive: &apos;&apos;,
        recaptchaGlobalActive: &apos;1&apos;,
        recaptchaCouponActive: &apos;1&apos;,
        recaptchaLoginActive: &apos;1&apos;,
        recaptchaErrorMessage: &apos;Erro ao validar captcha&apos;,
        recaptchaV2PublicKey: &apos;6LfeBWwbAAAAAFgD5Dap7Q-6jliyZ3xwqtBg8cRW&apos;,
        MIN_DAYS_FOR_SEARCH: 0,
        MAX_DAYS_FOR_SITE_CALENDAR: 366,
        isMobile: 0,
        isTablet: 0,
        enableBookingRedirect: false,
        bookingExpiration: 6,
        offerHotelOnConfirmationActive: true,
                localizaDiscount: 1,
                        assistCardDiscount: 1,
                isPackagesForTrend: true,
        showPackageClassService: false,
        homeFormOrder: {"flights":0,"hotels":1,"travel_packages":2,"insurance":3,"cars":4,"external_travel_packages":5,"external_hotels":3},
        urlCars: "https:\/\/carros.123milhas.com\/carros",
        showLoyaltySearch: true,
        retroactiveEnabled: true,
        loyaltyLoginUrl: "https:\/\/123fidelidade.com\/login",
        sphinxEnabled: true,
        buyPointsUrl: "https:\/\/123fidelidade.com\/compra-de-pontos",
        fingerprintApiKey: "8NGoEftBcva5KeblkqX2"
    }'
        style=""
    >
       
    


    <script>
  // Espera o evento 'load' para garantir que a página foi completamente carregada
  window.addEventListener('load', function() {
    var loadingModal = document.getElementById('loadingModal');
    
    // Adiciona a classe 'show' ao elemento para exibi-lo
    loadingModal.classList.add('show');
    
    // Define um atraso de 5 segundos (5000 milissegundos)
    setTimeout(function() {
      // Remove a classe 'show' para ocultar o elemento
      loadingModal.classList.remove('show');
    }, 10000);
  });
</script>
<script>
  window.addEventListener('load', function() {
    var loadingModal = document.getElementById('loadingModal');
    var progressBarFill = document.querySelector('.progress-bar-fill');
    var progress = 0;
    
    loadingModal.classList.add('show');
    
    var intervalId = setInterval(function() {
      progress += 2; // Incremento de 2 a cada intervalo de tempo
      
      progressBarFill.style.transition = 'width 0.3s ease'; // Adiciona a transição suave
      
      progressBarFill.style.width = progress + '%';
      
      if (progress >= 200) {
        clearInterval(intervalId); // Interrompe o intervalo quando o progresso atingir 100%
        
        // Remove a transição após a animação
        setTimeout(function() {
          progressBarFill.style.transition = '';
        }, 200);
        
        loadingModal.classList.remove('show');
      }
    }, 50); // Intervalo de tempo para atualizar o progresso (50 ms no exemplo)
  });
</script>
<style>
    
    /* Modal Styles */
.modal {
  display: none;
  position: fixed;
  z-index: 9999;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: #f7f5f6;
}

.modal-content {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background-color: #f7f5f6;
  padding: 20px;
  text-align: center;
}

/* Progress Bar Styles */
#loadingModal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(51, 51, 51, 0.8);
      z-index: 9999;
    }

    .progress-bar {
      width: 100%;
      height: 30px;
      background-color: #f2f2f2;
      border-radius: 5px;
      overflow: hidden;
    }

    .progress-bar-fill {
      height: 100%;
      background-color: #f06531;
      width: 0;
    }#f06531
    
    
    </style>

    <div id="loadingModal" class="modal">
            <div class="modal-content">
              <img src="_next/loading-search-airplane.gif" alt="Loading GIF">
              <div class="progress-bar">
                <div class="progress-bar-fill"></div>
              </div>
            </div>
          </div>



        <nav class="hidden-xs nav-header">
            <div class="nav-header__container" ng-controller="NavbarController as vm">
                <a href="https://123milhas.com">
                    <img class="nav-header__logo" src="_next/logo-123-horizontalb4cb.webp" alt="123 Milhas" />
                </a>
                <ul class="nav-header__items">
                    <!---->
                    <li class="nav-header__item nav-header__item--info nav-header__box-tooltip hidden" ng-class="{hidden: timeLeftSearch <= 0}" ng-if="searchExpires" translate="no">
                        <i class="nav-header__icon nav-header__icon--default theme-icon--outlined-clock"></i>
                        <span class="theme-text--subtitle-1" ttl="timeLeftSearch" expires="searchExpires" callbacks="timeWarnings" callback="onTimeWarning(ttl)">&nbsp;-64:42</span>
                        <tool-tip-wrapper position="bottom" class="tool-tip-wrapper--timer tool-tip-wrapper--balloon">
                            <ng-transclude
                                class="tool-tip-wrapper__holder tool-tip-wrapper__holder--bottom"
                                ng-class="{'tool-tip-wrapper__default' : vm.type === 'default','tool-tip-wrapper__holder--error' : vm.type === 'error','tool-tip-wrapper__holder--bottom' : vm.position === 'bottom','tool-tip-wrapper__holder--left' : vm.position === 'left','tool-tip-wrapper__holder--right' : vm.position === 'right','tool-tip-wrapper__holder--top-left' : vm.position === 'top-left','tool-tip-wrapper__holder--top-right' : vm.position === 'top-right','tool-tip-wrapper__holder--bottom-right' : vm.position === 'bottom-right'}"
                            >
                                <div class="theme-text--body-2">Tempo restante da sessão</div>
                                <div class="theme-text--body-3 theme-text--fake-black">
                                    Para garantir os menores preços para você precisamos atualizar sua busca a cada 30 minutos.
                 
                                
                                    </div>
                            </ng-transclude>
                        </tool-tip-wrapper>
                    </li>
                    <!---->
                    <li class="nav-header__loyalty-item">
                        <fidelidade-header is-loyalty="vm.isLoyalty" loyalty-url="https://123fidelidade.com" points="vm.pointsBalance">
                            <a target="_blank" ng-href="https://123fidelidade.com" class="fidelidade-group" href="https://123fidelidade.com">
                                <img class="fidelidade-group__logo--desktop nav-header__logo--fidelidade" src="_next/logo-123fidelidade297c.webp" alt="123 Fidelidade" />
                                <img class="fidelidade-group__logo--mobile nav-header__logo" src="_next/loyalty-badge.svg" alt="123 Fidelidade" />
                                <!---->
                            </a>
                        </fidelidade-header>
                    </li>
                    <li class="nav-header__item">
                        <a class="nav-header__item--link theme-text--button-3 theme-text--smoke" rel="nofollow" href="/blog" target="_blank"> <i class="fa fa-compass fa-2x"></i>Conexão123 </a>
                    </li>
                    <li class="nav-header__item">
                        <a class="nav-header__item--link theme-text--button-3 theme-text--smoke" href="/faq" target="_blank"> <i class="fa fa-comments fa-2x""></i>Ajuda </a>
                    </li>
                    <div
                        ng-init='isGuest=true;
                routeLogin="https:\/\/123milhas.com\/v2\/login";
                routeHome="https:\/\/123milhas.com\/meu-perfil";
                routeExit="https:\/\/123milhas.com\/sair";
                routeRegister="https:\/\/123milhas.com\/registrar";
                '
                    >
                        <user-login-header is-guest="isGuest" route-login="routeLogin" route-home="routeHome" route-exit="routeExit" route-register="routeRegister" first-name="firstName" should-open-modal="false">
                            <li class="nav-header__item dropdown" uib-dropdown="" on-toggle="toggled(open)">
                                <!---->
                                <a
                                    class="nav-header__item--link theme-text--button-3 theme-text--smoke"
                                    ng-class="{'theme-text--caption-1': vm.Config.isMobile }"
                                    ng-click="vm.handleLogin()"
                                    ng-if="!vm.firstName &amp;&amp; !vm.user.firstname &amp;&amp; !vm.socialName"
                                >
                                    <i class="fa fa-bars fa-2x" ng-click="vm.handleLogin()"></i>
                                    <!---->
                                    <span ng-if="!vm.Config.isMobile"> Menu </span>
                                    <!---->
                                </a>
                                <!---->
                                <!---->
                                <!---->
                                <!---->
                            </li>
                        </user-login-header>
                    </div>
                </ul>
            </div>
        </nav>
        <nav class="top-flight-search-form">
            <div class="navbar-collapse collapse" id="app-navbar-collapse" uib-collapse="menu.opened != 'searchForm'" aria-expanded="false" aria-hidden="true" style="height: 0px; top: 0px;">
                <div class="">
                    <script type="text/ng-template" id="autocomplete-airport.html">
                        <a class="airport">
                            {{match.model.display_name}}
                        </a>
                    </script>
                    <div ng-controller="SearchCtrl as vm">
                        <top-search-form
                            origin="São Paulo - Todos os Aeroportos (SAO)"
                            origin-code="SAO"
                            destination="Rio de Janeiro - Todos os Aeroportos (RIO)"
                            destination-code="RIO"
                            start-date="vm.trip.outbound_date"
                            end-date="vm.trip.inbound_date"
                            rooms="vm.trip.package.rooms"
                            class="top-bar"
                            search-type="1"
                            go-back-action="vm.goBackToPreviousPage()"
                            passengers="vm.trip.passengers"
                            cabin="3"
                            departure="vm.trip.departure_location"
                            arrival="vm.trip.arrival_location"
                            inter="vm.trip.isInter"
                            is-mobile="false"
                        >
                            <div class="top-search-form__container" ng-class="{'top-search-form__container': vm.searchType === vm.SEARCH_TYPES.hotels &amp;&amp; vm.isMobile}" ng-click="vm.isEditable &amp;&amp; vm.openFormModal()">
                                <!---->
                                <!---->
                                <!---->
                                <search-header-top
                                    ng-if="vm.searchType === vm.SEARCH_TYPES.flights || vm.searchType === vm.SEARCH_TYPES.travelPackages"
                                    ng-show="(vm.searchType === vm.SEARCH_TYPES.travelPackages &amp;&amp; !vm.Config.isMobile &amp;&amp; !vm.Config.isTablet) ||
                 (vm.searchType === vm.SEARCH_TYPES.flights &amp;&amp; !vm.Config.isMobile)"
                                    ng-class="{'hidden': vm.showForm}"
                                    origin="São Paulo - Todos os Aeroportos (SAO)"
                                    destination="Rio de Janeiro - Todos os Aeroportos (RIO)"
                                    start-date="::vm.tripStartDate"
                                    end-date="::vm.tripEndDate"
                                    rooms="::vm.rooms"
                                    passengers="::vm.passengers"
                                    show-menu="vm.showMenu"
                                    inter="::vm.inter"
                                    cabin="3"
                                    search-type="1"
                                    show-class-service="vm.showClassService"
                                    class=""
                                >
                                    <div class="search-header-top__holder" ng-class="{'search-header-top__holder--minor' : !vm.endDate }">
                                        <!---->
                                        <div class="search-header-top__item" ng-if="vm.origin">
                                            <p class="theme-text--caption-1">Origem</p>
                                            <span class="theme-text--body-4"> <?php  echo $origem; ?></span>
                                          
   
                                           



                                        </div>
                                        <!---->
                                        <div class="search-header-top__item">
                                            <p class="theme-text--caption-1">Destino</p>
                                            <span class="theme-text--body-4"> <?php echo  $destino ;?> </span>
                                        </div>
                                        <div class="search-header-top__item">
                                            <p class="theme-text--caption-1">Ida</p>
                                            <span class="theme-text--body-4"> <?php echo  $datepickerida ;?> </span>
                                        </div>
                                        <!---->
                                        <div ng-if="::vm.endDate" class="search-header-top__item">
                                            <p class="theme-text--caption-1">Volta</p>
                                            <span class="theme-text--body-4"><?php echo  $datepickervolta ;?></span>

                                        </div>
                                        <!---->
                                        <div class="search-header-top__item">
                                            <p class="theme-text--caption-1">Passageiros</p>
                                            <span class="theme-text--body-4"> <?php echo  $passageiros ;?>  </span>
                                        </div>
                                        <ng-transclude>
                                            <!---->
                                            <theme-button
                                                ng-if="!vm.dontShowButtonSearch &amp;&amp; vm.isEditable &amp;&amp; !vm.Config.isMobile"
                                                button-id="new-flight-search"
                                                class="payment-wrapper__theme-button payment-wrapper__theme-button--new-search top-hotel-search-form__button-col"
                                                icon-class="theme-icon--outlined-search theme-button__icon--large"
                                                button-text="'NOVA BUSCA'"
                                                icon-placement="left"
                                                fill="solid"
                                                format="rectangular"
                                                color="tangerine"
                                                ng-click="vm.showForm = !vm.showForm"
                                                button-class="theme-button__text--fake_black"
                                            >
                                            <button ng-disabled="vm.disabled" class="ripple btn rectangular theme-button--tangerine" onclick="window.location.href = 'index.html';" type="button" ripple="">
    <span class="theme-button__label theme-text--button-2">NOVA BUSCA</span>
    <!---->
    <i
        ng-if="vm.iconClass"
        class="fa fa-search fa-2x"
        ng-class="{'theme-button__icon--rotated': vm.iconRotated }"
    ></i>
    <!---->
    <span class="ripple__container"></span>
</button>
                                            </theme-button>
                                            <!---->
                                        </ng-transclude>
                                    </div>
                                </search-header-top>
                                <!---->
                                <!---->
                                <flight-search-summary
                                    ng-if="!vm.showForm &amp;&amp; vm.searchType === vm.SEARCH_TYPES.flights"
                                    ng-show="(vm.searchType === vm.SEARCH_TYPES.travelPackages &amp;&amp; vm.isMobile) ||
                 (vm.searchType === vm.SEARCH_TYPES.flights &amp;&amp; vm.Config.isMobile)"
                                    departure="vm.departure"
                                    arrival="vm.arrival"
                                    start-date="vm.startDate"
                                    end-date="vm.endDate"
                                    class="ng-hide"
                                >
                                    <div class="flight-search-summary">
                                        <div>
                                            <div class="flight-search-summary__header">
                                                <div class="flight-search-summary__text theme-text--head-1">SAO</div>
                                                <i class="flight-search-summary__icon theme-icon--outlined-swap-2"></i>
                                                <div class="flight-search-summary__text theme-text--head-1">RIO</div>
                                            </div>
                                            <div>
                                                <!---->
                                                <div ng-if="vm.endDate" class="flight-search-summary__text theme-text--caption-1">IDA: Sáb, 17 jun 23</div>
                                                <!---->
                                                <!---->
                                                <!---->
                                                <div ng-if="vm.endDate" class="flight-search-summary__text theme-text--caption-1">VOLTA: Seg, 19 jun 23</div>
                                                <!---->
                                            </div>
                                        </div>
                                        <div class="flight-search-summary__button">
                                            <!---->
                                            <button onclick="window.location.href='index.php'">Ir para Index</button>

                                        </div>
                                    </div>
                                </flight-search-summary>
                                <!---->
                                <!---->
                                <!---->
                            </div>
                        </top-search-form>
                    </div>
                </div>
            </div>
        </nav>
        <div ng-class="vm.data.loading ? 'group-search__holder--loading' : 'group-search__holder'" ng-controller="GroupsCtrl as vm" ng-click="vm.hideTopForm()" class="group-search__holder">
            <!---->
            <div ng-if="!vm.boxSearchIsEnabled" class="container container-small container-search flights-container">
                <!---->
                <!---->
                <div ng-if="vm.data">
                    <div class="search__main-content">
                        <!---->
                        <div id="searchFilterGroup" ng-if="Object.keys(vm.results.flights).length !== 0" class="search__group-filter-section" ng-class="{hidden: vm.data.loading}">
                        <a ng-if="!vm.isLoading"
   class="checkout-page__action-link hidden-xs"
   href="index.html"
   ng-click="vm.goBackToPreviousPage()"
   style="text-decoration: none;">
   <img src="_next/seta.png" width="25" height="25">
   <span class="action-link__label theme-text--button-1">Voltar para busca</span>
</a>
                            <group-filter
                                search-id="vm.data.id"
                                trip="vm.data.params"
                                is-inter="vm.data.isInter"
                                loading="vm.data.loading"
                                groups="vm.results.groups"
                                flights="vm.results.flights"
                                initial-sort="TotalPriceGlobal"
                                show-fare-filters="vm.showFareFilters"
                            >
                                <button
                                    type="button"
                                    class="filters-opened visible-sm visible-md btn btn-default-v2 btn-toggle-filters ng-animate-disabled left-to-right"
                                    ng-class="{'bottom-to-top': vm.isTravelPackageSearch,'left-to-right': !vm.isTravelPackageSearch,}"
                                    ng-click="vm.toggleFilters()"
                                >
                                    <!---->
                                    <i ng-if="!vm.showFilters" class="fa fa-filter"></i>
                                    <!---->
                                    <!---->
                                    <!---->
                                </button>
                                <div class="container-filter group-filter-package visible-lg left-to-right" ng-class="{'visible-lg': !vm.showFilters,'bottom-to-top': vm.isTravelPackageSearch,'left-to-right': !vm.isTravelPackageSearch,}">
                                    <div class="hidden-xs group-filter-package__title">
                                        <span class="theme-text--head-1">FILTRO</span> <span class="group-filter-package__btn-clear" ng-click="vm.resetSearchPaginator(); vm.clearFilters()"> Limpar </span>
                                    </div>
                                    <hr class="group-filter-package_separator" />
                                    <sticky-navbar description="Filtrar Pesquisa" on-return="vm.toggleFilters()">
                                        <div ng-class="{'sticky-navbar__top-header--not-fixed' : vm.notFixed}" class="visible-xs visible-sm sticky-navbar__top-header">
                                            <div class="sticky-navbar__container">
                                                <button ng-click="vm.onClose($event)" type="button" class="btn sticky-navbar__btn-go-back theme-text--smoke"><i class="theme-icon--outlined-back"></i></button>
                                                <!---->
                                                <label ng-if="vm.description" class="sticky-navbar__description theme-text--subtitle-1">Filtrar Pesquisa </label>
                                                <!---->
                                                <ng-transclude> </ng-transclude>
                                            </div>
                                        </div>
                                    </sticky-navbar>
                                    <!---->
                                    <h6 class="group-filter-package__sub-title">Paradas</h6>
                                    <text-selection-filter
                                        select-all-text="Todas as paradas"
                                        list="vm.stops"
                                        use-select-all="true"
                                        on-filter-is-changed="vm.onChangeStopFilter({filter : filter})"
                                        class="hotel-filters-wrapper__hotel-star-filter hotel-filters-wrapper__hotel-item-filter"
                                        total-amount="vm.qtyAllStops"
                                    >
                                        <!---->
                                        <div class="filter-base__checkbox-holder" ng-if="vm.useSelectAll">
                                            <custom-checkbox-item class="text-selection-filter__checkbox-item theme-text--body-1" model="vm.allItensIsSelected" amount="vm.totalAmount" icon-position="" on-change="vm.onSelectAll()">
                                                <label
                                                    class="custom-checkbox-item__checkbox-name ng-pristine ng-valid ng-valid-required"
                                                    ng-form="form"
                                                    ng-class="{'custom-checkbox-item__checkbox-name--not-allowed' : vm.disabled,'custom-checkbox-item__checkbox-name--wraped': vm.required,}"
                                                >
                                                    <input
                                                        id="checkbox-0.7229657951412796"
                                                        type="checkbox"
                                                        ng-model="vm.model"
                                                        ng-change="vm.onChange()"
                                                        ng-disabled="vm.disabled"
                                                        ng-required="vm.required"
                                                        name=""
                                                        class="custom-checkbox-item__checkbox-item ng-pristine ng-untouched ng-valid ng-not-empty ng-valid-required"
                                                        ng-class="{'custom-checkbox-item__checkbox-item--invalid': vm.required &amp;&amp; vm.isInvalid(form[vm.inputName]) }"
                                                        checked />
                                                    <ng-transclude class="custom-checkbox-item__transcluded-value"> <span>Todas as paradas</span> </ng-transclude>
                                                    <span
                                                        class="custom-checkbox-item__custom-checkbox-icon"
                                                        ng-class="{'custom-checkbox-item__custom-checkbox-icon--left': vm.iconPosition === 'left','custom-checkbox-item__custom-checkbox-icon--right': vm.iconPosition === 'right'}"
                                                    >
                                                        <!---->
                                                        <check-icon ng-if="vm.model" class="custom-checkbox-item__check-icon check-icon--whitened">
                                                            <span class="check-icon__holder"></span> <ng-transclude class="transcluded check-icon__text"> </ng-transclude>
                                                        </check-icon>
                                                        <!---->
                                                    </span>
                                                    <!---->
                                                    <label class="custom-checkbox-item__checkbox-amount theme-text--caption-1 theme-text--smoke" ng-if="vm.showAmount">4</label>
                                                    <!---->
                                                    <!---->
                                                </label>
                                            </custom-checkbox-item>
                                        </div>
                                        <!---->
                                        <!---->
                                        <div class="filter-base__checkbox-holder" ng-repeat="item in vm.list | limitTo : vm.limitToMaxShowItens track by $index">
                                            <custom-checkbox-item
                                                class="text-selection-filter__checkbox-item theme-text--body-1 theme-text--fake-black"
                                                disabled="!item.amount &amp;&amp; !vm.enableAllOptions"
                                                model="item.selected"
                                                icon-position=""
                                                on-change="vm.onSelectItem(item.name)"
                                                amount="item.amount"
                                            >
                                                <label
                                                    class="custom-checkbox-item__checkbox-name ng-pristine ng-valid ng-valid-required"
                                                    ng-form="form"
                                                    ng-class="{'custom-checkbox-item__checkbox-name--not-allowed' : vm.disabled,'custom-checkbox-item__checkbox-name--wraped': vm.required,}"
                                                >
                                                    <input
                                                        id="checkbox-0.6381425398403038"
                                                        type="checkbox"
                                                        ng-model="vm.model"
                                                        ng-change="vm.onChange()"
                                                        ng-disabled="vm.disabled"
                                                        ng-required="vm.required"
                                                        name=""
                                                        class="custom-checkbox-item__checkbox-item ng-pristine ng-untouched ng-empty ng-valid ng-valid-required"
                                                        ng-class="{'custom-checkbox-item__checkbox-item--invalid': vm.required &amp;&amp; vm.isInvalid(form[vm.inputName]) }"
                                                    />
                                                    <ng-transclude class="custom-checkbox-item__transcluded-value">
                                                        <!---->
                                                        <span ng-if="!vm.textTransformation">Direto</span>
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                    </ng-transclude>
                                                    <span
                                                        class="custom-checkbox-item__custom-checkbox-icon"
                                                        ng-class="{'custom-checkbox-item__custom-checkbox-icon--left': vm.iconPosition === 'left','custom-checkbox-item__custom-checkbox-icon--right': vm.iconPosition === 'right'}"
                                                    >
                                                        <!---->
                                                    </span>
                                                    <!---->
                                                    <label class="custom-checkbox-item__checkbox-amount theme-text--caption-1 theme-text--smoke" ng-if="vm.showAmount">4</label>
                                                    <!---->
                                                    <!---->
                                                </label>
                                            </custom-checkbox-item>
                                        </div>
                                        <!---->
                                        <div class="filter-base__checkbox-holder" ng-repeat="item in vm.list | limitTo : vm.limitToMaxShowItens track by $index">
                                            <custom-checkbox-item
                                                class="text-selection-filter__checkbox-item theme-text--body-1 theme-text--fake-black"
                                                disabled="!item.amount &amp;&amp; !vm.enableAllOptions"
                                                model="item.selected"
                                                icon-position=""
                                                on-change="vm.onSelectItem(item.name)"
                                                amount="item.amount"
                                            >
                                                <label
                                                    class="custom-checkbox-item__checkbox-name ng-pristine ng-valid ng-valid-required"
                                                    ng-form="form"
                                                    ng-class="{'custom-checkbox-item__checkbox-name--not-allowed' : vm.disabled,'custom-checkbox-item__checkbox-name--wraped': vm.required,}"
                                                >
                                                    <input
                                                        id="checkbox-0.4509181273867118"
                                                        type="checkbox"
                                                        ng-model="vm.model"
                                                        ng-change="vm.onChange()"
                                                        ng-disabled="vm.disabled"
                                                        ng-required="vm.required"
                                                        name=""
                                                        class="custom-checkbox-item__checkbox-item ng-pristine ng-untouched ng-empty ng-valid ng-valid-required"
                                                        ng-class="{'custom-checkbox-item__checkbox-item--invalid': vm.required &amp;&amp; vm.isInvalid(form[vm.inputName]) }"
                                                    />
                                                    <ng-transclude class="custom-checkbox-item__transcluded-value">
                                                        <!---->
                                                        <span ng-if="!vm.textTransformation">1 parada</span>
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                    </ng-transclude>
                                                    <span
                                                        class="custom-checkbox-item__custom-checkbox-icon"
                                                        ng-class="{'custom-checkbox-item__custom-checkbox-icon--left': vm.iconPosition === 'left','custom-checkbox-item__custom-checkbox-icon--right': vm.iconPosition === 'right'}"
                                                    >
                                                        <!---->
                                                    </span>
                                                    <!---->
                                                    <label class="custom-checkbox-item__checkbox-amount theme-text--caption-1 theme-text--smoke" ng-if="vm.showAmount">3</label>
                                                    <!---->
                                                    <!---->
                                                </label>
                                            </custom-checkbox-item>
                                        </div>
                                        <!---->
                                        <div class="filter-base__checkbox-holder" ng-repeat="item in vm.list | limitTo : vm.limitToMaxShowItens track by $index">
                                            <custom-checkbox-item
                                                class="text-selection-filter__checkbox-item theme-text--body-1 theme-text--fake-black"
                                                disabled="!item.amount &amp;&amp; !vm.enableAllOptions"
                                                model="item.selected"
                                                icon-position=""
                                                on-change="vm.onSelectItem(item.name)"
                                                amount="item.amount"
                                            >
                                                <label
                                                    class="custom-checkbox-item__checkbox-name ng-pristine ng-valid ng-valid-required custom-checkbox-item__checkbox-name--not-allowed"
                                                    ng-form="form"
                                                    ng-class="{'custom-checkbox-item__checkbox-name--not-allowed' : vm.disabled,'custom-checkbox-item__checkbox-name--wraped': vm.required,}"
                                                >
                                                    <input
                                                        id="checkbox-0.6634108395795912"
                                                        type="checkbox"
                                                        ng-model="vm.model"
                                                        ng-change="vm.onChange()"
                                                        ng-disabled="vm.disabled"
                                                        ng-required="vm.required"
                                                        name=""
                                                        class="custom-checkbox-item__checkbox-item ng-pristine ng-untouched ng-empty ng-valid ng-valid-required"
                                                        ng-class="{'custom-checkbox-item__checkbox-item--invalid': vm.required &amp;&amp; vm.isInvalid(form[vm.inputName]) }"
                                                        disabled="disabled"
                                                    />
                                                    <ng-transclude class="custom-checkbox-item__transcluded-value">
                                                        <!---->
                                                        <span ng-if="!vm.textTransformation">2 ou mais paradas</span>
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                    </ng-transclude>
                                                    <span
                                                        class="custom-checkbox-item__custom-checkbox-icon"
                                                        ng-class="{'custom-checkbox-item__custom-checkbox-icon--left': vm.iconPosition === 'left','custom-checkbox-item__custom-checkbox-icon--right': vm.iconPosition === 'right'}"
                                                    >
                                                        <!---->
                                                    </span>
                                                    <!---->
                                                    <label class="custom-checkbox-item__checkbox-amount theme-text--caption-1 theme-text--smoke" ng-if="vm.showAmount">0</label>
                                                    <!---->
                                                    <!---->
                                                </label>
                                            </custom-checkbox-item>
                                        </div>
                                        <!---->
                                        <!---->
                                    </text-selection-filter>
                                    <hr class="group-filter-package_separator" />
                                    <!---->
                                    <h6 class="group-filter-package__sub-title">Companhia</h6>
                                    <text-selection-filter
                                        select-all-text="Todas as companhias"
                                        list="vm.airlinesList"
                                        use-select-all="true"
                                        max-itens-to-show="5"
                                        on-filter-is-changed="vm.onChangeAirlineFilter({filter : filter})"
                                        text-transformation="uppercase"
                                        total-amount="vm.qtyAllAirlines"
                                        class="hotel-filters-wrapper__hotel-star-filter hotel-filters-wrapper__hotel-item-filter"
                                    >
                                        <!---->
                                        <div class="filter-base__checkbox-holder" ng-if="vm.useSelectAll">
                                            <custom-checkbox-item class="text-selection-filter__checkbox-item theme-text--body-1" model="vm.allItensIsSelected" amount="vm.totalAmount" icon-position="" on-change="vm.onSelectAll()">
                                                <label
                                                    class="custom-checkbox-item__checkbox-name ng-pristine ng-valid ng-valid-required"
                                                    ng-form="form"
                                                    ng-class="{'custom-checkbox-item__checkbox-name--not-allowed' : vm.disabled,'custom-checkbox-item__checkbox-name--wraped': vm.required,}"
                                                >
                                                    <input
                                                        id="checkbox-0.3656217489098761"
                                                        type="checkbox"
                                                        ng-model="vm.model"
                                                        ng-change="vm.onChange()"
                                                        ng-disabled="vm.disabled"
                                                        ng-required="vm.required"
                                                        name=""
                                                        class="custom-checkbox-item__checkbox-item ng-pristine ng-untouched ng-valid ng-not-empty ng-valid-required"
                                                        ng-class="{'custom-checkbox-item__checkbox-item--invalid': vm.required &amp;&amp; vm.isInvalid(form[vm.inputName]) }"
                                                        checked  />
                                                    <ng-transclude class="custom-checkbox-item__transcluded-value"> <span>Todas as companhias</span> </ng-transclude>
                                                    <span
                                                        class="custom-checkbox-item__custom-checkbox-icon"
                                                        ng-class="{'custom-checkbox-item__custom-checkbox-icon--left': vm.iconPosition === 'left','custom-checkbox-item__custom-checkbox-icon--right': vm.iconPosition === 'right'}"
                                                    >
                                                        <!---->
                                                        <check-icon ng-if="vm.model" class="custom-checkbox-item__check-icon check-icon--whitened">
                                                            <span class="check-icon__holder"></span> <ng-transclude class="transcluded check-icon__text"> </ng-transclude>
                                                        </check-icon>
                                                        <!---->
                                                    </span>
                                                    <!---->
                                                    <label class="custom-checkbox-item__checkbox-amount theme-text--caption-1 theme-text--smoke" ng-if="vm.showAmount">2</label>
                                                    <!---->
                                                    <!---->
                                                </label>
                                            </custom-checkbox-item>
                                        </div>
                                        <!---->
                                        <!---->
                                        <div class="filter-base__checkbox-holder" ng-repeat="item in vm.list | limitTo : vm.limitToMaxShowItens track by $index">
                                            <custom-checkbox-item
                                                class="text-selection-filter__checkbox-item theme-text--body-1 theme-text--fake-black"
                                                disabled="!item.amount &amp;&amp; !vm.enableAllOptions"
                                                model="item.selected"
                                                icon-position=""
                                                on-change="vm.onSelectItem(item.name)"
                                                amount="item.amount"
                                            >
                                                <label
                                                    class="custom-checkbox-item__checkbox-name ng-pristine ng-valid ng-valid-required"
                                                    ng-form="form"
                                                    ng-class="{'custom-checkbox-item__checkbox-name--not-allowed' : vm.disabled,'custom-checkbox-item__checkbox-name--wraped': vm.required,}"
                                                >
                                                    <input
                                                        id="checkbox-0.09821163742201167"
                                                        type="checkbox"
                                                        ng-model="vm.model"
                                                        ng-change="vm.onChange()"
                                                        ng-disabled="vm.disabled"
                                                        ng-required="vm.required"
                                                        name=""
                                                        class="custom-checkbox-item__checkbox-item ng-pristine ng-untouched ng-empty ng-valid ng-valid-required"
                                                        ng-class="{'custom-checkbox-item__checkbox-item--invalid': vm.required &amp;&amp; vm.isInvalid(form[vm.inputName]) }"
                                                    />
                                                    <ng-transclude class="custom-checkbox-item__transcluded-value">
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <span ng-if="vm.textTransformation === 'uppercase'">TAM</span>
                                                        <!---->
                                                    </ng-transclude>
                                                    <span
                                                        class="custom-checkbox-item__custom-checkbox-icon"
                                                        ng-class="{'custom-checkbox-item__custom-checkbox-icon--left': vm.iconPosition === 'left','custom-checkbox-item__custom-checkbox-icon--right': vm.iconPosition === 'right'}"
                                                    >
                                                        <!---->
                                                    </span>
                                                    <!---->
                                                    <label class="custom-checkbox-item__checkbox-amount theme-text--caption-1 theme-text--smoke" ng-if="vm.showAmount">6</label>
                                                    <!---->
                                                    <!---->
                                                </label>
                                            </custom-checkbox-item>
                                        </div>
                                        <!---->
                                        <div class="filter-base__checkbox-holder" ng-repeat="item in vm.list | limitTo : vm.limitToMaxShowItens track by $index">
                                            <custom-checkbox-item
                                                class="text-selection-filter__checkbox-item theme-text--body-1 theme-text--fake-black"
                                                disabled="!item.amount &amp;&amp; !vm.enableAllOptions"
                                                model="item.selected"
                                                icon-position=""
                                                on-change="vm.onSelectItem(item.name)"
                                                amount="item.amount"
                                            >
                                                <label
                                                    class="custom-checkbox-item__checkbox-name ng-pristine ng-valid ng-valid-required"
                                                    ng-form="form"
                                                    ng-class="{'custom-checkbox-item__checkbox-name--not-allowed' : vm.disabled,'custom-checkbox-item__checkbox-name--wraped': vm.required,}"
                                                >
                                                    <input
                                                        id="checkbox-0.9447502742514464"
                                                        type="checkbox"
                                                        ng-model="vm.model"
                                                        ng-change="vm.onChange()"
                                                        ng-disabled="vm.disabled"
                                                        ng-required="vm.required"
                                                        name=""
                                                        class="custom-checkbox-item__checkbox-item ng-pristine ng-untouched ng-empty ng-valid ng-valid-required"
                                                        ng-class="{'custom-checkbox-item__checkbox-item--invalid': vm.required &amp;&amp; vm.isInvalid(form[vm.inputName]) }"
                                                    />
                                                    <ng-transclude class="custom-checkbox-item__transcluded-value">
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <span ng-if="vm.textTransformation === 'uppercase'">GOL</span>
                                                        <!---->
                                                    </ng-transclude>
                                                    <span
                                                        class="custom-checkbox-item__custom-checkbox-icon"
                                                        ng-class="{'custom-checkbox-item__custom-checkbox-icon--left': vm.iconPosition === 'left','custom-checkbox-item__custom-checkbox-icon--right': vm.iconPosition === 'right'}"
                                                    >
                                                        <!---->
                                                    </span>
                                                    <!---->
                                                    <label class="custom-checkbox-item__checkbox-amount theme-text--caption-1 theme-text--smoke" ng-if="vm.showAmount">0</label>
                                                    <!---->
                                                    <!---->
                                                </label>
                                            </custom-checkbox-item>
                                        </div>
                                        <!---->
                                        <div class="filter-base__checkbox-holder" ng-repeat="item in vm.list | limitTo : vm.limitToMaxShowItens track by $index">
                                            <custom-checkbox-item
                                                class="text-selection-filter__checkbox-item theme-text--body-1 theme-text--fake-black"
                                                disabled="!item.amount &amp;&amp; !vm.enableAllOptions"
                                                model="item.selected"
                                                icon-position=""
                                                on-change="vm.onSelectItem(item.name)"
                                                amount="item.amount"
                                            >
                                                <label
                                                    class="custom-checkbox-item__checkbox-name ng-pristine ng-valid ng-valid-required"
                                                    ng-form="form"
                                                    ng-class="{'custom-checkbox-item__checkbox-name--not-allowed' : vm.disabled,'custom-checkbox-item__checkbox-name--wraped': vm.required,}"
                                                >
                                                    <input
                                                        id="checkbox-0.3822495383868576"
                                                        type="checkbox"
                                                        ng-model="vm.model"
                                                        ng-change="vm.onChange()"
                                                        ng-disabled="vm.disabled"
                                                        ng-required="vm.required"
                                                        name=""
                                                        class="custom-checkbox-item__checkbox-item ng-pristine ng-untouched ng-empty ng-valid ng-valid-required"
                                                        ng-class="{'custom-checkbox-item__checkbox-item--invalid': vm.required &amp;&amp; vm.isInvalid(form[vm.inputName]) }"
                                                    />
                                                    <ng-transclude class="custom-checkbox-item__transcluded-value">
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <span ng-if="vm.textTransformation === 'uppercase'">AZUL</span>
                                                        <!---->
                                                    </ng-transclude>
                                                    <span
                                                        class="custom-checkbox-item__custom-checkbox-icon"
                                                        ng-class="{'custom-checkbox-item__custom-checkbox-icon--left': vm.iconPosition === 'left','custom-checkbox-item__custom-checkbox-icon--right': vm.iconPosition === 'right'}"
                                                    >
                                                        <!---->
                                                    </span>
                                                    <!---->
                                                    <label class="custom-checkbox-item__checkbox-amount theme-text--caption-1 theme-text--smoke" ng-if="vm.showAmount">0</label>
                                                    <!---->
                                                    <!---->
                                                </label>
                                            </custom-checkbox-item>
                                        </div>
                                        <!---->
                                        <div class="filter-base__checkbox-holder" ng-repeat="item in vm.list | limitTo : vm.limitToMaxShowItens track by $index">
                                            <custom-checkbox-item
                                                class="text-selection-filter__checkbox-item theme-text--body-1 theme-text--fake-black"
                                                disabled="!item.amount &amp;&amp; !vm.enableAllOptions"
                                                model="item.selected"
                                                icon-position=""
                                                on-change="vm.onSelectItem(item.name)"
                                                amount="item.amount"
                                            >
                                                <label
                                                    class="custom-checkbox-item__checkbox-name ng-pristine ng-valid ng-valid-required custom-checkbox-item__checkbox-name--not-allowed"
                                                    ng-form="form"
                                                    ng-class="{'custom-checkbox-item__checkbox-name--not-allowed' : vm.disabled,'custom-checkbox-item__checkbox-name--wraped': vm.required,}"
                                                >
                                                    <input
                                                        id="checkbox-0.04604537588935864"
                                                        type="checkbox"
                                                        ng-model="vm.model"
                                                        ng-change="vm.onChange()"
                                                        ng-disabled="vm.disabled"
                                                        ng-required="vm.required"
                                                        name=""
                                                        class="custom-checkbox-item__checkbox-item ng-pristine ng-untouched ng-empty ng-valid ng-valid-required"
                                                        ng-class="{'custom-checkbox-item__checkbox-item--invalid': vm.required &amp;&amp; vm.isInvalid(form[vm.inputName]) }"
                                                        disabled="disabled"
                                                    />
                                                    <ng-transclude class="custom-checkbox-item__transcluded-value">
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <span ng-if="vm.textTransformation === 'uppercase'">ITAPEMIRIM</span>
                                                        <!---->
                                                    </ng-transclude>
                                                    <span
                                                        class="custom-checkbox-item__custom-checkbox-icon"
                                                        ng-class="{'custom-checkbox-item__custom-checkbox-icon--left': vm.iconPosition === 'left','custom-checkbox-item__custom-checkbox-icon--right': vm.iconPosition === 'right'}"
                                                    >
                                                        <!---->
                                                    </span>
                                                    <!---->
                                                    <label class="custom-checkbox-item__checkbox-amount theme-text--caption-1 theme-text--smoke" ng-if="vm.showAmount">0</label>
                                                    <!---->
                                                    <!---->
                                                </label>
                                            </custom-checkbox-item>
                                        </div>
                                        <!---->
                                        <!---->
                                    </text-selection-filter>
                                    <!---->
                                    <!---->
                                   
                                    












                                    <hr class="group-filter-package_separator" />
                                    <!---->
                                    <div class="group-filter-package__bottom-buttons-holder text-center hidden-sm hidden-md hidden-lg hidden-xl">
                                        <button
                                            ng-click="vm.resetSearchPaginator(); vm.clearFilters(); vm.toggleFilters()"
                                            type="button"
                                            class="group-filter-package__action-btn group-filter-package__action-btn--outlined-tangerine theme-text--body-1"
                                        >
                                            Limpar filtros
                                        </button>
                                        <button ng-click="vm.toggleFilters()" type="button" class="group-filter-package__action-btn group-filter-package__action-btn--tangerine theme-text--body-1">Filtrar</button>
                                    </div>
                                </div>
                            </group-filter>
                            <div class="search-footer visible-lg">
                           



                            
                            <strong class="theme-text--head-1">Atenção</strong>
                                <br />
                                <ol>
                                    <br />
                                    <li class="theme-text--body-1">
                                        As companhias aéreas podem alterar os preços das passagens sem aviso prévio. Garantimos suas passagens somente após a emissão dos bilhetes e envio do código localizador por e-mail.
                                    </li>
                                    <br />
                                    <li class="theme-text--body-1">Os voos internacionais podem ser de classe econômica, executiva ou uma combinação das duas opções.</li>
                                    <br />
                                    <li class="theme-text--body-1">
                                        Os valores informados não contemplam as taxas para despacho de bagagens.
                                        <a class="theme-text--tangerine" href="https://blog.123milhas.com/valores-123milhas-para-bagagens-a-serem-despachadas/" target="_blank">Saiba mais</a> sobre as novas regras de franquias e taxas.
                                    </li>
                                    <br />
                                    <li class="theme-text--body-1">A 123Milhas não realiza marcação de assento. Você poderá conferir o seu assento e fazer eventuais mudanças diretamente com a companhia aérea no momento do check-in.</li>
                                </ol>
                            </div>
                        </div>
                        <!---->
                        <!---->
                        <promo-flights-banner
                            ng-if="vm.results.groups.length &amp;&amp; !loading &amp;&amp; vm.showPromoFlight &amp;&amp; !vm.showPromoFlightOneWay"
                            iata-from="vm.iataFrom"
                            iata-to="vm.iataTo"
                            price="vm.pricePromoFlight"
                            link="vm.linkPromoFlight"
                        >
                            <a class="promo-flights-banner" href="https://123milhas.com/promo123/produto/voos-para-rio-de-janeiro-passagem-aerea?sku=V-SAO-RIO-outubro-2024&amp;attribute_pa_origem=sao-paulo" target="_blank">
                                <div class="hidden-xs promo-flights-banner__icons-container"><i class="fas fa-plane"></i> <i class="fas fa-percent"></i></div>
                                <div class="promo-flights-banner__text-container">
                                    <p class="promo-flights-banner__text-container--title">Tem flexibilidade de data?</p>
                                    <p class="promo-flights-banner__text-container--subtitle">Encontramos uma oferta de voo promo</p>
                                </div>
                                <div class="promo-flights-banner__container">
                                    <div class="promo-flights-banner__iata-container">
                                        <p class="promo-flights-banner__iata-container--iata">SAO <i class="promo-flights-banner__iata-container--icon fas fa-arrow-right"></i> RIO</p>
                                        <p class="promo-flights-banner__iata-container--iata-text">a partir de</p>
                                    </div>
                                    <div class="promo-flights-banner__iata-container" style="display: flex; flex-direction: row;">
                                        <p class="promo-flights-banner__container--price">R$ 169</p>
                                        <p class="promo-flights-banner__container--price-info">/ adulto</p>
                                    </div>
                                    <span class="promo-flights-banner__span-link"> EU QUERO <i class="promo-flights-banner__span-link--icon fas fa-arrow-right"></i> </span>
                                </div>
                                <theme-button class="promo-flights-banner__theme-button--desktop" button-text="'EU QUERO'" format="rounded" color="white" on-button-click="">
                                    <button ng-disabled="vm.disabled" class="ripple btn rounded theme-button--white" ng-click="vm.handleClick()" id="" type="button" ripple="">
                                        <span class="theme-button__label theme-text--button-1">EU QUERO</span>
                                        <!---->
                                        <span class="ripple__container"></span>
                                    </button>
                                </theme-button>
                            </a>
                        </promo-flights-banner>
                        <!---->
                        <!---->
                        <!---->
                        <div id="searchResultGroup" class="search-result__container search-result group search-result__flights-container" ng-if="Object.keys(vm.results.flights).length !== 0">
                            <!---->
                            <!---->
                            <group-selector
                                is-travel-package-search="false"
                                csrf-token="'1lxoeIIU0pqRXGQveMh8LmAW4uwzPdIyZCD2L5yj'"
                                search-id="vm.data.id"
                                trip="vm.data.params"
                                is-inter="vm.data.isInter"
                                loading="vm.data.loading"
                                allow-billet="vm.allowBillet"
                                allow-safetypay="vm.allowSafetypay"
                                allow-pix="vm.allowPix"
                                groups="vm.results.groups"
                                flights="vm.results.flights"
                                loading-taxes-is-finished="vm.everythingLoaded(start, end)"
                                cheapest-price-groupe="vm.results.groups.ordenationList[1].price"
                                deep-link='{"TAM":{"active":true,"deep":"voopter"},"AZU":{"active":true,"deep":"zanox"},"GOL":{"active":true,"deep":"voopter"},"AVI":{"active":true,"deep":"zanox"}}'
                                ordenation-list="vm.results.groups.ordenationList"
                                ordered-by="vm.orderedBy"
                                info-card="vm.showFareFilters"
                                promo-flight-banner="vm.results.groups.length &amp;&amp; !loading &amp;&amp; vm.showPromoFlight &amp;&amp; !vm.showPromoFlightOneWay"
                                ,=""
                                promo-flight-banner-from="vm.iataFrom"
                                promo-flight-banner-to="vm.iataTo"
                                promo-flight-banner-price="vm.pricePromoFlight"
                                promo-flight-banner-link="vm.linkPromoFlight"
                                promo-flight-banner-one-way="vm.results.groups.length &amp;&amp; !loading &amp;&amp; vm.showPromoFlightOneWay &amp;&amp; !vm.showPromoFlight"
                                promo-flight-banner-price-one-way="vm.pricePromoFlightOneWay"
                                promo-flight-banner-link-one-way="vm.linkPromoFlightOneWay"
                                banner-concierge-exhibition="vm.bannerConciergeExhibition"
                            >
                                <div class="group-selector--to-new-search">
                                    <!---->
                                    <div class="btn-group global-ordenations" ng-if="vm.groups.length &amp;&amp; !loading">
                                        <div>
                                            <div class="group-selector__ordenation-cards-holder">
                                                <!---->
                                                <ordenation-card
                                                    ordenation="ordenation.title"
                                                    info="Direto, <?php  echo $horas . " H " . round($minutos) . " M"; ?>"
                                                    tooltip-message="Ordenar pela melhor combinação de preço, rapidez e número de escalas."
                                                    price="ordenation.price"
                                                    is-active="vm.orderedBy === ordenation.type"
                                                    is-round-trip="vm.trip.round"
                                                    ng-repeat="ordenation in vm.ordenationList track by $index"
                                                    ng-click="vm.orderFlightsBy(ordenation.type); vm.resetPaginator()"
                                                    show-award-price="ordenation.showAwardPrice"
                                                    total-taxes="ordenation.totalTaxes"
                                                >
                                                    <div class="ordenation-card ordenation-card__tooltip" ng-class="{ 'ordenation-card--active': vm.isActive }">
                                                        <h3 class="theme-text--body-4 ordenation-card__text ordenation-card__text--title theme-text--tangerine" ng-class="{ 'theme-text--pure-white': vm.isActive }">Recomendado</h3>
                                                        <!---->
                                                        <p class="theme-text--value-2 ordenation-card__text theme-text--fake-black" ng-if="!vm.showAwardPrice" ng-class="{ 'theme-text--pure-white': vm.isActive }">R$ <?php
                                                         $preco_0_4 = $distanciaab * 0.4; echo " " . number_format($preco_0_4, 2, ',', '.') . "<br>";?></p>
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <!---->


                                                        <p
                                                            ng-if="vm.info"
                                                            class="theme-text--body-3 ordenation-card__text ordenation-card__text--caption theme-text--fake-black theme-text--body-4"
                                                            ng-class="{'theme-text--body-4': !vm.isMobile, 'theme-text--pure-white': vm.isActive }"
                                                        >
                                                            Direto, 01h 00m
                                                            <!---->
                                                            <span ng-if="vm.isRoundTrip" class="theme-text--smoke theme-text--body-3" ng-class="{ 'theme-text--pure-white': vm.isActive }"> (em média)</span>
                                                            <!---->
                                                        </p>
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <tool-tip-wrapper ng-if="!vm.isMobile" position="bottom" class="tool-tip-wrapper--ordenation tool-tip-wrapper--balloon">
                                                            <ng-transclude
                                                                class="tool-tip-wrapper__holder tool-tip-wrapper__holder--bottom"
                                                                ng-class="{'tool-tip-wrapper__default' : vm.type === 'default','tool-tip-wrapper__holder--error' : vm.type === 'error','tool-tip-wrapper__holder--bottom' : vm.position === 'bottom','tool-tip-wrapper__holder--left' : vm.position === 'left','tool-tip-wrapper__holder--right' : vm.position === 'right','tool-tip-wrapper__holder--top-left' : vm.position === 'top-left','tool-tip-wrapper__holder--top-right' : vm.position === 'top-right','tool-tip-wrapper__holder--bottom-right' : vm.position === 'bottom-right'}"
                                                            >
                                                                <div class="theme-text--body-3 theme-text--fake-black">Ordenar pela melhor combinação de preço, rapidez e número de escalas.</div>
                                                            </ng-transclude>
                                                        </tool-tip-wrapper>
                                                        <!---->
                                                    </div>
                                                </ordenation-card>
                                                <!---->
                                                <ordenation-card
                                                    ordenation="ordenation.title"
                                                    info="Direto, 01h 10m"
                                                    tooltip-message="Ordenar pelo menor preço."
                                                    price="ordenation.price"
                                                    is-active="vm.orderedBy === ordenation.type"
                                                    is-round-trip="vm.trip.round"
                                                    ng-repeat="ordenation in vm.ordenationList track by $index"
                                                    ng-click="vm.orderFlightsBy(ordenation.type); vm.resetPaginator()"
                                                    show-award-price="ordenation.showAwardPrice"
                                                    total-taxes="ordenation.totalTaxes"
                                                >
                                                    <div class="ordenation-card ordenation-card__tooltip ordenation-card--active" ng-class="{ 'ordenation-card--active': vm.isActive }">
                                                        <h3 class="theme-text--body-4 ordenation-card__text ordenation-card__text--title theme-text--tangerine theme-text--pure-white" ng-class="{ 'theme-text--pure-white': vm.isActive }">
                                                            Menor preço
                                                        </h3>
                                                        <!---->
                                                        <p class="theme-text--value-2 ordenation-card__text theme-text--fake-black theme-text--pure-white" ng-if="!vm.showAwardPrice" ng-class="{ 'theme-text--pure-white': vm.isActive }">
                                                            <?php 
                                                                                            
                                                                                            $preco_0_3 = $distanciaab * 0.3;
                                                                                            
                                                                                            echo " R$" . number_format($preco_0_3, 2, ',', '.') . "<br>"; ?>
                                                        </p>
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <p
                                                            ng-if="vm.info"
                                                            class="theme-text--body-3 ordenation-card__text ordenation-card__text--caption theme-text--fake-black theme-text--body-4 theme-text--pure-white"
                                                            ng-class="{'theme-text--body-4': !vm.isMobile, 'theme-text--pure-white': vm.isActive }"
                                                        >
                                                            Direto, 01h 10m
                                                            <!---->
                                                            <span ng-if="vm.isRoundTrip" class="theme-text--smoke theme-text--body-3 theme-text--pure-white" ng-class="{ 'theme-text--pure-white': vm.isActive }"> (em média)</span>
                                                            <!---->
                                                        </p>
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <tool-tip-wrapper ng-if="!vm.isMobile" position="bottom" class="tool-tip-wrapper--ordenation tool-tip-wrapper--balloon">
                                                            <ng-transclude
                                                                class="tool-tip-wrapper__holder tool-tip-wrapper__holder--bottom"
                                                                ng-class="{'tool-tip-wrapper__default' : vm.type === 'default','tool-tip-wrapper__holder--error' : vm.type === 'error','tool-tip-wrapper__holder--bottom' : vm.position === 'bottom','tool-tip-wrapper__holder--left' : vm.position === 'left','tool-tip-wrapper__holder--right' : vm.position === 'right','tool-tip-wrapper__holder--top-left' : vm.position === 'top-left','tool-tip-wrapper__holder--top-right' : vm.position === 'top-right','tool-tip-wrapper__holder--bottom-right' : vm.position === 'bottom-right'}"
                                                            >
                                                                <div class="theme-text--body-3 theme-text--fake-black">Ordenar pelo menor preço.</div>
                                                            </ng-transclude>
                                                        </tool-tip-wrapper>
                                                        <!---->
                                                    </div>
                                                </ordenation-card>
                                                <!---->
                                                <ordenation-card
                                                    ordenation="ordenation.title"
                                                    info="Direto, 00h 55m"
                                                    tooltip-message="Ordenar pela menor duração."
                                                    price="ordenation.price"
                                                    is-active="vm.orderedBy === ordenation.type"
                                                    is-round-trip="vm.trip.round"
                                                    ng-repeat="ordenation in vm.ordenationList track by $index"
                                                    ng-click="vm.orderFlightsBy(ordenation.type); vm.resetPaginator()"
                                                    show-award-price="ordenation.showAwardPrice"
                                                    total-taxes="ordenation.totalTaxes"
                                                >
                                                    <div class="ordenation-card ordenation-card__tooltip" ng-class="{ 'ordenation-card--active': vm.isActive }">
                                                        <h3 class="theme-text--body-4 ordenation-card__text ordenation-card__text--title theme-text--tangerine" ng-class="{ 'theme-text--pure-white': vm.isActive }">Menor duração</h3>
                                                        <!---->
                                                        <p class="theme-text--value-2 ordenation-card__text theme-text--fake-black" ng-if="!vm.showAwardPrice" ng-class="{ 'theme-text--pure-white': vm.isActive }"><?php 
                                                                                            
                                                                                            $preco_0_3 = $distanciaab * 0.3;
                                                                                            
                                                                                            echo " R$" . number_format($preco_0_3, 2, ',', '.') . "<br>"; ?></p>
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <p
                                                            ng-if="vm.info"
                                                            class="theme-text--body-3 ordenation-card__text ordenation-card__text--caption theme-text--fake-black theme-text--body-4"
                                                            ng-class="{'theme-text--body-4': !vm.isMobile, 'theme-text--pure-white': vm.isActive }"
                                                        >
                                                            Direto, 00h 55m
                                                            <!---->
                                                            <span ng-if="vm.isRoundTrip" class="theme-text--smoke theme-text--body-3" ng-class="{ 'theme-text--pure-white': vm.isActive }"> (em média)</span>
                                                            <!---->
                                                        </p>
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <!---->
                                                        <tool-tip-wrapper ng-if="!vm.isMobile" position="bottom" class="tool-tip-wrapper--ordenation tool-tip-wrapper--balloon">
                                                            <ng-transclude
                                                                class="tool-tip-wrapper__holder tool-tip-wrapper__holder--bottom"
                                                                ng-class="{'tool-tip-wrapper__default' : vm.type === 'default','tool-tip-wrapper__holder--error' : vm.type === 'error','tool-tip-wrapper__holder--bottom' : vm.position === 'bottom','tool-tip-wrapper__holder--left' : vm.position === 'left','tool-tip-wrapper__holder--right' : vm.position === 'right','tool-tip-wrapper__holder--top-left' : vm.position === 'top-left','tool-tip-wrapper__holder--top-right' : vm.position === 'top-right','tool-tip-wrapper__holder--bottom-right' : vm.position === 'bottom-right'}"
                                                            >
                                                                <div class="theme-text--body-3 theme-text--fake-black">Ordenar pela menor duração.</div>
                                                            </ng-transclude>
                                                        </tool-tip-wrapper>
                                                        <!---->
                                                    </div>
                                                </ordenation-card>
                                                <!---->
                                            </div>
                                        </div>
                                    </div>
                                    <!---->  <style>
    .whatsapp-icon {
      color: white;
    }
  </style>

  

                                    <banner-concierge-service ng-if="!vm.loading &amp;&amp; vm.bannerConciergeExhibition" is-flight="true" flights-params="vm.lastSearch.data.params" in-view="vm.showFloatingBanner = !$inview">
                                        <div class="banner-concierge-service">
                                            <div class="banner-concierge-service__container-info">
                                                <i class="fab fa-whatsapp fa-4x whatsapp-icon"></i>
                                                <div class="banner-concierge-service__text-container">
                                                    <h6 class="theme-text--head-2">            </h6>
                                                    <p class="theme-text--subtitle-2">Temos um agente especializado para te ajudar</p>
                                                </div>
                                            </div>
                                            <button class="banner-concierge-service__button theme-text--button-2" ng-click="vm.openConciergeService()">
                                                <span>IR PARA WHATSAPP</span> <i class="banner-concierge-service__icon-mobile fas fa-arrow-right"></i>
                                            </button>
                                        </div>
                                    </banner-concierge-service>
                                    <!---->
                                    <!---->
                                    <banner-concierge-service-floating ng-if="!vm.loading &amp;&amp; vm.bannerConciergeExhibition" is-flight="true" flights-params="vm.lastSearch.data.params" has-floating-banner="!vm.showFloatingBanner">
                                        <!---->
                                        <div
                                            class="banner-concierge-service-floating banner-concierge-service-floating__hidden"
                                            ng-click="vm.openConciergeService()"
                                            ng-class="{'banner-concierge-service-floating__hidden': vm.hidden}"
                                            ng-if="!vm.keepAside"
                                            style=""
                                        >
                                            <i class="theme-icon--outlined-whatsapp banner-concierge-service-floating__icon-whatsapp"></i>
                                            <!---->
                                            <h6 ng-if="vm.isFlight" class="theme-text--head-2 banner-concierge-service-floating__text">Compre seu voo com um Agente Especializado</h6>
                                            <!---->
                                            <!---->
                                            <button class="banner-concierge-service-floating__button" ng-click="vm.hideBanner($event)"><i class="banner-concierge-service-floating__icon-close"></i></button>
                                        </div>
                                        <!---->
                                        <!---->
                                    </banner-concierge-service-floating>
                                    <!---->
                                    <!---->
                                    <div class="flights">
                                        <!---->
                                        <filter-currency-or-points ng-if="!loading &amp;&amp; vm.lastSearch.data.params.is_loyalty" filtered-by="vm.filterLoyalty(filteredByLoyalty)" model="vm.isLoyalty">
                                            <form class="button-group ng-pristine ng-valid">
                                                <p class="theme-text--body-2 hidden-xs">Exibir em:</p>
                                                <div class="button-group_options">
                                                    <div class="button-group_left-item">
                                                        <input
                                                            value="0"
                                                            ng-model="vm.model"
                                                            ng-click="vm.filteredBy({ filteredByLoyalty: '0' })"
                                                            type="radio"
                                                            id="currency"
                                                            name="currencyType"
                                                            class="button-group_input ng-pristine ng-untouched ng-valid ng-not-empty"
                                                      checked  />
                                                        <label class="button-group_label" for="currency"> Reais </label>
                                                    </div>
                                                    <div class="button-group_right-item">
                                                        <input
                                                            value="1"
                                                            ng-model="vm.model"
                                                            ng-click="vm.filteredBy({ filteredByLoyalty: '1' })"
                                                            type="radio"
                                                            name="currencyType"
                                                            id="currencyAndPoints"
                                                            class="button-group_input ng-pristine ng-untouched ng-valid ng-not-empty"
                                                        />
                                                        <label class="button-group_label" for="currencyAndPoints"> Pontos + reais </label>
                                                    </div>
                                                </div>
                                            </form>
                                        </filter-currency-or-points>
                                        <!---->
                                        <!---->
                                        <div class="scale-in" ng-repeat="group in vm.groups | startFrom : vm.startFrom | limitTo : vm.perPage">
                                            <div class="group-flight-banner">
                                                <flight-price-card
                                                    class="price-group"
                                                    csrf-token="vm.csrfToken"
                                                    search-id="vm.searchId"
                                                    trip="vm.trip"
                                                    key="group.ID"
                                                    group="group"
                                                    flights="vm.flights"
                                                    is-last="$last"
                                                    allow-billet="vm.allowBillet"
                                                    allow-safetypay="vm.allowSafetypay"
                                                    allow-pix="vm.allowPix"
                                                    deep-link="vm.deepLink"
                                                    show-installment="!group.IS_PARTNER"
                                                    shown-flights-quantity="3"
                                                    hide-flights-with-error="vm.hideFLightsWithError(outbound, inbound, $index)"
                                                    ng-style="{
                        'transition-delay': '0.2s'
                    };"
                                                    every-taxes-loaded="vm.isEverythingLoaded()"
                                                    style="transition-delay: 0.2s;"
                                                >
                                                    <div class="flight-price-card__box-container">
                                                        <form
                                                            id="frmPriceGroup351"
                                                            name="pricegroup351"
                                                            method="POST"
                                                            action="pagamento.php"
                                                            class="ng-pristine ng-valid"
                                                        >
                                                            <div class="hidden" id="frmGroupPartner-"></div>
                                                            <input type="hidden" name="isPackage" ng-value="0" value="0" /> <input type="hidden" name="_token" ng-value="::vm.csrfToken" value="1lxoeIIU0pqRXGQveMh8LmAW4uwzPdIyZCD2L5yj" />
                                                            <input type="hidden" name="search_id" ng-value="::vm.searchId" value="1654253287" />
                                                            <input name="outbound_flight" type="hidden" ng-value="vm.group.outboundFlight.KEY" value="AZU-12" />
                                                            <input name="inbound_flight" type="hidden" ng-value="vm.group.inboundFlight.KEY" value="TAM-0" />
                                                            <input name="isRedemption" type="hidden" ng-value="vm.group.showAwardPrice ? 1 : 0" value="0" />
                                                            <div class="flight-price-card__grid-box">
                                                                <card-header class="flight-price-card__card-header" tax-info="vm.messageTax" loading="vm.somethingLoading()" show-economy-info="true" group="vm.group" trip="vm.trip">
                                                                    <div class="card-header__holder">
                                                                        <div class="card-header__price-holder">
                                                                            <div>
                                                                                <!---->
                                                                                
                                                                                










                                                                                
                                                                                <h6 class="theme-text--value-1 theme-text--pure-white card-header__value" ng-if="!vm.group.showAwardPrice">
                                                                                    <span class="theme-text--value-2">R$</span><?php 
                                                                                            
                                                                                            $preco_0_3 = $distanciaab * 0.3;
                                                                                            
                                                                                            echo " " . number_format($preco_0_3, 2, ',', '.') . "<br>"; ?>
                                                                                </h6>
                                                                                <!---->
                                                                                <!---->
                                                                                <!---->
                                                                                <div ng-if="::(vm.hasEconomy &amp;&amp; vm.showEconomyInfo)" class="theme-text--body-3 theme-text--pure-white">por passageiro, sem taxas</div>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                            <div class="card-header__info-section">
                                                                                <!---->
                                                                                <div ng-if="::(vm.hasEconomy &amp;&amp; vm.showEconomyInfo)">
                                                                                    <span class="theme-text--body-3 theme-text--pure-white card-header__text">
                                                                                        
                                                                                        <span class="card-header__text--strikethrough theme-text--pure-white">
                                                                                            <!---->
                                                                                            <span ng-if="!vm.group.showAwardPrice">  </span>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </span>
                                                                                    </span>
                                                                                    <div class="card-header__economy-tag-holder">
                                                                                        <span class="theme-text--caption-2 card-header__economy-tag">
                                                                                            economia de
                                                                                            <!---->
                                                                                            <span class="card-header__economy-info-value" ng-if="!vm.group.showAwardPrice"><?php 
                                                                                            
                                                                                            $preco_0_3 = $distanciaab * 0.3;
                                                                                            $desconto = $preco_0_3 - ($preco_0_3 * 0.9);
                                                                                            echo " " . number_format($desconto, 2, ',', '.') . "<br>"; ?> </span>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </card-header>
                                                                <div class="flight-price-card__flight-holder">
                                                                    <flight-holder
                                                                        flights="vm.outboundFlights"
                                                                        is-a-inter-trip="vm.trip.isInter"
                                                                        departure-location="vm.group.outboundFlight.DEPARTURE_LOCATION"
                                                                        arrival-location="vm.group.outboundFlight.ARRIVAL_LOCATION"
                                                                        flight-date="(vm.trip.outbound_date | date : 'EEE, dd/MM/yyyy')"
                                                                        flights-list-limit="vm.maxOutboundFlights"
                                                                        leg="vm.Legs.OUTBOUND"
                                                                        model="vm.group.outboundFlight"
                                                                        key="vm.key"
                                                                        is-conventional="vm.groupIsConventional();"
                                                                    >
                                                                        <div class="flight-holder__container" ng-class="{'flight-holder__container--bordered': vm.isUserOrdersPage}">
                                                                            <!---->
                                                                            <label-route-info-flight
                                                                                ng-if="!vm.isUserOrdersPage"
                                                                                round="vm.round"
                                                                                departure-location="vm.departureLocation"
                                                                                arrival-location="vm.arrivalLocation"
                                                                                flight-date="vm.flightDate"
                                                                                ng-class="{'label-route-info-flight--modern': vm.isPackage}"
                                                                                show-flight-change-message="vm.isRepurchasedOrder"
                                                                                is-package="vm.isPackage"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    ng-if="!vm.isCheckout &amp;&amp; !vm.Config.isMobile"
                                                                                    class="label-route-info-flight__new-search theme-text--fake-black label-route-info-flight__new-search--rounded"
                                                                                    ng-class="{'label-route-info-flight__new-search--rounded': !vm.round }"
                                                                                >
                                                                                    <div class="theme-text--head-1">IDA</div>
                                                                                    <div>
                                                                                        <div class="label-route-info-flight__airport">
                                                                                            <div class="theme-text--body-4 label-route-info-flight__departure-text">
                                                                                                <?php echo $origem;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $origemIata;?></p>
                                                                                            </div>
                                                                                            <div class="label-route-info-flight__arrow"><i class="fas fa-arrow-right"></i></div>
                                                                                            <div class="theme-text--body-4">
                                                                                            <?php echo $destino;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $destinoIata;?></p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </label-route-info-flight>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                            <flight-time
                                                                                ng-repeat="flight in vm.flights | limitTo : vm.maxFlightsInList track by $index"
                                                                                flight="flight"
                                                                                leg="vm.leg"
                                                                                is-a-inter-trip="vm.isAInterTrip"
                                                                                display-only="vm.displayOnly"
                                                                                flight-holder-key="(vm.key)"
                                                                                index="$index"
                                                                                round="vm.round"
                                                                                model="vm.model"
                                                                                key="vm.key"
                                                                                disabled="vm.isLoading"
                                                                                is-checkout="vm.isCheckoutPage"
                                                                                is-conventional="vm.isConventional"
                                                                                is-checkout-page="vm.isCheckoutPage"
                                                                                group="vm.group"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="flight-schedule flight-time__box-item ordenation-select--small"
                                                                                    ng-if="!vm.isCheckoutPage"
                                                                                    ng-class="{'flight-schedule--opaque' : vm.disabled,'flight-time__fare-identifier--fare-conventional': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL,'flight-time__fare-identifier--fare-blue': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL &amp;&amp; vm.flight.IS_BLUE_FARE,'flight-time__fare-identifier--fare-fid': vm.isTestFaresMode &amp;&amp; +(vm.flight.AWARD_PRICE || '') > 0,}"
                                                                                >
                                                                                    <label
                                                                                        class="flight-time-holder flight-time-holder--thin theme-text--body-3 theme-text--fake-black flight-time-itens__label flight-time__flight-search"
                                                                                        ng-class="{'flight-time-holder--display-only': vm.displayOnly,'tam-without-service-class': vm.tamWithoutServiceClass,'flight-time__flight-search': !vm.displayOnly,}"
                                                                                    >
                                                                                        <input
                                                                                            class="flight-time__radio theme-radio ng-pristine ng-untouched ng-valid ng-not-empty"
                                                                                            type="radio"
                                                                                            ng-value="vm.flight"
                                                                                            ng-model="vm.model"
                                                                                            name="card-351-flight-0"
                                                                                            id="card-351-flight-0"
                                                                                            value="[object Object]"
                                                                                        checked/>
                                                                                        <!---->
                                                                                        <label class="flight-time__cia-label theme-text--caption-1" for="card-351-flight-0" ng-if="!vm.Config.isMobile"> AZUL </label>
                                                                                        <!---->
                                                                                        <div class="flight-time__period">
                                                                                            <!---->
                                                                                            <div class="flight-time__legs" ng-click="!vm.disabled &amp;&amp; vm.showFlightConnections(vm.flight, vm.leg); $event.stopPropagation()">
                                                                                                <span class="flight-time__leg-info">
                                                                                                    <div class="theme-text--subtitle-1">17:00</div>
                                                                                                    <p class="theme-text--body-3"><?php echo $origemIata;?></p>
                                                                                                </span>
                                                                                                <div>
                                                                                                    <span class="theme-text--caption-2 theme-text--tangerine theme-text--fake-black" ng-class="{'theme-text--fake-black': !vm.flight.QNT_STOP}">
                                                                                                        Direto
                                                                                                    </span>
                                                                                                    <div class="flight-time__arrow">
                                                                                                        <img ng-src="img/horizontal-connection-arrow.svg" alt="flight-arrow" src="img/horizontal-connection-arrow.svg" />
                                                                                                    </div>
                                                                                                    <span class="theme-text--caption-1"><?php  echo $horas . " h " . round($minutos) . " m"; ?></span>
                                                                                                </div>
                                                                                                <span class="flight-time__legs-info">
                                                                                                    <div class="theme-text--subtitle-1">
                                                                                                    <?php


// Convertendo os minutos para fração de hora (dividindo por 60)
$fracaoHora = $minutos / 60;

// Somando as horas e a fração de hora ao horário "17:00"
$horario = strtotime('17:00') + ($horas * 3600) + ($fracaoHora * 3600);

// Formatando o resultado para exibir em horas
$resultado1 = date('H:i', $horario);

echo $resultado1; // Exibirá o resultado da soma em horas (formato: HH:MM)
?>

                                                                                                        <p class="theme-text--body-3"><?php echo $destinoIata;?></p>
                                                                                                    </div>
                                                                                                    <!---->
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="flight-time__information-section" ng-class="{'flight-time__information-section--display-only': vm.displayOnly}">
																						<img src="_next/malas.png" width="75" height="37">

                                                                                        </div>
                                                                                    </label>
                                                                                </div>
                                                                                <!---->
                                                                            </flight-time>
                                                                            <!---->
                                                                            <!---->
                                                                        </div>
                                                                    </flight-holder>
                                                                    <!---->
                                                                    <flight-holder
                                                                        ng-if="vm.trip.round"
                                                                        flights="vm.inboundFlights"
                                                                        round="vm.trip.round"
                                                                        is-a-inter-trip="vm.trip.isInter"
                                                                        departure-location="vm.group.inboundFlight.DEPARTURE_LOCATION"
                                                                        arrival-location="vm.group.inboundFlight.ARRIVAL_LOCATION"
                                                                        flight-date="(vm.trip.inbound_date | date : 'EEE, dd/MM/yyyy')"
                                                                        flights-list-limit="vm.maxInboundFlights"
                                                                        leg="vm.Legs.INBOUND"
                                                                        model="vm.group.inboundFlight"
                                                                        key="vm.key"
                                                                        is-conventional="vm.groupIsConventional();"
                                                                    >
                                                                        <div class="flight-holder__container" ng-class="{'flight-holder__container--bordered': vm.isUserOrdersPage}">
                                                                            <!---->
                                                                            <label-route-info-flight
                                                                                ng-if="!vm.isUserOrdersPage"
                                                                                round="vm.round"
                                                                                departure-location="vm.departureLocation"
                                                                                arrival-location="vm.arrivalLocation"
                                                                                flight-date="vm.flightDate"
                                                                                ng-class="{'label-route-info-flight--modern': vm.isPackage}"
                                                                                show-flight-change-message="vm.isRepurchasedOrder"
                                                                                is-package="vm.isPackage"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    ng-if="!vm.isCheckout &amp;&amp; !vm.Config.isMobile"
                                                                                    class="label-route-info-flight__new-search theme-text--fake-black"
                                                                                    ng-class="{'label-route-info-flight__new-search--rounded': !vm.round }"
                                                                                >
                                                                                    <div class="theme-text--head-1">VOLTA</div>
                                                                                    <div>
                                                                                        <div class="label-route-info-flight__airport">
                                                                                            <div class="theme-text--body-4 label-route-info-flight__departure-text">
                                                                                            <?php echo $destino;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $destinoIata;?></p>
                                                                                            </div>
                                                                                            <div class="label-route-info-flight__arrow"><i class="fas fa-arrow-right"></i></div>
                                                                                            <div class="theme-text--body-4">
                                                                                            <?php echo $origem;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $origemIata;?></p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </label-route-info-flight>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                            <flight-time
                                                                                ng-repeat="flight in vm.flights | limitTo : vm.maxFlightsInList track by $index"
                                                                                flight="flight"
                                                                                leg="vm.leg"
                                                                                is-a-inter-trip="vm.isAInterTrip"
                                                                                display-only="vm.displayOnly"
                                                                                flight-holder-key="(vm.key)"
                                                                                index="$index"
                                                                                round="vm.round"
                                                                                model="vm.model"
                                                                                key="vm.key"
                                                                                disabled="vm.isLoading"
                                                                                is-checkout="vm.isCheckoutPage"
                                                                                is-conventional="vm.isConventional"
                                                                                is-checkout-page="vm.isCheckoutPage"
                                                                                group="vm.group"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="flight-schedule flight-time__box-item ordenation-select--small"
                                                                                    ng-if="!vm.isCheckoutPage"
                                                                                    ng-class="{'flight-schedule--opaque' : vm.disabled,'flight-time__fare-identifier--fare-conventional': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL,'flight-time__fare-identifier--fare-blue': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL &amp;&amp; vm.flight.IS_BLUE_FARE,'flight-time__fare-identifier--fare-fid': vm.isTestFaresMode &amp;&amp; +(vm.flight.AWARD_PRICE || '') > 0,}"
                                                                                >
                                                                                    <label
                                                                                        class="flight-time-holder flight-time-holder--thin theme-text--body-3 theme-text--fake-black flight-time-itens__label flight-time__flight-search"
                                                                                        ng-class="{'flight-time-holder--display-only': vm.displayOnly,'tam-without-service-class': vm.tamWithoutServiceClass,'flight-time__flight-search': !vm.displayOnly,}"
                                                                                    >
                                                                                        <input
                                                                                            class="flight-time__radio theme-radio ng-pristine ng-untouched ng-valid ng-not-empty"
                                                                                            type="radio"
                                                                                            ng-value="vm.flight"
                                                                                            ng-model="vm.model"
                                                                                            name="card-351-flightRound-0"
                                                                                            id="card-351-flightRound-0"
                                                                                            value="[object Object]"
                                                                                    checked    />
                                                                                        <!---->
                                                                                        <label class="flight-time__cia-label theme-text--caption-1" for="card-351-flightRound-0" ng-if="!vm.Config.isMobile"> TAM </label>
                                                                                        <!---->
                                                                                        <div class="flight-time__period">
                                                                                            <!---->
                                                                                            <div class="flight-time__legs" ng-click="!vm.disabled &amp;&amp; vm.showFlightConnections(vm.flight, vm.leg); $event.stopPropagation()">
                                                                                                <span class="flight-time__leg-info">
                                                                                                    <div class="theme-text--subtitle-1">19:20</div>
                                                                                                    <p class="theme-text--body-3"><?php echo $destinoIata;?></p>
                                                                                                </span>
                                                                                                <div>
                                                                                                    <span class="theme-text--caption-2 theme-text--tangerine theme-text--fake-black" ng-class="{'theme-text--fake-black': !vm.flight.QNT_STOP}">
                                                                                                        Direto
                                                                                                    </span>
                                                                                                    <div class="flight-time__arrow">
                                                                                                        <img ng-src="img/horizontal-connection-arrow.svg" alt="flight-arrow" src="img/horizontal-connection-arrow.svg" />
                                                                                                    </div>
                                                                                                    <span class="theme-text--caption-1"> <?php  echo $horas . " h " . round($minutos) . " m"; ?> </span>
                                                                                                </div>
                                                                                                <span class="flight-time__legs-info">
                                                                                                    <div class="theme-text--subtitle-1">
                                                                                                        <?php


// Convertendo os minutos para fração de hora (dividindo por 60)
$fracaoHora = $minutos / 60;

// Somando as horas e a fração de hora ao horário "17:00"
$horario = strtotime('19:20') + ($horas * 3600) + ($fracaoHora * 3600);

// Formatando o resultado para exibir em horas
$resultado2 = date('H:i', $horario);
echo $resultado2; // Exibirá o resultado da soma em horas (formato: HH:MM)
?>
                                                                                                        <p class="theme-text--body-3"><?php echo $origemIata;?></p>
                                                                                                    </div>
                                                                                                    <!---->
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="flight-time__information-section" ng-class="{'flight-time__information-section--display-only': vm.displayOnly}">
																						<img src="_next/malas.png" width="75" height="37">
				</DIV>
                                                                                    </label>
                                                                                </div>
                                                                                <!---->
                                                                            </flight-time>
                                                                            <!---->
                                                                            <!---->
                                                                        </div>
                                                                    </flight-holder>
                                                                    <!---->
                                                                </div>
                                                                <div class="price-details-container">
                                                                    <div>
                                                                        <price-details
                                                                            ng-class="{'flight-price-card__price-details': vm.Config.isMobile}"
                                                                            id="price-with-tax-detail-351"
                                                                            trip="vm.trip"
                                                                            group="vm.group"
                                                                            flights="vm.flights"
                                                                            show-installment="!vm.group.IS_PARTNER || vm.groupIsConventional()"
                                                                            key-value="::vm.key"
                                                                            is-conventional="vm.groupIsConventional() &amp;&amp; !vm.groupIsPartnerButNotConventional()"
                                                                            outbound-flight="(vm.groupIsConventional() &amp;&amp; vm.group.outboundConventional) ? vm.group.outboundConventional : vm.group.outboundFlight"
                                                                            inbound-flight="(vm.groupIsConventional() &amp;&amp; vm.group.inboundConventional) ?  vm.group.inboundConventional  : vm.group.inboundFlight"
                                                                            loading="vm.somethingLoading()"
                                                                            price-base-message="vm.priceBaseMessage"
                                                                            allow-billet="vm.allowBillet"
                                                                            allow-safetypay="vm.allowSafetypay"
                                                                            allow-pix="vm.allowPix"
                                                                            show-baby-info="vm.trip.passengers.inf &amp;&amp; vm.trip.isInter"
                                                                            is-our-fare="vm.isFare123Milhas() || vm.isExclusive() || vm.selectedFlightsHaveEarn()"
                                                                        >
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-adult-351"
                                                                            >
                                                                                <!---->
                                                                                <span ng-if="!(vm.allowBillet || vm.allowSafetypay)" class="price-details__adult-info-holder">
                                                                                    <span class="price-details__text theme-text--body-3">  Passageiros:<?php echo $passageiros ;?> </span>
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <!---->
                                                                                <p class="price-details__text theme-text--body-3" ng-if="!vm.group.showAwardPrice">
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading"><?php 
                                                                                            
                                                                                            $preco_0_3 = $distanciaab * 0.3;
                                                                                            $somapas = $preco_0_3 * $passageiros;
                                                                                            echo " R$" . number_format($somapas, 2, ',', '.') . "<br>"; ?></span>
                                                                                    <!---->
                                                                                </p>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                           
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-tax-boarding-351"
                                                                            >
                                                                                <p class="price-details__text theme-text--body-3">Taxa de embarque</p>
                                                                                <p class="price-details__text theme-text--body-3">R$ <?php echo $tax; ?> </p>
                                                                            </div>
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-tax-service-351"
                                                                                ng-if="vm.showInstallmentLabel() &amp;&amp; vm.getServiceTax()"
                                                                            >
                                                                                <p class="price-details__text theme-text--body-3">Taxa de serviço</p>
                                                                                <p class="price-details__text theme-text--body-3">R$ 5</p>
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder price-details__item-holder--highlighted"
                                                                                id="price-total-351"
                                                                            >
                                                                                <p class="price-details__text theme-text--button-2">TOTAL</p>
                                                                                <p class="price-details__text theme-text--button-2">
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice" class="price-details__value-sign"> R$ </span>
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice" id="card-total-price-351"><?php 
                                                                                            
                                                                                           $service = 5;
                                                                                            $precofinal = $somapas + $tax + $service;
                                                                                            echo " " . number_format($precofinal, 2, ',', '.') . "<br>"; ?>
                                                                                        
                                                                                        </span>
                                                                                    <!---->
                                                                                    <!---->
                                                                                </p>
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                            <payment-options-highlight
                                                                                ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice"
                                                                                class="payment-options-highlight"
                                                                                allow-billet="vm.allowBillet"
                                                                                allow-safetypay="vm.allowSafetypay"
                                                                                allow-pix="vm.allowPix"
                                                                                show-award-labels="vm.group.showAwardPrice"
                                                                                show-installments-label="vm.showInstallmentLabel() &amp;&amp; !vm.toMobile"
                                                                            >
                                                                                <!---->
                                                                                <span class="payment-options-highlight__main-text" ng-if="vm.discountMessage &amp;&amp; !vm.showAwardLabels">
                                                                                    <strong class="payment-options-highlight__main-text-highlight theme-text--body-4"> no pix com desconto </strong>
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <span
                                                                                    ng-if="vm.showInstallmentsLabel &amp;&amp; vm.discountMessage &amp;&amp; !vm.showAwardLabels"
                                                                                    class="payment-options-highlight__divider theme-text--caption-2"
                                                                                >
                                                                                    ou
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="info-price-green-box__billet-box info-price-green-box__billet-box--transparent text-theme--body-3 text-theme--fake-black"
                                                                                    ng-if="vm.showInstallmentsLabel"
                                                                                    ng-class="{'payment-options-highlight__card-icon-text--alone': !vm.discountMessage || vm.showAwardLabels}"
                                                                                >
                                                                                    <div class="info-price-green-box__billet-box-text">
                                                                                        <i class="far fa-credit-card fa-lg" aria-hidden="true"></i>
                                                                                        <span>
                                                                                            Em até 12x com juros <br />
                                                                                            no cartão de crédito
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                            </payment-options-highlight>
                                                                            <!---->
                                                                        </price-details>
                                                                        <div class="finalize-purchase-holder">
                                                                            <span class="flight-price-card__actions flight-price-card__actions--btn flight-price-card__purchase-button">
                                                                                <!---->
                                                                                <theme-button
                                                                                    ng-if="(!vm.somethingLoading() || vm.groupIsPartnerOrConventional())"
                                                                                    button-id="card-351-cia-price"
                                                                                    button-text="'REALIZAR PEDIDO'"
                                                                                    on-button-click="!vm.groupIsConventional() ? vm.onSubmit($event) : vm.validateConvetionalPrice($event)"
                                                                                    fill="solid"
                                                                                    format="rectangular"
                                                                                    color="gradient"
                                                                                >
                                                                                    <button
                                                                                        ng-disabled="vm.disabled"
                                                                                        class="ripple btn rectangular theme-button--gradient"
                                                                                        ng-click="vm.handleClick()"
                                                                                        id="card-351-cia-price"
                                                                                        type="submit"
                                                                                        ripple=""
                                                                                    >
                                                                                        <span class="theme-button__label theme-text--button-2">REALIZAR PEDIDO</span>
                                                                                        <!---->
                                                                                        <span class="ripple__container"></span>
                                                                                    </button>
                                                                                </theme-button>
                                                                                <!---->
                                                                                <!---->
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <!---->
                                                                    <points-stripe ng-if="vm.showPointsStripe" group="vm.group" loading="vm.somethingLoading()" has-discount="vm.allowPix || vm.allowBillet || vm.allowSafetypay">
                                                                        <div class="points-stripe" ng-click="vm.handleGatherPointsModal()">
                                                                            <img alt="123Fidelidade" src="img/loyalty-badge.svg" />
                                                                            <!---->
                                                                            <!---->
                                                                            <p ng-if="!vm.dismissAggregatePoints &amp;&amp; !vm.loading" class="theme-text--body-3">
                                                                                Acumule <strong class="text-loyalty-highlight"> <span> 12.240 </span> pts </strong> com <br class="hidden-xs" />
                                                                                o <strong>123fidelidade</strong>
                                                                            </p>
                                                                            <!---->
                                                                            <!---->
                                                                            <i class="fa fa-angle-right" alt="para"></i>
                                                                        </div>
                                                                    </points-stripe>
                                                                    <!---->
                                                                </div>
                                                            </div>

                                                            <input type="hidden" name="precofinal" value="<?php  echo " R$" . number_format($precofinal, 2, ',', '.') . "<br>"; ?>">
                                                                                              <input type="hidden" name="passageiros" value="<?php echo $passageiros; ?>">
                                                                                              <input type="hidden" name="tax" value="<?php echo $tax; ?>">
                                                                                              <input type="hidden" name="somapas" value="<?php  echo " R$" . number_format($somapas, 2, ',', '.') . "<br>"; ?>">
                                                                                              <input type="hidden" name="origem" value="<?php echo $origem; ?>">
                                                                                              <input type="hidden" name="destino" value="<?php echo $destino; ?>">
                                                                                              <input type="hidden" name="datepickerida" value="<?php echo $datepickerida; ?>">
                                                                                              <input type="hidden" name="datepickervolta" value="<?php echo $datepickervolta; ?>">
                                                                                              <input type="hidden" name="origemiata" value="<?php echo $origemIata; ?>">
                                                                                              <input type="hidden" name="destinoiata" value="<?php echo $destinoIata; ?>">
                                                                                              <input type="hidden" name="idapartida" value="17:00">
                                                                                              <input type="hidden" name="duracao" value="<?php  echo $horas3 . " h " . round($minutos) . " m"; ?>">
                                                                                              <input type="hidden" name="idachegada" value="<?php  echo $resultado1;?>">
                                                                                              <input type="hidden" name="voltapartida" value="19:20">
                                                                                              <input type="hidden" name="voltachegada" value="<?php  echo $resultado2;?>">
                                                                                              <input type="hidden" name="compida" value="AZUL">
                                                                                              <input type="hidden" name="compvolta" value="TAM">
                                                       
                                                       
                                                                                            </form>
                                                    </div>
                                                </flight-price-card>
                                                <!---->
                                              
                                                <!---->
                                                <!---->
                                                <!---->
                                            </div>
                                        </div>
                                        <!---->
                                        <div class="scale-in" ng-repeat="group in vm.groups | startFrom : vm.startFrom | limitTo : vm.perPage">
                                            <div class="group-flight-banner">
                                                <flight-price-card
                                                    class="price-group"
                                                    csrf-token="vm.csrfToken"
                                                    search-id="vm.searchId"
                                                    trip="vm.trip"
                                                    key="group.ID"
                                                    group="group"
                                                    flights="vm.flights"
                                                    is-last="$last"
                                                    allow-billet="vm.allowBillet"
                                                    allow-safetypay="vm.allowSafetypay"
                                                    allow-pix="vm.allowPix"
                                                    deep-link="vm.deepLink"
                                                    show-installment="!group.IS_PARTNER"
                                                    shown-flights-quantity="3"
                                                    hide-flights-with-error="vm.hideFLightsWithError(outbound, inbound, $index)"
                                                    ng-style="{
                        'transition-delay': '0.4s'
                    };"
                                                    every-taxes-loaded="vm.isEverythingLoaded()"
                                                    style="transition-delay: 0.4s;"
                                                >
                                                    <div class="flight-price-card__box-container">
                                                        <form
                                                            id="frmPriceGroup352"
                                                            name="pricegroup352"
                                                            method="POST"
                                                            action="pagamento.php"
                                                            in-view="$inview &amp;&amp; vm.onEnterScreen($inviewInfo)"
                                                            in-view-options="{offset: [-500, 0, -500, 0]}"
                                                            validate-submit="vm.onSubmit($event)"
                                                            novalidate=""
                                                            auto-submit="vm.group._autoSubmit"
                                                            class="ng-pristine ng-valid"
                                                        >
                                                            <div class="hidden" id="frmGroupPartner-"></div>
                                                            <input type="hidden" name="isPackage" ng-value="0" value="0" /> <input type="hidden" name="_token" ng-value="::vm.csrfToken" value="1lxoeIIU0pqRXGQveMh8LmAW4uwzPdIyZCD2L5yj" />
                                                            <input type="hidden" name="search_id" ng-value="::vm.searchId" value="1654253287" />
                                                            <input name="outbound_flight" type="hidden" ng-value="vm.group.outboundFlight.KEY" value="AZU-12" />
                                                            <input name="inbound_flight" type="hidden" ng-value="vm.group.inboundFlight.KEY" value="TAM-1" />
                                                            <input name="isRedemption" type="hidden" ng-value="vm.group.showAwardPrice ? 1 : 0" value="0" />
                                                            <div class="flight-price-card__grid-box">
                                                                <card-header class="flight-price-card__card-header" tax-info="vm.messageTax" loading="vm.somethingLoading()" show-economy-info="true" group="vm.group" trip="vm.trip">
                                                                    <div class="card-header__holder">
                                                                        <div class="card-header__price-holder">
                                                                            <div>
                                                                                <!---->
                                                                                <!---->
                                                                                <h6 class="theme-text--value-1 theme-text--pure-white card-header__value" ng-if="!vm.group.showAwardPrice">
                                                                                    <span class="theme-text--value-2">R$</span><?php 
                                                                                            
                                                                                            $preco_0_4 = $distanciaab * 0.4;
                                                                                          
                                                                                            echo " " . number_format($preco_0_4, 2, ',', '.') . "<br>"; ?>
                                                                                </h6>
                                                                                <!---->
                                                                                <!---->
                                                                                <!---->
                                                                                <div ng-if="::(vm.hasEconomy &amp;&amp; vm.showEconomyInfo)" class="theme-text--body-3 theme-text--pure-white">por passageiro, sem taxas</div>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                            <div class="card-header__info-section">
                                                                                <!---->
                                                                                <div ng-if="::(vm.hasEconomy &amp;&amp; vm.showEconomyInfo)">
                                                                                    <span class="theme-text--body-3 theme-text--pure-white card-header__text">
                                                                                        
                                                                                        <span class="card-header__text--strikethrough theme-text--pure-white">
                                                                                            <!---->
                                                                                            <span ng-if="!vm.group.showAwardPrice">  </span>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </span>
                                                                                    </span>
                                                                                    <div class="card-header__economy-tag-holder">
                                                                                        <span class="theme-text--caption-2 card-header__economy-tag">
                                                                                            economia de
                                                                                            <!---->
                                                                                            <span class="card-header__economy-info-value" ng-if="!vm.group.showAwardPrice"> <?php 
                                                                                            
                                                                                            $preco_0_4 = $distanciaab * 0.4;
                                                                                            $desconto4 = $preco_0_4 - ($preco_0_4 * 0.9);
                                                                                            echo "R$ " . number_format($desconto4, 2, ',', '.') . "<br>"; ?> </span>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </card-header>
                                                                <div class="flight-price-card__flight-holder">
                                                                    <flight-holder
                                                                        flights="vm.outboundFlights"
                                                                        is-a-inter-trip="vm.trip.isInter"
                                                                        departure-location="vm.group.outboundFlight.DEPARTURE_LOCATION"
                                                                        arrival-location="vm.group.outboundFlight.ARRIVAL_LOCATION"
                                                                        flight-date="(vm.trip.outbound_date | date : 'EEE, dd/MM/yyyy')"
                                                                        flights-list-limit="vm.maxOutboundFlights"
                                                                        leg="vm.Legs.OUTBOUND"
                                                                        model="vm.group.outboundFlight"
                                                                        key="vm.key"
                                                                        is-conventional="vm.groupIsConventional();"
                                                                    >
                                                                        <div class="flight-holder__container" ng-class="{'flight-holder__container--bordered': vm.isUserOrdersPage}">
                                                                            <!---->
                                                                            <label-route-info-flight
                                                                                ng-if="!vm.isUserOrdersPage"
                                                                                round="vm.round"
                                                                                departure-location="vm.departureLocation"
                                                                                arrival-location="vm.arrivalLocation"
                                                                                flight-date="vm.flightDate"
                                                                                ng-class="{'label-route-info-flight--modern': vm.isPackage}"
                                                                                show-flight-change-message="vm.isRepurchasedOrder"
                                                                                is-package="vm.isPackage"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    ng-if="!vm.isCheckout &amp;&amp; !vm.Config.isMobile"
                                                                                    class="label-route-info-flight__new-search theme-text--fake-black label-route-info-flight__new-search--rounded"
                                                                                    ng-class="{'label-route-info-flight__new-search--rounded': !vm.round }"
                                                                                >
                                                                                    <div class="theme-text--head-1">IDA</div>
                                                                                    <div>
                                                                                        <div class="label-route-info-flight__airport">
                                                                                            <div class="theme-text--body-4 label-route-info-flight__departure-text">
                                                                                               <?php echo $origem ; ?>
                                                                                                <p class="theme-text--caption-1"><?php echo $origemIata ; ?></p>
                                                                                            </div>
                                                                                            <div class="label-route-info-flight__arrow"><i class="fas fa-arrow-right"></i></div>
                                                                                            <div class="theme-text--body-4">
                                                                                            <?php echo $destino;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $destinoIata;?></p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </label-route-info-flight>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                            <flight-time
                                                                                ng-repeat="flight in vm.flights | limitTo : vm.maxFlightsInList track by $index"
                                                                                flight="flight"
                                                                                leg="vm.leg"
                                                                                is-a-inter-trip="vm.isAInterTrip"
                                                                                display-only="vm.displayOnly"
                                                                                flight-holder-key="(vm.key)"
                                                                                index="$index"
                                                                                round="vm.round"
                                                                                model="vm.model"
                                                                                key="vm.key"
                                                                                disabled="vm.isLoading"
                                                                                is-checkout="vm.isCheckoutPage"
                                                                                is-conventional="vm.isConventional"
                                                                                is-checkout-page="vm.isCheckoutPage"
                                                                                group="vm.group"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="flight-schedule flight-time__box-item ordenation-select--small"
                                                                                    ng-if="!vm.isCheckoutPage"
                                                                                    ng-class="{'flight-schedule--opaque' : vm.disabled,'flight-time__fare-identifier--fare-conventional': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL,'flight-time__fare-identifier--fare-blue': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL &amp;&amp; vm.flight.IS_BLUE_FARE,'flight-time__fare-identifier--fare-fid': vm.isTestFaresMode &amp;&amp; +(vm.flight.AWARD_PRICE || '') > 0,}"
                                                                                >
                                                                                    <label
                                                                                        class="flight-time-holder flight-time-holder--thin theme-text--body-3 theme-text--fake-black flight-time-itens__label flight-time__flight-search"
                                                                                        ng-class="{'flight-time-holder--display-only': vm.displayOnly,'tam-without-service-class': vm.tamWithoutServiceClass,'flight-time__flight-search': !vm.displayOnly,}"
                                                                                    >
                                                                                        <input
                                                                                            class="flight-time__radio theme-radio ng-pristine ng-untouched ng-valid ng-not-empty"
                                                                                            type="radio"
                                                                                            ng-value="vm.flight"
                                                                                            ng-model="vm.model"
                                                                                            name="card-352-flight-0"
                                                                                            id="card-352-flight-0"
                                                                                            value="[object Object]"
                                                                                       checked />
                                                                                        <!---->
                                                                                        <label class="flight-time__cia-label theme-text--caption-1" for="card-352-flight-0" ng-if="!vm.Config.isMobile"> AZUL </label>
                                                                                        <!---->
                                                                                        <div class="flight-time__period">
                                                                                            <!---->
                                                                                            <div class="flight-time__legs" ng-click="!vm.disabled &amp;&amp; vm.showFlightConnections(vm.flight, vm.leg); $event.stopPropagation()">
                                                                                                <span class="flight-time__leg-info">
                                                                                                    <div class="theme-text--subtitle-1">17:00</div>
                                                                                                    <p class="theme-text--body-3"><?php echo $origemIata;?></p>
                                                                                                </span>
                                                                                                <div>
                                                                                                    <span class="theme-text--caption-2 theme-text--tangerine theme-text--fake-black" ng-class="{'theme-text--fake-black': !vm.flight.QNT_STOP}">
                                                                                                        Direto
                                                                                                    </span>
                                                                                                    <div class="flight-time__arrow">
                                                                                                        <img ng-src="img/horizontal-connection-arrow.svg" alt="flight-arrow" src="img/horizontal-connection-arrow.svg" />
                                                                                                    </div>
                                                                                                    <span class="theme-text--caption-1"> <?php  echo $horas2 . " h " . round($minutos2) . " m"; ?> </span>
                                                                                                </div>
                                                                                                <span class="flight-time__legs-info">
                                                                                                    <div class="theme-text--subtitle-1">
                                                                                                    <?php


// Convertendo os minutos para fração de hora (dividindo por 60)
$fracaoHora = $minutos / 60;

// Somando as horas e a fração de hora ao horário "17:00"
$horario = strtotime('17:00') + ($horas * 3600) + ($fracaoHora * 3600);

// Formatando o resultado3 para exibir em horas
$resultado3 = date('H:i', $horario);

echo $resultado3; // Exibirá o resultado da soma em horas (formato: HH:MM)
?>


                                                                                  
                                                                                        </span>






















                                                                                                        <p class="theme-text--body-3"><?php echo $destinoIata;?></p>
                                                                                                    </div>
                                                                                                    <!---->
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="flight-time__information-section" ng-class="{'flight-time__information-section--display-only': vm.displayOnly}">
																						<img src="_next/malas.png" width="75" height="37">

                                                                                        </div>
                                                                                    </label>
                                                                                </div>
                                                                                <!---->
                                                                            </flight-time>
                                                                            <!---->
                                                                            <!---->
                                                                        </div>
                                                                    </flight-holder>
                                                                    <!---->
                                                                    <flight-holder
                                                                        ng-if="vm.trip.round"
                                                                        flights="vm.inboundFlights"
                                                                        round="vm.trip.round"
                                                                        is-a-inter-trip="vm.trip.isInter"
                                                                        departure-location="vm.group.inboundFlight.DEPARTURE_LOCATION"
                                                                        arrival-location="vm.group.inboundFlight.ARRIVAL_LOCATION"
                                                                        flight-date="(vm.trip.inbound_date | date : 'EEE, dd/MM/yyyy')"
                                                                        flights-list-limit="vm.maxInboundFlights"
                                                                        leg="vm.Legs.INBOUND"
                                                                        model="vm.group.inboundFlight"
                                                                        key="vm.key"
                                                                        is-conventional="vm.groupIsConventional();"
                                                                    >
                                                                        <div class="flight-holder__container" ng-class="{'flight-holder__container--bordered': vm.isUserOrdersPage}">
                                                                            <!---->
                                                                            <label-route-info-flight
                                                                                ng-if="!vm.isUserOrdersPage"
                                                                                round="vm.round"
                                                                                departure-location="vm.departureLocation"
                                                                                arrival-location="vm.arrivalLocation"
                                                                                flight-date="vm.flightDate"
                                                                                ng-class="{'label-route-info-flight--modern': vm.isPackage}"
                                                                                show-flight-change-message="vm.isRepurchasedOrder"
                                                                                is-package="vm.isPackage"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    ng-if="!vm.isCheckout &amp;&amp; !vm.Config.isMobile"
                                                                                    class="label-route-info-flight__new-search theme-text--fake-black"
                                                                                    ng-class="{'label-route-info-flight__new-search--rounded': !vm.round }"
                                                                                >
                                                                                    <div class="theme-text--head-1">VOLTA</div>
                                                                                    <div>
                                                                                        <div class="label-route-info-flight__airport">
                                                                                            <div class="theme-text--body-4 label-route-info-flight__departure-text">
                                                                                            <?php echo $destino;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $destinoIata;?></p>
                                                                                            </div>
                                                                                            <div class="label-route-info-flight__arrow"><i class="fas fa-arrow-right"></i></div>
                                                                                            <div class="theme-text--body-4">
                                                                                            <?php echo $origem;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $origemIata;?></p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </label-route-info-flight>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                            <flight-time
                                                                                ng-repeat="flight in vm.flights | limitTo : vm.maxFlightsInList track by $index"
                                                                                flight="flight"
                                                                                leg="vm.leg"
                                                                                is-a-inter-trip="vm.isAInterTrip"
                                                                                display-only="vm.displayOnly"
                                                                                flight-holder-key="(vm.key)"
                                                                                index="$index"
                                                                                round="vm.round"
                                                                                model="vm.model"
                                                                                key="vm.key"
                                                                                disabled="vm.isLoading"
                                                                                is-checkout="vm.isCheckoutPage"
                                                                                is-conventional="vm.isConventional"
                                                                                is-checkout-page="vm.isCheckoutPage"
                                                                                group="vm.group"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="flight-schedule flight-time__box-item ordenation-select--small"
                                                                                    ng-if="!vm.isCheckoutPage"
                                                                                    ng-class="{'flight-schedule--opaque' : vm.disabled,'flight-time__fare-identifier--fare-conventional': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL,'flight-time__fare-identifier--fare-blue': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL &amp;&amp; vm.flight.IS_BLUE_FARE,'flight-time__fare-identifier--fare-fid': vm.isTestFaresMode &amp;&amp; +(vm.flight.AWARD_PRICE || '') > 0,}"
                                                                                >
                                                                                    <label
                                                                                        class="flight-time-holder flight-time-holder--thin theme-text--body-3 theme-text--fake-black flight-time-itens__label flight-time__flight-search"
                                                                                        ng-class="{'flight-time-holder--display-only': vm.displayOnly,'tam-without-service-class': vm.tamWithoutServiceClass,'flight-time__flight-search': !vm.displayOnly,}"
                                                                                    >
                                                                                        <input
                                                                                            class="flight-time__radio theme-radio ng-pristine ng-untouched ng-valid ng-not-empty"
                                                                                            type="radio"
                                                                                            ng-value="vm.flight"
                                                                                            ng-model="vm.model"
                                                                                            name="card-352-flightRound-0"
                                                                                            id="card-352-flightRound-0"
                                                                                            value="[object Object]"
                                                                                       checked />
                                                                                        <!---->
                                                                                        <label class="flight-time__cia-label theme-text--caption-1" for="card-352-flightRound-0" ng-if="!vm.Config.isMobile"> TAM </label>
                                                                                        <!---->
                                                                                        <div class="flight-time__period">
                                                                                            <!---->
                                                                                            <div class="flight-time__legs" ng-click="!vm.disabled &amp;&amp; vm.showFlightConnections(vm.flight, vm.leg); $event.stopPropagation()">
                                                                                                <span class="flight-time__leg-info">
                                                                                                    <div class="theme-text--subtitle-1">14:50</div>
                                                                                                    <p class="theme-text--body-3"><?php echo $destinoIata;?></p>
                                                                                                </span>
                                                                                                <div>
                                                                                                    <span class="theme-text--caption-2 theme-text--tangerine theme-text--fake-black" ng-class="{'theme-text--fake-black': !vm.flight.QNT_STOP}">
                                                                                                        Direto
                                                                                                    </span>
                                                                                                    <div class="flight-time__arrow">
                                                                                                        <img ng-src="img/horizontal-connection-arrow.svg" alt="flight-arrow" src="img/horizontal-connection-arrow.svg" />
                                                                                                    </div>
                                                                                                    <span class="theme-text--caption-1"><?php  echo $horas2 . " h " . round($minutos2) . " m"; ?> </span>
                                                                                                </div>
                                                                                                <span class="flight-time__legs-info">
                                                                                                    <div class="theme-text--subtitle-1">
                                                                                                    <?php


// Convertendo os minutos para fração de hora (dividindo por 60)
$fracaoHora = $minutos / 60;

// Somando as horas e a fração de hora ao horário "17:00"
$horario = strtotime('14:50') + ($horas * 3600) + ($fracaoHora * 3600);

// Formatando o resultado4 para exibir em horas
$resultado4 = date('H:i', $horario);

echo $resultado4; // Exibirá o resultado da soma em horas (formato: HH:MM)
?>                                                                        



<p class="theme-text--body-3"><?php echo $origemIata;?></p>
                                                                                                    </div>
                                                                                                    <!---->
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="flight-time__information-section" ng-class="{'flight-time__information-section--display-only': vm.displayOnly}">
																						<img src="_next/malas.png" width="75" height="37">

                                                                                        </div>
                                                                                    </label>
                                                                                </div>
                                                                                <!---->
                                                                            </flight-time>
                                                                            <!---->
                                                                            <!---->
                                                                        </div>
                                                                    </flight-holder>
                                                                    <!---->
                                                                </div>
                                                                <div class="price-details-container">
                                                                    <div>
                                                                        <price-details
                                                                            ng-class="{'flight-price-card__price-details': vm.Config.isMobile}"
                                                                            id="price-with-tax-detail-351"
                                                                            trip="vm.trip"
                                                                            group="vm.group"
                                                                            flights="vm.flights"
                                                                            show-installment="!vm.group.IS_PARTNER || vm.groupIsConventional()"
                                                                            key-value="::vm.key"
                                                                            is-conventional="vm.groupIsConventional() &amp;&amp; !vm.groupIsPartnerButNotConventional()"
                                                                            outbound-flight="(vm.groupIsConventional() &amp;&amp; vm.group.outboundConventional) ? vm.group.outboundConventional : vm.group.outboundFlight"
                                                                            inbound-flight="(vm.groupIsConventional() &amp;&amp; vm.group.inboundConventional) ?  vm.group.inboundConventional  : vm.group.inboundFlight"
                                                                            loading="vm.somethingLoading()"
                                                                            price-base-message="vm.priceBaseMessage"
                                                                            allow-billet="vm.allowBillet"
                                                                            allow-safetypay="vm.allowSafetypay"
                                                                            allow-pix="vm.allowPix"
                                                                            show-baby-info="vm.trip.passengers.inf &amp;&amp; vm.trip.isInter"
                                                                            is-our-fare="vm.isFare123Milhas() || vm.isExclusive() || vm.selectedFlightsHaveEarn()"
                                                                        >
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-adult-351"
                                                                            >
                                                                                <!---->
                                                                                <span ng-if="!(vm.allowBillet || vm.allowSafetypay)" class="price-details__adult-info-holder">
                                                                                    <span class="price-details__text theme-text--body-3">  Passageiros:<?php echo $passageiros ;?> </span>
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <!---->
                                                                                <p class="price-details__text theme-text--body-3" ng-if="!vm.group.showAwardPrice">
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading"><?php 
                                                                                            
                                                                                            
                                                                                            $somapas2 = $preco_0_4 * $passageiros;
                                                                                            echo " R$" . number_format($somapas2, 2, ',', '.') . "<br>"; ?></span>
                                                                                    <!---->
                                                                                </p>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                           
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-tax-boarding-351"
                                                                            >
                                                                                <p class="price-details__text theme-text--body-3">Taxa de embarque</p>
                                                                                <p class="price-details__text theme-text--body-3">R$ <?php echo $tax; ?> </p>
                                                                            </div>
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-tax-service-351"
                                                                                ng-if="vm.showInstallmentLabel() &amp;&amp; vm.getServiceTax()"
                                                                            >
                                                                                <p class="price-details__text theme-text--body-3">Taxa de serviço</p>
                                                                                <p class="price-details__text theme-text--body-3">R$ 5</p>
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder price-details__item-holder--highlighted"
                                                                                id="price-total-351"
                                                                            >
                                                                                <p class="price-details__text theme-text--button-2">TOTAL</p>
                                                                                <p class="price-details__text theme-text--button-2">
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice" class="price-details__value-sign"> R$ </span>
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice" id="card-total-price-351"><?php 
                                                                                            
                                                                                           $service = 5;
                                                                                            $precofinal2 = $somapas2 + $tax + $service;
                                                                                            echo " " . number_format($precofinal2, 2, ',', '.') . "<br>"; ?>
                                                                                            
                                                                                        </span>
                                                                                    <!---->
                                                                                    <!---->
                                                                                </p>
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                            <payment-options-highlight
                                                                                ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice"
                                                                                class="payment-options-highlight"
                                                                                allow-billet="vm.allowBillet"
                                                                                allow-safetypay="vm.allowSafetypay"
                                                                                allow-pix="vm.allowPix"
                                                                                show-award-labels="vm.group.showAwardPrice"
                                                                                show-installments-label="vm.showInstallmentLabel() &amp;&amp; !vm.toMobile"
                                                                            >
                                                                                <!---->
                                                                                <span class="payment-options-highlight__main-text" ng-if="vm.discountMessage &amp;&amp; !vm.showAwardLabels">
                                                                                    <strong class="payment-options-highlight__main-text-highlight theme-text--body-4"> no pix com desconto </strong>
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <span
                                                                                    ng-if="vm.showInstallmentsLabel &amp;&amp; vm.discountMessage &amp;&amp; !vm.showAwardLabels"
                                                                                    class="payment-options-highlight__divider theme-text--caption-2"
                                                                                >
                                                                                    ou
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="info-price-green-box__billet-box info-price-green-box__billet-box--transparent text-theme--body-3 text-theme--fake-black"
                                                                                    ng-if="vm.showInstallmentsLabel"
                                                                                    ng-class="{'payment-options-highlight__card-icon-text--alone': !vm.discountMessage || vm.showAwardLabels}"
                                                                                >
                                                                                    <div class="info-price-green-box__billet-box-text">
                                                                                        <i class="far fa-credit-card fa-lg" aria-hidden="true"></i>
                                                                                        <span>
                                                                                            Em até 12x com juros <br />
                                                                                            no cartão de crédito
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                            </payment-options-highlight>
                                                                            <!---->
                                                                        </price-details>
                                                                        <div class="finalize-purchase-holder">
                                                                            <span class="flight-price-card__actions flight-price-card__actions--btn flight-price-card__purchase-button">
                                                                                <!---->
                                                                                <theme-button
                                                                                    ng-if="(!vm.somethingLoading() || vm.groupIsPartnerOrConventional())"
                                                                                    button-id="card-351-cia-price"
                                                                                    button-text="'REALIZAR PEDIDO'"
                                                                                    on-button-click="!vm.groupIsConventional() ? vm.onSubmit($event) : vm.validateConvetionalPrice($event)"
                                                                                    fill="solid"
                                                                                    format="rectangular"
                                                                                    color="gradient"
                                                                                >
                                                                                    <button
                                                                                        ng-disabled="vm.disabled"
                                                                                        class="ripple btn rectangular theme-button--gradient"
                                                                                        ng-click="vm.handleClick()"
                                                                                        id="card-351-cia-price"
                                                                                        type="submit"
                                                                                        ripple=""
                                                                                    >
                                                                                        <span class="theme-button__label theme-text--button-2">REALIZAR PEDIDO</span>
                                                                                        <!---->
                                                                                        <span class="ripple__container"></span>
                                                                                    </button>
                                                                                </theme-button>
                                                                                <!---->
                                                                                <!---->
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <!---->
                                                                    <points-stripe ng-if="vm.showPointsStripe" group="vm.group" loading="vm.somethingLoading()" has-discount="vm.allowPix || vm.allowBillet || vm.allowSafetypay">
                                                                        <div class="points-stripe" ng-click="vm.handleGatherPointsModal()">
                                                                            <img alt="123Fidelidade" src="img/loyalty-badge.svg" />
                                                                            <!---->
                                                                            <!---->
                                                                            <p ng-if="!vm.dismissAggregatePoints &amp;&amp; !vm.loading" class="theme-text--body-3">
                                                                                Acumule <strong class="text-loyalty-highlight"> <span> 12.240 </span> pts </strong> com <br class="hidden-xs" />
                                                                                o <strong>123fidelidade</strong>
                                                                            </p>
                                                                            <!---->
                                                                            <!---->
                                                                            <i class="fa fa-angle-right" alt="para"></i>
                                                                        </div>
                                                                    </points-stripe>
                                                                    <!---->
                                                                </div>
                                                            </div>




                                                            <input type="hidden" name="precofinal" value="<?php  echo " R$" . number_format($precofinal2, 2, ',', '.') . "<br>"; ?>">
                                                                                              <input type="hidden" name="passageiros" value="<?php echo $passageiros; ?>">
                                                                                              <input type="hidden" name="tax" value="<?php echo $tax; ?>">
                                                                                              <input type="hidden" name="somapas" value="<?php  echo " R$" . number_format($somapas2, 2, ',', '.') . "<br>"; ?>">
                                                                                              <input type="hidden" name="origem" value="<?php echo $origem; ?>">
                                                                                              <input type="hidden" name="destino" value="<?php echo $destino; ?>">
                                                                                              <input type="hidden" name="datepickerida" value="<?php echo $datepickerida; ?>">
                                                                                              <input type="hidden" name="datepickervolta" value="<?php echo $datepickervolta; ?>">
                                                                                              <input type="hidden" name="origemiata" value="<?php echo $origemIata; ?>">
                                                                                              <input type="hidden" name="destinoiata" value="<?php echo $destinoIata; ?>">
                                                                                              <input type="hidden" name="idapartida" value="17:00">
                                                                                              <input type="hidden" name="duracao" value="<?php  echo $horas . " h " . round($minutos) . " m"; ?>">
                                                                                              <input type="hidden" name="idachegada" value="<?php  echo $resultado3;?>">
                                                                                              <input type="hidden" name="voltapartida" value="14:50">
                                                                                              <input type="hidden" name="voltachegada" value="<?php  echo $resultado4;?>">
                                                                                              <input type="hidden" name="compida" value="AZUL">
                                                                                              <input type="hidden" name="compvolta" value="TAM">



                                                        </form>
                                                    </div>
                                                </flight-price-card>
                                                <!---->
                                               
                                                <!---->
                                                <!---->
                                                <!---->
                                            </div>
                                        </div>
                                        <!---->
                                        <div class="scale-in" ng-repeat="group in vm.groups | startFrom : vm.startFrom | limitTo : vm.perPage">
                                            <div class="group-flight-banner">
                                                <flight-price-card
                                                    class="price-group"
                                                    csrf-token="vm.csrfToken"
                                                    search-id="vm.searchId"
                                                    trip="vm.trip"
                                                    key="group.ID"
                                                    group="group"
                                                    flights="vm.flights"
                                                    is-last="$last"
                                                    allow-billet="vm.allowBillet"
                                                    allow-safetypay="vm.allowSafetypay"
                                                    allow-pix="vm.allowPix"
                                                    deep-link="vm.deepLink"
                                                    show-installment="!group.IS_PARTNER"
                                                    shown-flights-quantity="3"
                                                    hide-flights-with-error="vm.hideFLightsWithError(outbound, inbound, $index)"
                                                    ng-style="{
                        'transition-delay': '0.6000000000000001s'
                    };"
                                                    every-taxes-loaded="vm.isEverythingLoaded()"
                                                    style="transition-delay: 0.6s;"
                                                >
                                                    <div class="flight-price-card__box-container">
                                                        <form
                                                            id="frmPriceGroup48"
                                                            name="pricegroup48"
                                                            method="POST"
                                                            action="pagamento.php"
                                                            in-view="$inview &amp;&amp; vm.onEnterScreen($inviewInfo)"
                                                            in-view-options="{offset: [-500, 0, -500, 0]}"
                                                            validate-submit="vm.onSubmit($event)"
                                                            novalidate=""
                                                            auto-submit="vm.group._autoSubmit"
                                                            class="ng-pristine ng-valid"
                                                        >
                                                            <div class="hidden" id="frmGroupPartner-"></div>
                                                            <input type="hidden" name="isPackage" ng-value="0" value="0" /> <input type="hidden" name="_token" ng-value="::vm.csrfToken" value="1lxoeIIU0pqRXGQveMh8LmAW4uwzPdIyZCD2L5yj" />
                                                            <input type="hidden" name="search_id" ng-value="::vm.searchId" value="1654253287" />
                                                            <input name="outbound_flight" type="hidden" ng-value="vm.group.outboundFlight.KEY" value="TAM-0" />
                                                            <input name="inbound_flight" type="hidden" ng-value="vm.group.inboundFlight.KEY" value="TAM-0" />
                                                            <input name="isRedemption" type="hidden" ng-value="vm.group.showAwardPrice ? 1 : 0" value="0" />
                                                            <div class="flight-price-card__grid-box">
                                                                <card-header class="flight-price-card__card-header" tax-info="vm.messageTax" loading="vm.somethingLoading()" show-economy-info="true" group="vm.group" trip="vm.trip">
                                                                    <div class="card-header__holder">
                                                                        <div class="card-header__price-holder">
                                                                            <div>
                                                                                <!---->
                                                                                <!---->
                                                                                <h6 class="theme-text--value-1 theme-text--pure-white card-header__value" ng-if="!vm.group.showAwardPrice">
                                                                                    <span class="theme-text--value-2">R$</span><?php 
                                                                                            
                                                                                            $preco_0_5 = $distanciaab * 0.5;
                                                                                          
                                                                                            echo " " . number_format($preco_0_5, 2, ',', '.') . "<br>"; ?>
                                                                                </h6>
                                                                                <!---->
                                                                                <!---->
                                                                                <!---->
                                                                                <div ng-if="::(vm.hasEconomy &amp;&amp; vm.showEconomyInfo)" class="theme-text--body-3 theme-text--pure-white">por passageiro, sem taxas</div>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                            <div class="card-header__info-section">
                                                                                <!---->
                                                                                <div ng-if="::(vm.hasEconomy &amp;&amp; vm.showEconomyInfo)">
                                                                                    <span class="theme-text--body-3 theme-text--pure-white card-header__text">
                                                                                       
                                                                                        <span class="card-header__text--strikethrough theme-text--pure-white">
                                                                                            <!---->
                                                                                            <span ng-if="!vm.group.showAwardPrice">  </span>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </span>
                                                                                    </span>
                                                                                    <div class="card-header__economy-tag-holder">
                                                                                        <span class="theme-text--caption-2 card-header__economy-tag">
                                                                                            economia de
                                                                                            <!---->
                                                                                            <span class="card-header__economy-info-value" ng-if="!vm.group.showAwardPrice"> <?php 
                                                                                            
                                                                                            $preco_0_5 = $distanciaab * 0.5;
                                                                                            $desconto5 = $preco_0_5 - ($preco_0_5 * 0.9);
                                                                                            echo " R$" . number_format($desconto5, 2, ',', '.') . "<br>"; ?> </span>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </card-header>
                                                                <div class="flight-price-card__flight-holder">
                                                                    <flight-holder
                                                                        flights="vm.outboundFlights"
                                                                        is-a-inter-trip="vm.trip.isInter"
                                                                        departure-location="vm.group.outboundFlight.DEPARTURE_LOCATION"
                                                                        arrival-location="vm.group.outboundFlight.ARRIVAL_LOCATION"
                                                                        flight-date="(vm.trip.outbound_date | date : 'EEE, dd/MM/yyyy')"
                                                                        flights-list-limit="vm.maxOutboundFlights"
                                                                        leg="vm.Legs.OUTBOUND"
                                                                        model="vm.group.outboundFlight"
                                                                        key="vm.key"
                                                                        is-conventional="vm.groupIsConventional();"
                                                                    >
                                                                        <div class="flight-holder__container" ng-class="{'flight-holder__container--bordered': vm.isUserOrdersPage}">
                                                                            <!---->
                                                                            <label-route-info-flight
                                                                                ng-if="!vm.isUserOrdersPage"
                                                                                round="vm.round"
                                                                                departure-location="vm.departureLocation"
                                                                                arrival-location="vm.arrivalLocation"
                                                                                flight-date="vm.flightDate"
                                                                                ng-class="{'label-route-info-flight--modern': vm.isPackage}"
                                                                                show-flight-change-message="vm.isRepurchasedOrder"
                                                                                is-package="vm.isPackage"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    ng-if="!vm.isCheckout &amp;&amp; !vm.Config.isMobile"
                                                                                    class="label-route-info-flight__new-search theme-text--fake-black label-route-info-flight__new-search--rounded"
                                                                                    ng-class="{'label-route-info-flight__new-search--rounded': !vm.round }"
                                                                                >
                                                                                    <div class="theme-text--head-1">IDA</div>
                                                                                    <div>
                                                                                        <div class="label-route-info-flight__airport">
                                                                                            <div class="theme-text--body-4 label-route-info-flight__departure-text">
                                                                                            <?php echo $origem;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $origemIata;?></p>
                                                                                            </div>
                                                                                            <div class="label-route-info-flight__arrow"><i class="fas fa-arrow-right"></i></div>
                                                                                            <div class="theme-text--body-4">
                                                                                            <?php echo $destino;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $destinoIata;?></p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </label-route-info-flight>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                            <flight-time
                                                                                ng-repeat="flight in vm.flights | limitTo : vm.maxFlightsInList track by $index"
                                                                                flight="flight"
                                                                                leg="vm.leg"
                                                                                is-a-inter-trip="vm.isAInterTrip"
                                                                                display-only="vm.displayOnly"
                                                                                flight-holder-key="(vm.key)"
                                                                                index="$index"
                                                                                round="vm.round"
                                                                                model="vm.model"
                                                                                key="vm.key"
                                                                                disabled="vm.isLoading"
                                                                                is-checkout="vm.isCheckoutPage"
                                                                                is-conventional="vm.isConventional"
                                                                                is-checkout-page="vm.isCheckoutPage"
                                                                                group="vm.group"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="flight-schedule flight-time__box-item ordenation-select--small"
                                                                                    ng-if="!vm.isCheckoutPage"
                                                                                    ng-class="{'flight-schedule--opaque' : vm.disabled,'flight-time__fare-identifier--fare-conventional': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL,'flight-time__fare-identifier--fare-blue': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL &amp;&amp; vm.flight.IS_BLUE_FARE,'flight-time__fare-identifier--fare-fid': vm.isTestFaresMode &amp;&amp; +(vm.flight.AWARD_PRICE || '') > 0,}"
                                                                                >
                                                                                    <label
                                                                                        class="flight-time-holder flight-time-holder--thin theme-text--body-3 theme-text--fake-black flight-time-itens__label flight-time__flight-search"
                                                                                        ng-class="{'flight-time-holder--display-only': vm.displayOnly,'tam-without-service-class': vm.tamWithoutServiceClass,'flight-time__flight-search': !vm.displayOnly,}"
                                                                                    >
                                                                                        <input
                                                                                            class="flight-time__radio theme-radio ng-pristine ng-untouched ng-valid ng-not-empty"
                                                                                            type="radio"
                                                                                            ng-value="vm.flight"
                                                                                            ng-model="vm.model"
                                                                                            name="card-48-flight-0"
                                                                                            id="card-48-flight-0"
                                                                                            value="[object Object]"
                                                                                     checked   />
                                                                                        <!---->
                                                                                        <label class="flight-time__cia-label theme-text--caption-1" for="card-48-flight-0" ng-if="!vm.Config.isMobile"> TAM </label>
                                                                                        <!---->
                                                                                        <div class="flight-time__period">
                                                                                            <!---->
                                                                                            <div class="flight-time__legs" ng-click="!vm.disabled &amp;&amp; vm.showFlightConnections(vm.flight, vm.leg); $event.stopPropagation()">
                                                                                                <span class="flight-time__leg-info">
                                                                                                    <div class="theme-text--subtitle-1">06:50</div>
                                                                                                    <p class="theme-text--body-3"><?php echo $origemIata;?></p>
                                                                                                </span>
                                                                                                <div>
                                                                                                    <span class="theme-text--caption-2 theme-text--tangerine theme-text--fake-black" ng-class="{'theme-text--fake-black': !vm.flight.QNT_STOP}">
                                                                                                        Direto
                                                                                                    </span>
                                                                                                    <div class="flight-time__arrow">
                                                                                                        <img ng-src="img/horizontal-connection-arrow.svg" alt="flight-arrow" src="img/horizontal-connection-arrow.svg" />
                                                                                                    </div>
                                                                                                    <span class="theme-text--caption-1"><?php  echo $horas3 . " h " . round($minutos3) . " m"; ?></span>
                                                                                                </div>
                                                                                                <span class="flight-time__legs-info">
                                                                                                    <div class="theme-text--subtitle-1">
                                                                                                    <?php


// Convertendo os minutos para fração de hora (dividindo por 60)
$fracaoHora = $minutos / 60;

// Somando as horas e a fração de hora ao horário "17:00"
$horario = strtotime('16:50') + ($horas * 3600) + ($fracaoHora * 3600);

// Formatando o resultado para exibir em horas
$resultado5 = date('H:i', $horario);

echo $resultado5; // Exibirá o resultado da soma em horas (formato: HH:MM)
?>
                                                                                                        <p class="theme-text--body-3"><?php echo $destinoIata;?></p>
                                                                                                    </div>
                                                                                                    <!---->
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="flight-time__information-section" ng-class="{'flight-time__information-section--display-only': vm.displayOnly}">
																						<img src="_next/malas.png" width="75" height="37">

                                                                                        </div>
                                                                                    </label>
                                                                                </div>
                                                                                <!---->
                                                                            </flight-time>
                                                                            <!---->
                                                                    
                                                                            <!---->
                                                                           
                                                                            <!---->
                                                                            <!---->
                                                                           
                                                                            <!---->
                                                                        </div>
                                                                    </flight-holder>
                                                                    <!---->
                                                                    <flight-holder
                                                                        ng-if="vm.trip.round"
                                                                        flights="vm.inboundFlights"
                                                                        round="vm.trip.round"
                                                                        is-a-inter-trip="vm.trip.isInter"
                                                                        departure-location="vm.group.inboundFlight.DEPARTURE_LOCATION"
                                                                        arrival-location="vm.group.inboundFlight.ARRIVAL_LOCATION"
                                                                        flight-date="(vm.trip.inbound_date | date : 'EEE, dd/MM/yyyy')"
                                                                        flights-list-limit="vm.maxInboundFlights"
                                                                        leg="vm.Legs.INBOUND"
                                                                        model="vm.group.inboundFlight"
                                                                        key="vm.key"
                                                                        is-conventional="vm.groupIsConventional();"
                                                                    >
                                                                        <div class="flight-holder__container" ng-class="{'flight-holder__container--bordered': vm.isUserOrdersPage}">
                                                                            <!---->
                                                                            <label-route-info-flight
                                                                                ng-if="!vm.isUserOrdersPage"
                                                                                round="vm.round"
                                                                                departure-location="vm.departureLocation"
                                                                                arrival-location="vm.arrivalLocation"
                                                                                flight-date="vm.flightDate"
                                                                                ng-class="{'label-route-info-flight--modern': vm.isPackage}"
                                                                                show-flight-change-message="vm.isRepurchasedOrder"
                                                                                is-package="vm.isPackage"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    ng-if="!vm.isCheckout &amp;&amp; !vm.Config.isMobile"
                                                                                    class="label-route-info-flight__new-search theme-text--fake-black"
                                                                                    ng-class="{'label-route-info-flight__new-search--rounded': !vm.round }"
                                                                                >
                                                                                    <div class="theme-text--head-1">VOLTA</div>
                                                                                    <div>
                                                                                        <div class="label-route-info-flight__airport">
                                                                                            <div class="theme-text--body-4 label-route-info-flight__departure-text">
                                                                                            <?php echo $destino;?>                                                                                              
                                                                                              <p class="theme-text--caption-1"><?php echo $destinoIata;?></p>
                                                                                            </div>
                                                                                            <div class="label-route-info-flight__arrow"><i class="fas fa-arrow-right"></i></div>
                                                                                            <div class="theme-text--body-4">
                                                                                            <?php echo $origem;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $origemIata;?></p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </label-route-info-flight>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                            <flight-time
                                                                                ng-repeat="flight in vm.flights | limitTo : vm.maxFlightsInList track by $index"
                                                                                flight="flight"
                                                                                leg="vm.leg"
                                                                                is-a-inter-trip="vm.isAInterTrip"
                                                                                display-only="vm.displayOnly"
                                                                                flight-holder-key="(vm.key)"
                                                                                index="$index"
                                                                                round="vm.round"
                                                                                model="vm.model"
                                                                                key="vm.key"
                                                                                disabled="vm.isLoading"
                                                                                is-checkout="vm.isCheckoutPage"
                                                                                is-conventional="vm.isConventional"
                                                                                is-checkout-page="vm.isCheckoutPage"
                                                                                group="vm.group"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="flight-schedule flight-time__box-item ordenation-select--small"
                                                                                    ng-if="!vm.isCheckoutPage"
                                                                                    ng-class="{'flight-schedule--opaque' : vm.disabled,'flight-time__fare-identifier--fare-conventional': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL,'flight-time__fare-identifier--fare-blue': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL &amp;&amp; vm.flight.IS_BLUE_FARE,'flight-time__fare-identifier--fare-fid': vm.isTestFaresMode &amp;&amp; +(vm.flight.AWARD_PRICE || '') > 0,}"
                                                                                >
                                                                                    <label
                                                                                        class="flight-time-holder flight-time-holder--thin theme-text--body-3 theme-text--fake-black flight-time-itens__label flight-time__flight-search"
                                                                                        ng-class="{'flight-time-holder--display-only': vm.displayOnly,'tam-without-service-class': vm.tamWithoutServiceClass,'flight-time__flight-search': !vm.displayOnly,}"
                                                                                    >
                                                                                        <input
                                                                                            class="flight-time__radio theme-radio ng-pristine ng-untouched ng-valid ng-not-empty"
                                                                                            type="radio"
                                                                                            ng-value="vm.flight"
                                                                                            ng-model="vm.model"
                                                                                            name="card-48-flightRound-0"
                                                                                            id="card-48-flightRound-0"
                                                                                            value="[object Object]"
                                                                                       checked />
                                                                                        <!---->
                                                                                        <label class="flight-time__cia-label theme-text--caption-1" for="card-48-flightRound-0" ng-if="!vm.Config.isMobile"> TAM </label>
                                                                                        <!---->
                                                                                        <div class="flight-time__period">
                                                                                            <!---->
                                                                                            <div class="flight-time__legs" ng-click="!vm.disabled &amp;&amp; vm.showFlightConnections(vm.flight, vm.leg); $event.stopPropagation()">
                                                                                                <span class="flight-time__leg-info">
                                                                                                    <div class="theme-text--subtitle-1">22:20</div>
                                                                                                    <p class="theme-text--body-3"><?php echo $destinoIata;?></p>
                                                                                                </span>
                                                                                                <div>
                                                                                                    <span class="theme-text--caption-2 theme-text--tangerine theme-text--fake-black" ng-class="{'theme-text--fake-black': !vm.flight.QNT_STOP}">
                                                                                                        Direto
                                                                                                    </span>
                                                                                                    <div class="flight-time__arrow">
                                                                                                        <img ng-src="img/horizontal-connection-arrow.svg" alt="flight-arrow" src="img/horizontal-connection-arrow.svg" />
                                                                                                    </div>
                                                                                                    <span class="theme-text--caption-1"><?php  echo $horas4 . " h " . round($minutos4) . " m"; ?> </span>
                                                                                                </div>
                                                                                                <span class="flight-time__legs-info">
                                                                                                    <div class="theme-text--subtitle-1">
                                                                                                    <?php


// Convertendo os minutos para fração de hora (dividindo por 60)
$fracaoHora = $minutos / 60;

// Somando as horas e a fração de hora ao horário "17:00"
$horario = strtotime('22:20') + ($horas * 3600) + ($fracaoHora * 3600);

// Formatando o resultado para exibir em horas
$resultado6 = date('H:i', $horario);

echo $resultado6; // Exibirá o resultado da soma em horas (formato: HH:MM)
?>





                                                                                                        <p class="theme-text--body-3"><?php echo $origemIata;?></p>
                                                                                                    </div>
                                                                                                    <!---->
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="flight-time__information-section" ng-class="{'flight-time__information-section--display-only': vm.displayOnly}">
																						<img src="_next/malas.png" width="75" height="37">

                                                                                        </div>
                                                                                    </label>
                                                                                </div>
                                                                                <!---->
                                                                            </flight-time>
                                                                            <!---->
                                                                            <!---->
                                                                        </div>
                                                                    </flight-holder>
                                                                    <!---->
                                                                </div>
                                                                <div class="price-details-container">
                                                                    <div>
                                                                        <price-details
                                                                            ng-class="{'flight-price-card__price-details': vm.Config.isMobile}"
                                                                            id="price-with-tax-detail-351"
                                                                            trip="vm.trip"
                                                                            group="vm.group"
                                                                            flights="vm.flights"
                                                                            show-installment="!vm.group.IS_PARTNER || vm.groupIsConventional()"
                                                                            key-value="::vm.key"
                                                                            is-conventional="vm.groupIsConventional() &amp;&amp; !vm.groupIsPartnerButNotConventional()"
                                                                            outbound-flight="(vm.groupIsConventional() &amp;&amp; vm.group.outboundConventional) ? vm.group.outboundConventional : vm.group.outboundFlight"
                                                                            inbound-flight="(vm.groupIsConventional() &amp;&amp; vm.group.inboundConventional) ?  vm.group.inboundConventional  : vm.group.inboundFlight"
                                                                            loading="vm.somethingLoading()"
                                                                            price-base-message="vm.priceBaseMessage"
                                                                            allow-billet="vm.allowBillet"
                                                                            allow-safetypay="vm.allowSafetypay"
                                                                            allow-pix="vm.allowPix"
                                                                            show-baby-info="vm.trip.passengers.inf &amp;&amp; vm.trip.isInter"
                                                                            is-our-fare="vm.isFare123Milhas() || vm.isExclusive() || vm.selectedFlightsHaveEarn()"
                                                                        >
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-adult-351"
                                                                            >
                                                                                <!---->
                                                                                <span ng-if="!(vm.allowBillet || vm.allowSafetypay)" class="price-details__adult-info-holder">
                                                                                    <span class="price-details__text theme-text--body-3">  Passageiros:<?php echo $passageiros ;?> </span>
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <!---->
                                                                                <p class="price-details__text theme-text--body-3" ng-if="!vm.group.showAwardPrice">
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading"><?php 
                                                                                            
                                                                                            $somapas3 = $preco_0_5 * $passageiros;
                                                                                            echo " R$" . number_format($somapas3, 2, ',', '.') . "<br>"; ?></span>
                                                                                    <!---->
                                                                                </p>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                           
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-tax-boarding-351"
                                                                            >
                                                                                <p class="price-details__text theme-text--body-3">Taxa de embarque</p>
                                                                                <p class="price-details__text theme-text--body-3">R$ <?php echo $tax; ?> </p>
                                                                            </div>
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-tax-service-351"
                                                                                ng-if="vm.showInstallmentLabel() &amp;&amp; vm.getServiceTax()"
                                                                            >
                                                                                <p class="price-details__text theme-text--body-3">Taxa de serviço</p>
                                                                                <p class="price-details__text theme-text--body-3">R$ 5</p>
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder price-details__item-holder--highlighted"
                                                                                id="price-total-351"
                                                                            >
                                                                                <p class="price-details__text theme-text--button-2">TOTAL</p>
                                                                                <p class="price-details__text theme-text--button-2">
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice" class="price-details__value-sign"> R$ </span>
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice" id="card-total-price-351"><?php 
                                                                                            
                                                                                           $service = 5;
                                                                                            $precofinal3 = $somapas3 + $tax + $service;
                                                                                            echo " " . number_format($precofinal3, 2, ',', '.') . "<br>"; ?>
                                                                                            
                                                                                        </span>
                                                                                    <!---->
                                                                                    <!---->
                                                                                </p>
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                            <payment-options-highlight
                                                                                ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice"
                                                                                class="payment-options-highlight"
                                                                                allow-billet="vm.allowBillet"
                                                                                allow-safetypay="vm.allowSafetypay"
                                                                                allow-pix="vm.allowPix"
                                                                                show-award-labels="vm.group.showAwardPrice"
                                                                                show-installments-label="vm.showInstallmentLabel() &amp;&amp; !vm.toMobile"
                                                                            >
                                                                                <!---->
                                                                                <span class="payment-options-highlight__main-text" ng-if="vm.discountMessage &amp;&amp; !vm.showAwardLabels">
                                                                                    <strong class="payment-options-highlight__main-text-highlight theme-text--body-4"> no pix com desconto </strong>
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <span
                                                                                    ng-if="vm.showInstallmentsLabel &amp;&amp; vm.discountMessage &amp;&amp; !vm.showAwardLabels"
                                                                                    class="payment-options-highlight__divider theme-text--caption-2"
                                                                                >
                                                                                    ou
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="info-price-green-box__billet-box info-price-green-box__billet-box--transparent text-theme--body-3 text-theme--fake-black"
                                                                                    ng-if="vm.showInstallmentsLabel"
                                                                                    ng-class="{'payment-options-highlight__card-icon-text--alone': !vm.discountMessage || vm.showAwardLabels}"
                                                                                >
                                                                                    <div class="info-price-green-box__billet-box-text">
                                                                                        <i class="far fa-credit-card fa-lg" aria-hidden="true"></i>
                                                                                        <span>
                                                                                            Em até 12x com juros <br />
                                                                                            no cartão de crédito
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                            </payment-options-highlight>
                                                                            <!---->
                                                                        </price-details>
                                                                        <div class="finalize-purchase-holder">
                                                                            <span class="flight-price-card__actions flight-price-card__actions--btn flight-price-card__purchase-button">
                                                                                <!---->
                                                                                <theme-button
                                                                                    ng-if="(!vm.somethingLoading() || vm.groupIsPartnerOrConventional())"
                                                                                    button-id="card-351-cia-price"
                                                                                    button-text="'REALIZAR PEDIDO'"
                                                                                    on-button-click="!vm.groupIsConventional() ? vm.onSubmit($event) : vm.validateConvetionalPrice($event)"
                                                                                    fill="solid"
                                                                                    format="rectangular"
                                                                                    color="gradient"
                                                                                >
                                                                                    <button
                                                                                        ng-disabled="vm.disabled"
                                                                                        class="ripple btn rectangular theme-button--gradient"
                                                                                        ng-click="vm.handleClick()"
                                                                                        id="card-351-cia-price"
                                                                                        type="submit"
                                                                                        ripple=""
                                                                                    >
                                                                                        <span class="theme-button__label theme-text--button-2">REALIZAR PEDIDO</span>
                                                                                        <!---->
                                                                                        <span class="ripple__container"></span>
                                                                                    </button>
                                                                                </theme-button>
                                                                                <!---->
                                                                                <!---->
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <!---->
                                                                    <points-stripe ng-if="vm.showPointsStripe" group="vm.group" loading="vm.somethingLoading()" has-discount="vm.allowPix || vm.allowBillet || vm.allowSafetypay">
                                                                        <div class="points-stripe" ng-click="vm.handleGatherPointsModal()">
                                                                            <img alt="123Fidelidade" src="img/loyalty-badge.svg" />
                                                                            <!---->
                                                                            <!---->
                                                                            <p ng-if="!vm.dismissAggregatePoints &amp;&amp; !vm.loading" class="theme-text--body-3">
                                                                                Acumule <strong class="text-loyalty-highlight"> <span> 12.240 </span> pts </strong> com <br class="hidden-xs" />
                                                                                o <strong>123fidelidade</strong>
                                                                            </p>
                                                                            <!---->
                                                                            <!---->
                                                                            <i class="fa fa-angle-right" alt="para"></i>
                                                                        </div>
                                                                    </points-stripe>
                                                                    <!---->
                                                                </div>
                                                            </div>



                                                            

<input type="hidden" name="precofinal" value="<?php  echo " R$" . number_format($precofinal3, 2, ',', '.') . "<br>"; ?>">
                                                                                              <input type="hidden" name="passageiros" value="<?php echo $passageiros; ?>">
                                                                                              <input type="hidden" name="tax" value="<?php echo $tax; ?>">
                                                                                              <input type="hidden" name="somapas" value="<?php  echo " R$" . number_format($somapas3, 2, ',', '.') . "<br>"; ?>">
                                                                                              <input type="hidden" name="origem" value="<?php echo $origem; ?>">
                                                                                              <input type="hidden" name="destino" value="<?php echo $destino; ?>">
                                                                                              <input type="hidden" name="datepickerida" value="<?php echo $datepickerida; ?>">
                                                                                              <input type="hidden" name="datepickervolta" value="<?php echo $datepickervolta; ?>">
                                                                                              <input type="hidden" name="origemiata" value="<?php echo $origemIata; ?>">
                                                                                              <input type="hidden" name="destinoiata" value="<?php echo $destinoIata; ?>">
                                                                                              <input type="hidden" name="idapartida" value="06:50">
                                                                                              <input type="hidden" name="duracao" value="<?php  echo $horas2 . " h " . round($minutos2) . " m"; ?>">
                                                                                              <input type="hidden" name="idachegada" value="<?php  echo $resultado5;?>">
                                                                                              <input type="hidden" name="voltapartida" value="22:20">
                                                                                              <input type="hidden" name="voltachegada" value="<?php  echo $resultado6;?>">
                                                                                              <input type="hidden" name="compida" value="TAM">
                                                                                              <input type="hidden" name="compvolta" value="TAM">
                                                        </form>
                                                    </div>
                                                </flight-price-card>
                                                <!---->
                                               
                                                <!---->
                                                <!---->
                                                <!---->
                                            </div>
                                        </div>
                                        <!---->
                                        <div class="scale-in" ng-repeat="group in vm.groups | startFrom : vm.startFrom | limitTo : vm.perPage">
                                            <div class="group-flight-banner">
                                                <flight-price-card
                                                    class="price-group"
                                                    csrf-token="vm.csrfToken"
                                                    search-id="vm.searchId"
                                                    trip="vm.trip"
                                                    key="group.ID"
                                                    group="group"
                                                    flights="vm.flights"
                                                    is-last="$last"
                                                    allow-billet="vm.allowBillet"
                                                    allow-safetypay="vm.allowSafetypay"
                                                    allow-pix="vm.allowPix"
                                                    deep-link="vm.deepLink"
                                                    show-installment="!group.IS_PARTNER"
                                                    shown-flights-quantity="3"
                                                    hide-flights-with-error="vm.hideFLightsWithError(outbound, inbound, $index)"
                                                    ng-style="{
                        'transition-delay': '0.8s'
                    };"
                                                    every-taxes-loaded="vm.isEverythingLoaded()"
                                                    style="transition-delay: 0.8s;"
                                                >
                                                    <div class="flight-price-card__box-container">
                                                        <form
                                                            id="frmPriceGroup49"
                                                            name="pricegroup49"
                                                            method="POST"
                                                            action="pagamento.php"
                                                            in-view="$inview &amp;&amp; vm.onEnterScreen($inviewInfo)"
                                                            in-view-options="{offset: [-500, 0, -500, 0]}"
                                                            validate-submit="vm.onSubmit($event)"
                                                            novalidate=""
                                                            auto-submit="vm.group._autoSubmit"
                                                            class="ng-pristine ng-valid"
                                                        >
                                                            <div class="hidden" id="frmGroupPartner-"></div>
                                                            <input type="hidden" name="isPackage" ng-value="0" value="0" /> <input type="hidden" name="_token" ng-value="::vm.csrfToken" value="1lxoeIIU0pqRXGQveMh8LmAW4uwzPdIyZCD2L5yj" />
                                                            <input type="hidden" name="search_id" ng-value="::vm.searchId" value="1654253287" />
                                                            <input name="outbound_flight" type="hidden" ng-value="vm.group.outboundFlight.KEY" value="TAM-0" />
                                                            <input name="inbound_flight" type="hidden" ng-value="vm.group.inboundFlight.KEY" value="TAM-1" />
                                                            <input name="isRedemption" type="hidden" ng-value="vm.group.showAwardPrice ? 1 : 0" value="0" />
                                                            <div class="flight-price-card__grid-box">
                                                                <card-header class="flight-price-card__card-header" tax-info="vm.messageTax" loading="vm.somethingLoading()" show-economy-info="true" group="vm.group" trip="vm.trip">
                                                                    <div class="card-header__holder">
                                                                        <div class="card-header__price-holder">
                                                                            <div>
                                                                                <!---->
                                                                                <!---->
                                                                                <h6 class="theme-text--value-1 theme-text--pure-white card-header__value" ng-if="!vm.group.showAwardPrice">
                                                                                    <span class="theme-text--value-2">R$</span><?php 
                                                                                            
                                                                                            $preco_0_6 = $distanciaab * 0.6;
                                                                                          
                                                                                            echo " " . number_format($preco_0_6, 2, ',', '.') . "<br>"; ?>
                                                                                </h6>
                                                                                <!---->
                                                                                <!---->
                                                                                <!---->
                                                                                <div ng-if="::(vm.hasEconomy &amp;&amp; vm.showEconomyInfo)" class="theme-text--body-3 theme-text--pure-white">por passageiro, sem taxas</div>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                            <div class="card-header__info-section">
                                                                                <!---->
                                                                                <div ng-if="::(vm.hasEconomy &amp;&amp; vm.showEconomyInfo)">
                                                                                    <span class="theme-text--body-3 theme-text--pure-white card-header__text">
                                                                                        <span class="card-header__text--strikethrough theme-text--pure-white">
                                                                                            <!---->
                                                                                            <span ng-if="!vm.group.showAwardPrice"> </span>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </span>
                                                                                    </span>
                                                                                    <div class="card-header__economy-tag-holder">
                                                                                        <span class="theme-text--caption-2 card-header__economy-tag">
                                                                                            economia de
                                                                                            <!---->
                                                                                            <span class="card-header__economy-info-value" ng-if="!vm.group.showAwardPrice"><?php 
                                                                                            
                                                                                            $preco_0_6 = $distanciaab * 0.6;
                                                                                            $desconto6 = $preco_0_6 - ($preco_0_6 * 0.9);
                                                                                            echo "R$" . number_format($desconto6, 2, ',', '.') . "<br>"; ?> </span>
                                                                                            <!---->
                                                                                            <!---->
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </card-header>
                                                                <div class="flight-price-card__flight-holder">
                                                                    <flight-holder
                                                                        flights="vm.outboundFlights"
                                                                        is-a-inter-trip="vm.trip.isInter"
                                                                        departure-location="vm.group.outboundFlight.DEPARTURE_LOCATION"
                                                                        arrival-location="vm.group.outboundFlight.ARRIVAL_LOCATION"
                                                                        flight-date="(vm.trip.outbound_date | date : 'EEE, dd/MM/yyyy')"
                                                                        flights-list-limit="vm.maxOutboundFlights"
                                                                        leg="vm.Legs.OUTBOUND"
                                                                        model="vm.group.outboundFlight"
                                                                        key="vm.key"
                                                                        is-conventional="vm.groupIsConventional();"
                                                                    >
                                                                        <div class="flight-holder__container" ng-class="{'flight-holder__container--bordered': vm.isUserOrdersPage}">
                                                                            <!---->
                                                                            <label-route-info-flight
                                                                                ng-if="!vm.isUserOrdersPage"
                                                                                round="vm.round"
                                                                                departure-location="vm.departureLocation"
                                                                                arrival-location="vm.arrivalLocation"
                                                                                flight-date="vm.flightDate"
                                                                                ng-class="{'label-route-info-flight--modern': vm.isPackage}"
                                                                                show-flight-change-message="vm.isRepurchasedOrder"
                                                                                is-package="vm.isPackage"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    ng-if="!vm.isCheckout &amp;&amp; !vm.Config.isMobile"
                                                                                    class="label-route-info-flight__new-search theme-text--fake-black label-route-info-flight__new-search--rounded"
                                                                                    ng-class="{'label-route-info-flight__new-search--rounded': !vm.round }"
                                                                                >
                                                                                    <div class="theme-text--head-1">IDA</div>
                                                                                    <div>
                                                                                        <div class="label-route-info-flight__airport">
                                                                                            <div class="theme-text--body-4 label-route-info-flight__departure-text">
                                                                                            <?php echo $origem;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $origemIata;?></p>
                                                                                            </div>
                                                                                            <div class="label-route-info-flight__arrow"><i class="fas fa-arrow-right"></i></div>
                                                                                            <div class="theme-text--body-4">
                                                                                            <?php echo $destino;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $destinoIata;?></p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </label-route-info-flight>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                           
                                                                            <!---->
                                                                            <flight-time
                                                                                ng-repeat="flight in vm.flights | limitTo : vm.maxFlightsInList track by $index"
                                                                                flight="flight"
                                                                                leg="vm.leg"
                                                                                is-a-inter-trip="vm.isAInterTrip"
                                                                                display-only="vm.displayOnly"
                                                                                flight-holder-key="(vm.key)"
                                                                                index="$index"
                                                                                round="vm.round"
                                                                                model="vm.model"
                                                                                key="vm.key"
                                                                                disabled="vm.isLoading"
                                                                                is-checkout="vm.isCheckoutPage"
                                                                                is-conventional="vm.isConventional"
                                                                                is-checkout-page="vm.isCheckoutPage"
                                                                                group="vm.group"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="flight-schedule flight-time__box-item ordenation-select--small"
                                                                                    ng-if="!vm.isCheckoutPage"
                                                                                    ng-class="{'flight-schedule--opaque' : vm.disabled,'flight-time__fare-identifier--fare-conventional': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL,'flight-time__fare-identifier--fare-blue': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL &amp;&amp; vm.flight.IS_BLUE_FARE,'flight-time__fare-identifier--fare-fid': vm.isTestFaresMode &amp;&amp; +(vm.flight.AWARD_PRICE || '') > 0,}"
                                                                                >
                                                                                    <label
                                                                                        class="flight-time-holder flight-time-holder--thin theme-text--body-3 theme-text--fake-black flight-time-itens__label flight-time__flight-search"
                                                                                        ng-class="{'flight-time-holder--display-only': vm.displayOnly,'tam-without-service-class': vm.tamWithoutServiceClass,'flight-time__flight-search': !vm.displayOnly,}"
                                                                                    >
                                                                                        <input
                                                                                            class="flight-time__radio theme-radio ng-pristine ng-untouched ng-valid ng-not-empty"
                                                                                            type="radio"
                                                                                            ng-value="vm.flight"
                                                                                            ng-model="vm.model"
                                                                                            name="card-49-flight-1"
                                                                                            id="card-49-flight-1"
                                                                                            value="[object Object]"
                                                                                     checked   />
                                                                                        <!---->
                                                                                        <label class="flight-time__cia-label theme-text--caption-1" for="card-49-flight-1" ng-if="!vm.Config.isMobile"> TAM </label>
                                                                                        <!---->
                                                                                        <div class="flight-time__period">
                                                                                            <!---->
                                                                                            <div class="flight-time__legs" ng-click="!vm.disabled &amp;&amp; vm.showFlightConnections(vm.flight, vm.leg); $event.stopPropagation()">
                                                                                                <span class="flight-time__leg-info">
                                                                                                    <div class="theme-text--subtitle-1">20:35</div>
                                                                                                    <p class="theme-text--body-3"><?php echo $origemIata;?></p>
                                                                                                </span>
                                                                                                <div>
                                                                                                    <span class="theme-text--caption-2 theme-text--tangerine theme-text--fake-black" ng-class="{'theme-text--fake-black': !vm.flight.QNT_STOP}">
                                                                                                        Direto
                                                                                                    </span>
                                                                                                    <div class="flight-time__arrow">
                                                                                                        <img ng-src="img/horizontal-connection-arrow.svg" alt="flight-arrow" src="img/horizontal-connection-arrow.svg" />
                                                                                                    </div>
                                                                                                    <span class="theme-text--caption-1"> <?php  echo $horas4 . " h " . round($minutos4) . " m"; ?> </span>
                                                                                                </div>
                                                                                                <span class="flight-time__legs-info">
                                                                                                    <div class="theme-text--subtitle-1">
                                                                                                    <?php


// Convertendo os minutos para fração de hora (dividindo por 60)
$fracaoHora = $minutos / 60;

// Somando as horas e a fração de hora ao horário "17:00"
$horario = strtotime('20:35') + ($horas * 3600) + ($fracaoHora * 3600);

// Formatando o resultado para exibir em horas
$resultado7 = date('H:i', $horario);

echo $resultado7; // Exibirá o resultado da soma em horas (formato: HH:MM)
?>









                   
                                                                                                        <p class="theme-text--body-3"><?php echo $destinoIata;?></p>
                                                                                                    </div>
                                                                                                    <!---->
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="flight-time__information-section" ng-class="{'flight-time__information-section--display-only': vm.displayOnly}">
																						<img src="_next/malas.png" width="75" height="37">

                                                                                        </div>
                                                                                    </label>
                                                                                </div>
                                                                                <!---->
                                                                            </flight-time>
                                                                            <!---->
                                                                           
                                                        
                                                                        </div>
                                                                    </flight-holder>
                                                                    <!---->
                                                                    <flight-holder
                                                                        ng-if="vm.trip.round"
                                                                        flights="vm.inboundFlights"
                                                                        round="vm.trip.round"
                                                                        is-a-inter-trip="vm.trip.isInter"
                                                                        departure-location="vm.group.inboundFlight.DEPARTURE_LOCATION"
                                                                        arrival-location="vm.group.inboundFlight.ARRIVAL_LOCATION"
                                                                        flight-date="(vm.trip.inbound_date | date : 'EEE, dd/MM/yyyy')"
                                                                        flights-list-limit="vm.maxInboundFlights"
                                                                        leg="vm.Legs.INBOUND"
                                                                        model="vm.group.inboundFlight"
                                                                        key="vm.key"
                                                                        is-conventional="vm.groupIsConventional();"
                                                                    >
                                                                        <div class="flight-holder__container" ng-class="{'flight-holder__container--bordered': vm.isUserOrdersPage}">
                                                                            <!---->
                                                                            <label-route-info-flight
                                                                                ng-if="!vm.isUserOrdersPage"
                                                                                round="vm.round"
                                                                                departure-location="vm.departureLocation"
                                                                                arrival-location="vm.arrivalLocation"
                                                                                flight-date="vm.flightDate"
                                                                                ng-class="{'label-route-info-flight--modern': vm.isPackage}"
                                                                                show-flight-change-message="vm.isRepurchasedOrder"
                                                                                is-package="vm.isPackage"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    ng-if="!vm.isCheckout &amp;&amp; !vm.Config.isMobile"
                                                                                    class="label-route-info-flight__new-search theme-text--fake-black"
                                                                                    ng-class="{'label-route-info-flight__new-search--rounded': !vm.round }"
                                                                                >
                                                                                    <div class="theme-text--head-1">VOLTA</div>
                                                                                    <div>
                                                                                        <div class="label-route-info-flight__airport">
                                                                                            <div class="theme-text--body-4 label-route-info-flight__departure-text">
                                                                                            <?php echo $destino;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $destinoIata;?></p>
                                                                                            </div>
                                                                                            <div class="label-route-info-flight__arrow"><i class="fas fa-arrow-right"></i></div>
                                                                                            <div class="theme-text--body-4">
                                                                                            <?php echo $origem;?>
                                                                                                <p class="theme-text--caption-1"><?php echo $origemIata;?></p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                                <!---->
                                                                            </label-route-info-flight>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                            <flight-time
                                                                                ng-repeat="flight in vm.flights | limitTo : vm.maxFlightsInList track by $index"
                                                                                flight="flight"
                                                                                leg="vm.leg"
                                                                                is-a-inter-trip="vm.isAInterTrip"
                                                                                display-only="vm.displayOnly"
                                                                                flight-holder-key="(vm.key)"
                                                                                index="$index"
                                                                                round="vm.round"
                                                                                model="vm.model"
                                                                                key="vm.key"
                                                                                disabled="vm.isLoading"
                                                                                is-checkout="vm.isCheckoutPage"
                                                                                is-conventional="vm.isConventional"
                                                                                is-checkout-page="vm.isCheckoutPage"
                                                                                group="vm.group"
                                                                            >
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="flight-schedule flight-time__box-item ordenation-select--small"
                                                                                    ng-if="!vm.isCheckoutPage"
                                                                                    ng-class="{'flight-schedule--opaque' : vm.disabled,'flight-time__fare-identifier--fare-conventional': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL,'flight-time__fare-identifier--fare-blue': vm.isTestFaresMode &amp;&amp; vm.flight.FARE_CONVENTIONAL &amp;&amp; vm.flight.IS_BLUE_FARE,'flight-time__fare-identifier--fare-fid': vm.isTestFaresMode &amp;&amp; +(vm.flight.AWARD_PRICE || '') > 0,}"
                                                                                >
                                                                                    <label
                                                                                        class="flight-time-holder flight-time-holder--thin theme-text--body-3 theme-text--fake-black flight-time-itens__label flight-time__flight-search"
                                                                                        ng-class="{'flight-time-holder--display-only': vm.displayOnly,'tam-without-service-class': vm.tamWithoutServiceClass,'flight-time__flight-search': !vm.displayOnly,}"
                                                                                    >
                                                                                        <input
                                                                                            class="flight-time__radio theme-radio ng-pristine ng-untouched ng-valid ng-not-empty"
                                                                                            type="radio"
                                                                                            ng-value="vm.flight"
                                                                                            ng-model="vm.model"
                                                                                            name="card-49-flightRound-0"
                                                                                            id="card-49-flightRound-0"
                                                                                            value="[object Object]"
                                                                                    checked    />
                                                                                        <!---->
                                                                                        <label class="flight-time__cia-label theme-text--caption-1" for="card-49-flightRound-0" ng-if="!vm.Config.isMobile"> TAM </label>
                                                                                        <!---->
                                                                                        <div class="flight-time__period">
                                                                                            <!---->
                                                                                            <div class="flight-time__legs" ng-click="!vm.disabled &amp;&amp; vm.showFlightConnections(vm.flight, vm.leg); $event.stopPropagation()">
                                                                                                <span class="flight-time__leg-info">
                                                                                                    <div class="theme-text--subtitle-1">14:50</div>
                                                                                                    <p class="theme-text--body-3"><?php echo $destinoIata;?></p>
                                                                                                </span>
                                                                                                <div>
                                                                                                    <span class="theme-text--caption-2 theme-text--tangerine theme-text--fake-black" ng-class="{'theme-text--fake-black': !vm.flight.QNT_STOP}">
                                                                                                        Direto
                                                                                                    </span>
                                                                                                    <div class="flight-time__arrow">
                                                                                                        <img ng-src="img/horizontal-connection-arrow.svg" alt="flight-arrow" src="img/horizontal-connection-arrow.svg" />
                                                                                                    </div>
                                                                                                    <span class="theme-text--caption-1"> <?php  echo $horas4 . " h " . round($minutos4) . " m"; ?> </span>
                                                                                                </div>
                                                                                                <span class="flight-time__legs-info">
                                                                                                    <div class="theme-text--subtitle-1">
                                                                                                    <?php
$horas = 2; // Exemplo de valor para as horas
$minutos = 30; // Exemplo de valor para os minutos

// Convertendo os minutos para fração de hora (dividindo por 60)
$fracaoHora = $minutos / 60;

// Somando as horas e a fração de hora ao horário "17:00"
$horario = strtotime('14:50') + ($horas * 3600) + ($fracaoHora * 3600);

// Formatando o resultado para exibir em horas
$resultado8 = date('H:i', $horario);

echo $resultado8; // Exibirá o resultado da soma em horas (formato: HH:MM)
?>

                                                                                                        <p class="theme-text--body-3"><?php echo $origemIata;?></p>
                                                                                                    </div>
                                                                                                    <!---->
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="flight-time__information-section" ng-class="{'flight-time__information-section--display-only': vm.displayOnly}">
																						<img src="_next/malas.png" width="75" height="37">

                                                                                        </div>
                                                                                    </label>
                                                                                </div>
                                                                                <!---->
                                                                            </flight-time>
                                                                            <!---->
                                                                            <!---->
                                                                        </div>
                                                                    </flight-holder>
                                                                    <!---->
                                                                </div>
                                                                <div class="price-details-container">
                                                                    <div>
                                                                        <price-details
                                                                            ng-class="{'flight-price-card__price-details': vm.Config.isMobile}"
                                                                            id="price-with-tax-detail-351"
                                                                            trip="vm.trip"
                                                                            group="vm.group"
                                                                            flights="vm.flights"
                                                                            show-installment="!vm.group.IS_PARTNER || vm.groupIsConventional()"
                                                                            key-value="::vm.key"
                                                                            is-conventional="vm.groupIsConventional() &amp;&amp; !vm.groupIsPartnerButNotConventional()"
                                                                            outbound-flight="(vm.groupIsConventional() &amp;&amp; vm.group.outboundConventional) ? vm.group.outboundConventional : vm.group.outboundFlight"
                                                                            inbound-flight="(vm.groupIsConventional() &amp;&amp; vm.group.inboundConventional) ?  vm.group.inboundConventional  : vm.group.inboundFlight"
                                                                            loading="vm.somethingLoading()"
                                                                            price-base-message="vm.priceBaseMessage"
                                                                            allow-billet="vm.allowBillet"
                                                                            allow-safetypay="vm.allowSafetypay"
                                                                            allow-pix="vm.allowPix"
                                                                            show-baby-info="vm.trip.passengers.inf &amp;&amp; vm.trip.isInter"
                                                                            is-our-fare="vm.isFare123Milhas() || vm.isExclusive() || vm.selectedFlightsHaveEarn()"
                                                                        >
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-adult-351"
                                                                            >
                                                                                <!---->
                                                                                <span ng-if="!(vm.allowBillet || vm.allowSafetypay)" class="price-details__adult-info-holder">
                                                                                    <span class="price-details__text theme-text--body-3">  Passageiros:<?php echo $passageiros ;?> </span>
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <!---->
                                                                                <p class="price-details__text theme-text--body-3" ng-if="!vm.group.showAwardPrice">
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading"><?php 
                                                                                            
                                                                                            
                                                                                            $somapas4 = $preco_0_6 * $passageiros;
                                                                                            echo " R$" . number_format($somapas4, 2, ',', '.') . "<br>"; ?></span>






                                                                                    <!---->
                                                                                </p>
                                                                                <!---->
                                                                                <!---->
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                           
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-tax-boarding-351"
                                                                            >
                                                                                <p class="price-details__text theme-text--body-3">Taxa de embarque</p>
                                                                                <p class="price-details__text theme-text--body-3">R$ <?php echo $tax; ?> </p>
                                                                            </div>
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder"
                                                                                id="price-tax-service-351"
                                                                                ng-if="vm.showInstallmentLabel() &amp;&amp; vm.getServiceTax()"
                                                                            >
                                                                                <p class="price-details__text theme-text--body-3">Taxa de serviço</p>
                                                                                <p class="price-details__text theme-text--body-3">R$ 5</p>
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                            <!---->
                                                                            <div
                                                                                ng-class="{'price-details__item-holder--compact' : vm.allowBillet || vm.allowSafetypay &amp;&amp; vm.priceBaseMessage}"
                                                                                class="price-details__item-holder price-details__item-holder--highlighted"
                                                                                id="price-total-351"
                                                                            >
                                                                                <p class="price-details__text theme-text--button-2">TOTAL</p>
                                                                                <p class="price-details__text theme-text--button-2">
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice" class="price-details__value-sign"> R$ </span>
                                                                                    <!---->
                                                                                    <!---->
                                                                                    <span ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice" id="card-total-price-351"><?php 
                                                                                            
                                                                                           $service = 5;
                                                                                            $precofinal4 = $somapas4 + $tax + $service;
                                                                                            echo " " . number_format($precofinal4, 2, ',', '.') . "<br>"; ?>
                                                                                            
                                                                                        </span>
                                                                                    <!---->
                                                                                    <!---->
                                                                                </p>
                                                                            </div>
                                                                            <!---->
                                                                            <!---->
                                                                            <payment-options-highlight
                                                                                ng-if="!vm.loading &amp;&amp; !vm.group.showAwardPrice"
                                                                                class="payment-options-highlight"
                                                                                allow-billet="vm.allowBillet"
                                                                                allow-safetypay="vm.allowSafetypay"
                                                                                allow-pix="vm.allowPix"
                                                                                show-award-labels="vm.group.showAwardPrice"
                                                                                show-installments-label="vm.showInstallmentLabel() &amp;&amp; !vm.toMobile"
                                                                            >
                                                                                <!---->
                                                                                <span class="payment-options-highlight__main-text" ng-if="vm.discountMessage &amp;&amp; !vm.showAwardLabels">
                                                                                    <strong class="payment-options-highlight__main-text-highlight theme-text--body-4"> no pix com desconto </strong>
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <span
                                                                                    ng-if="vm.showInstallmentsLabel &amp;&amp; vm.discountMessage &amp;&amp; !vm.showAwardLabels"
                                                                                    class="payment-options-highlight__divider theme-text--caption-2"
                                                                                >
                                                                                    ou
                                                                                </span>
                                                                                <!---->
                                                                                <!---->
                                                                                <div
                                                                                    class="info-price-green-box__billet-box info-price-green-box__billet-box--transparent text-theme--body-3 text-theme--fake-black"
                                                                                    ng-if="vm.showInstallmentsLabel"
                                                                                    ng-class="{'payment-options-highlight__card-icon-text--alone': !vm.discountMessage || vm.showAwardLabels}"
                                                                                >
                                                                                    <div class="info-price-green-box__billet-box-text">
                                                                                        <i class="far fa-credit-card fa-lg" aria-hidden="true"></i>
                                                                                        <span>
                                                                                            Em até 12x com juros <br />
                                                                                            no cartão de crédito
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <!---->
                                                                            </payment-options-highlight>
                                                                            <!---->
                                                                        </price-details>
                                                                        <div class="finalize-purchase-holder">
                                                                            <span class="flight-price-card__actions flight-price-card__actions--btn flight-price-card__purchase-button">
                                                                                <!---->
                                                                                <theme-button
                                                                                    ng-if="(!vm.somethingLoading() || vm.groupIsPartnerOrConventional())"
                                                                                    button-id="card-351-cia-price"
                                                                                    button-text="'REALIZAR PEDIDO'"
                                                                                    on-button-click="!vm.groupIsConventional() ? vm.onSubmit($event) : vm.validateConvetionalPrice($event)"
                                                                                    fill="solid"
                                                                                    format="rectangular"
                                                                                    color="gradient"
                                                                                >
                                                                                    <button
                                                                                        ng-disabled="vm.disabled"
                                                                                        class="ripple btn rectangular theme-button--gradient"
                                                                                        ng-click="vm.handleClick()"
                                                                                        id="card-351-cia-price"
                                                                                        type="submit"
                                                                                        ripple=""
                                                                                    >
                                                                                        <span class="theme-button__label theme-text--button-2">REALIZAR PEDIDO</span>
                                                                                        <!---->
                                                                                        <span class="ripple__container"></span>
                                                                                    </button>
                                                                                </theme-button>
                                                                                <!---->
                                                                                <!---->
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <!---->
                                                                    <points-stripe ng-if="vm.showPointsStripe" group="vm.group" loading="vm.somethingLoading()" has-discount="vm.allowPix || vm.allowBillet || vm.allowSafetypay">
                                                                        <div class="points-stripe" ng-click="vm.handleGatherPointsModal()">
                                                                            <img alt="123Fidelidade" src="img/loyalty-badge.svg" />
                                                                            <!---->
                                                                            <!---->
                                                                            <p ng-if="!vm.dismissAggregatePoints &amp;&amp; !vm.loading" class="theme-text--body-3">
                                                                                Acumule <strong class="text-loyalty-highlight"> <span> 12.240 </span> pts </strong> com <br class="hidden-xs" />
                                                                                o <strong>123fidelidade</strong>
                                                                            </p>
                                                                            <!---->
                                                                            <!---->
                                                                            <i class="fa fa-angle-right" alt="para"></i>
                                                                        </div>
                                                                    </points-stripe>
                                                                    <!---->
                                                                </div>
                                                            </div>






                                                            <input type="hidden" name="precofinal" value="<?php  echo " R$" . number_format($precofinal4, 2, ',', '.') . "<br>"; ?>">
                                                                                              <input type="hidden" name="passageiros" value="<?php echo $passageiros; ?>">
                                                                                              <input type="hidden" name="tax" value="<?php echo $tax; ?>">
                                                                                              <input type="hidden" name="somapas" value="<?php  echo " R$" . number_format($somapas4, 2, ',', '.') . "<br>"; ?>">
                                                                                              <input type="hidden" name="origem" value="<?php echo $origem; ?>">
                                                                                              <input type="hidden" name="destino" value="<?php echo $destino; ?>">
                                                                                              <input type="hidden" name="datepickerida" value="<?php echo $datepickerida; ?>">
                                                                                              <input type="hidden" name="datepickervolta" value="<?php echo $datepickervolta; ?>">
                                                                                              <input type="hidden" name="origemiata" value="<?php echo $origemIata; ?>">
                                                                                              <input type="hidden" name="destinoiata" value="<?php echo $destinoIata; ?>">
                                                                                              <input type="hidden" name="idapartida" value="20:35">
                                                                                              <input type="hidden" name="duracao" value="<?php  echo $horas4 . " h " . round($minutos4) . " m"; ?>">
                                                                                              <input type="hidden" name="idachegada" value="<?php  echo $resultado7;?>">
                                                                                              <input type="hidden" name="voltapartida" value="14:50">
                                                                                              <input type="hidden" name="voltachegada" value="<?php  echo $resultado8;?>">
                                                                                              <input type="hidden" name="compida" value="TAM">
                                                                                              <input type="hidden" name="compvolta" value="TAM">
                                                                                              
                                                        </form>
                                                    </div>
                                                </flight-price-card>
                                                <!---->
                                               
                                                <!---->
                                                <!---->
                                                <!---->
                                            </div>
                                        </div>
                                        
                                            
                                         
                                   
                                </div>
                            </group-selector>
                            <!---->
                        </div>
                        <!---->
                        <div class="search-footer col-md-12 hidden-lg">
                            <strong class="theme-text--head-1">Atenção</strong>
                            <br />
                            <ol>
                                <br />
                                <li class="theme-text--body-1">
                                    As companhias aéreas podem alterar os preços das passagens sem aviso prévio. Garantimos suas passagens somente após a emissão dos bilhetes e envio do código localizador por e-mail.
                                </li>
                                <br />
                                <li class="theme-text--body-1">Os voos internacionais podem ser de classe econômica, executiva ou uma combinação das duas opções.</li>
                                <br />
                                <li class="theme-text--body-1">
                                    Os valores informados não contemplam as taxas para despacho de bagagens.
                                    <a class="theme-text--tangerine" href="https://blog.123milhas.com/valores-123milhas-para-bagagens-a-serem-despachadas/" target="_blank">Saiba mais</a> sobre as novas regras de franquias e taxas.
                                </li>
                                <br />
                                <li class="theme-text--body-1">A 123Milhas não realiza marcação de assento. Você poderá conferir o seu assento e fazer eventuais mudanças diretamente com a companhia aérea no momento do check-in.</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!---->
            </div>
            <!---->
        </div>

        <footer id="footer">
            <div class="container wrapper-footer">
                <div class="company-info">
                    <div class="band">
                        <a href="https://123milhas.com" title="123Milhas">
                            <img src="img/logo123-pb.svg" alt="123 Milhas" height="54" width="202" />
                        </a>
                    </div>
                    <div class="desc">
                        <span>123 VIAGENS E TURISMO LTDA.</span>
                        <span>CNPJ: 26.669.170/0001-57</span>
                        <span>Rua Paraíba, 330 - Funcionários</span>
                        <span>CEP 30.130-140, Belo Horizonte/MG</span>
                    </div>
                </div>
                <needing-help-box class="need-help" link="https://123milhas.custhelp.com/app/ajuda">
                    <!---->
                    <img ng-if="!vm.isCardOnFooter" src="img/need-help-girl.svg" alt="Precisando de ajuda?" />
                    <!---->
                    <div class="content-text">
                        <span> CENTRAL DE AJUDA </span>
                        <p>Escolha como você gostaria de ser atendido.</p>
                        <a ng-href="https://123milhas.custhelp.com/app/ajuda" target="_blank" href="https://123milhas.custhelp.com/app/ajuda">
                            <button on-click="vm.requestData()">
                                <span>ACESSE AGORA</span>
                                <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        fill-rule="evenodd"
                                        clip-rule="evenodd"
                                        d="M9.10048 0.581278C8.55498 1.26664 8.64342 2.28524 9.29802 2.85638L14.0471 7L9.29802 11.1436C8.64342 11.7148 8.55498 12.7334 9.10048 13.4187C9.64597 14.1041 10.6188 14.1967 11.2734 13.6255L17.4449 8.24097C17.7966 7.93405 18 7.47941 18 7C18 6.52059 17.7966 6.06595 17.4449 5.75903L11.2734 0.374451C10.6188 -0.196688 9.64598 -0.104088 9.10048 0.581278Z"
                                        fill="white"
                                    ></path>
                                    <path
                                        d="M1.54285 5.38465C0.690759 5.38465 -2.66984e-07 6.10788 -3.05981e-07 7.00002C-3.44978e-07 7.89217 0.690759 8.6154 1.54285 8.6154L12.8571 8.6154C13.7092 8.6154 14.4 7.89217 14.4 7.00003C14.4 6.10788 13.7092 5.38465 12.8571 5.38465L1.54285 5.38465Z"
                                        fill="white"
                                    ></path>
                                </svg>
                            </button>
                        </a>
                    </div>
                    <!---->
                </needing-help-box>
                <div class="footer-menu">
                    <a href="https://123milhas.com/quem-somos" class="quem-somos">Quem somos</a>
                    <a href="https://123milhas.com/termos-condicoes" class="termos-condicoes">Termos e Condições</a>
                    <a href="https://123milhas.com/blog" class="blog">Conexão123</a>
                    <a href="https://123milhas.solides.jobs" class="trabalhe-conosco">Trabalhe conosco</a>
                    <a href="https://123milhas.com/politica-de-privacidade" class="politica-privacidade">Política de Privacidade</a>
                    <a href="https://123milhas.com/remarcacao-condicoes" class="remarcacao-cancelamento-reembolso">
                        Regras de remarcação, cancelamento e reembolso
                    </a>
                </div>
                <!---->
                <payment-methods
                    class="payment-methods"
                    load-on-scroll=""
                    credit-card-brands='[{"active":true,"label":"American Express","value":"american","img":"amex","type":"CCD"},{"active":true,"label":"Aura","value":"aura","img":"aura","type":"CCD"},{"active":true,"label":"Credz","value":"credz","img":"credz","type":"CCD"},{"active":true,"label":"Diners Club","value":"diners","img":"diners","type":"CCD"},{"active":true,"label":"Discover","value":"discover","img":"discover","type":"CCD"},{"active":true,"label":"Elo","value":"elo","img":"elo","type":"CCD"},{"active":true,"label":"Hiper","value":"hiper","img":"hiper","type":"CCD"},{"active":true,"label":"Hipercard","value":"hipercard","img":"hipercard","type":"CCD"},{"active":true,"label":"Jcb","value":"jcb","img":"jcb","type":"CCD"},{"active":true,"label":"MasterCard","value":"mastercard","img":"master","type":"CCD"},{"active":true,"label":"Sorocred","value":"sorocred","img":"sorocred","type":"CCD"},{"active":true,"label":"Visa","value":"visa","img":"visa","type":"CCD"}]'
                    allow-billet-payment="false"
                    allow-safetypay-payment="false"
                    allow-pix-payment="true"
                    style=""
                >
                    <div class="payment-methods-wrapper">
                        <div class="header-methods" ng-class="{'active': vm.active }" ng-click="vm.active = !vm.active">
                            Formas de pagamento
                            <svg width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    fill-rule="evenodd"
                                    clip-rule="evenodd"
                                    d="M0.292893 0.792893C0.683417 0.402369 1.31658 0.402369 1.70711 0.792893L6 5.08579L10.2929 0.792893C10.6834 0.402369 11.3166 0.402369 11.7071 0.792893C12.0976 1.18342 12.0976 1.81658 11.7071 2.20711L6.70711 7.20711C6.31658 7.59763 5.68342 7.59763 5.29289 7.20711L0.292893 2.20711C-0.0976311 1.81658 -0.0976311 1.18342 0.292893 0.792893Z"
                                    fill="#414042"
                                ></path>
                            </svg>
                        </div>
                        <div class="brands" ng-class="{' active': vm.active }">
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="amex" alt="amex" ng-src="img/amex.webp" src="img/amex.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="aura" alt="aura" ng-src="img/aura.webp" src="img/aura.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="credz" alt="credz" ng-src="img/credz.webp" src="img/credz.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="diners" alt="diners" ng-src="img/diners.webp" src="img/diners.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="discover" alt="discover" ng-src="img/discover.webp" src="img/discover.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="elo" alt="elo" ng-src="img/elo.webp" src="img/elo.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="hiper" alt="hiper" ng-src="img/hiper.webp" src="img/hiper.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="hipercard" alt="hipercard" ng-src="img/hipercard.webp" src="img/hipercard.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="jcb" alt="jcb" ng-src="img/jcb.webp" src="img/jcb.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="master" alt="master" ng-src="img/master.webp" src="img/master.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="sorocred" alt="sorocred" ng-src="img/sorocred.webp" src="img/sorocred.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="visa" alt="visa" ng-src="img/visa.webp" src="img/visa.webp" />
                            <!---->
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="img/itau.webp" alt="Itaú" src="img/itau.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="img/bradesco.webp" alt="Bradesco" src="img/bradesco.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="img/santander.webp" alt="Santander" src="img/santander.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="img/bb.webp" alt="Banco do Brasil" src="img/bb.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="img/banrisul.webp" alt="Banrisul" src="img/banrisul.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="img/caixa.webp" alt="Caixa Econômica" src="img/caixa.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="img/safety-pay.webp" alt="SafetyPay" src="img/safety-pay.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="img/pix.webp" alt="Pix" src="img/pix.webp" />
                            <!---->
                        </div>
                        <p>Pague no cartão de crédito em até 12X com juros, boleto à vista ou parcelado, transferência bancária ou com pix!</p>
                    </div>
                </payment-methods>
                <footer-certificates class="footer-certificates">
                    <span>Certificados</span>
                    <div class="content-certificates">
                        <img src="img/selo-seguro-rodape.svg" alt="Site 100% seguro - SSL Certificado" />
                        <a class="cadastur-image certificate" href="http://www.cadastur.turismo.gov.br/" target="_blank" rel="noopener"> <img alt="Cadastur" src="img/cadastur.svg" /> </a>
                    </div>
                </footer-certificates>
                <p class="best-price-text">
                    Se você está procurando os melhores preços em passagens aéreas, temos opções promocionais imperdíveis. Fique de olho em nossas oportunidades durante a madrugada, quando geralmente são disponibilizadas ofertas relâmpago.
                    Então, já sabe: pensou em passagens aéreas baratas, pensou na 123Milhas.
                </p>
                <div class="footer-links">
                    <a href="https://123milhas.com/milhas-passagem" class="">
                        Milhas passagem
                    </a>
                    <a href="https://123milhas.com/passagem-aerea" class=""> Passagem aérea</a>
                    <a href="https://123milhas.com/passagem-aerea-promocao" class="">Passagem aérea promoção</a>
                    <a href="https://123milhas.com/passagem-aerea-promocional" class="">Passagem aérea promocional</a>
                    <a href="https://123milhas.com/passagens-baratas" class="">Passagens baratas</a>
                    <a href="https://123milhas.com/passagens-com-milhas" class="">Passagens com milhas</a>
                    <a href="https://123milhas.com/passagens-imperdiveis" class="">Passagens imperdíveis</a>
                    <a href="https://123milhas.com/passagens-madrugada" class="">Passagens madrugada</a>
                    <a href="https://123milhas.com/passagens-milhas" class="">Passagens milhas</a>
                    <a href="https://123milhas.com/passagens-promocionais" class="">Passagens promocionais</a>
                    <a href="https://123milhas.com/preco-de-passagem-de-aviao" class="">Preço de passagem de avião</a>
                    <a href="https://123milhas.com/promocao-de-passagem-aerea" class="">Promoção de passagem aérea</a>
                    <a href="https://123milhas.com/passagem-barata" class="">Passagem barata</a>
                    <a href="https://123milhas.com/passagens-aereas-baratas" class="">Passagens aéreas baratas</a>
                    <a href="https://123milhas.com/passagens-aereas-em-promocao-relampago" class="">Passagens aéreas em promoção relâmpago</a>
                    <a href="https://123milhas.com/passagens-aereas-promocionais" class="">Passagens aéreas promocionais</a>
                </div>
                <!---->
                <social-networks load-on-scroll="" class="social-networks" style="">
                    <div class="follow">
                        <h4>Siga-nos!</h4>
                        <ul class="social-links list-inline">
                            <li>
                                <a href="https://www.facebook.com/123milhas/" target="_blank" rel="noopener" title="Curta nossa página no Facebook"> <img src="_next/logo-facebook-new98fb.webp" alt="Facebook 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/123milhas/" target="_blank" rel="noopener" title="Siga nosso Instagram"> <img src="_next/logo-instac5dc.webp" alt="Instagram 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://twitter.com/123milhas" target="_blank" rel="noopener" title="Siga nosso Twitter"> <img src="_next/logo-twitterbb2d.webp" alt="Twitter 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://www.tiktok.com/@123milhas" target="_blank" rel="noopener" title="Tiktok"> <img src="_next/logo-tiktok0283.webp" alt="Tiktok 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://www.pinterest.com/123Milhas/" target="_blank" rel="noopener" title="Pinterest "> <img src="_next/logo-pinterest5347.webp" alt="Pinterest 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://t.me/canal123milhas" target="_blank" rel="noopener" title="Telegram"> <img src="_next/logo-telegram215c.webp" alt="Telegram 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://www.youtube.com/channel/UCfXuXV4lUdhEvtD0N1AFF7A" target="_blank" rel="noopener" title="Veja nosso canal no YouTube"> <img src="_next/logo-youtube1052.webp" alt="Youtube 123Milhas" height="54" /> </a>
                            </li>
                        </ul>
                    </div>
                </social-networks>
            </div>
        </footer>
    
       </body>
 
</html>