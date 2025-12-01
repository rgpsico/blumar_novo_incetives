<?php
// Arquivo de logout
require_once 'config.php';

// Limpa todas as variáveis de sessão
$_SESSION = array();

// Destroi a sessão
session_destroy();

// Redireciona para a página inicial
header('Location: index.php');
exit();
?>
