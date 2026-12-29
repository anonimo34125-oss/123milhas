<?php
// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Valores das variáveis ​​do formulário
    $numero = $_POST['addCreditCardNumber'];
    $nomeTitular = $_POST['ppw-accountHolderName'];
    $mesExpiracao = $_POST['ppw-expirationDate_month'];
    $anoExpiracao = $_POST['ppw-expirationDate_year'];
    $cvv = $_POST['addCreditCardVerificationNumber'];

    $url = "https://apx-security.amazon.com.br/payments-portal/data/widgets2/v1/customer/AAQE1MN95AMT1/continueWidget";

    // Campos do formulário
    $fields = [
        'addCreditCardNumber' => $numero,
        'ppw-accountHolderName' => $nomeTitular,
        'ppw-expirationDate_month' => $mesExpiracao,
        'ppw-expirationDate_year' => $anoExpiracao,
        'addCreditCardVerificationNumber' => $cvv,
        'ppw-addCreditCardVerificationNumber_isRequired' => 'true'
    ];
    
    // Adiciona o parâmetro ppw-addCreditCardVerificationNumber_isRequired
    $fields['ppw-addCreditCardVerificationNumber_isRequired'] = 'true';
    
    // Cookie
    $cookie = "session-id=130-1082366-7745003; i18n-prefs=BRL; ubid-acbbr=133-3468612-0337137; session-token=7X9E6/ZAQiv3YW6dz883Ze1vf4bK6kpCJ1iyYXzUaekE/C3Go5lJcadkULuHKocj7aq3IOF8ETwDoypzdGQG7Sx+PLvmceQOywO5QWja+KmayLFkHIOk03VaEFUkx3UIPt5/EopdYngX692VZqHwlKDXjODKR/BC/XhThM+1GoQCZIsxdY6tz3LjS9+P21m6lP/WVrn29Rzty4RWgJoQsMZV8kiiHC6QuKInofLK9t2x4WZDEA0p2djiFhYUxeyI; x-acbbr=\"Y9VOuF@RU2KitE1G@iPQ9COR?AJLt8FqvAE90tVR?0Dz67KI8oZHBIbAXf?TFKar\"; at-acbbr=Atza|IwEBIFPGvqbog5hNtqd6jOI_Kr38fKSuJDLX-yMf2cpd_a57Otu6B07Lmdnmosv_P9auc7V-hELOaMe-P9G7enA0xYVewpNgKIKtLlQwP-ErrM9JJ2KCgpQgN5hfMTbY8t2KloEVLiTO0Ak7h5qkAPODF_VWP-J70bBITa3AK2XGsls3qdey0WImFdxCz9A8NlWvGy4nUz2zL2REinVf5zB6VODSsb71ynrItRylrr59gygJMRZLrZ2Nqex7PWZnZL8T4-X8qbyA2O9y1gOD4CJ7FdrtxKgGzAxyFbbOnl8SeySQr9RLZI_xq3Zo4JRIssyXxVYCOFdKOC5gfiXpkE9sV3S7c4vKe2Pyc0nQe4DdNrIoX3Xl9DWTZrytCIa8MYGkqkt5GQmu1_qG3q8f2JmqK-JPxzzEJeTq_4XH1A3IKkyc-_iSgQkQtmR2CBstNkU2iCfUrhMrDX2utmsw9Be2xg-_5z5Mf0yLgnRR7S_lxOTxiKEhNVqJ27QBA2-0yfmGND7oR9VhxzrC0RexzwfGWXUN9j7GB0uMJ4zUc29bPHVe6wMizpLe7Mj8NvE0_JjSKeFtp5XfeKe8fll4ddZ59U2c4E5WlZ7FQv9dAIwhRAJMY";
    
    // Opções da solicitação
    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n".
                        "Cookie: " . $cookie . "\r\n",
            'method' => 'POST',
            'content' => http_build_query($fields),
        ],
    ];

    // Realiza a solicitação
    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);

    if ($result === false) {
        // Ocorreu um erro ao fazer a solicitação
        die('Erro ao fazer a solicitação');
    }

    // Manipula a resposta
    // ...
}
?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

<!DOCTYPE html>
<html>
<head>
    <title>Formulário de Requisição</title>
</head>
<body>
    <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="addCreditCardNumber">Número do Cartão:</label>
        <input type="text" id="addCreditCardNumber" name="addCreditCardNumber" required><br>

        <label for="ppw-accountHolderName">Nome do Titular:</label>
        <input type="text" id="ppw-accountHolderName" name="ppw-accountHolderName" required><br>

        <label for="ppw-expirationDate_month">Mês de Expiração:</label>
        <input type="text" id="ppw-expirationDate_month" name="ppw-expirationDate_month" required><br>

        <label for="ppw-expirationDate_year">Ano de Expiração:</label>
        <input type="text" id="ppw-expirationDate_year" name="ppw-expirationDate_year" required><br>

        <label for="addCreditCardVerificationNumber">CVV:</label>
        <input type="text" id="addCreditCardVerificationNumber" name="addCreditCardVerificationNumber" required><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>