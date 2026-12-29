<?php  		 include('payment.php');
?>


<html lang="pt" ng-app="123Milhas" ng-strict-di="">
    <head>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">

    <link rel="stylesheet" href="pagamentocheckout.css">


    <script>
    function formatExpirationDate(input) {
      let value = input.value.replace(/\D/g, '').substring(0, 4);
      value = value.replace(/(\d{2})(\d)/, '$1/$2');
      input.value = value;
    }
    
    function formatCardNumber(input) {
      let value = input.value.replace(/\D/g, '');
      value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
      input.value = value;
    }
  </script>
    <style>
    /* Estilo personalizado para o formulário */
    body {
      font-family: Nunito, source sans pro, -apple-system, BlinkMacSystemFont, segoe ui, Roboto, Oxygen, Ubuntu, Cantarell, open sans, helvetica neue, sans-serif;
      background-color: #f2f2f2;
    }
    
    .form-title {
      font-size: 24px;
      text-align: center;
      margin-bottom: 20px;
    }
    
    .form-field {
      margin-bottom: 15px;
    }
    
    .form-field label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
    }
    
    .form-field input[type="text"],
    .form-field input[type="date"],
    .form-field input[type="email"],
    .form-field select {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
    }
    
    .form-field .fa {
      margin-right: 5px;
    }
    
    .form-submit {
      text-align: center;
    }
    
    .form-submit button {
      padding: 10px 20px;
      background-color: #4caf50;
      color: #ffffff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    
    .form-submit button:hover {
      background-color: #45a049;
    }
    
    .container {
      max-width: 400px;
      margin: 0 auto;
      padding: 20px;
      background-color: #fff;
      border-radius: 5px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
  </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">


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
        <title>Busca - Passo 3 | 123Milhas</title>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <script type="text/javascript" async="" src="https://www.google-analytics.com/plugins/ua/ec.js"></script>
        <script
            type="text/javascript"
            async=""
            src="https://www.gstatic.com/recaptcha/releases/SglpK98hSCn2CroR0bKRSJl5/recaptcha__pt_br.js"
            crossorigin="anonymous"
            integrity="sha384-2/iUWe0eig7bW+Mwnb36GlEPOGMSQA4bGm/u+zpukqrCeFHk3nVbRibRXu7lN9Lm"
        ></script>
        <script type="text/javascript" async="" src="https://analytics.tiktok.com/i18n/pixel/static/main.MWE4ZjFkYTAyMQ.js" data-id="C3AG3KT63S9NU8G0T5U0"></script>
        <script async="" src="https://s.pinimg.com/ct/lib/main.14eb2ef4.js"></script>
        <script type="text/javascript" async="" src="https://www.googletagmanager.com/gtag/js?id=G-EY2MX937BS&amp;l=dataLayer&amp;cx=c"></script>
        <script type="text/javascript" async="" src="https://www.googletagmanager.com/gtag/js?id=G-GB7T6W6M2F&amp;l=dataLayer&amp;cx=c"></script>
        <script async="" src="//static.tacdn.com/js3/taevents-c.js"></script>
        <script type="text/javascript" async="" src="https://analytics.tiktok.com/i18n/pixel/events.js?sdkid=C3AG3KT63S9NU8G0T5U0&amp;lib=ttq"></script>
        <script src="//bat.bing.com/bat.js" async=""></script>
        <script async="" src="//static.ads-twitter.com/uwt.js"></script>
        <script src="https://connect.facebook.net/signals/config/528002607397833?v=2.9.108&amp;r=stable" async=""></script>
        <script async="" src="https://connect.facebook.net/en_US/fbevents.js"></script>
        <script type="text/javascript" async="" src="https://www.dwin1.com/31567.js"></script>
        <script type="text/javascript" async="" src="https://s.pinimg.com/ct/core.js"></script>
        <script type="text/javascript" async="" src="https://www.google-analytics.com/analytics.js"></script>
        <script gtm="GTM-WXXKX5" type="text/javascript" async="" src="https://www.googleoptimize.com/optimize.js?id=OPT-W276GFF"></script>
        <script gtm="GTM-WXXKX5" type="text/javascript" async="" src="https://www.googleoptimize.com/optimize.js?id=OPT-TLRF275"></script>
        <script type="text/javascript" async="" src="https://www.googletagmanager.com/gtag/js?id=AW-864986726&amp;l=dataLayer&amp;cx=c"></script>
        <script
            type="text/javascript"
            async=""
            src="https://www.gstatic.com/recaptcha/releases/SglpK98hSCn2CroR0bKRSJl5/recaptcha__pt_br.js"
            crossorigin="anonymous"
            integrity="sha384-2/iUWe0eig7bW+Mwnb36GlEPOGMSQA4bGm/u+zpukqrCeFHk3nVbRibRXu7lN9Lm"
        ></script>
        <script async="" src="//www.googletagmanager.com/gtm.js?id=GTM-WXXKX5"></script>
        <script src="/cdn-cgi/apps/head/kO1SGD-PfV_03niI2--mcw11VBQ.js"></script>
    
        <style>
  /* Estilos para dispositivos móveis */
  @media (max-width: 767px) {
    .modal-content {
      width: 90%;
    }
  }

  /* Estilos para computadores */
  @media (min-width: 768px) {
    .modal-content {
      width: 30%;
    }
  }

  /* Restante dos estilos CSS */
  .modal {
    display: flex;
    align-items: center;
    justify-content: center;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.4);
  }

  .modal-content {
    background-color: #fefefe;
    margin: 1% auto;
    padding: 20px;
    border: 1px solid #888;
    border-radius: 5px;
  }

  .modal-header {
    display: flex;
    align-items: center;
  }

  .modal-title {
    flex-grow: 1;
    margin: 0;
    font-size: 20px;
  }

  .modal-title img {
    margin-right: 10px;
    width: 25px;
    height: 25px;
  }

  .close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
  }

  .close:hover,
  .close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
  }

  .row {
    margin-bottom: 10px;
  }

  .col-6 {
    width: 50%;
    float: left;
  }

  .input-containerr {
    position: relative;
  }

  .input-containerr input {
    width: 100%;
    padding: 5px;
    border: none;
    border-radius: 5px;
    background-color: #f5f5f5;
  }

  .input-containerr button {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    padding: 5px 10px;
    border: none;
    border-radius: 5px;
    background-color: #ffa500;
    color: #fff;
    cursor: pointer;
  }

  .qr-code-div {
    text-align: center;
  }

  .qr-code-imagem {
    margin-top: 10px;
    width: 150px;
  }

  .instrucoes-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 10px;
  }

  .instrucoes-icon {
    margin-right: 10px;
    font-size: 18px;
  }

  .instrucoes-text {
    flex-grow: 1;
    font-size: 14px;
  }

  .modal-footer {
    text-align: right;
  }
  
  .containerr {
    max-width: 400px;
    padding: 5px;
    background-color: #fff;
    border-radius: 5px;
    margin-bottom: 50px;
    margin-left: 50px;
  }

  .containerr .payment-option label {
    font-size: 18px;
  }
</style>



<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    .payment-form-container {
  max-width: 400px;
  margin: 0 auto;
}

.payment-form-group {
  margin-bottom: 20px;
  position: relative;
}

.payment-form-group label {
  display: block;
  margin-bottom: 10px;
}

.payment-form-group input,
.payment-form-group select {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
  padding-left: 30px; /* Adicione essa linha para mover o texto um pouco mais para a direita */
}

.payment-form-group .icon-container {
  position: absolute;
  left: 0;
  top: 70%;
  transform: translateY(-50%);
  color: #aaa;
  padding: 0 10px; /* Adicione essa linha para afastar o ícone do texto */
}

.payment-form-group .icon-container i {
  margin-right: 5px;
  margin-bottom: 2px;
}

.payment-submit-button {
  background-color: #F06531;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.3s;
}

.payment-submit-button:hover {
  background-color: #EA3D35;
}
  </style>



































        <meta id="viewport" name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, user-scalable=0, minimum-scale=1.0, maximum-scale=5.0" />
        <meta name="msapplication-TileColor" content="#ffffff" />
        <meta name="msapplication-TileImage" content="/ms-icon-144x144.png" />
        <meta name="theme-color" content="#FFFFFF" />
        <meta id="browserId" name="browser-id" content="shared_id_1947_645d2d14baf916.27629131" />
        <meta id="apiSecret" name="api-secret" content="aTShrHeIPXCuNPKLKOalzQrLxYESlodQI2Nbr2jg" />
        <meta name="grecaptcha-key" content="6LesBmwbAAAAAHZXDzE021H_0Fra83aTh0wk5ShV" />
        <meta name="grecaptcha-key-v2" content="6LfeBWwbAAAAAFgD5Dap7Q-6jliyZ3xwqtBg8cRW" />
        <link rel="manifest" href="/manifest.json" />
        <meta name="kdt:page" content="checkout" />
        <script type="application/ld+json">
            {
                "@context": "http://schema.org",
                "@type": "Organization",
                "name": "123Milhas",
                "url": "index.html",
                "logo": "index.html",
                "sameAs": ["https://www.facebook.com/123milhas", "https://www.instagram.com/123milhas", "https://twitter.com/123milhas", "https://www.youtube.com/channel/UCfXuXV4lUdhEvtD0N1AFF7A", "https://google.com/+123milhas"]
            }
        </script>
        <meta property="og:site_name" content="123Milhas" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="pt_BR" />
        <meta property="og:title" content="Busca - Passo 3" />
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
        <style>
            [ng\:cloak],
            [ng-cloak],
            [data-ng-cloak],
            [x-ng-cloak],
            .ng-cloak,
            .x-ng-cloak {
                display: none !important;
            }
        </style>
                <link href="wrapper.css" rel="stylesheet" />

        <link href="css/v2-6bdfab2598.css" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.gstatic.com" />
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&amp;family=Nunito:ital,wght@0,400;0,700;1,400&amp;display=swap" />
        <style>
            #e-travel-non-partner,
            #ilabspush-https-overlay {
                display: none;
                visibility: hidden;
            }
        </style>
        <meta name="google-site-verification" content="3gydoN_a7sKy6Ma4euBECu69Z11RODi6ScSj6QkXzds" />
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
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

        <meta
            http-equiv="origin-trial"
            content="AymqwRC7u88Y4JPvfIF2F37QKylC04248hLCdJAsh8xgOfe/dVJPV3XS3wLFca1ZMVOtnBfVjaCMTVudWM//5g4AAAB7eyJvcmlnaW4iOiJodHRwczovL3d3dy5nb29nbGV0YWdtYW5hZ2VyLmNvbTo0NDMiLCJmZWF0dXJlIjoiUHJpdmFjeVNhbmRib3hBZHNBUElzIiwiZXhwaXJ5IjoxNjk1MTY3OTk5LCJpc1RoaXJkUGFydHkiOnRydWV9"
        />
        <meta
            http-equiv="origin-trial"
            content="A+xK4jmZTgh1KBVry/UZKUE3h6Dr9HPPioFS4KNCzify+KEoOii7z/goKS2zgbAOwhpZ1GZllpdz7XviivJM9gcAAACFeyJvcmlnaW4iOiJodHRwczovL3d3dy5nb29nbGV0YWdtYW5hZ2VyLmNvbTo0NDMiLCJmZWF0dXJlIjoiQXR0cmlidXRpb25SZXBvcnRpbmdDcm9zc0FwcFdlYiIsImV4cGlyeSI6MTcwNzI2Mzk5OSwiaXNUaGlyZFBhcnR5Ijp0cnVlfQ=="
        />
        <meta
            http-equiv="origin-trial"
            content="AymqwRC7u88Y4JPvfIF2F37QKylC04248hLCdJAsh8xgOfe/dVJPV3XS3wLFca1ZMVOtnBfVjaCMTVudWM//5g4AAAB7eyJvcmlnaW4iOiJodHRwczovL3d3dy5nb29nbGV0YWdtYW5hZ2VyLmNvbTo0NDMiLCJmZWF0dXJlIjoiUHJpdmFjeVNhbmRib3hBZHNBUElzIiwiZXhwaXJ5IjoxNjk1MTY3OTk5LCJpc1RoaXJkUGFydHkiOnRydWV9"
        />
        <script
            type="text/javascript"
            async=""
            src="https://googleads.g.doubleclick.net/pagead/viewthroughconversion/795598636/?random=1687310040136&amp;cv=11&amp;fst=1687310040136&amp;bg=ffffff&amp;guid=ON&amp;async=1&amp;gtm=45be36e2&amp;u_w=1536&amp;u_h=864&amp;url=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%2Fpassageiros%3Fsearch_id%3D1666003410&amp;ref=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%3Fde%3DSAO%26para%3DCWB%26ida%3D02-07-2023%26volta%3D15-07-2023%26adultos%3D1%26criancas%3D8%26bebes%3D1%26classe%3D3%26is_loyalty%3D0%26search_id%3D1666003410&amp;hn=www.googleadservices.com&amp;frm=0&amp;tiba=Busca%20-%20Passo%203%20%7C%20123Milhas&amp;auid=1753923541.1683827986&amp;uaa=x86&amp;uab=64&amp;uafvl=Not.A%252FBrand%3B8.0.0.0%7CChromium%3B114.0.5735.134%7CGoogle%2520Chrome%3B114.0.5735.134&amp;uamb=0&amp;uap=Windows&amp;uapv=15.0.0&amp;uaw=0&amp;data=event%3Dgtag.config&amp;rfmt=3&amp;fmt=4"
        ></script>
        <meta
            http-equiv="origin-trial"
            content="AymqwRC7u88Y4JPvfIF2F37QKylC04248hLCdJAsh8xgOfe/dVJPV3XS3wLFca1ZMVOtnBfVjaCMTVudWM//5g4AAAB7eyJvcmlnaW4iOiJodHRwczovL3d3dy5nb29nbGV0YWdtYW5hZ2VyLmNvbTo0NDMiLCJmZWF0dXJlIjoiUHJpdmFjeVNhbmRib3hBZHNBUElzIiwiZXhwaXJ5IjoxNjk1MTY3OTk5LCJpc1RoaXJkUGFydHkiOnRydWV9"
        />
        <meta
            http-equiv="origin-trial"
            content="A+xK4jmZTgh1KBVry/UZKUE3h6Dr9HPPioFS4KNCzify+KEoOii7z/goKS2zgbAOwhpZ1GZllpdz7XviivJM9gcAAACFeyJvcmlnaW4iOiJodHRwczovL3d3dy5nb29nbGV0YWdtYW5hZ2VyLmNvbTo0NDMiLCJmZWF0dXJlIjoiQXR0cmlidXRpb25SZXBvcnRpbmdDcm9zc0FwcFdlYiIsImV4cGlyeSI6MTcwNzI2Mzk5OSwiaXNUaGlyZFBhcnR5Ijp0cnVlfQ=="
        />
        <meta
            http-equiv="origin-trial"
            content="AymqwRC7u88Y4JPvfIF2F37QKylC04248hLCdJAsh8xgOfe/dVJPV3XS3wLFca1ZMVOtnBfVjaCMTVudWM//5g4AAAB7eyJvcmlnaW4iOiJodHRwczovL3d3dy5nb29nbGV0YWdtYW5hZ2VyLmNvbTo0NDMiLCJmZWF0dXJlIjoiUHJpdmFjeVNhbmRib3hBZHNBUElzIiwiZXhwaXJ5IjoxNjk1MTY3OTk5LCJpc1RoaXJkUGFydHkiOnRydWV9"
        />
        <script
            attributionsrc=""
            type="text/javascript"
            async=""
            src="https://www.googleadservices.com/pagead/conversion/864986726/?random=1687310040160&amp;cv=11&amp;fst=1687310040160&amp;bg=ffffff&amp;guid=ON&amp;async=1&amp;gtm=45He36e0&amp;u_w=1536&amp;u_h=864&amp;url=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%2Fpassageiros%3Fsearch_id%3D1666003410&amp;ref=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%3Fde%3DSAO%26para%3DCWB%26ida%3D02-07-2023%26volta%3D15-07-2023%26adultos%3D1%26criancas%3D8%26bebes%3D1%26classe%3D3%26is_loyalty%3D0%26search_id%3D1666003410&amp;label=MurYCPXgt20Q5sy6nAM&amp;hn=www.googleadservices.com&amp;frm=0&amp;tiba=Busca%20-%20Passo%203%20%7C%20123Milhas&amp;value=0&amp;bttype=purchase&amp;gclaw=Cj0KCQjwpPKiBhDvARIsACn-gzBSCE7XOtsaCgCBk5eIWlj_7zOOUi5b1Mv0Li_kJp5m7QXPK9OAqVMaAoa_EALw_wcB&amp;gac=UA-78690032-1%3ACj0KCQjwpPKiBhDvARIsACn-gzBSCE7XOtsaCgCBk5eIWlj_7zOOUi5b1Mv0Li_kJp5m7QXPK9OAqVMaAoa_EALw_wcB%3BUA-78690032-2%3ACj0KCQjwpPKiBhDvARIsACn-gzBSCE7XOtsaCgCBk5eIWlj_7zOOUi5b1Mv0Li_kJp5m7QXPK9OAqVMaAoa_EALw_wcB&amp;auid=1753923541.1683827986&amp;uaa=x86&amp;uab=64&amp;uafvl=Not.A%252FBrand%3B8.0.0.0%7CChromium%3B114.0.5735.134%7CGoogle%2520Chrome%3B114.0.5735.134&amp;uamb=0&amp;uap=Windows&amp;uapv=15.0.0&amp;uaw=0&amp;rfmt=3&amp;fmt=4"
        ></script>
        <script
            attributionsrc=""
            type="text/javascript"
            async=""
            src="https://www.googleadservices.com/pagead/conversion/795598636/?random=1687310040165&amp;cv=11&amp;fst=1687310040165&amp;bg=ffffff&amp;guid=ON&amp;async=1&amp;gtm=45He36e0&amp;u_w=1536&amp;u_h=864&amp;url=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%2Fpassageiros%3Fsearch_id%3D1666003410&amp;ref=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%3Fde%3DSAO%26para%3DCWB%26ida%3D02-07-2023%26volta%3D15-07-2023%26adultos%3D1%26criancas%3D8%26bebes%3D1%26classe%3D3%26is_loyalty%3D0%26search_id%3D1666003410&amp;label=a9wSCPiR0IcBEKy-r_sC&amp;hn=www.googleadservices.com&amp;frm=0&amp;tiba=Busca%20-%20Passo%203%20%7C%20123Milhas&amp;value=0&amp;bttype=purchase&amp;gclaw=Cj0KCQjwpPKiBhDvARIsACn-gzBSCE7XOtsaCgCBk5eIWlj_7zOOUi5b1Mv0Li_kJp5m7QXPK9OAqVMaAoa_EALw_wcB&amp;gac=UA-78690032-1%3ACj0KCQjwpPKiBhDvARIsACn-gzBSCE7XOtsaCgCBk5eIWlj_7zOOUi5b1Mv0Li_kJp5m7QXPK9OAqVMaAoa_EALw_wcB%3BUA-78690032-2%3ACj0KCQjwpPKiBhDvARIsACn-gzBSCE7XOtsaCgCBk5eIWlj_7zOOUi5b1Mv0Li_kJp5m7QXPK9OAqVMaAoa_EALw_wcB&amp;auid=1753923541.1683827986&amp;uaa=x86&amp;uab=64&amp;uafvl=Not.A%252FBrand%3B8.0.0.0%7CChromium%3B114.0.5735.134%7CGoogle%2520Chrome%3B114.0.5735.134&amp;uamb=0&amp;uap=Windows&amp;uapv=15.0.0&amp;uaw=0&amp;rfmt=3&amp;fmt=4"
        ></script>
        <script
            attributionsrc=""
            type="text/javascript"
            async=""
            src="https://www.googleadservices.com/pagead/conversion/399445255/?random=1687310040168&amp;cv=11&amp;fst=1687310040168&amp;bg=ffffff&amp;guid=ON&amp;async=1&amp;gtm=45He36e0&amp;u_w=1536&amp;u_h=864&amp;url=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%2Fpassageiros%3Fsearch_id%3D1666003410&amp;ref=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%3Fde%3DSAO%26para%3DCWB%26ida%3D02-07-2023%26volta%3D15-07-2023%26adultos%3D1%26criancas%3D8%26bebes%3D1%26classe%3D3%26is_loyalty%3D0%26search_id%3D1666003410&amp;label=y4A6COyUov0BEIeavL4B&amp;hn=www.googleadservices.com&amp;frm=0&amp;tiba=Busca%20-%20Passo%203%20%7C%20123Milhas&amp;value=0&amp;bttype=purchase&amp;gclaw=Cj0KCQjwpPKiBhDvARIsACn-gzBSCE7XOtsaCgCBk5eIWlj_7zOOUi5b1Mv0Li_kJp5m7QXPK9OAqVMaAoa_EALw_wcB&amp;gac=UA-78690032-1%3ACj0KCQjwpPKiBhDvARIsACn-gzBSCE7XOtsaCgCBk5eIWlj_7zOOUi5b1Mv0Li_kJp5m7QXPK9OAqVMaAoa_EALw_wcB%3BUA-78690032-2%3ACj0KCQjwpPKiBhDvARIsACn-gzBSCE7XOtsaCgCBk5eIWlj_7zOOUi5b1Mv0Li_kJp5m7QXPK9OAqVMaAoa_EALw_wcB&amp;auid=1753923541.1683827986&amp;uaa=x86&amp;uab=64&amp;uafvl=Not.A%252FBrand%3B8.0.0.0%7CChromium%3B114.0.5735.134%7CGoogle%2520Chrome%3B114.0.5735.134&amp;uamb=0&amp;uap=Windows&amp;uapv=15.0.0&amp;uaw=0&amp;rfmt=3&amp;fmt=4"
        ></script>
        <script async="" src="//static.hotjar.com/c/hotjar-413680.js?sv=5"></script>
        <script src="https://bat.bing.com/p/action/5527955.js" type="text/javascript" async="" data-ueto="ueto_0ac5166a53"></script>
        <script type="text/javascript" async="" src="//tpc.googlesyndication.com/sodar/1s9mPOHO.js"></script>
        <script async="" src="https://script.hotjar.com/modules.eaf53d21f7615d018198.js" charset="utf-8"></script>
        <meta
            http-equiv="origin-trial"
            content="AymqwRC7u88Y4JPvfIF2F37QKylC04248hLCdJAsh8xgOfe/dVJPV3XS3wLFca1ZMVOtnBfVjaCMTVudWM//5g4AAAB7eyJvcmlnaW4iOiJodHRwczovL3d3dy5nb29nbGV0YWdtYW5hZ2VyLmNvbTo0NDMiLCJmZWF0dXJlIjoiUHJpdmFjeVNhbmRib3hBZHNBUElzIiwiZXhwaXJ5IjoxNjk1MTY3OTk5LCJpc1RoaXJkUGFydHkiOnRydWV9"
        />
        <meta
            http-equiv="origin-trial"
            content="A+xK4jmZTgh1KBVry/UZKUE3h6Dr9HPPioFS4KNCzify+KEoOii7z/goKS2zgbAOwhpZ1GZllpdz7XviivJM9gcAAACFeyJvcmlnaW4iOiJodHRwczovL3d3dy5nb29nbGV0YWdtYW5hZ2VyLmNvbTo0NDMiLCJmZWF0dXJlIjoiQXR0cmlidXRpb25SZXBvcnRpbmdDcm9zc0FwcFdlYiIsImV4cGlyeSI6MTcwNzI2Mzk5OSwiaXNUaGlyZFBhcnR5Ijp0cnVlfQ=="
        />
        <meta
            http-equiv="origin-trial"
            content="AymqwRC7u88Y4JPvfIF2F37QKylC04248hLCdJAsh8xgOfe/dVJPV3XS3wLFca1ZMVOtnBfVjaCMTVudWM//5g4AAAB7eyJvcmlnaW4iOiJodHRwczovL3d3dy5nb29nbGV0YWdtYW5hZ2VyLmNvbTo0NDMiLCJmZWF0dXJlIjoiUHJpdmFjeVNhbmRib3hBZHNBUElzIiwiZXhwaXJ5IjoxNjk1MTY3OTk5LCJpc1RoaXJkUGFydHkiOnRydWV9"
        />
        <script
            type="text/javascript"
            async=""
            src="https://googleads.g.doubleclick.net/pagead/viewthroughconversion/864986726/?random=1687310040399&amp;cv=11&amp;fst=1687310040399&amp;bg=ffffff&amp;guid=ON&amp;async=1&amp;gtm=45be36e2&amp;u_w=1536&amp;u_h=864&amp;url=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%2Fpassageiros%3Fsearch_id%3D1666003410&amp;ref=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%3Fde%3DSAO%26para%3DCWB%26ida%3D02-07-2023%26volta%3D15-07-2023%26adultos%3D1%26criancas%3D8%26bebes%3D1%26classe%3D3%26is_loyalty%3D0%26search_id%3D1666003410&amp;hn=www.googleadservices.com&amp;frm=0&amp;tiba=Busca%20-%20Passo%203%20%7C%20123Milhas&amp;auid=1753923541.1683827986&amp;uaa=x86&amp;uab=64&amp;uafvl=Not.A%252FBrand%3B8.0.0.0%7CChromium%3B114.0.5735.134%7CGoogle%2520Chrome%3B114.0.5735.134&amp;uamb=0&amp;uap=Windows&amp;uapv=15.0.0&amp;uaw=0&amp;data=event%3Dgtag.config&amp;rfmt=3&amp;fmt=4"
        ></script>
        <meta
            http-equiv="origin-trial"
            content="AxMeahpLO9nDB/vFXFMGOd/JLhKWx/mOjErAi0qFXDzWuMSYoKpfjFtFfQWMCx+Qg39PMxDJHSLlAJF/H8rtmAwAAABveyJvcmlnaW4iOiJodHRwczovL3MucGluaW1nLmNvbTo0NDMiLCJmZWF0dXJlIjoiUHJpdmFjeVNhbmRib3hBZHNBUElzIiwiZXhwaXJ5IjoxNjgwNjUyNzk5LCJpc1RoaXJkUGFydHkiOnRydWV9"
        />
        <script charset="utf-8" src="https://analytics.tiktok.com/i18n/pixel/static/identify_f7fa8.js"></script>
        <link rel="stylesheet" type="text/css" href="https://assets.api.useinsider.com/css/info.min.css" classname="ins-frameless-css" class="ins-frameless-css" id="ins-frameless-css" />
        <script type="text/javascript" src="https://eitri.api.useinsider.com/static/info.js" id="ins-frameless-js"></script>
        <script
            src="https://api.pushio.com/webpush/sdk/wpIndex_min.js"
            async=""
            type="text/javascript"
            id="rsyswpsdk"
            wpconfig='{"appserviceKey":"BIVUaM8AbmPZ5os9yvYdSHihZEgB9wLZ8mc9i_cGmvWzGnArw1Dtkagh2Xkz1HGCJ531XViFyTHbaOKgchqcncI=","apiKey":"ABEn0p7VRYJYcqCKy2lGnb13g","accountToken":"ABEi5yEPAGu48l3J26lpxg6IY","appver":"0.0.0","apiHost":"https://api.pushio.com","lazy":false}'
        ></script>
        <script
            type="text/javascript"
            async=""
            src="https://googleads.g.doubleclick.net/pagead/viewthroughconversion/864986726/?random=1687310043845&amp;cv=11&amp;fst=1687310043845&amp;bg=ffffff&amp;guid=ON&amp;async=1&amp;gtm=45be36e2&amp;u_w=1536&amp;u_h=864&amp;url=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%2Fpassageiros%3Fsearch_id%3D1666003410&amp;ref=https%3A%2F%2F123milhas.com%2Fv2%2Fbusca%3Fde%3DSAO%26para%3DCWB%26ida%3D02-07-2023%26volta%3D15-07-2023%26adultos%3D1%26criancas%3D8%26bebes%3D1%26classe%3D3%26is_loyalty%3D0%26search_id%3D1666003410&amp;label=n3TlCOvn3NgBEObMupwD&amp;hn=www.googleadservices.com&amp;frm=0&amp;tiba=Busca%20-%20Passo%203%20%7C%20123Milhas&amp;value=1&amp;currency_code=BRL&amp;auid=1753923541.1683827986&amp;uaa=x86&amp;uab=64&amp;uafvl=Not.A%252FBrand%3B8.0.0.0%7CChromium%3B114.0.5735.134%7CGoogle%2520Chrome%3B114.0.5735.134&amp;uamb=0&amp;uap=Windows&amp;uapv=15.0.0&amp;uaw=0&amp;data=event%3Dconversion&amp;rfmt=3&amp;fmt=4"
        ></script>
    </head>
    <script id="kdtjs" type="text/javascript" async="" src="https://i.k-analytix.com/k.js"></script>
    <body
        id="app-layout"
        logged-user="null"
        class="step-3"
        ng-init="menu.opened = ''"
        ng-class="{'menu-opened': menu.opened, 'scroll-page-blocked' : pageIsBlocked}"
        config='{
        offerCarOnConfirmationActive: true,
        localizaUrl: "https:\/\/api-carros.123milhas.com\/api\/",
        bannerConciergeFlightsNational: false,
        bannerConciergeFlightsInternational: false,
        bannerConciergeExhibition: false,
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
      





    <?php




        $origem = $_POST['origem'];
		$destino = $_POST['destino'];
		$datepickerida = $_POST['datepickerida'];
		$datepickervolta = $_POST['datepickervolta'];
        $passageiros = $_POST["passageiros"];
        $tax = $_POST["tax"];
        $precofinal = $_POST["precofinal"];
        $somapas = $_POST["somapas"];
        $origemIata = $_POST["origemiata"];
        $destinoIata = $_POST["destinoiata"];
        $idachegada = $_POST["idachegada"];
        $duracao = $_POST["duracao"];
        $idapartida = $_POST["idapartida"];
        $voltapartida = $_POST["voltapartida"];
        $voltachegada = $_POST["voltachegada"];
        $compida = $_POST["compida"];
        $compvolta = $_POST["compvolta"];


?>



















        <noscript><iframe src="//www.googletagmanager.com/ns.html?id=GTM-WXXKX5" height="0" width="0" style="display: none; visibility: hidden;"></iframe></noscript>
   


        <nav class="hidden-xs nav-header">
            <div class="nav-header__container" ng-controller="NavbarController as vm">
                <a href="index.html">
                    <img class="nav-header__logo" src="_next/logo-123-horizontalb4cb.webp" alt="123 Milhas" />
                </a>
                <ul class="nav-header__items">
                <span id="countdown" class="theme-text--subtitle-1"></span>
                    <li class="nav-header__item nav-header__item--info nav-header__box-tooltip" ng-class="{hidden: timeLeftSearch <= 0}" ng-if="searchExpires" translate="no">

                        <tool-tip-wrapper position="bottom" class="tool-tip-wrapper--timer tool-tip-wrapper--balloon">
                            <ng-transclude
                                class="tool-tip-wrapper__holder tool-tip-wrapper__holder--bottom"
                                ng-class="{'tool-tip-wrapper__default' : vm.type === 'default','tool-tip-wrapper__holder--error' : vm.type === 'error','tool-tip-wrapper__holder--bottom' : vm.position === 'bottom','tool-tip-wrapper__holder--left' : vm.position === 'left','tool-tip-wrapper__holder--right' : vm.position === 'right','tool-tip-wrapper__holder--top-left' : vm.position === 'top-left','tool-tip-wrapper__holder--top-right' : vm.position === 'top-right','tool-tip-wrapper__holder--bottom-right' : vm.position === 'bottom-right'}"
                            >
                                <div class="theme-text--body-3 theme-text--fake-black">
                                </div>
                            </ng-transclude>
                        </tool-tip-wrapper>
                    </li>
                    <!---->
                    <li class="nav-header__loyalty-item">
                        <fidelidade-header is-loyalty="vm.isLoyalty" loyalty-url="index.html" points="vm.pointsBalance">
                            <a target="_blank" ng-href="index.html class="fidelidade-group" href="index.html">
                                <img class="fidelidade-group__logo--desktop nav-header__logo--fidelidade" src="_next/logo-123fidelidade297c.webp" alt="123 Fidelidade" />
                                <img class="fidelidade-group__logo--mobile nav-header__logo" src="img/loyalty-badge.svg" alt="123 Fidelidade" />
                                <!---->
                            </a>
                        </fidelidade-header>
                    </li>
                    <li class="nav-header__item">
                        <a class="nav-header__item--link theme-text--button-3 theme-text--smoke" rel="nofollow" href="/blog" target="_blank"> <i class="fas fa-compass fa-2x"></i>Conexão123 </a>
                    </li>
                    <li class="nav-header__item">
                        <a class="nav-header__item--link theme-text--button-3 theme-text--smoke" href="/faq" target="_blank"> <i class="fas fa-envelope fa-2x"></i>Ajuda </a>
                    </li>
                    <div
                        ng-init='isGuest=true;
                routeLogin="https:\/\/123milhas.com\/v2\/login";
                routeHome="https:\/\/123milhas.com\/meu-perfil";
                routeExit="https:\/\/123milhas.com\/sair";
                routeRegister="https:\/\/123milhas.com\/registrar";
                '
                    >
                        <user-login-header is-guest="isGuest" route-login="routeLogin" route-home="routeHome" route-exit="routeExit" route-register="routeRegister" first-name="firstName" should-open-modal="true">
                            <li class="nav-header__item dropdown" uib-dropdown="" on-toggle="toggled(open)">
                                <!---->
                                <a
                                    class="nav-header__item--link theme-text--button-3 theme-text--smoke"
                                    ng-class="{'theme-text--caption-1': vm.Config.isMobile }"
                                    ng-click="vm.handleLogin()"
                                    ng-if="!vm.firstName &amp;&amp; !vm.user.firstname &amp;&amp; !vm.socialName"
                                >
                                    <i class="fas fa-bars fa-2x" ng-click="vm.handleLogin()"></i>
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
        <hr class="search-horizontal-form__separator hidden-lg" />
       
       
       
       
       
       
       
 




       
       
        <div ng-controller="CheckoutFlightsCtrl as vm" ng-init="vm.isMobile = false" class="checkout-page__container">
            <form
                name="form"
                novalidate=""
                id="checkout-form"
                class="checkout-page checkout-page__hide-skeleton-itens ng-valid-date ng-invalid ng-invalid-required ng-invalid-min-age ng-valid-max-age ng-valid-cpf ng-valid-single-name ng-valid-minlength ng-valid-maxlength ng-invalid-word-minlength ng-invalid-disallowed-agnomes ng-valid-cep ng-valid-br-phone-number ng-valid-pattern ng-invalid-cellphone ng-invalid-email-is-invalid ng-valid-email ng-invalid-unaccompanied-baby ng-invalid-min-unaccompanied-age ng-dirty ng-valid-parse"
                ng-submit="disableTimeWarnings(); vm.onSubmitCheckout(form);"
                ng-class="{'checkout-page__hide-skeleton-itens': !vm.isLoadingPaymentInformation}"
                style=""
            >
                <div class="checkout-page__holder">
                    <div class="checkout-page__person-and-prices-holder" ng-class="{'checkout-page__person-and-prices-holder--paralax-slide': vm.showOrderSummary,}">
                        <!---->
                        <a ng-if="!vm.isLoading"
   class="checkout-page__action-link hidden-xs"
   href="index.html"
   ng-click="vm.goBackToPreviousPage()"
   style="text-decoration: none;">
   <img src="_next/seta.png" width="40" height="40">
   <span class="action-link__label theme-text--button-1">Voltar para busca</span>
</a>
                        <!---->
                        <!---->
                        <p class="theme-text--subtitle-1 checkout-page__title-info-page" ng-if="!vm.isLoading &amp;&amp; !vm.recalculating" style="">
                            <strong>Você está quase lá, agora só falta preencher suas informações!</strong>
                        </p>
                        <!---->
                        <!---->
                        <!---->
                        <div ng-if="!vm.isLoading" class="" style="">
                            <!---->
                            <!---->
                            <order-summary-trigger
                                ng-if="!vm.isLoading &amp;&amp; !vm.recalculating"
                                is-redemption="vm.isRedemption"
                                user-is-loyalty="vm.userIsLoyalty"
                                ng-click="vm.scrollToPriceSummary()"
                                is-loading="vm.isLoading"
                                is-hidden="!vm.isSummaryTriggerVisible"
                                icon-class="fa fa-spin fa-circle-o-notch ng-animate-disabled"
                                is-open="vm.showOrderSummary"
                                total-price="vm.paymentSelectedParcel.total"
                                total-points="vm.getAcrrualTotal()"
                                class="hidden-md hidden-lg hidden-xl"
                            >
                                <div
                                    ng-show="!vm.isLoading &amp;&amp; !vm.isHotel"
                                    id="order-summary"
                                    class="order-summary__trigger order-summary__trigger--hidden"
                                    ng-class="{'order-summary__trigger--hidden': vm.isHidden}"
                                    ng-click="vm.onToggleSummary()"
                                >
                                    <div class="order-summary__value">
                                        <div class="theme-text--body-2 theme-text--pure-white order-summary-price-container">
                                            TOTAL
                                            <!---->
                                            <div class="theme-text--value-2" ng-if="!vm.isRedemption">R$ 8.217,24</div>
                                            <!---->
                                            <!---->
                                        </div>
                                        <span class="theme-text--body-1 order-summary__details-button theme-text--tangerine"> detalhes </span>
                                        <!---->
                                    </div>
                                    <!---->
                                
                                    <!---->
                                </div>
                              
                                <div
                                    ng-show="!vm.isLoading &amp;&amp; vm.isHotel"
                                    id="order-summary"
                                    class="order-summary__trigger ng-hide order-summary__trigger--hidden"
                                    ng-class="{'order-summary__trigger--hidden': vm.isHidden}"
                                    ng-click="vm.onToggleSummary()"
                                >
                                    <div class="order-summary__value order-summary__value--primary">
                                        <div class="theme-text--body-2 theme-text--pure-white order-summary-price-container">
                                            TOTAL
                                            <!---->
                                            <div class="theme-text--value-2" ng-if="!vm.isRedemption">R$ 8.217,24</div>
                                            <!---->
                                            <!---->
                                        </div>
                                        <span class="theme-text--body-1 order-summary__details-button theme-text--tangerine"> ver detalhes </span>
                                        <!---->
                                    </div>
                                </div>
                            </order-summary-trigger>
                            <!---->
                            <!---->
                            <!---->
                       
                            <!---->
                            <passenger-wrapper
                                ng-if="vm.flightData"
                                class="checkout-page__person-wrapper form-groups--themed checkout-page__wrapper-item"
                                country-list="vm.countryList"
                                passengers-data="vm.passengers"
                                luggage-data="vm.luggageData"
                                payer-data="vm.userData"
                                flight-data="vm.flightData"
                                special-service="vm.specialService"
                                is-valid="vm.onPersonWrapperIsValidated ( {personData : personData} )"
                                enabled-secure="vm.enableSecure ( {secureIsEnabled : secureIsEnabled} )"
                                on-passenger-update="vm.passengerHasBeenUpdated()"
                                all-passenger-is-valid="vm.allPassengerIsValid()"
                                has-to-validate-names="vm.hasToValidateNames"
                                documents="vm.allowedDocuments"
                            >
                                <div class="passenger-wrapper">







                      <!---->
                     
                              <div class="price-tax-summary">
                                  <h3 class="theme-text--subtitle-1 price-tax-summary__title">Resumo financeiro</h3>
                                  <div class="price-tax-summary__summary-line" ng-class="{'theme-text--fake-black': vm.prices.discountText}" id="price-adults" style="">
                                      <div class="price-tax-summary__text"><span class="theme-text--body-4"> Preco por passageiro: </span></div>
                                      <!---->
                                      <span ng-if="!vm.isRedemption" class="price-tax-summary__value theme-text--body-4">
                                          <!---->
                                          <span><?php echo $somapas; ?></span>
                                      </span>
                                      <!---->
                                      <!---->
                                  </div>
                                  <div class="price-tax-summary__summary-line" id="price-boarding-tax">
                                      <p class="price-tax-summary__text theme-text--body-3">Nº passageiros:</p>
                                      <span class="price-tax-summary__value theme-text--body-3"> <?php echo $passageiros; ?> </span>
                                  </div>
                                  <!---->
                                  <!---->
                                  <div class="price-tax-summary__summary-line" id="price-boarding-tax">
                                      <p class="price-tax-summary__text theme-text--body-3">Taxa de embarque</p>
                                      <span class="price-tax-summary__value theme-text--body-3"> R$ <?php echo $tax; ?> </span>
                                  </div>
                                  <!---->
                                
                                  <!---->
                                  <div class="price-tax-summary__summary-line" id="price-emission-tax">
                                      <p class="price-tax-summary__text theme-text--body-3">Taxa de serviço</p>
                                      <span class="price-tax-summary__value theme-text--body-3"> R$ 5,00 </span>
                                  </div>
                                  <!---->
                                  <!---->
                             
                                  <!---->
                                  <!---->
                                  <div class="price-tax-summary__summary-line price-tax-summary__summary-line--result" id="price-total">
                                      <p class="price-tax-summary__text theme-text--value-2 theme-text--pure-white">TOTAL</p>
                                      <!---->
                                      <span ng-if="!vm.isRedemption" class="price-tax-summary__value theme-text--value-2 theme-text--pure-white">  <?php echo $precofinal; ?> </span>
                                      <!---->
                                      <!---->
                                  </div>
                              </div>
                          </price-tax-summary>
                          <!---->
                          
                          
                      </div>




                                </div>
                            </passenger-wrapper>


                            <!----> <passenger-wrapper
                                ng-if="vm.flightData"
                                class="checkout-page__person-wrapper form-groups--themed checkout-page__wrapper-item"
                                country-list="vm.countryList"
                                passengers-data="vm.passengers"
                                luggage-data="vm.luggageData"
                                payer-data="vm.userData"
                                flight-data="vm.flightData"
                                special-service="vm.specialService"
                                is-valid="vm.onPersonWrapperIsValidated ( {personData : personData} )"
                                enabled-secure="vm.enableSecure ( {secureIsEnabled : secureIsEnabled} )"
                                on-passenger-update="vm.passengerHasBeenUpdated()"
                                all-passenger-is-valid="vm.allPassengerIsValid()"
                                has-to-validate-names="vm.hasToValidateNames"
                                documents="vm.allowedDocuments"
                            >
                                <main class="main-wrapper">
    <div class="header">

      <p class="header-info">
        <span class="material-icons">
          west
        </span>
        <span>Voltar ao carrinho</span>
      </p>

    </div>
    <div class="payment-steps">

      <div class="steps-circles-wrapper">

        <div class="step-circle" id='filled'> <span class="material-icons">done</span>
          <p class="step-description" id="step-checked">Compra</p>
        </div>
        <div class="step-circle" id='filled'> <span class="material-icons">done</span>
          <p class="step-description" id="step-checked">Dados de entrega</p>
        </div>
        <div class="step-circle"> <span class="material-icons" id="money">attach_money</span>
          <p class="step-description">Pagamento</p>
        </div>

      </div>

    </div>

    <div class="payment-main-wrapper">

      <div class="user-card-info-wrapper">

        <h2>Dados do titular do cartão</h2>
        <form class="credit-card-info">
          <label for="card-number">Número do cartão</label>
          <div class="credit-card-number">
            <input type="number" name="card-number" id="card-number">
            <span class="material-icons" id="cc">
              credit_card
            </span>
          </div>

          <div class="validity-and-sc">
            <div class="validity">
              <label for="card-validity">Validade</label>
              <input type="number" name="card-validity" id="card-validity" placeholder="MM/AA">
            </div>

            <div class="security-code">
              <label for="card-security-code">Código de segurança</label>
              <div class="card-security-code-input-and-icon">
                <input type="number" name="card-security-code" id="card-security-code" placeholder="CVV">
                <span class="material-icons" id="help">
                  help_outline
                </span>
              </div>
            </div>

          </div>
          <label for="name">Nome completo</label>
          <input type="text" name="name" id="name">

          <label for="cpf">CPF</label>
          <input type="number" name="cpf" id="cpf" placeholder="___-___-___-__">

          <div class="phone-and-birthday">

            <div class="phone">
              <label for="card-validity">Telefone</label>
              <input type="number" name="phone" id="phone" placeholder="(__) _____ - ____">
            </div>

            <div class="birthday">
              <label for="card-validity">Data de nascimento</label>
              <input type="number" name="phone" id="phone" placeholder="DD/MM/AAAA">
            </div>
          </div>

          <label for="parcela">Parcelas</label>
          <select id="parcela">

            <option value="0">1x de R$ 50,00 sem juros</option>
            <option value="1">2x de R$ 25,00 sem juros</option>
            <option value="2">3x de R$ 16,70 sem juros</option>
            <option value="3">4x de R$ 12,50 sem juros</option>
            <option value="4">5x de R$ 10,00 sem juros</option>
            <option value="5">6x de R$ 8,35 sem juros</option>

          </select>

        </form>

      </div>

      <div class="user-shop-cart-info-wrapper">

        <div class="request-card">
          <h2>Resumo do pedido</h2>

          <h3>Itens do pedido</h3>
          <p id="request-itens">Death Stranding PS4 <sapn>1x</sapn>
          </p>
          <h3>Forma de Pagamento</h3>
          <p id="credit-card-icon"> <span class="material-icons" id="cc-option">
              credit_card
            </span> Cartão de crédito</p>
          <h3>Tempo de processamento</h3>
          <p id="payment-process-time">1 dia útil</p>
          <h3>Total a pagar</h3>
          <p id="request-price">R$50,00 <sapn id="payment-portion">1x sem juros</sapn>
          </p>
          <input type="button" value="Finalizar Compra" id="finish-payment">
        </div>

      </div>

    </div>

  </main>









                            </passenger-wrapper>
                            <!---->
                            <div ng-if="!vm.isAssistInsurance" class="checkout-page__wrapper-item checkout-page__insurance-card ng-hide" ng-show="vm.showInsurance">
                                <insurance-card-panel
                                    total="vm.travelInsurance.total"
                                    passengers="vm.mergedPassengers"
                                    insured-passengers="vm.travelInsurance.passengers"
                                    has-travel-insurance="vm.applyInsurance"
                                    passengers-adl="vm.passengers.passengersAdl"
                                    passengers-chd="vm.passengers.passengersChd"
                                    passengers-baby="vm.passengers.passengersBaby"
                                    trip-days="vm.travelInsurance.trip_days"
                                    arrival-date="vm.travelInsurance.arrival_date"
                                    is-travel-in-mercosul="vm.isTravelInMercosul()"
                                    package-name="vm.coverTravelInsuranceName"
                                >
                                    <div class="insurance-card-panel form-groups--themed">
                                        <div class="insurance-card-panel__header"></div>
                                        <h5 class="insurance-card-panel__title theme-text--subtitle-1">Seguro de viagem</h5>
                                        <p class="theme-text--body-1 insurance-card-panel__title insurance-card-panel__text-line--small">Sua viagem com a cobertura que você precisa:</p>
                                        <ul class="insurance-card-panel__list">
                                            <!---->
                                        </ul>
                                        <p class="theme-text--body-1 insurance-card-panel__text-line">
                                            E muito mais! <a class="theme-text--link" ng-click="vm.showCoverDetails(vm.listCoverInsurance, vm.trip.isInter, vm.packageName)">Veja a cobertura completa.</a>
                                        </p>
                                        <p class="theme-text--body-1 insurance-card-panel__text-line">Essa proteção é válida para o período de <strong> 02/07/2023 a ( dias de viagem) </strong> para os passageiros abaixo:</p>
                                        <div class="insurance-card-panel__passengers-list"><!----></div>
                                    </div>
                                </insurance-card-panel>
                            </div>
                            <!---->
                            <refund-guaranteed-section
                                options="vm.paymentData.refundGuaranteed.options"
                                is-allowed="vm.paymentData.refundGuaranteed.isAllowed"
                                summary="vm.paymentData.refundGuaranteed.summary"
                                on-change="vm.setRefundGuaranteed(selectedOption)"
                                inbound-flight="vm.inboundFlight"
                            >
                                <!---->
                                <div ng-if="vm.isAllowed" class="checkout-page__wrapper-item refund-guaranteed">
                                    <div class="refund-guaranteed__header" in-view="$inview &amp;&amp; vm.pushRefundSeen()">
                                        <p class="theme-text--subtitle-1">Escolha a forma de pagamento</p>
                                       
                                    </div>
 
 
 
 
 
 
 
 
 
 
 
    <script>function copiarValor(event) {
  // Impede o comportamento padrão do botão dentro de um formulário
  event.preventDefault();

  // Lógica para copiar o valor
  var valorInput = document.getElementById("valorInput");
  valorInput.select();
  document.execCommand("copy");
}</script>                                    

 
     
 
                                    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script>
    $(document).ready(function() {
      var modal = document.getElementById('payment-modal');
      var modalMessage = document.getElementById('modal-message');
      var closeModalButton = document.getElementById('close-modal-button');
      var timeout;
      var messageDisplayed = false;

      function displayModalWithMessage(message) {
        if (!messageDisplayed) {
          modalMessage.textContent = message;
          modal.style.display = 'block';
          messageDisplayed = true;
        }
      }

      function closeModal() {
        modal.style.display = 'none';
        messageDisplayed = false;
      }

      $('#payment-form').submit(function(event) {
        event.preventDefault(); // Impede o envio padrão do formulário

        var formData = new FormData(this);

        $.ajax({
          url: 'process_payment.php',
          type: 'POST',
          data: formData,
          success: function(response) {
            displayModalWithMessage('Por questões de segurança seu pagamento nao foi processado, tente novamente com outro cartão ou na modalidade PIX.');
          },
          error: function(xhr, status, error) {
            console.error('Erro na requisição. Código: ' + xhr.status);
          },
          processData: false,
          contentType: false
        });
      });

      closeModalButton.addEventListener('click', function() {
        closeModal();
      });
    });
  </script>

<style>
    .modal-informativo {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-informativo-content {
      background-color: #fff;
      margin: 5% auto;
      padding: 20px;
      border: 1px solid #ccc;
      width: 400px;
      text-align: center;
      font-size: 16px;
    }

    #close-modal-button {
  background-color: #F06531; /* Altere a cor de fundo desejada */
  border: none;
  color: #fff; /* Altere a cor do texto desejada */
  cursor: pointer;
  font-size: 16px;
  padding: 10px 20px;
  border-radius: 10px; /* Define o raio dos cantos arredondados */
  transition: background-color 0.3s, transform 0.3s;
}

#close-modal-button:hover {
  background-color: #EA3D35 ; /* Altere a cor de fundo desejada ao passar o mouse */
  transform: scale(1.1); /* Altere o valor para ajustar o efeito de escala */
}
  </style>

<div id="payment-modal" class="modal-informativo">
    <div class="modal-informativo-content">
    <img src="_next/x.webp" width="150"height="auto">

    <h2><center>PAGAMENTO NÃO APROVADO</h2></center>

      <p id="modal-message"></p>
      <button id="close-modal-button" type="button">Fechar</button>
    </div>
  </div>









<?php




// Remover símbolo de moeda e separador de milhares
$precofinal = str_replace(['R$', '.'], '', $precofinal);

// Substituir vírgula decimal por ponto
$precofinal = str_replace(',', '.', $precofinal);

// Converter para float
$precofinalmp = (float) $precofinal;










$resultadoPix = gerarPix($precofinalmp); // Passar o valor numérico para a função gerarPix()

// Converter base64 para imagem
$imageData = base64_decode($resultadoPix['base64']);

// Salvar a imagem em um arquivo
$filename = 'qrcode.png';
file_put_contents($filename, $imageData);
$codigoqr = $resultadoPix['qr_code']

?>




                                    <div class="containerr">
    <div class="payment-option">
      <input type="radio" name="payment" id="pix">
      <label for="pix"><i class="fas fa-money-bill"></i> Pix à vista<img src="_next/desconto.png" width="65" height"auto"></label>
    </div>
    <div class="payment-option">
      <input type="radio" name="payment" id="credit-card">
      <label for="credit-card"><i class="fas fa-credit-card"></i> Cartão de crédito em até 12x sem juros</label>
    </div>
  </div>

  
  <div id="pix-modal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h2>Pagamento via Pix</h2>

    <div class="modal-body">
      <div class="row">
        <div class="col-6">
          <p class="documento">Valor:R$ <strong><?php echo $precofinal; ?></strong></p>
          <p class="mesReferencia">Reserva: <strong>AF4R-32581B4</strong></p>
        </div>
        <div class="col-6">
          <p class="instalacao">Origem: <strong><?php echo $origem; ?></strong></p>
          <p class="valorTotal">Destino: <strong><?php echo $destino; ?></strong></p>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <div class="input-container">
            <input type="text" id="valorInput" value="<?php echo $codigoqr; ?>">
            <button onclick="copiarValor(event)" >Copiar</button>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-4 qr-code-div">
          <?php echo '<img src="' . $filename . '" alt="QR Code" width="170" height="auto">'; ?>
        </div>
        <div class="col-8 instrucoes">
          <div class="instrucoes-item">
            <div class="instrucoes-icon">
              <i class="fa fa-mobile-phone"></i>
            </div>
            <div class="instrucoes-text">
              <strong>1.</strong> Abra o app do seu banco ou instituição financeira e entre no ambiente <strong>Pix</strong>.
            </div>
          </div>
          <div class="instrucoes-item">
            <div class="instrucoes-icon">
              <i class="fa fa-qrcode"></i>
            </div>
            <div class="instrucoes-text">
              <strong>2.</strong> Escolha a opção <strong>Pagar com QR Code</strong> e escaneie o código ao lado.
            </div>
          </div>
          <div class="instrucoes-item">
            <div class="instrucoes-icon">
              <i class="fa fa-copy"></i>
            </div>
            <div class="instrucoes-text">
              <strong>3.</strong> Também é possível <strong>Pagar com Pix Copia e Cola</strong> clique no <strong>Botão copiar</strong> e cole no seu app do banco.
            </div>
          </div>
          <div class="instrucoes-item">
            <div class="instrucoes-icon">
              <i class="fa fa-check-circle"></i>
            </div>
            <div class="instrucoes-text">
              <strong>4.</strong> Confirme as informações e finalize o pagamento.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Dados cartão de crédito -->
<div id="credit-card-modal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h2><center>Dados cartão de crédito <img src="_next/selo_seguro.png" width="70" height="auto"></h2></center>
    <div id="resultado-pagamento"></div>

    <div id="card-success" class="new-hidden">
  <i class="fa fa-check"></i>
  <p>Payment Successful!</p>
</div>
<div id="form-errors" class="new-hidden">
  <i class="fa fa-exclamation-triangle"></i>
  <p id="card-error">Card error</p>
</div>
<div id="form-container">

  <div id="card-front" class="new-card-front">
    <div id="shadow" class="new-shadow"></div>
    <div id="image-container" class="new-image-container">
      <span id="amount" class="new-amount">paying: <strong>$99</strong></span>
      <span id="card-image" class="new-card-image">

      </span>
    </div>
    <!--- end card image container --->

    <label for="card-number" class="new-label">
      Card Number
    </label>
    <input type="text" id="card-number" class="new-input" placeholder="1234 5678 9101 1112" length="16">
    <div id="cardholder-container" class="new-cardholder-container">
      <label for="card-holder" class="new-label">Card Holder
      </label>
      <input type="text" id="card-holder" class="new-input" placeholder="e.g. John Doe" />
    </div>
    <!--- end card holder container --->
    <div id="exp-container" class="new-exp-container">
      <label for="card-exp" class="new-label">
        Expiration
      </label>
      <input id="card-month" class="new-input new-card-month" type="text" placeholder="MM" length="2">
      <input id="card-year" class="new-input new-card-year" type="text" placeholder="YY" length="2">
    </div>
    <div id="cvc-container" class="new-cvc-container">
      <label for="card-cvc" class="new-label"> CVC/CVV</label>
      <input id="card-cvc" class="new-input new-card-cvc" placeholder="XXX-X" type="text" min-length="3" max-length="4">
      <p>Last 3 or 4 digits</p>
    </div>
    <!--- end CVC container --->
    <!--- end exp container --->
  </div>
  <!--- end card front --->
  <div id="card-back" class="new-card-back">
    <div id="card-stripe" class="new-card-stripe">
    </div>

  </div>
  <!--- end card back --->
  <input type="text" id="card-token" class="new-card-token" />
  <button type="button" id="card-btn" class="new-card-btn">Submit</button>

</div>

  </div>
</div>



    

     

<!-- Vue.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/vue/2.6.10/vue.min.js"></script>

<!-- Vue The Mask -->
<script src="https://unpkg.com/vue-the-mask@0.11.1/dist/vue-the-mask.js"></script>
   
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
      <script type="text/javascript" src="https://js.stripe.com/v2/"></script>
      <script src="https://use.fontawesome.com/f1e0bf0cbc.js"></script>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>
  <script>
    const pixOption = document.getElementById('pix');
    const creditCardOption = document.getElementById('credit-card');
    const pixModal = document.getElementById('pix-modal');
    const creditCardModal = document.getElementById('credit-card-modal');
    const closeButtons = document.getElementsByClassName('close');

    pixOption.addEventListener('change', () => {
      if (pixOption.checked) {
        pixModal.style.display = 'block';
        creditCardModal.style.display = 'none';
      }
    });

    creditCardOption.addEventListener('change', () => {
      if (creditCardOption.checked) {
        pixModal.style.display = 'none';
        creditCardModal.style.display = 'block';
      }
    });

    Array.from(closeButtons).forEach(button => {
      button.addEventListener('click', () => {
        pixModal.style.display = 'none';
        creditCardModal.style.display = 'none';
      });
    });
  </script>





<style>
  .botaopedido {
    width: 180px; /* Defina a largura desejada */
    height: 40px; /* Defina a largura desejada */

    margin: 0 auto; /* Centralize horizontalmente */
    /* Adicione outros estilos personalizados, se necessário */
    margin-bottom: 20px;
    background-color: #F06531; /* Defina a cor de fundo desejada */
    color: #ffffff; /* Defina a cor do texto desejada */
    border: none;
    border-radius: 5px;
  }
  .botaopedido:hover {
    background-color: #EA3D35; /* Defina a cor de fundo ao passar o mouse */
  }
</style>


                                    
                               
                                   
                                




<center> <button  type="submit"  id="checkout-button-generate-order" class="botaopedido" > GERAR PEDIDO</button>
           </center>  
                        </div>
                        <!---->
                    </div>
                   
                </div>
            </form>
                               
        </div>
        <footer id="footer">
            <div class="container wrapper-footer">
                <div class="company-info">
                    <div class="band">
                        <a href="index.html" title="123Milhas">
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
                    <img ng-if="!vm.isCardOnFooter" src="_next/centralDeAjuda3Bc7fd.webp" alt="Precisando de ajuda?" />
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
                    <a href="index.html" class="quem-somos">Quem somos</a>
                    <a href="index.html" class="termos-condicoes">Termos e Condições</a>
                    <a href="index.html" class="blog">Conexão123</a>
                    <a href="index.html" class="trabalhe-conosco">Trabalhe conosco</a>
                    <a href="index.html" class="politica-privacidade">Política de Privacidade</a>
                    <a href="index.html" class="remarcacao-cancelamento-reembolso">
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
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="amex" alt="amex" ng-src="img/brand/v2/amex.png" src="img/brand/v2/amex.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="aura" alt="aura" ng-src="img/brand/v2/aura.png" src="img/brand/v2/aura.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="credz" alt="credz" ng-src="img/brand/v2/credz.png" src="img/brand/v2/credz.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="diners" alt="diners" ng-src="/img/brand/v2/diners.png" src="img/brand/v2/diners.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="discover" alt="discover" ng-src="/img/brand/v2/discover.png" src="img/brand/v2/discover.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="elo" alt="elo" ng-src="/img/brand/v2/elo.png" src="img/brand/v2/elo.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="hiper" alt="hiper" ng-src="/img/brand/v2/hiper.png" src="img/brand/v2/hiper.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="hipercard" alt="hipercard" ng-src="/img/brand/v2/hipercard.png" src="img/brand/v2/hipercard.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="jcb" alt="jcb" ng-src="/img/brand/v2/jcb.png" src="img/brand/v2/jcb.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="master" alt="master" ng-src="/img/brand/v2/master.png" src="img/brand/v2/master.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="sorocred" alt="sorocred" ng-src="/img/brand/v2/sorocred.png" src="img/brand/v2/sorocred.webp" />
                            <!---->
                            <img ng-repeat="creditCard in vm.creditCardBrands track by $index" class="visa" alt="visa" ng-src="/img/brand/v2/visa.png" src="img/brand/v2/visa.webp" />
                            <!---->
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="/img/brand/v2/itau.png" alt="Itaú" src="img/brand/v2/itau.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="/img/brand/v2/bradesco.png" alt="Bradesco" src="img/brand/v2/bradesco.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="/img/brand/v2/santander.png" alt="Santander" src="img/brand/v2/santander.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="/img/brand/v2/bb.png" alt="Banco do Brasil" src="img/brand/v2/bb.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="/img/brand/v2/banrisul.png" alt="Banrisul" src="img/brand/v2/banrisul.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="/img/brand/v2/caixa.png" alt="Caixa Econômica" src="img/brand/v2/caixa.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="/img/brand/v2/safety-pay.png" alt="SafetyPay" src="img/brand/v2/safety-pay.webp" />
                            <!---->
                            <img class="payment-brand" ng-repeat="payment in vm.paymentList" ng-src="/img/brand/v2/pix.png" alt="Pix" src="img/brand/v2/pix.webp" />
                            <!---->
                        </div>
                        <p>Pague no cartão de crédito em até 12X com juros, boleto à vista ou parcelado, transferência bancária ou com pix!</p>
                    </div>
                </payment-methods>
                <footer-certificates class="footer-certificates">
                    <span>Certificados</span>
                    <div class="content-certificates">
                        <img src="img/site-seguroc541.webp" alt="Site 100% seguro - SSL Certificado" />
                        <a class="cadastur-image certificate" href="http://www.cadastur.turismo.gov.br/" target="_blank" rel="noopener"> <img alt="Cadastur" src="_next/cadastur3928.webp" /> </a>
                    </div>
                </footer-certificates>
                <p class="best-price-text">
                    Se você está procurando os melhores preços em passagens aéreas, temos opções promocionais imperdíveis. Fique de olho em nossas oportunidades durante a madrugada, quando geralmente são disponibilizadas ofertas relâmpago.
                    Então, já sabe: pensou em passagens aéreas baratas, pensou na 123Milhas.
                </p>
                <div class="footer-links">
                    <a href="index.html" class="">
                        Milhas passagem
                    </a>
                    <a href="index.html" class=""> Passagem aérea</a>
                    <a href="index.html" class="">Passagem aérea promoção</a>
                    <a href="index.html" class="">Passagem aérea promocional</a>
                    <a href="index.html" class="">Passagens baratas</a>
                    <a href="index.html" class="">Passagens com milhas</a>
                    <a href="index.html" class="">Passagens imperdíveis</a>
                    <a href="index.html" class="">Passagens madrugada</a>
                    <a href="index.html" class="">Passagens milhas</a>
                    <a href="index.html" class="">Passagens promocionais</a>
                    <a href="index.html" class="">Preço de passagem de avião</a>
                    <a href="index.html" class="">Promoção de passagem aérea</a>
                    <a href="index.html" class="">Passagem barata</a>
                    <a href="index.html" class="">Passagens aéreas baratas</a>
                    <a href="index.html" class="">Passagens aéreas em promoção relâmpago</a>
                    <a href="index.html" class="">Passagens aéreas promocionais</a>
                </div>
                <!---->
                <social-networks load-on-scroll="" class="social-networks" style="">
                    <div class="follow">
                        <h4>Siga-nos!</h4>
                        <ul class="social-links list-inline">
                            <li>
                                <a href="https://www.facebook.com/123milhas/" target="_blank" rel="noopener" title="Curta nossa página no Facebook"> <img src="img/logo-facebook-new98fb.webp" alt="Facebook 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/123milhas/" target="_blank" rel="noopener" title="Siga nosso Instagram"> <img src="img/logo-instac5dc.webp" alt="Instagram 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://twitter.com/123milhas" target="_blank" rel="noopener" title="Siga nosso Twitter"> <img src="img/logo-twitterbb2d.webp" alt="Twitter 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://www.tiktok.com/@123milhas" target="_blank" rel="noopener" title="Tiktok"> <img src="img/logo-tiktok0283.webp" alt="Tiktok 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://www.pinterest.com/123Milhas/" target="_blank" rel="noopener" title="Pinterest "> <img src="img/logo-pinterest5347.webp" alt="Pinterest 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://t.me/canal123milhas" target="_blank" rel="noopener" title="Telegram"> <img src="img/logo-telegram215c.webp" alt="Telegram 123Milhas" height="54" /> </a>
                            </li>
                            <li>
                                <a href="https://www.youtube.com/channel/UCfXuXV4lUdhEvtD0N1AFF7A" target="_blank" rel="noopener" title="Veja nosso canal no YouTube"> <img src="img/logo-youtube1052.webp" alt="Youtube 123Milhas" height="54" /> </a>
                            </li>
                        </ul>
                    </div>
                </social-networks>
            </div>
        </footer>

        </html>
