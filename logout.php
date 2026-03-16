<?php
// 1. Inicia a sessão para ter acesso aos dados que serão removidos
session_start();

// 2. Limpa todas as variáveis de sessão (nome, nível, id, etc)
$_SESSION = array();

// 3. Destrói a sessão no servidor
session_destroy();

// 4. Redireciona o usuário para a página de login
header("Location: login.php");
exit();
?>