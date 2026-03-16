<?php
session_start();
include("config/conexao.php"); // Certifique-se que o caminho da conexão está correto

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Captura o nome exatamente como está no 'name' do formulário
    $nome = mysqli_real_escape_string($conn, $_POST['nome_completo']);
    $cep = mysqli_real_escape_string($conn, $_POST['cep']);
    $cidade_estado = mysqli_real_escape_string($conn, $_POST['cidade_estado']);
    $telefone = mysqli_real_escape_string($conn, $_POST['telefone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $especialidade = mysqli_real_escape_string($conn, $_POST['especialidade']);

    // Configuração do Upload do Currículo
    $diretorio = "uploads/";
    if (!is_dir($diretorio)) {
        mkdir($diretorio, 0777, true);
    }

    $arquivo = $_FILES['curriculo'];
    $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
    $novo_nome = md5(time() . $arquivo['name']) . "." . $extensao;
    $caminho_final = $diretorio . $novo_nome;

    if (move_uploaded_file($arquivo['tmp_name'], $caminho_final)) {
        // Insere na tabela 'trabalhe_conosco' usando a coluna 'nome'
        $sql = "INSERT INTO trabalhe_conosco (nome, cep, cidade_estado, telefone, email, especialidade, curriculo_path, aprovado) 
                VALUES ('$nome', '$cep', '$cidade_estado', '$telefone', '$email', '$especialidade', '$novo_nome', 0)";

        if (mysqli_query($conn, $sql)) {
            // Redirecionamento inteligente que discutimos
            if (isset($_SESSION['usuario_nivel']) && $_SESSION['usuario_nivel'] === 'admin') {
                $destino = "admin/dashboard_admin.php";
            } else {
                $destino = "trabalhe.php";
            }

            echo "<script>
                    alert('Candidatura enviada com sucesso!');
                    window.location.href='$destino';
                  </script>";
        } else {
            echo "Erro ao gravar no banco: " . mysqli_error($conn);
        }
    } else {
        echo "Erro ao fazer upload do arquivo. Verifique a pasta 'uploads'.";
    }
}
?>