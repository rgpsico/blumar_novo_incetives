<?php
// Incluir configurações
require_once 'config.php';

// Definir título da página
$page_title = 'Brazil';

// Incluir header alternativo (com background azul)
include COMPONENTS_PATH . 'header_alt.php';
?>

<?php include_section('login_barra'); ?>

<?php include_section('brazil'); ?>

<?php include_section('brazil_info'); ?>

<?php
// Incluir footer
include_component('footer');
?>
