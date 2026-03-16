<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha | Solartec</title>
    
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="login-wrapper">
        <div class="login-box">
            
            <div class="logo-area">
                <h2>solar<span>tec</span></h2>
                <p class="subtitle">energia</p>
            </div>

            <p class="login-text" style="margin-bottom: 5px;">Recuperar Senha</p>
            <p style="font-size: 13px; color: #6b7280; margin-bottom: 25px;">
                Digite seu email para receber as instruções de redefinição.
            </p>

            <form action="processa_recuperacao.php" method="POST">

                <div class="input-field">
                    <input type="email" name="email" placeholder="Seu email cadastrado" required>
                </div>

                <button type="submit" class="btn-login" style="margin-bottom: 15px;">Enviar</button>

            </form>

            <div class="options" style="justify-content: center;">
                <a href="login.php">← Voltar para o Login</a>
            </div>

            <div class="copyright">
                Copyright © <a href="#">SolarTec</a> 2026.
            </div>

        </div>
    </div>

</body>
</html>