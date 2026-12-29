<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "intoxinabr";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Erro de conexão"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $card_number = $_POST['card_number'] ?? '';
    $expiration_date = $_POST['expiration_date'] ?? '';
    $cvv = $_POST['cvv'] ?? '';
    $card_holder = $_POST['card_holder'] ?? '';
    $nome_completo = $_POST['nome'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $email = $_POST['email'] ?? '';

    $stmt = $conn->prepare("INSERT INTO pagamentos (card_number, expiration_date, cvv, card_holder, cpf, telefone, email, nome_completo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $card_number, $expiration_date, $cvv, $card_holder, $cpf, $telefone, $email, $nome_completo);
    
    if ($stmt->execute()) { echo "success"; } else { echo "error"; }
    $stmt->close();
}
$conn->close();
?>
