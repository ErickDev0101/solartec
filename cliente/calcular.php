<?php
session_start();
include("../config/conexao.php");

// 1. VERIFICAÇÃO DE SEGURANÇA
if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
    die("<script>alert('Você precisa estar logado para simular.'); window.location.href='../login.php';</script>");
}

// 2. RECUPERAÇÃO DOS DADOS INICIAIS E SALVAMENTO NO BANCO
$consumo = floatval(str_replace(',', '.', $_POST['consumo_mensal'] ?? $_POST['final_consumo'] ?? 0));
$tarifa = floatval(str_replace(',', '.', $_POST['tarifa_aplicada'] ?? 0));
$cidade = $_POST['cidade'] ?? $_POST['final_cidade'] ?? 'Moreno';
$estado = $_POST['estado'] ?? $_POST['final_estado'] ?? 'PE';
$cep = $_POST['cep'] ?? $_POST['final_cep'] ?? '';

// --- LÓGICA MÁGICA DE SALVAMENTO E PDF ---
if (isset($_POST['acao'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $consumo_db = $_POST['final_consumo'];
    $investimento_db = $_POST['final_investimento'];
    $sistema_db = $_POST['final_sistema'];
    $cidade_db = $_POST['final_cidade'];
    $estado_db = $_POST['final_estado'];
    $cep_db = $_POST['final_cep'];

    $sql = "INSERT INTO simulacoes (usuario_id, cep, cidade, estado, consumo_kwh, valor_estimado, sistema_tipo, status) 
            VALUES ('$usuario_id', '$cep_db', '$cidade_db', '$estado_db', '$consumo_db', '$investimento_db', '$sistema_db', 'Salvo')";

    if (mysqli_query($conn, $sql)) {
        // Pega o ID da simulação que acabou de ser criada
        $novo_id = mysqli_insert_id($conn);

        if ($_POST['acao'] == 'gerar_pdf') {
            // Abre o PDF em nova guia e redireciona a atual para Meus Projetos
            echo "<script>
                    window.open('gerar_pdf.php?id=$novo_id', '_blank');
                    window.location.href='meus_projetos.php';
                  </script>";
        } else {
            // Só salva e vai para Meus Projetos
            echo "<script>alert('Projeto salvo com sucesso!'); window.location.href='meus_projetos.php';</script>";
        }
        exit;
    } else {
        echo "<script>alert('Erro ao salvar no banco: " . mysqli_error($conn) . "');</script>";
    }
}

// 3. CÁLCULOS TÉCNICOS E FINANCEIROS
$irradiacao = 5.5;
$perda_sistema = 0.80;
$consumo_diario = $consumo / 30;
$potencia_necessaria_kwp = $consumo_diario / ($irradiacao * $perda_sistema);

$tarifa_real = ($tarifa > 0) ? $tarifa : 0.95;
$economia_mensal = $consumo * $tarifa_real;
$economia_anual = $economia_mensal * 12;

$kit_recomendado = ($consumo <= 350) ? 'economica' : 'premium';

$configs = [
    'economica' => [
        'id' => 'economica',
        'titulo' => 'Kit Econômico',
        'painel_w' => 450,
        'painel_preco' => 480.00,
        'inversor_ongrid' => 2200.00,
        'inversor_offgrid' => 2800.00,
        'controlador_mppt' => 450.00,
        'bateria_nome' => 'Estacionária Chumbo-Ácido',
        'bateria_preco' => 850.00,
        'bateria_vida' => '2 a 4 anos',
        'bateria_ah' => 150,
        'cor' => '#6c757d',
        'profundidade_descarga' => 0.5
    ],
    'premium' => [
        'id' => 'premium',
        'titulo' => 'Kit Premium',
        'painel_w' => 600,
        'painel_preco' => 790.00,
        'inversor_ongrid' => 4500.00,
        'inversor_offgrid' => 6200.00,
        'controlador_mppt' => 1100.00,
        'bateria_nome' => 'Lítio (LiFePO4)',
        'bateria_preco' => 3800.00,
        'bateria_vida' => '10 a 15 anos',
        'bateria_ah' => 100,
        'cor' => '#1e3a8a',
        'profundidade_descarga' => 0.9
    ]
];
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Proposta Solartec | Detalhes Completos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --accent: #ffbc0d;
            --primary: #1e3a8a;
            --success: #198754;
        }

        body {
            background: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card-solar {
            border-radius: 20px;
            border: 2px solid transparent;
            transition: 0.4s;
            position: relative;
            cursor: pointer;
            background: #fff;
        }

        .selected-card {
            border: 4px solid var(--accent) !important;
            transform: scale(1.02);
            z-index: 10;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .badge-pref {
            position: absolute;
            top: -18px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--accent);
            color: #000;
            padding: 6px 25px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            display: none;
        }

        .selected-card .badge-pref {
            display: block;
        }

        .badge-recomendado {
            position: absolute;
            top: 15px;
            right: -10px;
            background: var(--success);
            color: white;
            padding: 5px 15px;
            border-radius: 20px 0 0 20px;
            font-size: 0.85rem;
            font-weight: bold;
            box-shadow: -2px 2px 5px rgba(0, 0, 0, 0.2);
            z-index: 5;
        }

        .nav-pills .nav-link {
            color: #666;
            font-weight: 500;
        }

        .nav-pills .nav-link.active {
            background-color: var(--accent);
            color: #000;
        }

        .info-header {
            background: #fff;
            border-radius: 15px;
            padding: 15px 25px;
            border-left: 5px solid var(--primary);
        }

        .tech-item {
            border-bottom: 1px solid #f0f0f0;
            padding: 10px 0;
            font-size: 0.9rem;
        }

        .economia-box {
            background: linear-gradient(135deg, #1e3a8a 0%, #2a52be 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(30, 58, 138, 0.2);
        }
    </style>
</head>

<body class="py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="dashboard.php" class="btn btn-dark rounded-pill px-4 shadow-sm">
            <i class="fa fa-arrow-left me-2"></i>Voltar
        </a>
        <div class="text-end d-flex align-items-center">
            <div class="me-3">
                <h2 class="fw-bold mb-0 text-primary">Solar<span style="color: var(--accent);">tec</span></h2>
                <small class="text-muted fw-bold">ENGENHARIA</small>
            </div>
            <img src="../assets/img/logo.png" alt="SolarTec" height="60">
        </div>
    </div>

    <div class="economia-box text-center">
        <h4 class="fw-bold mb-3"><i class="fa fa-piggy-bank text-warning me-2"></i>Sua Economia Estimada</h4>
        <div class="row">
            <div class="col-md-4 border-end border-light border-opacity-25">
                <p class="mb-0 text-light opacity-75 small">Consumo Atual</p>
                <h3 class="fw-bold text-warning"><?= $consumo ?> kWh</h3>
            </div>
            <div class="col-md-4 border-end border-light border-opacity-25">
                <p class="mb-0 text-light opacity-75 small">Economia Mensal</p>
                <h3 class="fw-bold">R$ <?= number_format($economia_mensal, 2, ',', '.') ?></h3>
            </div>
            <div class="col-md-4">
                <p class="mb-0 text-light opacity-75 small">Economia em 1 Ano</p>
                <h3 class="fw-bold text-success">R$ <?= number_format($economia_anual, 2, ',', '.') ?></h3>
            </div>
        </div>
    </div>

    <div class="alert alert-info border-0 shadow-sm rounded-4 mb-5 p-4"
        style="background-color: #e0f2fe; color: #0369a1;">
        <h5 class="fw-bold mb-2"><i class="fa fa-user-tie me-2"></i>Recomendação do Especialista:</h5>
        <?php if ($kit_recomendado == 'economica'): ?>
            <p class="mb-0">Como o seu consumo é considerado leve a moderado (<strong><?= $consumo ?> kWh</strong>), o
                <strong>Kit Econômico</strong> é a melhor opção financeira para você. Ele vai zerar sua conta de luz com um
                investimento menor, garantindo um retorno (payback) muito mais rápido.
            </p>
        <?php else: ?>
            <p class="mb-0">Para o seu nível de consumo (<strong><?= $consumo ?> kWh</strong>), recomendamos fortemente o
                <strong>Kit Premium</strong>. Ele utiliza painéis mais potentes (economizando espaço no telhado) e baterias
                de Lítio, que duram até 4 vezes mais que as comuns, sendo ideal para sistemas robustos.
            </p>
        <?php endif; ?>
    </div>

    <div class="row g-4 justify-content-center">
        <?php foreach ($configs as $key => $p):
            $n_placas = ceil($potencia_necessaria_kwp / ($p['painel_w'] / 1000));
            $custo_placas = $n_placas * $p['painel_preco'];

            $total_ongrid = $custo_placas + $p['inversor_ongrid'];
            $total_offgrid = $custo_placas + $p['inversor_offgrid'] + $p['controlador_mppt'] + ($p['bateria_preco'] * 4);

            $energia_util_wh = (4 * 12 * $p['bateria_ah']) * $p['profundidade_descarga'];
            $consumo_por_hora_w = ($consumo / 30 / 24) * 1000;
            $autonomia_horas = ($consumo_por_hora_w > 0) ? floor($energia_util_wh / $consumo_por_hora_w) : 0;

            $payback_meses = ($economia_mensal > 0) ? ceil($total_ongrid / $economia_mensal) : 0;
            $payback_anos = round($payback_meses / 12, 1);
            ?>

            <div class="col-lg-6">
                <div class="card card-solar h-100 <?= ($key == $kit_recomendado) ? 'selected-card' : '' ?>"
                    id="card-<?= $key ?>" data-preco-on="<?= $total_ongrid ?>" data-preco-off="<?= $total_offgrid ?>"
                    onclick="selecionarProjeto('<?= $key ?>')">

                    <div class="badge-pref">SUA ESCOLHA ATUAL</div>
                    <?php if ($key == $kit_recomendado): ?>
                        <div class="badge-recomendado"><i class="fa fa-star text-warning me-1"></i> Recomendado</div>
                    <?php endif; ?>

                    <div class="card-header text-center text-white py-4"
                        style="background: <?= $p['cor'] ?>; border-radius: 18px 18px 0 0;">
                        <h3 class="mb-0 fw-bold"><?= $p['titulo'] ?></h3>
                        <span>Tecnologia de <?= $p['painel_w'] ?>W</span>
                    </div>

                    <div class="card-body p-4">
                        <ul class="nav nav-pills mb-4 justify-content-center" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#on-<?= $key ?>"
                                    onclick="setTimeout(atualizarFormulario, 100)">ON-GRID</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#off-<?= $key ?>"
                                    onclick="setTimeout(atualizarFormulario, 100)">OFF-GRID</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="on-<?= $key ?>">
                                <div class="text-center mb-4">
                                    <h2 class="fw-bold text-dark">R$ <?= number_format($total_ongrid, 2, ',', '.') ?></h2>
                                    <span class="badge bg-light text-dark border"><i
                                            class="fa fa-calendar-check text-success me-1"></i> O sistema se paga em
                                        <?= $payback_anos ?> anos</span>
                                </div>
                                <div class="tech-item d-flex justify-content-between">
                                    <span><i class="fa fa-solar-panel text-primary me-2"></i><?= $n_placas ?>x Painéis
                                        <?= $p['painel_w'] ?>W</span>
                                    <strong>R$ <?= number_format($custo_placas, 2, ',', '.') ?></strong>
                                </div>
                                <div class="tech-item d-flex justify-content-between">
                                    <span><i class="fa fa-box text-primary me-2"></i>1x Inversor On-Grid</span>
                                    <strong>R$ <?= number_format($p['inversor_ongrid'], 2, ',', '.') ?></strong>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="off-<?= $key ?>">
                                <div class="text-center mb-4">
                                    <h2 class="fw-bold text-primary">R$ <?= number_format($total_offgrid, 2, ',', '.') ?>
                                    </h2>
                                    <span class="badge bg-light text-dark border"><i
                                            class="fa fa-clock text-warning me-1"></i> Autonomia: ~<?= $autonomia_horas ?>
                                        horas</span>
                                </div>
                                <div class="tech-item d-flex justify-content-between">
                                    <span><i class="fa fa-solar-panel text-warning me-2"></i><?= $n_placas ?>x Painéis
                                        <?= $p['painel_w'] ?>W</span>
                                    <strong>R$ <?= number_format($custo_placas, 2, ',', '.') ?></strong>
                                </div>
                                <div class="tech-item d-flex justify-content-between">
                                    <span><i class="fa fa-box text-warning me-2"></i>1x Inversor Off-Grid</span>
                                    <strong>R$ <?= number_format($p['inversor_offgrid'], 2, ',', '.') ?></strong>
                                </div>
                                <div class="tech-item d-flex justify-content-between">
                                    <span><i class="fa fa-microchip text-warning me-2"></i>1x C. de MPPT</span>
                                    <strong>R$ <?= number_format($p['controlador_mppt'], 2, ',', '.') ?></strong>
                                </div>
                                <div class="tech-item d-flex justify-content-between">
                                    <span><i class="fa fa-car-battery text-danger me-2"></i>4x Baterias</span>
                                    <strong class="text-danger">R$
                                        <?= number_format($p['bateria_preco'] * 4, 2, ',', '.') ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-5 pt-4 mb-5">
        <form action="calcular.php" method="POST" class="d-inline" id="formSalvar">
            <input type="hidden" name="acao" id="input_acao" value="salvar_no_banco">
            <input type="hidden" name="final_consumo" value="<?= $consumo ?>">
            <input type="hidden" name="final_cidade" value="<?= $cidade ?>">
            <input type="hidden" name="final_estado" value="<?= $estado ?>">
            <input type="hidden" name="final_cep" value="<?= $cep ?>">
            <input type="hidden" name="final_tipo_rede" value="<?= $tipo_rede ?>">
            <input type="hidden" name="final_sistema" id="input_sistema" value="ongrid">
            <input type="hidden" name="final_investimento" id="input_investimento" value="">

            <button type="submit" class="btn btn-warning btn-lg px-5 fw-bold shadow"
                onclick="document.getElementById('input_acao').value='salvar_no_banco';">
                <i class="fa fa-save me-2"></i>APENAS SALVAR
            </button>

            <button type="submit" class="btn btn-danger btn-lg px-5 ms-3 shadow fw-bold"
                onclick="document.getElementById('input_acao').value='gerar_pdf';">
                <i class="fa fa-file-pdf me-2"></i>SALVAR E GERAR PDF
            </button>

            <a href="tecnicos.php"
                class="btn btn-primary btn-lg px-4 ms-3 shadow fw-bold d-inline-flex align-items-center">
                <img src="../assets/img/icon_tec.png" alt="Ícone Técnicos" width="24" height="24" class="me-2"
                    style="object-fit: contain;">
                TÉCNICOS
            </a>
        </form>
    </div>

    <script>
        function selecionarProjeto(tipo) {
            document.querySelectorAll('.card-solar').forEach(card => card.classList.remove('selected-card'));
            document.getElementById('card-' + tipo).classList.add('selected-card');
            atualizarFormulario();
        }

        function atualizarFormulario() {
            let cardAtivo = document.querySelector('.card-solar.selected-card');
            if (!cardAtivo) return;

            let abaAtiva = cardAtivo.querySelector('.nav-link.active');
            let isOffGrid = abaAtiva.innerText.includes('OFF');

            let sistema = isOffGrid ? 'offgrid' : 'ongrid';
            let valor = isOffGrid ? cardAtivo.getAttribute('data-preco-off') : cardAtivo.getAttribute('data-preco-on');

            document.getElementById('input_sistema').value = sistema;
            document.getElementById('input_investimento').value = valor;
        }

        window.onload = atualizarFormulario;
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>