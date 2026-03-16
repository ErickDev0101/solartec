<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Solartec</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-box">
            <div class="logo-area">
                <h2>solar<span>tec</span></h2>
                <p class="subtitle">energia</p>
            </div>

            <p class="login-text">Acesse sua conta</p>

            <?php
            if (isset($_SESSION['erro_login'])) {
                echo '<div class="msg-erro" style="color: #dc3545; background: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 0.9rem; text-align: center;">' . $_SESSION['erro_login'] . '</div>';
                unset($_SESSION['erro_login']);
            }
            ?>

            <form action="processa_login.php" method="POST">
                <div class="input-field">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="input-field senha">
                    <input type="password" name="senha" id="senha" placeholder="Senha" required>
                    <span class="eye-icon" onclick="toggleSenha()">
                        <i class="fa fa-eye" id="icone-olho"></i>
                    </span>
                </div>

                <div class="options">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" name="lembrar" style="margin-right: 6px;"> Lembrar-me
                    </label>
                    <a href="esqueceu_senha.php">Esqueceu a senha?</a>
                </div>

                <button type="submit" class="btn-login" style="margin-bottom: 15px;">Acesse</button>
            </form>

            <div class="options" style="justify-content: center; flex-direction: column; gap: 10px; align-items: center;">
                <a href="cadastro.php">Não tem uma conta? Cadastre-se</a>
                <a href="trabalhe.php" style="color: #ffbc0d; font-weight: bold;">Trabalhe Conosco (Vagas para Técnicos)</a>
            </div>
        </div>
    </div>

    <script>
        function toggleSenha() {
            const senhaInput = document.getElementById("senha");
            const iconeOlho = document.getElementById("icone-olho");
            if (senhaInput.type === "password") {
                senhaInput.type = "text";
                iconeOlho.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                senhaInput.type = "password";
                iconeOlho.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
    </script>
</body>
</html>