<?php
session_start();
include("../config/conexao.php");

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID do projeto não informado.");
}

$id_projeto = intval($_GET['id']);
$usuario_id = $_SESSION['usuario_id'];

// 1. BUSCA O PROJETO NO BANCO
$query = "SELECT * FROM simulacoes WHERE id = $id_projeto AND usuario_id = '$usuario_id'";
$resultado = mysqli_query($conn, $query);

if (mysqli_num_rows($resultado) == 0) {
    die("Projeto não encontrado ou você não tem permissão para acessá-lo.");
}

$projeto = mysqli_fetch_assoc($resultado);
$consumo = $projeto['consumo_kwh'];
$sistema_tipo = $projeto['sistema_tipo']; // ongrid ou offgrid
$valor_salvo = $projeto['valor_estimado'];

// 2. RECUPERA A MATEMÁTICA E OS KITS (Igual ao calcular.php)
$irradiacao = 5.5; 
$perda_sistema = 0.80;
$consumo_diario = $consumo / 30;
$potencia_necessaria_kwp = $consumo_diario / ($irradiacao * $perda_sistema);

$economia_mensal = $consumo * 0.95; // Tarifa média
$economia_anual = $economia_mensal * 12;

$configs = [
    'economica' => [
        'titulo' => 'Kit Econômico', 'painel_w' => 450, 'painel_preco' => 480.00,
        'inversor_ongrid' => 2200.00, 'inversor_offgrid' => 2800.00, 'controlador_mppt' => 450.00,
        'bateria_nome' => 'Estacionária Chumbo-Ácido', 'bateria_preco' => 850.00, 'bateria_vida' => '2 a 4 anos',
        'bateria_ah' => 150, 'profundidade_descarga' => 0.5
    ],
    'premium' => [
        'titulo' => 'Kit Premium', 'painel_w' => 600, 'painel_preco' => 790.00,
        'inversor_ongrid' => 4500.00, 'inversor_offgrid' => 6200.00, 'controlador_mppt' => 1100.00,
        'bateria_nome' => 'Lítio (LiFePO4)', 'bateria_preco' => 3800.00, 'bateria_vida' => '10 a 15 anos',
        'bateria_ah' => 100, 'profundidade_descarga' => 0.9
    ]
];

// 3. DESCOBRE QUAL KIT O CLIENTE SALVOU BASEADO NO VALOR
$kit_escolhido = null;
$n_placas_final = 0;
$autonomia_horas = 0;

foreach ($configs as $key => $p) {
    $n_placas = ceil($potencia_necessaria_kwp / ($p['painel_w']/1000));
    $custo_placas = $n_placas * $p['painel_preco'];
    
    $total_ongrid = $custo_placas + $p['inversor_ongrid'];
    $total_offgrid = $custo_placas + $p['inversor_offgrid'] + $p['controlador_mppt'] + ($p['bateria_preco'] * 4);
    
    // Tolerância de 1 real no float para garantir o match
    if (abs($total_ongrid - $valor_salvo) < 1 || abs($total_offgrid - $valor_salvo) < 1) {
        $kit_escolhido = $p;
        $n_placas_final = $n_placas;
        
        // Autonomia
        $energia_util_wh = (4 * 12 * $p['bateria_ah']) * $p['profundidade_descarga'];
        $consumo_por_hora_w = ($consumo / 30 / 24) * 1000;
        $autonomia_horas = ($consumo_por_hora_w > 0) ? floor($energia_util_wh / $consumo_por_hora_w) : 0;
        break;
    }
}

// Se por algum motivo não der match, assume o econômico como fallback
if (!$kit_escolhido) { $kit_escolhido = $configs['economica']; $n_placas_final = ceil($potencia_necessaria_kwp / (450/1000)); }

$potencia_total_sistema = ($n_placas_final * $kit_escolhido['painel_w']) / 1000;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Projeto Técnico - Solartec #<?= $id_projeto ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        /* CONFIGURAÇÃO DA FOLHA A4 PARA O PDF */
        @page { size: A4; margin: 0; }
        body { margin: 0; padding: 0; font-family: 'Montserrat', sans-serif; background: #fff; color: #333; }
        .page { width: 210mm; min-height: 297mm; padding: 20mm; margin: auto; position: relative; box-sizing: border-box; background: white; }
        
        /* MARCA D'ÁGUA */
        .watermark { position: absolute; top: 40%; left: 50%; transform: translate(-50%, -50%) rotate(-30deg); font-size: 120px; font-weight: 800; color: rgba(30, 58, 138, 0.05); z-index: 0; white-space: nowrap; pointer-events: none; }

        /* CABEÇALHO E LOGO */
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #ffbc0d; padding-bottom: 20px; margin-bottom: 30px; position: relative; z-index: 1; }
        .logo-box { color: #1e3a8a; font-size: 28px; font-weight: 800; }
        .logo-box span { color: #ffbc0d; }
        .doc-info { text-align: right; font-size: 12px; color: #666; }
        
        /* BLOCOS DE INFORMAÇÃO */
        .section-title { background: #1e3a8a; color: #fff; padding: 8px 15px; font-size: 14px; font-weight: 600; text-transform: uppercase; margin-top: 30px; margin-bottom: 15px; border-radius: 4px; position: relative; z-index: 1; }
        
        /* TABELAS */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 13px; position: relative; z-index: 1; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f4f7f6; color: #1e3a8a; font-weight: 600; }
        .td-highlight { background: #fffbeb; font-weight: bold; color: #1e3a8a; }

        /* DESTAQUE FINANCEIRO */
        .financial-box { border: 2px solid #1e3a8a; border-radius: 8px; padding: 15px; text-align: center; margin-bottom: 20px; position: relative; z-index: 1; }
        .financial-box h2 { margin: 0; color: #1e3a8a; font-size: 24px; }
        .financial-box p { margin: 5px 0 0 0; color: #666; font-size: 14px; }

        /* RODAPÉ */
        .footer { position: absolute; bottom: 20mm; left: 20mm; right: 20mm; border-top: 1px solid #ddd; padding-top: 10px; font-size: 10px; text-align: center; color: #888; }
        
        /* ESCONDER BOTÃO NA IMPRESSÃO */
        @media print { .no-print { display: none; } }
        .btn-print { display: block; width: 200px; margin: 20px auto; padding: 15px; text-align: center; background: #ffbc0d; color: #000; text-decoration: none; font-weight: bold; border-radius: 30px; }
    </style>
</head>
<body>

    <a href="#" onclick="window.print(); return false;" class="btn-print no-print">🖨️ Salvar como PDF</a>

    <div class="page">
        <div class="watermark">SOLARTEC</div>

        <div class="header">
            <div class="logo-box">SOLARTEC <span>ENGENHARIA</span></div>
            <div class="doc-info">
                <strong>Proposta Técnica Comercial</strong><br>
                Projeto ID: #<?= str_pad($projeto['id'], 5, '0', STR_PAD_LEFT) ?><br>
                Data: <?= date('d/m/Y', strtotime($projeto['data_simulacao'])) ?><br>
                Local: <?= mb_strtoupper($projeto['cidade']) ?> - <?= mb_strtoupper($projeto['estado']) ?>
            </div>
        </div>

        <div class="section-title">Resumo do Dimensionamento</div>
        <table>
            <tr>
                <th>Plano Escolhido</th>
                <td class="td-highlight"><?= mb_strtoupper($kit_escolhido['titulo']) ?> (<?= mb_strtoupper($sistema_tipo) ?>)</td>
                <th>Consumo Mensal</th>
                <td><?= $consumo ?> kWh</td>
            </tr>
            <tr>
                <th>Potência do Sistema</th>
                <td><?= number_format($potencia_total_sistema, 2, ',', '.') ?> kWp</td>
                <th>Geração Estimada</th>
                <td>~<?= $consumo ?> kWh/mês</td>
            </tr>
        </table>

        <div class="financial-box">
            <h2>R$ <?= number_format($valor_salvo, 2, ',', '.') ?></h2>
            <p>Investimento Total Estimado (Equipamentos)</p>
        </div>

        <table>
            <tr>
                <th>Economia Mensal Estimada</th>
                <td style="color: green; font-weight: bold;">R$ <?= number_format($economia_mensal, 2, ',', '.') ?></td>
                <th>Economia em 1 Ano</th>
                <td style="color: green; font-weight: bold;">R$ <?= number_format($economia_anual, 2, ',', '.') ?></td>
            </tr>
            <?php if ($sistema_tipo == 'offgrid'): ?>
            <tr>
                <th>Autonomia do Banco de Baterias</th>
                <td colspan="3" class="td-highlight">~<?= $autonomia_horas ?> horas (Casa mantida exclusivamente pela bateria sem sol)</td>
            </tr>
            <?php endif; ?>
        </table>

        <div class="section-title">Lista de Materiais e Componentes</div>
        <table>
            <thead>
                <tr>
                    <th>Qtd</th>
                    <th>Descrição do Equipamento</th>
                    <th>Garantia Est.</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= $n_placas_final ?> un</td>
                    <td><strong>Módulo Solar Fotovoltaico <?= $kit_escolhido['painel_w'] ?>W</strong> - Monocristalino Alta Eficiência</td>
                    <td>12 Anos</td>
                </tr>
                <tr>
                    <td>01 un</td>
                    <td><strong>Inversor <?= $sistema_tipo == 'ongrid' ? 'On-Grid String' : 'Off-Grid Senoidal Pura' ?></strong></td>
                    <td>5 Anos</td>
                </tr>
                
                <?php if ($sistema_tipo == 'offgrid'): ?>
                <tr>
                    <td>01 un</td>
                    <td><strong>Controlador de Carga MPPT</strong> - Otimizador de carregamento</td>
                    <td>1 Ano</td>
                </tr>
                <tr>
                    <td>04 un</td>
                    <td><strong>Bateria <?= $kit_escolhido['bateria_nome'] ?> <?= $kit_escolhido['bateria_ah'] ?>Ah</strong> (12V)</td>
                    <td><?= $kit_escolhido['bateria_vida'] ?></td>
                </tr>
                <?php endif; ?>

                <tr>
                    <td>01 kit</td>
                    <td><strong>Estrutura de Fixação em Alumínio</strong> (Trilhos, Grampos e Ganchos p/ Telhado)</td>
                    <td>10 Anos</td>
                </tr>
                <tr>
                    <td>01 un</td>
                    <td><strong>String Box / Quadro de Proteção (CC/CA)</strong> (Disjuntores e DPS anti-surto)</td>
                    <td>1 Ano</td>
                </tr>
                <tr>
                    <td>50 mts</td>
                    <td><strong>Cabeamento Solar Especial 4mm/6mm</strong> (Com proteção UV dupla isolação)</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>01 kit</td>
                    <td><strong>Conectores MC4</strong> (Padrão internacional IP67)</td>
                    <td>-</td>
                </tr>
            </tbody>
        </table>

        <div class="section-title">Informações Técnicas Adicionais</div>
        <p style="font-size: 12px; line-height: 1.6; text-align: justify;">
            <strong>1. Homologação (Apenas On-Grid):</strong> Projetos conectados à rede requerem projeto elétrico assinado por engenheiro e aprovação da concessionária local (ART). As taxas de homologação não estão inclusas neste orçamento de equipamentos.<br>
            <strong>2. Radiação Solar:</strong> Os cálculos consideram uma média de <?= $irradiacao ?> horas de sol pleno (HSP) e índice de perdas de 20% (sujeira, temperatura, cabos).<br>
            <strong>3. Validade:</strong> Esta simulação técnica tem caráter estimativo e os valores dos equipamentos podem sofrer alterações conforme cotação do dólar e disponibilidade em estoque.<br>
            <strong>4. Instalação:</strong> O valor apresentado contempla os <strong>equipamentos e materiais</strong>. O custo de mão de obra de instalação especializada deve ser orçado à parte com nossos técnicos integradores.
        </p>

        <div class="footer">
            Documento gerado eletronicamente pelo sistema Solartec Engenharia.<br>
            Este relatório é de uso exclusivo do cliente portador e sua validade é estimada em 15 dias.
        </div>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 800); // Aguarda menos de 1 seg e chama a tela de PDF do celular/PC
        }
    </script>
</body>
</html>