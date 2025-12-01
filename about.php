<?php
// Incluir configurações
require_once 'config.php';

// Definir título da página
$page_title = 'About Us';

// Incluir header alternativo (com background azul)
include COMPONENTS_PATH . 'header_alt.php';
?>

<?php include_section('login_barra'); ?>

<?php include_section('about_title'); ?>

<?php include_section('about_bio'); ?>

<?php include_section('about_journey'); ?>

<?php
// Incluir footer
include_component('footer');
?>
