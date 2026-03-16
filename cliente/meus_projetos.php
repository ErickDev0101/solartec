<?php
session_start();
include("../config/conexao.php");

// Proteção: Só entra se estiver logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Busca o histórico de simulações do banco de dados
$query = "SELECT * FROM simulacoes WHERE usuario_id = '$usuario_id' ORDER BY data_simulacao DESC";
$resultado = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Meus Projetos | Solartec</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --azul: #1e3a8a;
            --amarelo: #ffbc0d;
        }

        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            width: 160px;
            background-color: var(--amarelo);
            min-height: 100vh;
            position: fixed;
            text-align: center;
            padding-top: 20px;
        }

        .main-content {
            margin-left: 160px;
            padding: 40px;
        }

        .card-projeto {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .card-projeto:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .tabela-amarela thead {
            background-color: var(--amarelo);
            color: var(--azul);
        }

        .status-badge {
            background-color: #d1fae5;
            color: #065f46;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <h2 style="color: var(--azul); font-weight: 800; font-size: 20px;">SOLAR<span style="color: #fff;">TEC</span>
        </h2>
        <a href="dashboard.php" class="btn btn-link text-dark text-decoration-none fw-bold mt-4 d-block">
            <i class="fa fa-home d-block mb-1"></i> Dashboard
        </a>
    </aside>

    <main class="main-content">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-primary">Meus Projetos</h2>
                    <p class="text-muted">Histórico de todas as suas simulações solares.</p>
                </div>
                <a href="processa_cliente.php" class="btn btn-primary fw-bold px-4 py-2">
                    <i class="fa fa-plus me-2"></i> Nova Simulação
                </a>
            </div>

            <div class="card card-projeto shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 tabela-amarela">
                            <thead>
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Data</th>
                                    <th>Localização</th>
                                    <th>Consumo</th>
                                    <th>Investimento Est.</th>
                                    <th>Status</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($resultado) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                                        <tr class="align-middle">
                                            <td class="ps-4 fw-bold text-muted">#<?= $row['id'] ?></td>
                                            <td><?= date('d/m/Y', strtotime($row['data_simulacao'])) ?></td>
                                            <td>
                                                <small
                                                    class="d-block fw-bold"><?= $row['cidade'] ?>/<?= $row['estado'] ?></small>
                                                <small class="text-muted"><?= $row['cep'] ?></small>
                                            </td>
                                            <td><?= number_format($row['consumo_kwh'], 0, ',', '.') ?> kWh</td>
                                            <td class="fw-bold text-primary">R$
                                                <?= number_format($row['valor_estimado'], 2, ',', '.') ?></td>
                                            <td><span class="status-badge"><?= $row['status'] ?></span></td>
                                            <td class="text-center">
                                                <a href="gerar_pdf.php?id=<?= $row['id'] ?>" target="_blank"
                                                    class="btn btn-danger rounded-pill px-4 shadow-sm fw-bold">
                                                    <i class="fa fa-eye me-2"></i> Veja seu PDF
                                                </a>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="fa fa-folder-open d-block mb-3 display-4 opacity-25"></i>
                                            Nenhum projeto encontrado. Comece fazendo uma simulação!
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>