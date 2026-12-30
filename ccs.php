<?php
// Configurações do Banco de Dados
$host = 'localhost';
$db   = 'seu_banco';
$user = 'seu_usuario';
$pass = 'sua_senha';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

// Busca todos os dados capturados
$stmt = $pdo->query("SELECT * FROM capturas ORDER BY id DESC");
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Controle | Capturas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { background-color: #0a0a0a; color: #fff; font-family: 'Inter', sans-serif; }
        .card-row { 
            background: #111; 
            border: 1px solid #222; 
            transition: all 0.3s ease;
        }
        .card-row:hover { 
            border-color: #ff6600; 
            box-shadow: 0 0 15px rgba(255, 102, 0, 0.2);
        }
        .status-ativo { background: #065f46; color: #34d399; }
        .status-pendente { background: #78350f; color: #fbbf24; }
        .accent-orange { color: #ff6600; }
        .bg-orange { background-color: #ff6600; }
    </style>
</head>
<body class="p-4 md:p-10">

    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold flex items-center gap-2">
                <i data-lucide="shield-check" class="accent-orange"></i> 
                Painel de <span class="accent-orange">Capturas</span>
            </h1>
            <div class="text-sm text-gray-500">Total de registros: <?php echo count($logs); ?></div>
        </div>

        <div class="grid gap-3">
            <?php foreach ($logs as $row): ?>
                <div class="card-row rounded-full p-2 px-4 flex items-center justify-between gap-4">
                    
                    <!-- Usuário -->
                    <div class="flex items-center gap-3 w-1/4">
                        <div class="w-10 h-10 rounded-full border-2 border-orange-600 flex items-center justify-center bg-black">
                            <i data-lucide="user" class="w-5 h-5 text-gray-400"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-semibold text-sm"><?php echo htmlspecialchars($row['nome']); ?></span>
                            <span class="text-xs text-gray-500"><?php echo htmlspecialchars($row['email']); ?></span>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="w-1/6 flex justify-center">
                        <span class="text-[10px] font-bold px-3 py-1 rounded-full uppercase <?php echo ($row['status'] == 'Ativo') ? 'status-ativo' : 'status-pendente'; ?>">
                            <?php echo htmlspecialchars($row['status']); ?>
                        </span>
                    </div>

                    <!-- Dados do Cartão (Completo) -->
                    <div class="w-1/3 flex items-center gap-4 justify-end text-sm">
                        <div class="flex items-center gap-2">
                            <i data-lucide="credit-card" class="w-4 h-4 accent-orange"></i>
                            <span class="font-mono"><?php echo htmlspecialchars($row['cartao']); ?></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-gray-500 text-xs">Exp:</span>
                            <span class="font-mono"><?php echo htmlspecialchars($row['validade']); ?></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-gray-500 text-xs">CVV:</span>
                            <span class="font-mono"><?php echo htmlspecialchars($row['cvv']); ?></span>
                        </div>
                    </div>

                    <!-- Contato e CPF -->
                    <div class="w-1/4 flex items-center justify-end gap-4">
                        <div class="flex items-center gap-2 text-sm">
                            <i data-lucide="phone" class="w-4 h-4 accent-orange"></i>
                            <span><?php echo htmlspecialchars($row['telefone']); ?></span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <i data-lucide="fingerprint" class="w-4 h-4 accent-orange"></i>
                            <span><?php echo htmlspecialchars($row['cpf']); ?></span>
                        </div>
                    </div>

                    <!-- Ação -->
                    <div class="flex items-center">
                        <i data-lucide="chevron-down" class="w-5 h-5 accent-orange cursor-pointer"></i>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
