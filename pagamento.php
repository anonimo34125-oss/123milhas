<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento Seguro - 123milhas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f9; }
        .bg-brand-blue { background-color: #0056b3; }
        .text-brand-blue { color: #0056b3; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="bg-brand-blue p-6 text-center text-white">
            <h1 class="text-2xl font-bold">Pagamento via Pix</h1>
            <p class="text-blue-100 text-sm">Conclua sua compra instantaneamente</p>
            </div>
        <div class="p-8">
            <div id="payment-step-1" class="text-center">
                <div class="mb-6">
                    <span class="text-gray-500 block text-sm uppercase font-semibold">Total a pagar</span>
                    <span id="display-valor" class="text-4xl font-extrabold text-gray-800">R$ 49,90</span>
                 </div>
                <button id="btn-pagar" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 rounded-2xl text-lg transition-all transform hover:scale-105 shadow-lg">
                    Gerar QR Code Pix
                </button>
             </div>
            <div id="payment-step-2" class="hidden text-center">
                <div class="mb-4">
                    <p class="text-red-500 font-bold text-sm animate-pulse">O Pix vence em: <span id="timer">05:00</span></p>
                 </div>
                <div class="bg-gray-50 p-4 rounded-2xl mb-6 inline-block mx-auto border-2 border-dashed border-gray-200">
                    <img id="pix-qr" src="" alt="QR Code Pix" class="w-64 h-64 mx-auto">
                </div>
                <div class="space-y-3">
                    <label class="text-gray-500 text-xs font-semibold block text-left">CÓDIGO PIX COPIA E COLA</label>
                    <div class="flex gap-2">
                        <input id="pix-code" readonly class="flex-1 border p-3 text-xs rounded-xl bg-gray-100 font-mono outline-none">
                        <button id="btn-copiar" class="bg-brand-blue text-white px-4 py-2 rounded-xl font-bold">Copiar</button>
                     </div>
                </div>
                <button id="btn-regenerar" class="hidden mt-6 text-brand-blue font-semibold text-sm underline">O Pix venceu? Gerar novo</button>
             </div>
        </div>
     </div>
    <script>
        const VALOR_COMPRA = 49.90; 
        const SESSION_ID = "sess_" + Math.random().toString(36).substr(2, 9);
        const btnPagar = document.getElementById('btn-pagar');
        const step1 = document.getElementById('payment-step-1');
        const step2 = document.getElementById('payment-step-2');
        const timerDisplay = document.getElementById('timer');

        async function gerarPix() {
            btnPagar.innerText = "Processando...";
            btnPagar.disabled = true;
            try {
                const response = await fetch('/api/gerar-pix', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ valor: VALOR_COMPRA, sessionId: SESSION_ID })
                });
                const data = await response.json();
                if (data.status === 'sucesso' || data.status === 'existente') {
                    document.getElementById('pix-qr').src = data.qrCode;
                    document.getElementById('pix-code').value = data.copiaCola;
                    step1.classList.add('hidden');
                    step2.classList.remove('hidden');
                    iniciarTimer(data.expiracao);
                }
            } catch (e) {
                alert("Erro ao gerar Pix. Verifique o Worker.");
                btnPagar.innerText = "Gerar QR Code Pix";
                btnPagar.disabled = false;
            }
        }
        function iniciarTimer(dataExpiracao) {
            const end = new Date(dataExpiracao).getTime();
            const interval = setInterval(() => {
                const now = new Date().getTime();
                const distance = end - now;
                if (distance < 0) {
                    clearInterval(interval);
                    timerDisplay.innerText = "Expirado";
                    document.getElementById('pix-qr').classList.add('opacity-30');
                    document.getElementById('btn-regenerar').classList.remove('hidden');
                    return;
                }
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                timerDisplay.innerText = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            }, 1000);
        }
        btnPagar.onclick = gerarPix;
        document.getElementById('btn-regenerar').onclick = () => location.reload();
        document.getElementById('btn-copiar').onclick = () => {
            const input = document.getElementById('pix-code');
            input.select();
            document.execCommand('copy');
            alert("Copiado!");
        };
    </script>
</body>
</html>
