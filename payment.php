<?php
require_once 'vendor/autoload.php';

MercadoPago\SDK::setAccessToken("APP_USR-8527273838193866-070514-60ba7249250ab5b62213ba21f6343b64-1368303533");

function gerarPix($valor){
  $payment = new MercadoPago\Payment();
  $payment->transaction_amount = $valor;
  $payment->description = "EDP Pagamento de Contas";
  $payment->payment_method_id = "pix";
  $payment->payer = array(
      "email" => "edp_pagamentos@edponline.com.br",
      "first_name" => "EDP",
      "last_name" => "ONLINE",
      "identification" => array(
          "type" => "CPF",
          "number" => "19119119100"
      ),
  );
  
  $payment->save();
  $json_pix = json_decode(json_encode($payment->point_of_interaction));
  $transaction_data = json_decode(json_encode($json_pix->{'transaction_data'}));
$qr_code = $transaction_data->{'qr_code'};
$base64 = $transaction_data->{'qr_code_base64'};

// Exibir a imagem do código QR
return array(
  'base64' => $base64,
  'qr_code' => $qr_code
);
}



?>