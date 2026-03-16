<?php
session_start();
include("config/conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $res = mysqli_query($conn, $sql);

    if ($user = mysqli_fetch_assoc($res)) {
        if (password_verify($senha, $user['senha'])) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome_completo'];
            $_SESSION['usuario_nivel'] = $user['nivel'];

            // REDIRECIONAMENTO POR NÍVEL
            if ($user['nivel'] === 'admin') {
                header("Location: admin/dashboard_admin.php");
            } else {
                // Caminho corrigido para a pasta cliente na raiz
                header("Location: cliente/dashboard.php");
            }
            exit();
        } else {
            $_SESSION['erro_login'] = "Senha incorreta!";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['erro_login'] = "E-mail não cadastrado!";
        header("Location: login.php");
        exit();
    }
}
?>