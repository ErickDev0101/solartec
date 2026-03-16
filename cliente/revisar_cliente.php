<?php
session_start();
include("../config/conexao.php");

// Recebe os dados do formulário (POST)
// Se não houver POST (acesso direto), redireciona ou trata o erro
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Dados não recebidos. Por favor, preencha o formulário de simulação.");
}

$dados = $_POST;

// Lógica para a Tarifa de Pernambuco (PE) ou Estimativa
$uf = $dados['estado'] ?? 'PE';
$tarifa_estimada = ($uf == 'PE') ? "0,82" : ($dados['tarifa'] ?? '0,00');

// Lógica para a Área
$area_marcada_nao_sei = isset($dados['area_nao_sei']);
$area_valor = $area_marcada_nao_sei ? 0 : ($dados['area_disponivel'] ?? 0);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revisar Dados | Solartec</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard-body" style="background: #f4f7f6;">

    <div class="container py-5">
        <div class="card shadow border-0 p-5 mx-auto" style="max-width: 850px; border-radius: 20px;">
            <div class="text-center mb-4">
                <h2 class="text-primary fw-bold"><i class="fa fa-clipboard-check me-2"></i>Revisar Dados</h2>
                <p class="text-muted">Confirme as informações antes de gerar o cálculo técnico.</p>
            </div>

            <form action="calcular.php" method="POST" class="row g-4">
                
                <div class="col-md-3">
                    <label class="form-label fw-bold">CEP</label>
                    <input type="text" name="cep" class="form-control" value="<?= $dados['cep'] ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Rua</label>
                    <input type="text" name="rua" class="form-control" value="<?= $dados['rua'] ?>" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">UF</label>
                    <input type="text" name="estado" class="form-control text-center fw-bold" value="<?= $uf ?>" readonly>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-bold">Bairro</label>
                    <input type="text" name="bairro" class="form-control" value="<?= $dados['bairro'] ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Cidade</label>
                    <input type="text" name="cidade" class="form-control" value="<?= $dados['cidade'] ?>" readonly>
                </div>

                <div class="col-12"><hr class="text-muted"></div>

                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary">Consumo Mensal (kWh)</label>
                    <div class="input-group">
                        <input type="text" name="consumo_mensal" id="consumo_rev" class="form-control form-control-lg" 
                               value="<?= $dados['consumo'] ?>" required>
                        <span class="input-group-text">kWh</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary">Tarifa Atual (R$)</label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="text" name="tarifa_aplicada" id="tarifa_rev" class="form-control form-control-lg" 
                               value="<?= $tarifa_estimada ?>" required>
                    </div>
                    <small class="text-info"><i class="fa fa-info-circle"></i> Estimativa baseada em <?= $uf ?>.</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary">Área Disponível (m²)</label>
                    <input type="text" name="area_disponivel" class="form-control" 
                           value="<?= $area_marcada_nao_sei ? '0,00' : $dados['area_disponivel'] ?>" 
                           <?= $area_marcada_nao_sei ? 'readonly' : '' ?>>
                    <?php if($area_marcada_nao_sei): ?>
                        <small class="text-danger fw-bold">Área a confirmar no local.</small>
                        <input type="hidden" name="area_nao_sei" value="1">
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary">Orientação</label>
                    <select name="orientacao" class="form-select">
                        <option value="norte" <?= ($dados['orientacao'] == 'norte') ? 'selected' : '' ?>>Norte (Ideal)</option>
                        <option value="leste" <?= ($dados['orientacao'] == 'leste') ? 'selected' : '' ?>>Leste</option>
                        <option value="oeste" <?= ($dados['orientacao'] == 'oeste') ? 'selected' : '' ?>>Oeste</option>
                        <option value="sul" <?= ($dados['orientacao'] == 'sul') ? 'selected' : '' ?>>Sul</option>
                    </select>
                </div>

                <input type="hidden" name="ambiente_quente" value="<?= $dados['quente'] ?>">
                <input type="hidden" name="poeira_sujeira" value="<?= $dados['poeira'] ?>">

                <div class="col-12 mt-5">
                    <button type="submit" class="btn btn-warning w-100 btn-lg fw-bold shadow-sm py-3">
                        <i class="fa fa-calculator me-2"></i> GERAR PROPOSTA FINAL
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Função para manter a máscara ao editar na revisão
        function aplicarMascara(id) {
            const campo = document.getElementById(id);
            campo.addEventListener('input', function(e) {
                let v = e.target.value.replace(/\D/g, '');
                v = (v / 100).toFixed(2).replace(".", ",");
                e.target.value = v;
            });
        }
        aplicarMascara('consumo_rev');
        aplicarMascara('tarifa_rev');
    </script>
</body>
</html>