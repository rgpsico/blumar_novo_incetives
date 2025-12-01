<?php
// Teste do Menu
require_once 'config.php';

echo "<h1>Teste de Menu</h1>";
echo "<h2>Variáveis disponíveis:</h2>";

echo "<h3>menu_items:</h3>";
if (isset($menu_items)) {
    echo "<pre>";
    print_r($menu_items);
    echo "</pre>";
} else {
    echo "<p style='color:red'>menu_items NÃO está definida!</p>";
}

echo "<h3>GLOBALS['menu_items']:</h3>";
if (isset($GLOBALS['menu_items'])) {
    echo "<pre>";
    print_r($GLOBALS['menu_items']);
    echo "</pre>";
} else {
    echo "<p style='color:red'>GLOBALS['menu_items'] NÃO está definida!</p>";
}

echo "<h2>Teste de renderização do menu:</h2>";
echo "<div style='border: 1px solid #ccc; padding: 10px;'>";
global $menu_items;
if (isset($menu_items) && is_array($menu_items)) {
    foreach ($menu_items as $item) {
        echo '<a href="' . htmlspecialchars($item['url']) . '" style="display:block; padding:5px;">' . htmlspecialchars($item['label']) . '</a>' . "\n";
    }
} else {
    echo "<p style='color:red'>Erro: menu_items não disponível no contexto global</p>";
}
echo "</div>";
?>
