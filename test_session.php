<?php
// Arquivo de teste para verificar o funcionamento da sessão
require_once 'config.php';

echo "<h2>Teste de Sessão</h2>";
echo "<p><strong>Status da sessão:</strong> " . (session_status() === PHP_SESSION_ACTIVE ? "Ativa" : "Inativa") . "</p>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";

echo "<h3>Variáveis de Sessão:</h3>";
if (!empty($_SESSION)) {
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
} else {
    echo "<p>Nenhuma variável de sessão definida.</p>";
}

echo "<h3>Verificação de Login:</h3>";
if (isset($_SESSION['user'])) {
    echo "<p style='color: green;'>✓ Usuário está logado (user = " . htmlspecialchars($_SESSION['user']) . ")</p>";
    echo "<p>A barra de login <strong>EXIBIRÁ as informações do usuário logado com botões de acesso</strong></p>";
} else {
    echo "<p style='color: red;'>✗ Usuário NÃO está logado</p>";
    echo "<p>A barra de login <strong>EXIBIRÁ o formulário de login</strong></p>";
}

echo "<hr>";
echo "<h3>Ações de Teste:</h3>";
echo "<p><a href='?action=login'>Simular Login</a> | <a href='?action=logout'>Simular Logout</a> | <a href='test_session.php'>Atualizar</a></p>";

// Ações de teste
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'login') {
        $_SESSION['user'] = 'teste_123';
        $_SESSION['nome_user'] = 'Usuário de Teste';
        echo "<p style='color: green;'>Login simulado! Recarregue a página.</p>";
        header('Location: test_session.php');
        exit();
    } elseif ($_GET['action'] === 'logout') {
        session_unset();
        session_destroy();
        echo "<p style='color: orange;'>Logout realizado! Recarregue a página.</p>";
        header('Location: test_session.php');
        exit();
    }
}

echo "<hr>";
echo "<p><a href='index.php'>Voltar para a página inicial</a></p>";
?>
