<?php
session_start();
include("../config/conexao.php");

if (!isset($_SESSION['usuario_nivel']) || $_SESSION['usuario_nivel'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// CONSULTA CORRIGIDA E OTIMIZADA
$query = "SELECT 
            u.id, 
            u.nome_completo, 
            u.data_cadastro, 
            (SELECT s.cidade FROM simulacoes s WHERE s.usuario_id = u.id ORDER BY s.id DESC LIMIT 1) as ultima_cidade, 
            (SELECT s.estado FROM simulacoes s WHERE s.usuario_id = u.id ORDER BY s.id DESC LIMIT 1) as ultimo_estado,
            (SELECT COUNT(*) FROM simulacoes WHERE usuario_id = u.id) as total_projetos
          FROM usuarios u 
          WHERE u.nivel = 'cliente' 
          ORDER BY u.data_cadastro DESC";

$res = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Solartec OS | Gestão de Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@600;700&family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --solar-blue: #1e3a8a; --solar-yellow: #ffbc0d; --dark-navy: #0f172a; }
        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }

        /* HEADER PADRONIZADO (LOGO GRANDE) */
        .main-header {
            background: linear-gradient(135deg, var(--dark-navy) 0%, var(--solar-blue) 100%);
            padding: 2.5rem 0;
            border-bottom: 6px solid var(--solar-yellow);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .logo-img { height: 100px; filter: drop-shadow(0 0 8px rgba(255,255,255,0.3)); }
        .header-brand h1 { font-family: 'Rajdhani', sans-serif; font-weight: 700; color: white; text-transform: uppercase; letter-spacing: 2px; margin: 0; }

        /* CARD DE CONTEÚDO SOBREPOSTO */
        .content-card {
            background: white;
            border-radius: 20px;
            margin-top: -50px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border: 1px solid rgba(0,0,0,0.05);
        }

        .table-solar thead {
            background-color: #f8fafc;
            border-bottom: 2px solid var(--solar-yellow);
        }
        .table-solar th {
            font-family: 'Rajdhani', sans-serif;
            text-transform: uppercase;
            color: var(--solar-blue);
            font-weight: 700;
            letter-spacing: 1px;
            padding: 15px;
        }
        .client-name { font-weight: 700; color: var(--dark-navy); text-transform: uppercase; }
        .badge-project { background: var(--solar-blue); padding: 8px 12px; border-radius: 8px; font-weight: 700; }
        .badge-location { background: #e2e8f0; color: #475569; border-radius: 6px; font-size: 0.75rem; padding: 4px 8px; font-weight: 600; }
    </style>
</head>
<body>

<header class="main-header">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="header-brand d-flex align-items-center gap-4">
            <img src="../assets/img/logo.png" class="logo-img" alt="Solartec">
            <div>
                <h1>Solar<span style="color: var(--solar-yellow)">tec</span> OS</h1>
                <p class="text-white-50 m-0 fw-bold">CARTEIRA DE CLIENTES</p>
            </div>
        </div>
        <a href="dashboard_admin.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">
            <i class="fas fa-th-large me-2"></i> DASHBOARD
        </a>
    </div>
</header>

<div class="container mb-5">
    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 style="font-family: 'Rajdhani'; font-weight: 700; color: var(--solar-blue); font-size: 2.2rem; margin: 0;">Relatório de Clientes</h2>
                <div style="width: 80px; height: 5px; background: var(--solar-yellow); margin-top: 5px;"></div>
            </div>
            <span class="badge bg-dark rounded-pill px-3 py-2">TOTAL: <?php echo mysqli_num_rows($res); ?> CLIENTES</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-solar align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Identificação</th>
                        <th>Data Cadastro</th>
                        <th>Localização Principal</th>
                        <th class="text-center">Projetos</th>
                        <th class="text-end pe-4">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="client-name"><?php echo htmlspecialchars($row['nome_completo']); ?></div>
                            <small class="text-muted">ID: #<?php echo $row['id']; ?></small>
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?php echo date('d/m/Y', strtotime($row['data_cadastro'])); ?></div>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> <?php echo date('H:i', strtotime($row['data_cadastro'])); ?></small>
                        </td>
                        <td>
                            <?php if (!empty($row['ultima_cidade'])): ?>
                                <span class="badge-location">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                    <?php echo $row['ultima_cidade'] . " / " . $row['ultimo_estado']; ?>
                                </span>
                            <?php else: ?>
                                <small class="text-muted italic">Sem simulações</small>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-project shadow-sm">
                                <?php echo $row['total_projetos']; ?>
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="ver_cliente.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                                DETALHES
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>