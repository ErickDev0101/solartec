<?php
session_start();
include("../config/conexao.php");

// Proteção de acesso
if (!isset($_SESSION['usuario_nivel']) || $_SESSION['usuario_nivel'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Lógica de processamento e filtros (igual à sua anterior para manter funcional)
$status_filtro = $_GET['status'] ?? 'todos';
if ($status_filtro === 'ativo') { $sql = "SELECT * FROM trabalhe_conosco WHERE aprovado = 1 ORDER BY nome ASC"; }
elseif ($status_filtro === 'pendente') { $sql = "SELECT * FROM trabalhe_conosco WHERE aprovado = 0 ORDER BY id DESC"; }
else { $sql = "SELECT * FROM trabalhe_conosco ORDER BY aprovado ASC, id DESC"; }
$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solartec OS | Engenharia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-dark: #111827; /* Fundo mais escuro para contraste */
            --primary-light: #1e3a8a;
            --accent-yellow: #ffbc0d;
            --tech-gray: #f1f5f9;
        }

        body { 
            background: var(--tech-gray); 
            font-family: 'Inter', sans-serif;
            color: #1f2937;
        }

        /* NAVBAR SÓLIDA E PROFISSIONAL */
        .navbar-admin {
            background-color: var(--primary-dark);
            padding: 1rem 0;
            border-bottom: 5px solid var(--accent-yellow);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .logo-main {
            height: 60px; /* Aumentada para visibilidade */
            width: auto;
            margin-right: 15px;
            /* Inverte a logo para branco e amarelo no fundo escuro */
            filter: brightness(0) invert(1) drop-shadow(0 2px 4px rgba(255,255,255,0.3));
        }

        .system-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        /* HEADER DE PÁGINA COM PERSONALIDADE */
        .page-header-box {
            background: white;
            padding: 30px;
            border-radius: 20px;
            margin-top: 30px;
            border-left: 10px solid var(--accent-yellow);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .page-title {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--primary-light);
            margin: 0;
            letter-spacing: 1.5px;
        }

        /* LIST CARD: O CORAÇÃO DO NOVO DESIGN */
        .tech-list-item {
            background: rgba(255, 255, 255, 0.8); /* Fundo translúcido */
            backdrop-filter: blur(10px); /* Efeito de desfoque (Glass) */
            border-radius: 15px;
            border: 1px solid rgba(30, 58, 138, 0.1);
            margin-bottom: 12px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .tech-list-item:hover {
            transform: translateX(10px);
            background: white;
            box-shadow: 0 10px 30px rgba(30, 58, 138, 0.1);
            border-left: 8px solid var(--primary-light);
        }

        .icon-box {
            width: 55px;
            height: 55px;
            background: #e0e7ff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: var(--primary-light);
        }

        /* BOTÕES E BADGES DE ENGENHARIA */
        .btn-solar-pdf {
            background: var(--accent-yellow);
            color: var(--primary-dark);
            border: none;
            font-weight: 700;
            font-size: 0.8rem;
            border-radius: 8px;
            text-transform: uppercase;
            padding: 8px 18px;
        }

        .btn-solar-pdf:hover {
            background: #e5a900;
            transform: scale(1.05);
        }

        .status-badge-solar {
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .badge-active {
            background: #dcfce7;
            color: #166534;
            box-shadow: 0 0 10px rgba(34, 197, 94, 0.15);
        }
    </style>
</head>
<body>

<nav class="navbar-admin text-white">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <img src="../assets/img/logo.png" class="logo-main" alt="SolarTec OS">
            <h4 class="system-title">SOLAR<span style="color: var(--accent-yellow)">TEC</span> OS</h4>
        </div>
        <a href="dashboard_admin.php" class="btn btn-outline-light btn-sm rounded-pill px-4">
            <i class="fas fa-th-large me-2"></i>DASHBOARD
        </a>
    </div>
</nav>

<div class="container">
    <div class="page-header-box d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title fs-1">Corpo Técnico Engenharia</h2>
            <p class="text-muted mb-0 small text-uppercase">Gestão Centralizada de Especialistas Solartec</p>
        </div>
        <div class="btn-group rounded-pill overflow-hidden shadow-sm">
            <a href="?status=todos" class="btn btn-sm px-4 <?php echo $status_filtro == 'todos' ? 'btn-primary' : 'btn-light'; ?>">TODOS</a>
            <a href="?status=pendente" class="btn btn-sm px-4 <?php echo $status_filtro == 'pendente' ? 'btn-primary' : 'btn-light'; ?>">PENDENTES</a>
        </div>
    </div>

    <div class="row">
        <?php while($tec = mysqli_fetch_assoc($res)): ?>
        <div class="col-12">
            <div class="tech-list-item p-3 shadow-sm">
                <div class="row align-items-center">
                    <div class="col-md-1 d-none d-md-block">
                        <div class="icon-box">
                            <i class="fas fa-microchip"></i>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <h6 class="mb-0 fw-bold text-uppercase text-dark"><?php echo htmlspecialchars($tec['nome']); ?></h6>
                        <small class="text-muted fw-bold"><?php echo htmlspecialchars($tec['especialidade']); ?></small>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block text-uppercase" style="font-size: 0.6rem;">Status de Credenciamento</small>
                        <?php if($tec['aprovado']): ?>
                            <span class="status-badge-solar badge-active">
                                <i class="fas fa-check-circle me-1"></i> CREDENCIADO
                            </span>
                        <?php else: ?>
                            <span class="status-badge-solar bg-warning-subtle text-warning">
                                <i class="fas fa-clock me-1"></i> EM ANÁLISE
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-2 text-center">
                        <a href="../uploads/<?php echo $tec['curriculo_path']; ?>" target="_blank" class="btn btn-solar-pdf shadow-sm">
                            <i class="fas fa-file-contract me-2"></i>CURRÍCULO PDF
                        </a>
                    </div>
                    <div class="col-md-3 text-end">
                        <?php if(!$tec['aprovado']): ?>
                            <a href="?id=<?php echo $tec['id']; ?>&acao=aprovar" class="btn btn-sm btn-success rounded-pill px-3 me-2 shadow-sm" title="Aprovar Especialista">
                                <i class="fas fa-user-check"></i>
                            </a>
                        <?php endif; ?>
                        <a href="?id=<?php echo $tec['id']; ?>&acao=remover" class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-sm" onclick="return confirm('Deseja remover este registro do corpo técnico?')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>