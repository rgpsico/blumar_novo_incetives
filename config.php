<?php
// Configurações do Projeto - PHP 7.2
// Incentive - Blumar

// Iniciar sessão se ainda não foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Definir timezone
date_default_timezone_set('America/Sao_Paulo');

// Definir encoding
header('Content-Type: text/html; charset=UTF-8');

// Constantes do projeto
define('SITE_NAME', 'Incentive');
define('BASE_URL', 'http://localhost/incentive/');
define('SITE_LANG', 'en');

// Paths
define('INCLUDES_PATH', __DIR__ . '/includes/');
define('SECTIONS_PATH', INCLUDES_PATH . 'sections/');
define('COMPONENTS_PATH', INCLUDES_PATH . 'components/');

// Informações da empresa
define('COMPANY_NAME', 'Blumar');
define('COMPANY_ADDRESS', 'Rua Siqueira Campos, 43 - cob 2 - Copacabana - Rio de Janeiro - RJ - Brazil - CEP: 22031-901');
define('COMPANY_PHONE', '+ 55 21 2142-9300');
define('COMPANY_EMAIL', 'operacao@blumar.com.br');

// Menu Items - Declarado como global
$GLOBALS['menu_items'] = array(
    array('url' => 'index.php', 'label' => 'Home'),
    array('url' => 'about.php', 'label' => 'About Us'),
    array('url' => 'our_commit.php', 'label' => 'Our Commitment'),
    array('url' => 'brazil.php', 'label' => 'Brazil'),
    array('url' => '#', 'label' => 'Congress and Events'),
    array('url' => '#', 'label' => 'Blog'),
    array('url' => '#', 'label' => 'Contact Us')
);

// Atalho para acessar menu_items
$menu_items = &$GLOBALS['menu_items'];

// Função helper para incluir arquivos
function include_section($section_name) {
    $file_path = SECTIONS_PATH . $section_name . '.php';
    if (file_exists($file_path)) {
        include $file_path;
    } else {
        echo "<!-- Section {$section_name} not found -->";
    }
}

function include_component($component_name) {
    $file_path = COMPONENTS_PATH . $component_name . '.php';
    if (file_exists($file_path)) {
        include $file_path;
    } else {
        echo "<!-- Component {$component_name} not found -->";
    }
}
