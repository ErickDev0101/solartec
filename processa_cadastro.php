<?php
session_start();
include("config/conexao.php"); // Caminho para a conexão na raiz

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Recebe e limpa os dados do formulário
    $nome = mysqli_real_escape_string($conn, $_POST['nome_completo']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $confirma_email = mysqli_real_escape_string($conn, $_POST['confirma_email']);
    $data_nascimento = $_POST['data_nascimento'];
    $senha = $_POST['senha'];
    $confirma_senha = $_POST['confirma_senha'];

    // 2. Validações de segurança (E-mail e Senha)
    if ($email !== $confirma_email) {
        echo "<script>alert('Os e-mails informados são diferentes!'); window.history.back();</script>";
        exit();
    }

    if ($senha !== $confirma_senha) {
        echo "<script>alert('As senhas informadas são diferentes!'); window.history.back();</script>";
        exit();
    }

    // 3. Verifica se o e-mail já existe no banco
    $check = mysqli_query($conn, "SELECT id FROM usuarios WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Este e-mail já está em uso!'); window.history.back();</script>";
        exit();
    }

    // 4. Criptografa a senha (Segurança Máxima)
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // 5. Insere no banco (Nível 'cliente' para garantir acesso ao dashboard correto)
    $sql = "INSERT INTO usuarios (nome_completo, email, data_nascimento, senha, nivel, data_cadastro) 
            VALUES ('$nome', '$email', '$data_nascimento', '$senhaHash', 'cliente', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Cadastro realizado com sucesso! Agora faça login para acessar sua área.');
                window.location.href='login.php';
              </script>";
    } else {
        echo "Erro ao registrar no banco: " . mysqli_error($conn);
    }
}
?>