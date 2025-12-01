<?php
/**
 * Template de Página
 * Copie este arquivo para criar novas páginas
 *
 * Exemplo de uso:
 * 1. Copie este arquivo para a raiz do projeto
 * 2. Renomeie para o nome da página (ex: services.php)
 * 3. Altere as configurações abaixo
 * 4. Adicione as sections necessárias
 */

// Incluir configurações
require_once 'config.php';

// Definir título da página
$page_title = 'Nome da Página';

// Escolha o tipo de header:
// Para header padrão (transparente): use 'header'
// Para header com fundo azul: use 'header_alt'
include_component('header'); // ou include_component('header_alt');
?>

<!-- Adicione suas sections aqui -->
<?php include_section('login_barra'); ?>

<!-- Exemplo de como adicionar múltiplas sections -->
<?php
// include_section('nome_da_secao_1');
// include_section('nome_da_secao_2');
// include_section('nome_da_secao_3');
?>

<!-- Você também pode adicionar HTML customizado diretamente aqui -->
<!--
<section id="custom_section">
    <div class="container">
        <h2>Conteúdo Customizado</h2>
        <p>Seu conteúdo aqui...</p>
    </div>
</section>
-->

<?php
// Incluir footer
include_component('footer');
?>
