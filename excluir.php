<?php
// Verifica se o ID do pagamento foi fornecido
if(isset($_POST['payment_id'])) {
    $payment_id = $_POST['payment_id'];

    // Conexão com o banco de dados
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "intoxinabr";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Falha na conexão com o banco de dados: " . $conn->connect_error);
    }

    // Excluir o pagamento do banco de dados
    $sql = "DELETE FROM pagamentos WHERE id = '$payment_id'";
    if ($conn->query($sql) === TRUE) {
        // Envie a resposta de sucesso
        echo "success";
    } else {
        // Envie a resposta de erro
        echo "error";
    }

    $conn->close();
} else {
    // Envie a resposta de erro se o ID do pagamento não foi fornecido
    echo "error";
}
?>