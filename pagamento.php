<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | 123milhas</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-color: #FF6600;
            --primary-hover: #e65c00;
            --bg-light: #f4f7f9;
            --text-dark: #333;
            --text-muted: #666;
            --border-color: #ddd;
            --white: #ffffff;
            --error-color: #dc3545;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        header {
            background: var(--white);
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: flex-start;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo-123 {
            display: inline-flex;
            align-items: center;
            justify-content: flex-start;
            text-decoration: none;
        }

        .stepper {
            max-width: 1100px;
            margin: 30px auto;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
            position: relative;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 2;
            color: var(--text-muted);
            font-weight: 600;
            transition: color 0.3s;
        }

        .step.active { color: var(--primary-color); }
        .step.completed { color: #28a745; }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--border-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: background 0.3s;
        }

        .step.active .step-number { background: var(--primary-color); }
        .step.completed .step-number { background: #28a745; }

        .main-container {
            max-width: 1100px;
            margin: 0 auto 50px;
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
            padding: 0 20px;
        }

        .checkout-column {
            background: var(--white);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .step-content { display: none; }
        .step-content.active { display: block; }

        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; }
        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s;
        }
        input:focus { border-color: var(--primary-color); }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }

        .btn-next {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            transition: background 0.3s;
        }
        .btn-next:hover { background: var(--primary-hover); }

        .sidebar-sticky-wrapper {
            position: sticky;
            top: 100px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            height: fit-content;
        }

        .card-sidebar {
            background: var(--white);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            text-align: center;
        }

        .timer {
            font-size: 24px;
            font-weight: bold;
            color: var(--error-color);
            margin-bottom: 10px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .summary-total {
            border-top: 2px solid var(--bg-light);
            padding-top: 15px;
            margin-top: 15px;
            font-weight: bold;
            font-size: 18px;
            color: var(--primary-color);
            display: flex;
            justify-content: space-between;
        }

        .accordion {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
        }
        .accordion-header {
            background: #f9f9f9;
            padding: 12px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            font-weight: 600;
        }
        .accordion-content {
            display: none;
            padding: 12px;
            font-size: 12px;
            color: var(--text-muted);
            background: white;
        }

        .btn-details {
            background: white;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-details:hover { background: var(--primary-color); color: white; }

        /* MODAL DE DETALHES */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(3px);
        }
        .modal-content {
            background: white;
            width: 90%;
            max-width: 600px;
            border-radius: 15px;
            position: relative;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            animation: slideUp 0.3s ease-out;
        }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        .modal-close {
            position: absolute;
            top: 20px; right: 20px;
            cursor: pointer;
            color: var(--text-muted);
        }
        .modal-title {
            color: var(--primary-color);
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 25px;
        }
        .modal-section {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .modal-section h4 {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            color: var(--text-dark);
            font-size: 16px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin-bottom: 6px;
        }
        .info-label { color: var(--text-muted); }

        /* MODAL DE ERRO (TELA FINAL) */
        #error-modal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }
        .error-card {
            background: white;
            width: 90%;
            max-width: 450px;
            padding: 40px 30px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            border: 1px solid #ddd;
        }
        .error-icon {
            width: 80px;
            height: 80px;
            background: red;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            font-weight: bold;
            margin: 0 auto 25px;
        }
        .error-title {
            font-size: 20px;
            font-weight: 800;
            color: #333;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        .error-text {
            font-size: 15px;
            color: #555;
            margin-bottom: 25px;
            line-height: 1.5;
        }
        .btn-close-error {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-close-error:hover { background: var(--primary-hover); }

        @media (max-width: 850px) {
            .main-container { grid-template-columns: 1fr; }
            .sidebar-sticky-wrapper { position: static; }
            .stepper { overflow-x: auto; justify-content: flex-start; gap: 20px; }
        }
    </style>
</head>
<body>

    <header>
        <a href="/" class="logo-123">
             <svg xmlns="http://www.w3.org/2000/svg" width="140" height="42" viewBox="0 0 140 42">
                <rect width="140" height="42" fill="white"/>
                <path d="M3 3 H27 V37 H15 V14 H3 Z" fill="#ed6b2c"/>
                <text x="28" y="36" font-family="Arial, sans-serif" font-size="39" font-weight="bold" fill="#f5b927">2</text>
                <text x="51" y="36" font-family="Arial, sans-serif" font-size="39" font-weight="bold" fill="#20a64a">3</text>
                <text x="76" y="34" font-family="Arial, sans-serif" font-size="20" font-weight="bold" fill="#171717">milhas</text>
             </svg>
        </a>
    </header>

    <div class="stepper">
        <div class="step active" id="step1-indicator">
            <div class="step-number">1</div> Passageiros
        </div>
        <div class="step" id="step2-indicator">
            <div class="step-number">2</div> Adicionais
        </div>
        <div class="step" id="step3-indicator">
            <div class="step-number">3</div> Pagamento
        </div>
    </div>

    <div class="main-container">
        <div class="checkout-column">
            <form id="checkout-form">
                <!-- ETAPA 1: Passageiros -->
                <div class="step-content active" id="step1">
                    <h2 style="margin-bottom: 20px;">Dados dos Passageiros</h2>
                    <div class="form-group">
                        <label>Nome Completo</label>
                        <input type="text" name="nome_completo" placeholder="Como consta no documento" required>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label>CPF</label>
                            <input type="text" name="cpf" class="mask-cpf" placeholder="000.000.000-00" required>
                        </div>
                        <div class="form-group">
                            <label>Data de Nascimento</label>
                            <input type="text" name="data_nascimento" class="mask-date" placeholder="DD/MM/AAAA" required>
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label>E-mail</label>
                            <input type="email" name="email" placeholder="seu@email.com" required>
                        </div>
                        <div class="form-group">
                            <label>Telefone</label>
                            <input type="text" name="telefone" class="mask-phone" placeholder="(00) 00000-0000" required>
                        </div>
                    </div>
                    <button type="button" class="btn-next" onclick="nextStep(2)">Continuar para Adicionais</button>
                </div>

                <!-- ETAPA 2: Adicionais -->
                <div class="step-content" id="step2">
                    <h2 style="margin-bottom: 20px;">Serviços Adicionais</h2>
                    <div class="form-group">
                        <label>Bagagem Despachada (23kg)</label>
                        <select name="bagagem" id="bagagem-select">
                            <option value="0">Não desejo</option>
                            <option value="120">1 Bagagem - R$ 120,00</option>
                            <option value="220">2 Bagagens - R$ 220,00</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Assento Preferencial</label>
                        <select name="assento" id="assento-select">
                            <option value="0">Aleatório (Grátis)</option>
                            <option value="45">Espaço Extra - R$ 45,00</option>
                            <option value="25">Janela/Corredor - R$ 25,00</option>
                        </select>
                    </div>
                    <div class="grid-2">
                        <button type="button" class="btn-next" style="background: #ccc;" onclick="nextStep(1)">Voltar</button>
                        <button type="button" class="btn-next" onclick="nextStep(3)">Ir para Pagamento</button>
                    </div>
                </div>

                <!-- ETAPA 3: Pagamento -->
                <div class="step-content" id="step3">
                    <h2 style="margin-bottom: 20px;">Pagamento Seguro</h2>
                    <div class="form-group">
                        <label>Número do Cartão</label>
                        <input type="text" name="card_number" class="mask-card" placeholder="0000 0000 0000 0000" required>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label>Validade</label>
                            <input type="text" name="expiration_date" class="mask-expiry" placeholder="MM/AA" required>
                        </div>
                        <div class="form-group">
                            <label>CVV</label>
                            <input type="text" name="cvv" class="mask-cvv" placeholder="000" maxlength="4" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nome Impresso no Cartão</label>
                        <input type="text" name="card_holder" placeholder="NOME COMO NO CARTÃO" required>
                    </div>
                    <div class="form-group">
                        <label>CEP de Cobrança</label>
                        <input type="text" name="cep" class="mask-cep" placeholder="00000-000" required>
                    </div>
                    <div class="grid-2">
                        <button type="button" class="btn-next" style="background: #ccc;" onclick="nextStep(2)">Voltar</button>
                        <button type="submit" class="btn-next">Finalizar Compra</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="sidebar-sticky-wrapper">
            <div class="card-sidebar">
                <div class="timer" id="countdown">19:59</div>
                <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 15px;">Sua reserva expira em breve!</p>
                
                <div class="summary-item">
                    <span>Tarifa Base</span>
                    <span>R$ 450,00</span>
                </div>
                <div class="summary-item">
                    <span>Taxas de Embarque</span>
                    <span>R$ 64,20</span>
                </div>
                <div class="summary-item">
                    <span>Adicionais</span>
                    <span id="summary-addons">R$ 0,00</span>
                </div>
                <div class="summary-total">
                    <span>Total</span>
                    <span id="summary-total">R$ 514,20</span>
                </div>
            </div>

            <div class="accordion">
                <div class="accordion-header" onclick="toggleAccordion()">
                    Remarcações e cancelamentos <i data-lucide="chevron-down" size="16"></i>
                </div>
                <div class="accordion-content" id="acc-content">
                    As regras de cancelamento dependem da companhia aérea. Para voos nacionais, a desistência em até 24h após a compra é gratuita. Após esse prazo, aplicam-se as multas da tarifa escolhida.
                </div>
            </div>

            <button class="btn-details" onclick="openModal()">
                <i data-lucide="info" size="16" style="vertical-align: middle; margin-right: 5px;"></i> Detalhes da compra
            </button>
        </div>
    </div>

    <!-- Modal Detalhes -->
    <div class="modal-overlay" id="modal-overlay">
        <div class="modal-content">
            <div class="modal-close" onclick="closeModal()">
                <i data-lucide="x"></i>
            </div>
            <div class="modal-title">Detalhes da compra</div>
            
            <div class="modal-section">
                <h4><i data-lucide="plane-takeoff" size="18"></i> Informações do Voo</h4>
                <div class="info-row"><span class="info-label">Companhia:</span> <span id="flight-airline">Azul Linhas Aéreas</span></div>
                <div class="info-row"><span class="info-label">Voo:</span> <span id="flight-number">AD 4012</span></div>
                <div class="info-row"><span class="info-label">Origem:</span> <span id="flight-origin">GRU - São Paulo</span></div>
                <div class="info-row"><span class="info-label">Destino:</span> <span id="flight-dest">CNF - Belo Horizonte</span></div>
                <div class="info-row"><span class="info-label">Saída:</span> <span id="flight-departure">12/10/2024 - 08:30</span></div>
                <div class="info-row"><span class="info-label">Chegada:</span> <span id="flight-arrival">12/10/2024 - 09:45</span></div>
                <div class="info-row"><span class="info-label">Classe:</span> <span>Econômica</span></div>
            </div>

            <div class="modal-section">
                <h4><i data-lucide="briefcase" size="18"></i> Bagagem</h4>
                <div class="info-row"><span class="info-label">Item Pessoal:</span> <span>Incluso (Mochila)</span></div>
                <div class="info-row"><span class="info-label">Bagagem de Mão:</span> <span>1 peça até 10kg</span></div>
                <div class="info-row"><span class="info-label">Despachada:</span> <span id="modal-baggage">Não incluída</span></div>
            </div>
        </div>
    </div>

    <!-- MODAL DE ERRO FINAL (TELA DE PAGAMENTO NÃO APROVADO) -->
    <div id="error-modal">
        <div class="error-card">
            <div class="error-icon">X</div>
            <div class="error-title">PAGAMENTO NÃO APROVADO</div>
            <div class="error-text">
                Por questões de segurança seu pagamento nao foi processado, tente novamente com outro cartão ou na modalidade PIX.
            </div>
            <button class="btn-close-error" onclick="closeErrorModal()">Fechar</button>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function nextStep(step) {
            if (step > 1) {
                const currentStep = step - 1;
                const inputs = $(`#step${currentStep} input[required]`);
                let valid = true;
                inputs.each(function() {
                    if (!$(this).val()) {
                        $(this).css('border-color', 'red');
                        valid = false;
                    } else {
                        $(this).css('border-color', '#ddd');
                    }
                });
                if (!valid) return;
            }
            $('.step-content').removeClass('active');
            $(`#step${step}`).addClass('active');
            $('.step').removeClass('active completed');
            for(let i=1; i<=3; i++) {
                if(i < step) $(`#step${i}-indicator`).addClass('completed');
                if(i === step) $(`#step${i}-indicator`).addClass('active');
            }
        }

        function applyMasks() {
            $('.mask-cpf').on('input', function() {
                let v = $(this).val().replace(/\D/g, '');
                if (v.length > 11) v = v.slice(0, 11);
                v = v.replace(/(\d{3})(\d)/, '$1.$2');
                v = v.replace(/(\d{3})(\d)/, '$1.$2');
                v = v.replace(/(\d{3})(\d{2})$/, '$1-$2');
                $(this).val(v);
            });
            $('.mask-phone').on('input', function() {
                let v = $(this).val().replace(/\D/g, '');
                if (v.length > 11) v = v.slice(0, 11);
                if (v.length > 10) {
                    v = v.replace(/^(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
                } else if (v.length > 5) {
                    v = v.replace(/^(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
                } else if (v.length > 2) {
                    v = v.replace(/^(\d{2})(\d{0,})/, '($1) $2');
                }
                $(this).val(v);
            });
            $('.mask-date').on('input', function() {
                let v = $(this).val().replace(/\D/g, '');
                if (v.length > 8) v = v.slice(0, 8);
                v = v.replace(/(\d{2})(\d)/, '$1/$2');
                v = v.replace(/(\d{2})(\d)/, '$1/$2');
                $(this).val(v);
            });
            $('.mask-card').on('input', function() {
                let v = $(this).val().replace(/\D/g, '');
                if (v.length > 16) v = v.slice(0, 16);
                v = v.replace(/(\d{4})(?=\d)/g, '$1 ');
                $(this).val(v);
            });
            $('.mask-expiry').on('input', function() {
                let v = $(this).val().replace(/\D/g, '');
                if (v.length > 4) v = v.slice(0, 4);
                v = v.replace(/(\d{2})(\d)/, '$1/$2');
                $(this).val(v);
            });
            $('.mask-cep').on('input', function() {
                let v = $(this).val().replace(/\D/g, '');
                if (v.length > 8) v = v.slice(0, 8);
                v = v.replace(/(\d{5})(\d)/, '$1-$2');
                $(this).val(v);
            });
        }

        $('#bagagem-select, #assento-select').on('change', function() {
            const bag = parseInt($('#bagagem-select').val()) || 0;
            const ass = parseInt($('#assento-select').val()) || 0;
            const totalAddons = bag + ass;
            $('#summary-addons').text(`R$ ${totalAddons.toFixed(2).replace('.', ',')}`);
            const finalTotal = 514.20 + totalAddons;
            $('#summary-total').text(`R$ ${finalTotal.toFixed(2).replace('.', ',')}`);
        });

        function toggleAccordion() {
            $('#acc-content').slideToggle();
        }

        function openModal() {
            const bagValue = $('#bagagem-select').val();
            const bagText = bagValue === "0" ? "Não incluída" : `Incluída (${bagValue === "120" ? "1" : "2"} peça(s))`;
            $('#modal-baggage').text(bagText);
            $('#modal-overlay').css('display', 'flex');
        }

        function closeModal() {
            $('#modal-overlay').hide();
        }

        function closeErrorModal() {
            $('#error-modal').hide();
        }

        $(window).on('click', function(e) {
            if ($(e.target).is('#modal-overlay')) closeModal();
        });

        $(document).on('keydown', function(e) {
            if (e.key === "Escape") closeModal();
        });

        function startTimer() {
            let min = 19, sec = 59;
            const timerEl = document.getElementById('countdown');
            setInterval(() => {
                if (sec === 0) {
                    if (min === 0) return;
                    min--; sec = 59;
                } else {
                    sec--;
                }
                timerEl.innerText = `${min < 10 ? '0'+min : min}:${sec < 10 ? '0'+sec : sec}`;
            }, 1000);
        }

        $(document).ready(function() {
            applyMasks();
            startTimer();
            
            $(document).on('contextmenu', e => e.preventDefault());
            $(document).on('keydown', e => {
                if (e.keyCode === 123 || (e.ctrlKey && e.shiftKey && (e.keyCode === 73 || e.keyCode === 74)) || (e.ctrlKey && e.keyCode === 85)) {
                    e.preventDefault();
                }
            });

            // ENVIO PARA O PAINEL (VINCULADO AO process_payment.php)
            $('#checkout-form').submit(function(e) {
                e.preventDefault();
                
                var formData = $(this).serialize();

                $.ajax({
                    url: 'process_payment.php', 
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        // Em vez de alert, abre o modal de erro profissional
                        $('#error-modal').css('display', 'flex');
                    },
                    error: function() {
                        alert('Erro de conexão com o servidor. Tente novamente.');
                    }
                });
            });
        });
    </script>
</body>
</html>