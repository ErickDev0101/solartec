<?php
session_start();
include("../config/conexao.php");

// Proteção de acesso
if (!isset($_SESSION['usuario_nivel']) || $_SESSION['usuario_nivel'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// 1. BUSCA DE DADOS PARA OS CONTADORES
$total_clientes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM usuarios WHERE nivel = 'cliente'"))['total'];
$total_tecnicos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM usuarios WHERE nivel = 'tecnico'"))['total'];
$total_projetos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM simulacoes"))['total'];
$projetos_mes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM simulacoes WHERE MONTH(data_simulacao) = MONTH(CURRENT_DATE())"))['total'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Solartec OS | Painel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@600;700&family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --solar-blue: #1e3a8a; --solar-yellow: #ffbc0d; --dark-navy: #0f172a; }
        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }

        .main-header {
            background: linear-gradient(135deg, var(--dark-navy) 0%, var(--solar-blue) 100%);
            padding: 2.5rem 0;
            border-bottom: 6px solid var(--solar-yellow);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .logo-img { height: 100px; filter: drop-shadow(0 0 8px rgba(255,255,255,0.3)); }
        
        .dashboard-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            border: none;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .dashboard-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        
        .icon-box {
            width: 60px; height: 60px;
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }
        
        .menu-item {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            color: var(--dark-navy);
            font-weight: 700;
            transition: 0.3s;
            border: 2px solid transparent;
        }
        .menu-item:hover {
            border-color: var(--solar-yellow);
            color: var(--solar-blue);
        }
        .menu-item i { font-size: 2.5rem; margin-bottom: 10px; display: block; color: var(--solar-blue); }
    </style>
</head>
<body>

<header class="main-header">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="header-brand d-flex align-items-center gap-4">
            <img src="../assets/img/logo.png" class="logo-img" alt="Solartec">
            <div>
                <h1 style="font-family: 'Rajdhani'; color: white; text-transform: uppercase; margin:0;">Solar<span style="color: var(--solar-yellow)">tec</span> OS</h1>
                <p class="text-white-50 m-0 fw-bold">CENTRAL DE COMANDO</p>
            </div>
        </div>
        <a href="../logout.php" class="btn btn-danger rounded-pill px-4 fw-bold">SAIR</a>
    </div>
</header>

<div class="container" style="margin-top: -40px;">
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="dashboard-card">
                <div>
                    <h6 class="text-muted text-uppercase mb-1">Clientes</h6>
                    <h2 class="fw-bold mb-0"><?php echo $total_clientes; ?></h2>
                </div>
                <div class="icon-box bg-primary text-white"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card">
                <div>
                    <h6 class="text-muted text-uppercase mb-1">Técnicos</h6>
                    <h2 class="fw-bold mb-0"><?php echo $total_tecnicos; ?></h2>
                </div>
                <div class="icon-box bg-success text-white"><i class="fas fa-tools"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card">
                <div>
                    <h6 class="text-muted text-uppercase mb-1">Total Projetos</h6>
                    <h2 class="fw-bold mb-0"><?php echo $total_projetos; ?></h2>
                </div>
                <div class="icon-box bg-warning text-dark"><i class="fas fa-solar-panel"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card">
                <div>
                    <h6 class="text-muted text-uppercase mb-1">Este Mês</h6>
                    <h2 class="fw-bold mb-0"><?php echo $projetos_mes; ?></h2>
                </div>
                <div class="icon-box bg-info text-white"><i class="fas fa-calendar-check"></i></div>
            </div>
        </div>
    </div>

    <h3 style="font-family: 'Rajdhani'; font-weight: 700; color: var(--solar-blue);" class="mb-4">GESTÃO DO SISTEMA</h3>
    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3">
            <a href="lista_clientes.php" class="menu-item shadow-sm d-block">
                <i class="fas fa-user-tie"></i>
                CLIENTES
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="lista_tecnicos.php" class="menu-item shadow-sm d-block">
                <i class="fas fa-user-gear"></i>
                TÉCNICOS
            </a>
    </div>
</div>

</body>
</html>