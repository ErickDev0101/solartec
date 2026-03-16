<?php
session_start();

// 1. Verifica login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

// 2. Tenta incluir o arquivo de tarifas
if (file_exists("tarifas.php")) {
    include("tarifas.php");
} else {
    include("../config/tarifas.php");
}

$tarifasJson = json_encode(isset($tarifas_estados) ? $tarifas_estados : []);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Simulação Solar | Solartec</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="dashboard-body">

    <div class="d-flex">
        <aside
            style="width: 160px; background-color: #ffbc0d; min-height: 100vh; position: fixed; padding-top: 20px; text-align: center; z-index: 1000;">
            <div style="margin-bottom: 40px; padding: 0 10px;">
                <h2 style="color: #1e3a8a; font-size: 24px; font-weight: 800; margin-bottom: 0;">SOLAR<span
                        style="color: #ffffff;">TEC</span></h2>
                <p
                    style="font-size: 10px; color: #1e3a8a; text-transform: uppercase; letter-spacing: 1px; margin: 0; font-weight: bold;">
                    Energia Solar</p>
            </div>
            <a href="/solar_system/cliente/dashboard.php" class="text-dark text-decoration-none fw-bold">
                <i class="fa fa-arrow-left d-block mb-1"></i> Voltar
            </a>
        </aside>

        <main style="margin-left: 160px; width: 100%; padding: 40px;">
            <div class="container">
                <div class="card card-simulacao p-5 mx-auto"
                    style="max-width: 900px; background: white; border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="text-center mb-5">
                        <i class="fa fa-solar-panel text-warning display-4 mb-3"></i>
                        <h2 class="text-primary fw-bold">Nova Simulação Solar</h2>
                        <p class="text-muted">Preencha os dados de localização e técnicos para calcular.</p>
                    </div>

                    <form action="revisar_cliente.php" method="POST" class="row g-4">
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-secondary">CEP</label>
                            <input type="text" name="cep" id="cep" class="form-control" placeholder="00000-000"
                                maxlength="9" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-secondary">Rua/Logradouro</label>
                            <input type="text" name="rua" id="rua" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary">Bairro</label>
                            <input type="text" name="bairro" id="bairro" class="form-control" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold text-secondary">Cidade</label>
                            <input type="text" name="cidade" id="cidade" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-secondary">UF</label>
                            <input type="text" name="estado" id="estado" class="form-control text-center fw-bold"
                                readonly style="background-color: #e9ecef;">
                        </div>

                        <div class="col-12">
                            <hr class="text-muted my-2">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Consumo (kWh/mês)</label>
                            <input type="text" name="consumo" id="consumo" class="form-control form-control-lg"
                                placeholder="0,00" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="tipo_rede" class="form-label fw-bold">
                                <i class="fa fa-bolt text-warning me-1"></i> Qual o tipo da sua ligação elétrica?
                            </label>
                            <select name="tipo_rede" id="tipo_rede" class="form-select border-primary shadow-sm"
                                required>
                                <option value="" disabled selected>Selecione uma opção...</option>
                                <option value="monofasico">Monofásica (110V/220V - 2 Fios)</option>
                                <option value="bifasico">Bifásica (220V/380V - 3 Fios)</option>
                                <option value="trifasico">Trifásica (220V/380V - 4 Fios)</option>
                            </select>
                            <small class="text-muted">Isso nos ajuda a calcular a taxa mínima exata da sua concessionária .</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Tarifa (R$)</label>
                            <input type="text" name="tarifa" id="tarifa" class="form-control form-control-lg"
                                placeholder="0,00" required>

                            <div id="dica-tarifa" class="alert alert-info py-2 mt-2 border-0"
                                style="display:none; font-size: 0.8rem;">
                                <i class="fa fa-info-circle me-1"></i> Sugerimos a tarifa de <strong><span
                                        id="uf-nome"></span></strong>.
                                Verifique sua conta ou consulte no <a
                                    href="https://www.gov.br/aneel/pt-br/assuntos/tarifas" target="_blank"
                                    class="fw-bold text-decoration-none" style="color: #1e3a8a;">site da
                                    ANEEL <i class="fa fa-external-link-alt small"></i></a>.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Área disponível (m²)</label>
                            <input type="number" step="0.1" name="area_disponivel" id="area_disponivel"
                                class="form-control form-control-lg" placeholder="Ex: 30" required>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="area_nao_sei" name="area_nao_sei">
                                <label class="form-check-label text-muted small" for="area_nao_sei">Não sei a área
                                    exata</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Orientação do Telhado</label>
                            <select name="orientacao" class="form-select form-select-lg">
                                <option value="norte">Norte (Ideal)</option>
                                <option value="leste">Leste</option>
                                <option value="oeste">Oeste</option>
                                <option value="sul">Sul</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <label class="form-label fw-bold text-secondary d-block text-center mb-3">Ambiente muito
                                    quente?</label>
                                <div class="d-flex justify-content-center gap-4">
                                    <div class="form-check"><input class="form-check-input" type="radio" name="quente"
                                            id="qSim" value="sim"><label class="form-check-label" for="qSim">Sim</label>
                                    </div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="quente"
                                            id="qNao" value="nao" checked><label class="form-check-label"
                                            for="qNao">Não</label></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <label class="form-label fw-bold text-secondary d-block text-center mb-3">Muita
                                    poeira/sujeira?</label>
                                <div class="d-flex justify-content-center gap-4">
                                    <div class="form-check"><input class="form-check-input" type="radio" name="poeira"
                                            id="pSim" value="sim"><label class="form-check-label" for="pSim">Sim</label>
                                    </div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="poeira"
                                            id="pNao" value="nao" checked><label class="form-check-label"
                                            for="pNao">Não</label></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-5 text-center">
                            <button type="submit" class="btn btn-warning w-100 btn-lg fw-bold py-3 shadow-sm">
                                <i class="fa fa-calculator me-2"></i> CALCULAR SISTEMA IDEAL
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        const listaTarifas = <?= $tarifasJson ?>;
        const campoCep = document.getElementById('cep');
        const campoTarifa = document.getElementById('tarifa');
        const campoConsumo = document.getElementById('consumo'); // Novo campo
        const campoArea = document.getElementById('area_disponivel');
        const checkAreaNaoSei = document.getElementById('area_nao_sei');

        // FUNÇÃO REUTILIZÁVEL PARA MÁSCARA DECIMAL (XX,XX)
        function mascaraDecimal(input) {
            input.addEventListener('input', function (e) {
                let v = e.target.value.replace(/\D/g, '');
                v = (v / 100).toFixed(2) + '';
                v = v.replace(".", ",");
                e.target.value = v;
            });
        }

        // Aplicando a função nos dois campos
        mascaraDecimal(campoTarifa);
        mascaraDecimal(campoConsumo);

        // MÁSCARA CEP
        campoCep.addEventListener('input', function (e) {
            let v = e.target.value.replace(/\D/g, '');
            if (v.length > 5) v = v.substring(0, 5) + '-' + v.substring(5, 8);
            e.target.value = v;
        });

        // LÓGICA DO "NÃO SEI" ÁREA
        checkAreaNaoSei.addEventListener('change', function () {
            if (this.checked) {
                campoArea.value = "";
                campoArea.disabled = true;
                campoArea.required = false;
                campoArea.placeholder = "Será verificado";
            } else {
                campoArea.disabled = false;
                campoArea.required = true;
                campoArea.placeholder = "Ex: 30";
            }
        });

        // BUSCA CEP
        campoCep.addEventListener('blur', function () {
            let cep = this.value.replace(/\D/g, '');
            if (cep.length === 8) {
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(res => res.json())
                    .then(dados => {
                        if (!dados.erro) {
                            document.getElementById('rua').value = dados.logradouro;
                            document.getElementById('bairro').value = dados.bairro;
                            document.getElementById('cidade').value = dados.localidade;
                            document.getElementById('estado').value = dados.uf;

                            if (listaTarifas[dados.uf]) {
                                let vSugerido = listaTarifas[dados.uf].toFixed(2).replace(".", ",");
                                campoTarifa.value = vSugerido;
                                document.getElementById('uf-nome').innerText = "R$ " + vSugerido + " (" + dados.uf + ")";
                                document.getElementById('dica-tarifa').style.display = 'block';
                            }
                        }
                    });
            }
        });

        // LIMPEZA ANTES DE ENVIAR (Converte vírgula para ponto para o PHP)
        document.querySelector('form').addEventListener('submit', function () {
            campoTarifa.value = campoTarifa.value.replace(',', '.');
            campoConsumo.value = campoConsumo.value.replace(',', '.'); // Converte consumo também

            if (checkAreaNaoSei.checked) {
                campoArea.disabled = false;
                campoArea.value = "0";
            }
        });
    </script>
</body>

</html>