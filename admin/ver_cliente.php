<?php
session_start();
include("../config/conexao.php");

// Proteção de acesso para Admin
if (!isset($_SESSION['usuario_nivel']) || $_SESSION['usuario_nivel'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Pega o ID do cliente via URL
if (!isset($_GET['id'])) {
    header("Location: lista_clientes.php");
    exit();
}

$id_cliente = intval($_GET['id']);

// 1. Busca dados básicos do cliente
$query_user = "SELECT * FROM usuarios WHERE id = $id_cliente AND nivel = 'cliente'";
$res_user = mysqli_query($conn, $query_user);
$cliente = mysqli_fetch_assoc($res_user);

if (!$cliente) {
    die("Cliente não encontrado ou acesso negado.");
}

// 2. Busca o histórico de simulações/projetos deste cliente
$query_sim = "SELECT * FROM simulacoes WHERE usuario_id = $id_cliente ORDER BY id DESC";
$res_sim = mysqli_query($conn, $query_sim);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solartec OS | Detalhes do Cliente</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@600;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root { 
            --solar-blue: #1e3a8a; 
            --solar-yellow: #ffbc0d; 
            --dark-navy: #0f172a; 
            --bg-light: #f1f5f9;
        }

        body { 
            background-color: var(--bg-light); 
            font-family: 'Inter', sans-serif; 
            color: var(--dark-navy);
        }

        /* Header Premium com Logo Grande */
        .main-header {
            background: linear-gradient(135deg, var(--dark-navy) 0%, var(--solar-blue) 100%);
            padding: 2.5rem 0;
            border-bottom: 6px solid var(--solar-yellow);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .logo-img { 
            height: 100px; 
            filter: drop-shadow(0 0 8px rgba(255,255,255,0.3)); 
        }
        .header-brand h1 { 
            font-family: 'Rajdhani', sans-serif; 
            font-weight: 700; 
            color: white; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            margin: 0; 
        }

        /* Card de Conteúdo Estilo "Floating" */
        .content-card {
            background: white;
            border-radius: 20px;
            margin-top: -50px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border: 1px solid rgba(0,0,0,0.05);
        }

        /* Labels e Valores */
        .info-group { margin-bottom: 1.5rem; }
        .info-label { 
            display: block; 
            font-size: 0.7rem; 
            text-transform: uppercase; 
            font-weight: 800; 
            color: #94a3b8; 
            letter-spacing: 1px;
        }
        .info-value { 
            font-size: 1.1rem; 
            font-weight: 600; 
            color: var(--dark-navy); 
        }

        /* Lista de Simulações */
        .sim-item {
            background: #f8fafc;
            border-left: 5px solid var(--solar-yellow);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            transition: transform 0.2s;
        }
        .sim-item:hover {
            transform: translateX(5px);
            background: #f1f5f9;
        }

        .btn-pdf {
            background-color: #ef4444;
            color: white;
            font-weight: 700;
            border-radius: 8px;
            padding: 10px 20px;
            transition: 0.3s;
            border: none;
        }
        .btn-pdf:hover {
            background-color: #dc2626;
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .section-title {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            color: var(--solar-blue);
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

<header class="main-header">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="header-brand d-flex align-items-center gap-4">
            <img src="../assets/img/logo.png" class="logo-img" alt="Solartec">
            <div>
                <h1>Solar<span style="color: var(--solar-yellow)">tec</span> OS</h1>
                <p class="text-white-50 m-0 fw-bold">PERFIL DETALHADO DO CLIENTE</p>
            </div>
        </div>
        <a href="lista_clientes.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">
            <i class="fas fa-arrow-left me-2"></i> VOLTAR
        </a>
    </div>
</header>

<div class="container mb-5">
    <div class="content-card">
        
        <div class="row mb-5">
            <div class="col-12">
                <h3 class="section-title">Informações do Cliente</h3>
            </div>
            <div class="col-md-4 info-group">
                <span class="info-label">Nome Completo</span>
                <span class="info-value text-uppercase"><?php echo htmlspecialchars($cliente['nome_completo']); ?></span>
            </div>
            <div class="col-md-4 info-group">
                <span class="info-label">E-mail de Contato</span>
                <span class="info-value"><?php echo htmlspecialchars($cliente['email']); ?></span>
            </div>
            <div class="col-md-4 info-group">
                <span class="info-label">Membro desde</span>
                <span class="info-value"><?php echo date('d/m/Y', strtotime($cliente['data_cadastro'])); ?></span>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <h3 class="section-title">Histórico de Projetos / PDFs</h3>
            </div>
            <div class="col-12">
                <?php if(mysqli_num_rows($res_sim) > 0): ?>
                    <?php while($sim = mysqli_fetch_assoc($res_sim)): ?>
                        <div class="sim-item shadow-sm border">
                            <div class="row align-items-center text-center text-md-start">
                                <div class="col-md-2 mb-3 mb-md-0">
                                    <span class="info-label">Data</span>
                                    <span class="fw-bold"><?php echo date('d/m/Y', strtotime($sim['data_simulacao'] ?? 'now')); ?></span>
                                </div>
                                <div class="col-md-3 mb-3 mb-md-0">
                                    <span class="info-label">Consumo</span>
                                    <span class="fw-bold text-primary"><?php echo $sim['consumo_kwh'] ?? '0'; ?> kWh/mês</span>
                                </div>
                                <div class="col-md-3 mb-3 mb-md-0">
                                    <span class="info-label">Localização</span>
                                    <span class="fw-bold"><?php echo ($sim['cidade'] ?? 'N/A') . " / " . ($sim['estado'] ?? 'N/A'); ?></span>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <?php if(!empty($sim['pdf_path'])): ?>
                                        <a href="../uploads/pdfs/<?php echo $sim['pdf_path']; ?>" target="_blank" class="btn btn-pdf">
                                            <i class="fas fa-file-pdf me-2"></i> VER PROPOSTA PDF
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-secondary disabled">
                                            <i class="fas fa-times-circle me-1"></i> PDF NÃO GERADO
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center py-5 bg-light rounded-4">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <p class="text-muted fw-bold">Este cliente ainda não salvou nenhuma simulação de projeto.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>