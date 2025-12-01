<?php
// Incluir configurações
require_once 'config.php';


// Definir título da página
$page_title = 'Home';

// Incluir header
include_component('header');
?>

<?php include_section('login_barra'); ?>

<?php include_section('video_banner'); ?>

<?php include_section('we_believe'); ?>

<?php include_section('leading_dmc'); ?>

<?php include_section('creation_magic'); ?>

<?php include_section('beyond'); ?>

<?php include_section('why_blumar'); ?>

<?php
// Incluir footer
include_component('footer');
?>
