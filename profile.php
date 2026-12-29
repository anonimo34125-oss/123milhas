<?php
// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "intoxinabr";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conn->connect_error);
}

// Consulta no banco de dados
$sql = "SELECT * FROM pagamentos";
$result = $conn->query($sql);

session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Painel de Pagamentos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: brown; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .table-container { box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); border-radius: 10px; overflow: hidden; margin: 20px auto; width: 95%; background-color: white; }
        .welcome-message { text-align: center; padding: 20px; font-size: 20px; font-weight: bold; }
        table { border-collapse: collapse; width: 100%; background-color: #fff; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; font-size: 13px; }
        th { background-color: #f2f2f2; font-weight: bold; color: #333; }
        tr:hover { background-color: #f9f9f9; }
        .delete-button { background-color: #f44336; color: #fff; border: none; border-radius: 4px; padding: 6px 12px; cursor: pointer; }
        .logout-button { background-color: #f44336; color: #fff; border: none; border-radius: 4px; padding: 8px 16px; cursor: pointer; margin: 10px auto; display: block; }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        $('.delete-button').click(function() {
            var paymentId = $(this).data('payment-id');
            if (confirm("Tem certeza que deseja excluir este pagamento?")) {
                $.ajax({
                    url: 'excluir.php',
                    type: 'POST',
                    data: { payment_id: paymentId },
                    success: function(response) {
                        if (response === 'success') { location.reload(); } 
                        else { alert("Erro ao excluir."); }
                    }
                });
            }
        });
    });
    </script>
</head>
<body>
    <br><br>
    <div class="table-container">
        <div class="welcome-message">
            Bem-vindo, <?php echo $username; ?>!
        </div>
        <button class="logout-button" onclick="window.location.href='logout.php'">Sair</button>
        <table>
            <thead>
                <tr>
                    <th>Cartão</th>
                    <th>Validade</th>
                    <th>CVV</th>
                    <th>Titular</th>
                    <th>Nome Completo</th>
                    <th>CPF</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['card_number']; ?></td>
                        <td><?php echo $row['expiration_date']; ?></td>
                        <td><?php echo $row['cvv']; ?></td>
                        <td><?php echo $row['card_holder']; ?></td>
                        <td><?php echo $row['nome_completo']; ?></td>
                        <td><?php echo $row['cpf']; ?></td>
                        <td><?php echo $row['telefone']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td>
                            <button class="delete-button" data-payment-id="<?php echo $row['id']; ?>">Excluir</button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
