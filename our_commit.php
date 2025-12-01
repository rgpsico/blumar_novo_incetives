<?php
// Incluir configurações
require_once 'config.php';

// Definir título da página
$page_title = 'Our Commitment';

// Incluir header alternativo (com background azul)
include COMPONENTS_PATH . 'header_alt.php';
?>

<?php include_section('login_barra'); ?>

<?php include_section('our_commit_content'); ?>

<?php include_section('tomorrow_air'); ?>

<?php
// Incluir footer
include_component('footer');
?>
