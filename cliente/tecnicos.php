<?php
session_start();
include("../config/conexao.php"); //

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

// Busca técnicos (Query protegida contra o Fatal Error da linha 117)
$query = "SELECT * FROM usuarios WHERE nivel IN ('tecnico', 'admin')";
$result = mysqli_query($conn, $query);
if (!$result) { $result = []; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipe Solartec</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style/style.css">

    <style>
        /* CSS para manter a identidade visual branca e amarela */
        body { background-color: #f8f9fa; margin: 0; padding: 0; }
        .sidebar { width: 260px; background: #ffbc0d; height: 100vh; position: fixed; left: 0; top: 0; z-index: 1000; padding: 20px; }
        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; background: white; }
        .nav-link-custom { color: #1e3a8a !important; font-weight: 700; padding: 12px; border-radius: 8px; display: flex; align-items: center; text-decoration: none; margin-bottom: 8px; transition: 0.3s; }
        .nav-link-custom:hover, .nav-link-custom.active { background: rgba(255, 255, 255, 0.3); }
        .card-tec { border: 1px solid #eee; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: 0.3s; }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        <div class="text-center mb-5">
            <h2 style="color: #1e3a8a; font-weight: 900; margin: 0;">solar<span style="color: white;">tec</span></h2>
            <small class="text-uppercase fw-bold" style="font-size: 10px; color: #1e3a8a;">Energia Inteligente</small>
        </div>
        
        <nav>
            <a href="dashboard.php" class="nav-link-custom"><i class="fa fa-th-large me-3"></i> Dashboard</a>
            <a href="processa_cliente.php" class="nav-link-custom"><i class="fa fa-bolt me-3"></i> Nova Simulação</a>
            
            <a href="meus_projetos.php" class="nav-link-custom"><i class="fa fa-folder-open me-3"></i> Meus Projetos</a>
            
            <a href="tecnicos.php" class="nav-link-custom active"><i class="fa fa-tools me-3"></i> Nossos Técnicos</a>
            <a href="../trabalhe.php" class="nav-link-custom"><i class="fa fa-briefcase me-3"></i> Trabalhe Conosco</a>
            
            <hr style="border-color: rgba(30, 58, 138, 0.2);">
            <a href="../logout.php" class="nav-link-custom text-danger"><i class="fa fa-power-off me-3"></i> Sair</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold m-0 text-dark">Nossa <span style="color: #ffbc0d;">Equipe</span></h2>
                <p class="text-muted small m-0">Suporte técnico especializado Solartec</p>
            </div>
            <div class="text-end">
                <span class="small text-muted d-block">Usuário Logado</span>
                <span class="fw-bold text-primary"><?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Cliente') ?></span>
            </div>
        </div>

        <div class="row g-4">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($t = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-4">
                        <div class="card card-tec p-4 text-center bg-white">
                            <div class="mb-3">
                                <img src="../assets/img/icon_solar.png" alt="Técnico" style="width: 80px;" class="mb-2">
                            </div>
                            
                            <h5 class="fw-bold mb-1">
                                <?= htmlspecialchars($t['nome'] ?? 'Técnico Solartec') ?>
                            </h5>
                            <p class="text-primary small fw-bold mb-3">ESPECIALISTA CERTIFICADO</p>
                            
                            <p class="small text-muted mb-4">Pronto para validar seu projeto e tirar dúvidas sobre economia solar.</p>

                            <div class="d-grid">
                                <a href="https://wa.me/5581900000000" target="_blank" class="btn btn-success fw-bold rounded-pill py-2 shadow-sm">
                                    <i class="fab fa-whatsapp me-2"></i> WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="alert alert-light border shadow-sm">
                        <i class="fa fa-info-circle me-2 text-warning"></i> Nenhum técnico aprovado encontrado no sistema.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>