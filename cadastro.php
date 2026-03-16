<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Solartec</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --azul: #1e3a8a; --amarelo: #ffbc0d; }
        body { background-color: #f4f7f6; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card-cadastro { width: 100%; max-width: 550px; border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-cadastro { background-color: var(--amarelo); color: var(--azul); font-weight: bold; border: none; }
        .btn-cadastro:hover { background-color: #e5a900; }
        .logo-text { color: var(--azul); font-weight: bold; }
        .logo-text span { color: var(--amarelo); }
    </style>
</head>
<body>

<div class="card card-cadastro p-4 p-md-5 bg-white">
    <div class="text-center mb-4">
        <h2 class="logo-text">Solar<span>tec</span></h2>
        <p class="text-muted">Preencha os dados para criar sua conta</p>
    </div>

    <form action="processa_cadastro.php" method="POST">
        <div class="mb-3">
            <label class="form-label fw-bold">Nome Completo</label>
            <input type="text" name="nome_completo" class="form-control" placeholder="Seu nome" required>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">E-mail</label>
                <input type="email" name="email" class="form-control" placeholder="ex@email.com" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Confirmar E-mail</label>
                <input type="email" name="confirma_email" class="form-control" placeholder="Repita o e-mail" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Data de Nascimento</label>
            <input type="date" name="data_nascimento" class="form-control" required>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Senha</label>
                <input type="password" name="senha" class="form-control" placeholder="******" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Confirmar Senha</label>
                <input type="password" name="confirma_senha" class="form-control" placeholder="******" required>
            </div>
        </div>

        <button type="submit" class="btn btn-cadastro w-100 p-2 mb-3 shadow-sm">CADASTRAR AGORA</button>
        
        <div class="text-center">
            <p class="small mb-0">Já possui uma conta? <a href="login.php" class="text-decoration-none fw-bold">Faça Login</a></p>
        </div>
    </form>
</div>

</body>
</html>