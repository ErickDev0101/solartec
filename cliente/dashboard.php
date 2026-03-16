<?php
session_start();
include("../config/conexao.php");

// Proteção de acesso
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_nivel'] !== 'cliente') {
    header("Location: ../login.php");
    exit();
}

// Tratamento do nome: Erick lauriano CRUZ -> Erick Lauriano Cruz
$nome_bruto = $_SESSION['usuario_nome'] ?? "Cliente";
$nome_formatado = mb_convert_case($nome_bruto, MB_CASE_TITLE, "UTF-8");

$usuario_id = $_SESSION['usuario_id'];

// Contador de projetos para o badge
$res_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM simulacoes WHERE usuario_id = $usuario_id");
$total_projetos = mysqli_fetch_assoc($res_count)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solartec | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@600;700&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { 
            --solar-blue: #1e3a8a; 
            --solar-yellow: #ffbc0d; 
            --dark-bg: #0f172a;
            --glass: rgba(255, 255, 255, 0.95);
        }

        body { 
            background: #f8fafc; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #1e293b;
        }

        /* Sidebar Moderna e Elegante */
        .sidebar { 
            width: 280px; 
            background: var(--solar-yellow); 
            min-height: 100vh; 
            position: fixed; 
            padding: 2rem 1rem;
            box-shadow: 10px 0 30px rgba(0,0,0,0.05);
        }

        .sidebar-logo img { 
            width: 70px; 
            filter: drop-shadow(0 4px 4px rgba(0,0,0,0.1));
            margin-bottom: 15px;
        }

        .sidebar-brand {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--solar-blue);
            text-transform: uppercase;
            letter-spacing: -1px;
            margin-bottom: 3rem;
            text-align: center;
        }

        .nav-link-custom { 
            color: var(--solar-blue); 
            font-weight: 700; 
            padding: 14px 20px; 
            border-radius: 12px;
            display: flex; 
            align-items: center; 
            text-decoration: none; 
            transition: 0.3s all ease;
            margin-bottom: 8px;
        }

        .nav-link-custom:hover, .nav-link-custom.active { 
            background: white; 
            color: var(--solar-blue);
            transform: translateX(5px);
        }

        .nav-link-custom i { width: 30px; font-size: 1.2rem; }

        /* Conteúdo Principal */
        .main-content { margin-left: 280px; padding: 3rem; }

        /* Card Hero Estilo Premium */
        .hero-banner { 
            background: linear-gradient(135deg, var(--dark-bg) 0%, var(--solar-blue) 100%); 
            border-radius: 24px; 
            padding: 4rem; 
            color: white;
            position: relative;
            overflow: hidden;
            border-bottom: 6px solid var(--solar-yellow);
            margin-bottom: 3rem;
        }

        .hero-banner h1 { 
            font-family: 'Rajdhani', sans-serif; 
            font-weight: 700; 
            font-size: 3rem; 
        }

        /* Action Cards Estilo Clean */
        .action-card { 
            background: white; 
            border-radius: 24px; 
            padding: 2.5rem; 
            text-align: center; 
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            border: 1px solid rgba(0,0,0,0.05); 
            text-decoration: none; 
            display: block; 
            color: inherit; 
            height: 100%;
        }

        .action-card:hover { 
            transform: translateY(-12px); 
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.1);
            border-color: var(--solar-yellow);
        }

        .icon-circle {
            width: 80px; height: 80px;
            background: #f1f5f9;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--solar-yellow);
            transition: 0.3s;
        }

        .action-card:hover .icon-circle {
            background: var(--solar-yellow);
            color: white;
        }

        .counter-badge {
            background: var(--solar-blue);
            color: white;
            padding: 2px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            margin-left: auto;
        }
    </style>
</head>
<body>

    <aside class="sidebar shadow">
        <div class="sidebar-logo text-center">
            <img src="../assets/img/logo.png" alt="Logo Solartec">
            <div class="sidebar-brand">Solar<span style="color: white">tec</span></div>
        </div>

        <nav class="mt-4">
            <a href="dashboard.php" class="nav-link-custom active"><i class="fa-solid fa-house-chimney"></i> Início</a>
            <a href="processa_cliente.php" class="nav-link-custom"><i class="fa-solid fa-bolt-lightning"></i> Nova Simulação</a>
            <a href="meus_projetos.php" class="nav-link-custom">
                <i class="fa-solid fa-file-invoice-dollar"></i> Projetos 
                <span class="counter-badge"><?= $total_projetos ?></span>
            </a>
            <a href="tecnicos.php" class="nav-link-custom"><i class="fa-solid fa-user-gear"></i> Técnicos</a>
            
            <div style="margin-top: 5rem;">
                <a href="../logout.php" class="nav-link-custom text-danger fw-bold"><i class="fa-solid fa-arrow-right-from-bracket"></i> Sair</a>
            </div>
        </nav>
    </aside>

    <main class="main-content">
        <header class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <p class="text-muted fw-bold mb-0">PAINEL DE CONTROLE</p>
                <h2 class="fw-800 m-0" style="color: var(--solar-blue); font-size: 2.2rem;">Olá, <?= htmlspecialchars($nome_formatado) ?></h2>
            </div>
            <div class="text-end d-none d-md-block">
                <span class="badge bg-success bg-opacity-10 text-success p-2 px-3 rounded-pill fw-bold">
                    <i class="fas fa-circle me-1 small"></i> SISTEMA OPERACIONAL
                </span>
            </div>
        </header>

        <section class="hero-banner shadow-lg">
            <div class="col-md-8">
                <h1>Sua energia, <br><span style="color: var(--solar-yellow)">suas regras.</span></h1>
                <p class="lead opacity-75 mt-3">Gerencie seu consumo e acompanhe a economia real gerada pelos seus projetos fotovoltaicos.</p>
            </div>
        </section>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="processa_cliente.php" class="action-card">
                    <div class="icon-circle"><i class="fa-solid fa-solar-panel"></i></div>
                    <h5 class="fw-bold">Nova Simulação</h5>
                    <p class="text-muted small">Descubra quanto você pode economizar por mês.</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="meus_projetos.php" class="action-card">
                    <div class="icon-circle" style="color: var(--solar-blue);"><i class="fa-solid fa-receipt"></i></div>
                    <h5 class="fw-bold">Meus Projetos</h5>
                    <p class="text-muted small">Acesse todos os seus orçamentos e arquivos PDF.</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="tecnicos.php" class="action-card">
                    <div class="icon-circle" style="color: #10b981;"><i class="fa-solid fa-helmet-safety"></i></div>
                    <h5 class="fw-bold">Rede Técnica</h5>
                    <p class="text-muted small">Encontre instaladores credenciados próximos a você.</p>
                </a>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>