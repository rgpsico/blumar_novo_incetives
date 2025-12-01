<?php

/**
 * Sistema de Autenticação - Blumar
 * PHP 7.2
 *
 * Este arquivo é responsável SOMENTE pela autenticação de usuários
 * Separado do lista_conteudo.php para melhor organização
 */

ini_set('display_errors', 1);
error_reporting(~0);

// Inicia sessão se não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define sessão de conteúdo se não existir
if (!isset($_SESSION['conteudo'])) {
    $_SESSION['conteudo'] = true;
}

// Destinos permitidos para redirecionar após login (botão "Read More")
$reportRedirects = [
    'carolina' => 'https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=125&id=22',
    'maria'    => 'https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=159&id=2',
    'roberta'  => 'https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=160&id=132',
    'claudia'  => 'https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=165&id=14',
];

$redirect_target = null;
if (isset($_POST['redirect_report'])) {
    $redirect_key = strtolower(trim($_POST['redirect_report']));
    if (isset($reportRedirects[$redirect_key])) {
        $redirect_target = $reportRedirects[$redirect_key];
        // Disponibiliza também para fluxo de cliente que usa $_SESSION['urlorig']
        $_SESSION['urlorig'] = $redirect_target;
    }
}

// Se não enviou POST de login E não está autenticado, redireciona
if (!isset($_POST["login"]) && !isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

// Se já está autenticado mas não tem POST, faz redirect
if (isset($_SESSION['user']) && isset($_SESSION['pk_usuario']) && !isset($_POST["login"])) {
    header('Location: https://www.blumar.com.br/client_area_2021/index.php');
    exit();
}

// Processa o login
if (isset($_POST["login"])) {

    require_once 'util/connection.php';

    // Sanitiza os dados de entrada
    $login = strtoupper(pg_escape_string($_POST["login"]));

    // Tratamento especial para usuário específico
    if ($login == 'GABRIELCAMAR') {
        $pass = 'cama';
    } else {
        $pass = strtoupper(pg_escape_string($_POST["pass"]));
    }

    $passmd5 = md5($pass);
    $login2 = pg_escape_string($_POST["login"]);
    $pass2 = pg_escape_string($_POST["pass"]);

    // Variáveis para armazenar dados do usuário
    $cod_sis = null;
    $nome_todo = null;
    $nivel = null;
    $email_usuario = null;
    $pk_usuario = null;
    $apelido_usr = null;
    $fk_departamento = null;
    $autenticado = false;

    // ETAPA 1: Verifica se é senha do sistema Blumar
    $query = "SELECT * FROM sbd95.func
              WHERE upper(nome) = '$login'
              AND senha_md5 = '$passmd5'
              AND desativado = 'false'";
    $result_query = pg_exec($conn, $query);
    $find_sis = pg_numrows($result_query);

    if ($find_sis != 0) {
        // Usuário encontrado no sistema Blumar
        for ($rowsis = 0; $rowsis < pg_numrows($result_query); $rowsis++) {
            $cod_sis = pg_result($result_query, $rowsis, 'cod_sis');
            $nome_todo = pg_result($result_query, $rowsis, 'nome');
            $nivel = pg_result($result_query, $rowsis, 'nivel');
        }

        // Busca dados complementares do usuário
        $query_user = "SELECT * FROM conteudo_internet.usuario
                       WHERE cod_sis = '$cod_sis' AND ativo = 'true'";
        $result_user = pg_exec($conn, $query_user);

        for ($rowusr = 0; $rowusr < pg_numrows($result_user); $rowusr++) {
            $email_usuario = pg_result($result_user, $rowusr, 'email');
            $pk_usuario = pg_result($result_user, $rowusr, 'pk_usuario');
            $apelido_usr = pg_result($result_user, $rowusr, 'apelido');
            $fk_departamento = pg_result($result_user, $rowusr, 'fk_departamento');
        }

        $autenticado = true;
    } else {
        // ETAPA 2: Verifica se é senha do cadastro de conteúdo
        $query_cidade = "SELECT * FROM conteudo_internet.acesso_conteudo
                         WHERE login='$login2' AND pass='$pass2' AND conteudo_site='true'";
        $result_cidade2 = pg_exec($conn, $query_cidade);
        $num_cidade2 = pg_numrows($result_cidade2);

        if ($num_cidade2 != 0) {
            for ($rowcid = 0; $rowcid < pg_numrows($result_cidade2); $rowcid++) {
                $fk_usuario = pg_result($result_cidade2, $rowcid, 'fk_usuario');
            }

            // Busca dados do usuário
            $query_email = "SELECT * FROM conteudo_internet.usuario WHERE pk_usuario = '$fk_usuario'";
            $result_user = pg_exec($conn, $query_email);

            for ($rowusr = 0; $rowusr < pg_numrows($result_user); $rowusr++) {
                $email_usuario = pg_result($result_user, $rowusr, 'email');
                $fk_departamento = pg_result($result_user, $rowusr, 'fk_departamento');
                $apelido_usr = pg_result($result_user, $rowusr, 'apelido');
                $nome_todo = pg_result($result_user, $rowusr, 'nome');
                $cod_sis = pg_result($result_user, $rowusr, 'cod_sis');
                $pk_usuario = $fk_usuario;
            }

            // Busca nível do usuário
            $query = "SELECT * FROM sbd95.func WHERE cod_sis = '$cod_sis' AND desativado = 'false'";
            $result_query = pg_exec($conn, $query);

            if (pg_numrows($result_query) != 0) {
                for ($rowsis = 0; $rowsis < pg_numrows($result_query); $rowsis++) {
                    $nivel = pg_result($result_query, $rowsis, 'nivel');
                }
            }

            $autenticado = true;
        }
    }

    // VERIFICA SE A AUTENTICAÇÃO FOI BEM-SUCEDIDA (STAFF)
    if ($autenticado && isset($pk_usuario)) {

        // Busca permissões de acesso do usuário
        $query_acesso = "SELECT * FROM conteudo_internet.acesso_conteudo
                         WHERE fk_usuario = $pk_usuario AND conteudo_site = 'true'";
        $result_acesso = pg_exec($conn, $query_acesso);

        if (pg_numrows($result_acesso) > 0) {

            $acesso = pg_fetch_assoc($result_acesso);

            // CRIA TODAS AS VARIÁVEIS DE SESSÃO
            $_SESSION['user'] = $acesso['pk_acesso'];
            $_SESSION['pk_usuario'] = $pk_usuario;
            $_SESSION['email_usuario'] = $email_usuario;
            $_SESSION['login'] = $login;
            $_SESSION['pass'] = $pass;
            $_SESSION['fk_departamento'] = $fk_departamento;
            $_SESSION['cadlogin'] = $acesso['login'];
            $_SESSION['cadpass'] = $acesso['pass'];
            $_SESSION['nome_todo'] = $nome_todo;
            $_SESSION['apelido'] = $apelido_usr;
            $_SESSION['nivel'] = $nivel;
            $_SESSION['cod_sis'] = $cod_sis;
            $_SESSION['consulta'] = $acesso['consulta'];

            // Define nome do usuário para exibição
            if (strlen($apelido_usr) == 0) {
                $_SESSION['nome_user'] = $acesso['nome_func'];
            } else {
                $_SESSION['nome_user'] = $apelido_usr;
            }

            // Armazena todas as permissões
            $_SESSION['cad_cidade'] = $acesso['cad_cidade'];
            $_SESSION['cad_hotel'] = $acesso['cad_hotel'];
            $_SESSION['cad_tours'] = $acesso['cad_tours'];
            $_SESSION['cad_eco'] = $acesso['cad_eco'];
            $_SESSION['cad_restaurante'] = $acesso['cad_restaurante'];
            $_SESSION['cad_venues'] = $acesso['cad_venues'];
            $_SESSION['cad_various'] = $acesso['cad_various'];
            $_SESSION['cad_quotes'] = $acesso['cad_quotes'];
            $_SESSION['cad_abt'] = $acesso['cad_abt'];
            $_SESSION['cad_news'] = $acesso['cad_news'];
            $_SESSION['cad_guias'] = $acesso['cad_guias'];
            $_SESSION['log_conteudo'] = $acesso['log_conteudo'];
            $_SESSION['cad_prod_update'] = $acesso['cad_prod_update'];
            $_SESSION['cad_destaque_fit'] = $acesso['cad_destaque_fit'];
            $_SESSION['cad_expert'] = $acesso['cad_expert'];
            $_SESSION['cad_inspections'] = $acesso['cad_inspections'];
            $_SESSION['cad_renovation'] = $acesso['cad_renovation'];
            $_SESSION['cad_func'] = $acesso['cad_func'];
            $_SESSION['cad_deluxe'] = $acesso['cad_deluxe'];
            $_SESSION['cad_beach_house'] = $acesso['cad_beach_house'];
            $_SESSION['cad_minisite'] = $acesso['cad_minisite'];
            $_SESSION['cad_cliente'] = $acesso['cad_cliente'];
            $_SESSION['cad_os'] = $acesso['cad_os'];
            $_SESSION['log_tarifario'] = $acesso['log_tarifario'];
            $_SESSION['cad_contatos'] = $acesso['cad_contatos'];
            $_SESSION['cad_os_handling'] = $acesso['cad_os_handling'];
            $_SESSION['cad_os_financeiro'] = $acesso['cad_os_financeiro'];
            $_SESSION['cad_os_usuario'] = $acesso['cad_os_usuario'];
            $_SESSION['cad_acesso_conteudo'] = $acesso['cad_acesso_conteudo'];
            $_SESSION['cad_trip_request'] = $acesso['cad_trip_request'];
            $_SESSION['cad_trip_request_dir'] = $acesso['cad_trip_request_dir'];
            $_SESSION['cad_tariff_tools'] = $acesso['cad_tariff_tools'];
            $_SESSION['cad_trailfinders'] = $acesso['cad_trailfinders'];
            $_SESSION['cad_bco_img'] = $acesso['cad_bco_img'];
            $_SESSION['cad_webservices'] = $acesso['cad_webservices'];
            $_SESSION['cad_file_web'] = $acesso['cad_file_web'];
            $_SESSION['invoice_web'] = $acesso['invoice_web'];
            $_SESSION['video_bank'] = $acesso['video_bank'];
            $_SESSION['blog_nacional'] = $acesso['blog_nacional'];

            // Registra log de acesso
            $ano = date("Y");
            $mes = date("m");
            $dia = date("d");
            $data_now = $ano . '-' . $mes . '-' . $dia;

            $query_log = "INSERT INTO conteudo_internet.log_adm_conteudo
                          (usuario, acao, data, fk_conteudo)
                          VALUES
                          ('{$acesso['pk_acesso']}', 'Logou na ferramenta de conteudo', '$data_now', '30')";
            pg_query($conn, $query_log);

            // Fecha conexão
            pg_close($conn);

            if (isset($_POST['redirect_report_url'])) {

                $url_inpector =  $_POST['redirect_report_url'];
                header('Location: ' . $url_inpector);
                exit;
            }

            // REDIRECIONA PARA A PÁGINA DE CONTEÚDO

            header('Location: https://www.blumar.com.br/client_area_2021/index.php');
            exit();
        } else {
            // Usuário sem permissões
            pg_close($conn);
            $_SESSION['erro_login'] = 'Usuário sem permissões de acesso.';
            header('Location: index.php');
            exit();
        }
    }



    // ============================================================================
    // ETAPA 3: VERIFICA SE É UM CLIENTE DO TARIFÁRIO
    // ============================================================================

    // Sanitiza variáveis para autenticação de cliente
    $login_client = trim(strtolower($login2));
    $pass_client = trim(strtolower($pass2));
    $imgbnk = isset($_POST["imgbnk"]) ? trim(pg_escape_string($_POST["imgbnk"])) : '';

    // Caso especial: acesso direto ao banco de imagens
    if ($login_client == 'bcoimg' && $pass_client == 'jps22') {
        header('Location: https://www.blumar.com.br/base-de-imagens-user/');
        exit();
    }

    // Verifica se é cliente do tarifário
    $result_tar_client = pg_prepare($conn, "tar_client", "SELECT
        cod_agrup, mneu_cli, nome_cli, root_srv, mkp_htl, mkp_srv, mkp_food,
        login, pass, ativo, ativo_virtuoso, descricao_tar, lang, emp, pk_cad_cli,
        extranet, root_htl, ativo2tar, root_htl2, mkp_htl2, mkp_srv2, mkp_food2,
        fk_depto, mkp_eco, mkp_eco2, mkp_ny, mkp_ny2, mkp_carn, mkp_carn2,
        mkp_winn, mkp_winn2, fk_controle_acesso_ws, ativo_cote
    FROM tarifario.cadastro_clientes
    WHERE login = $1 AND pass = $2 AND ativo = true
    AND (fk_depto = '2' OR fk_depto = '5' OR fk_depto = '6' OR fk_depto = '7')
    AND desativar_tarifario = false");
    $result_tar_client = pg_execute($conn, "tar_client", array($login_client, $pass_client));
    $tar_client_recordcount = pg_numrows($result_tar_client);

    // Se não encontrou no cadastro de clientes, verifica nos sub-clientes (operadores)
    if ($tar_client_recordcount == 0) {

        $result_client_operadores = pg_prepare($conn, "tar_client_operadores", "SELECT fk_cad_cli
            FROM tarifario.cliente_operadores
            INNER JOIN tarifario.cadastro_clientes ON tarifario.cliente_operadores.fk_cad_cli = tarifario.cadastro_clientes.pk_cad_cli
            WHERE operador_id = $1 AND senha = $2 AND tarifario.cadastro_clientes.ativo = 'true'");
        $result_client_operadores = pg_execute($conn, "tar_client_operadores", array($login_client, $pass_client));
        $client_operadores_recordcount = pg_numrows($result_client_operadores);

        if ($client_operadores_recordcount != 0) {
            // Encontrou sub-cliente, busca dados do cliente principal
            $pk_cad_cli = pg_result($result_client_operadores, 0, 'fk_cad_cli');

            $tar_client = "SELECT cod_agrup, mneu_cli, nome_cli, root_srv, mkp_htl, mkp_srv, mkp_food,
                login, pass, ativo, ativo_virtuoso, descricao_tar, lang, emp, pk_cad_cli,
                extranet, root_htl, ativo2tar, root_htl2, mkp_htl2, mkp_srv2, mkp_food2,
                fk_depto, mkp_eco, mkp_eco2, mkp_ny, mkp_ny2, mkp_carn, mkp_carn2,
                mkp_winn, mkp_winn2, fk_controle_acesso_ws, ativo_cote
            FROM tarifario.cadastro_clientes
            WHERE pk_cad_cli = '$pk_cad_cli'";

            $result_tar_client = pg_exec($conn, $tar_client);

            // Cria variáveis de sessão para cliente do tarifário
            autenticar_cliente_tarifario($result_tar_client, $conn, $login_client, $pass_client, $pk_cad_cli, $imgbnk);
        } else {
            // AUTENTICAÇÃO FALHOU - não é staff nem cliente
            pg_close($conn);
            $_SESSION['erro_login'] = 'Login ou senha incorretos.';
            header('Location: index.php');
            exit();
        }
    } else {
        // Encontrou cliente diretamente no cadastro
        $pk_cad_cli = pg_result($result_tar_client, 0, 'pk_cad_cli');

        // Cria variáveis de sessão para cliente do tarifário
        autenticar_cliente_tarifario($result_tar_client, $conn, $login_client, $pass_client, $pk_cad_cli, $imgbnk);
    }
} else {
    // Não recebeu POST de login
    header('Location: index.php');
    exit();
}

/**
 * Função auxiliar para autenticar cliente do tarifário
 * Cria variáveis de sessão e redireciona para o sistema adequado
 */
function autenticar_cliente_tarifario($result_tar_client, $conn, $login_client, $pass_client, $pk_cad_cli, $imgbnk)
{

    // Extrai dados do cliente
    $cliente = pg_fetch_assoc($result_tar_client);

    // Cria variáveis de sessão para o cliente do tarifário
    $_SESSION['sub_cli'] = 0;
    $_SESSION['user'] = $cliente['pk_cad_cli'];
    $_SESSION['tarifario'] = $cliente['root_htl'];
    $_SESSION['mkp_htl'] = $cliente['mkp_htl'];
    $_SESSION['mkp_srv'] = $cliente['mkp_srv'];
    $_SESSION['mkp_food'] = $cliente['mkp_food'];
    $_SESSION['tarifario2'] = $cliente['root_htl2'];
    $_SESSION['mkp_htl2'] = $cliente['mkp_htl2'];
    $_SESSION['mkp_srv2'] = $cliente['mkp_srv2'];
    $_SESSION['mkp_food2'] = $cliente['mkp_food2'];
    $_SESSION['mkp_eco'] = $cliente['mkp_eco'];
    $_SESSION['mkp_eco2'] = $cliente['mkp_eco2'];
    $_SESSION['mkp_ny'] = $cliente['mkp_ny'];
    $_SESSION['mkp_ny2'] = $cliente['mkp_ny2'];
    $_SESSION['mkp_carn'] = $cliente['mkp_carn'];
    $_SESSION['mkp_carn2'] = $cliente['mkp_carn2'];
    $_SESSION['mkp_winn'] = $cliente['mkp_winn'];
    $_SESSION['mkp_winn2'] = $cliente['mkp_winn2'];
    $_SESSION['lang'] = $cliente['lang'];
    $_SESSION['emp'] = $cliente['emp'];
    $_SESSION['mkp_htl_sub'] = 0;
    $_SESSION['mkp_srv_sub'] = 0;
    $_SESSION['mkp_fd_sub'] = 0;
    $_SESSION['filtro_data_in'] = 0;
    $_SESSION['filtro_data_out'] = 0;
    $_SESSION['add_percent'] = 0;
    $_SESSION['price_from'] = 0;
    $_SESSION['price_to'] = 0;
    $_SESSION['filtro_estrela'] = 0;
    $_SESSION['mneufor'] = 0;
    $_SESSION['cid'] = 0;
    $_SESSION['eco'] = 0;
    $_SESSION['depto'] = $cliente['fk_depto'];
    $_SESSION['pass'] = $pass_client;
    $_SESSION['login'] = $login_client;
    $_SESSION['mneu_cli'] = $cliente['mneu_cli'];
    $_SESSION['ativo_virtuoso'] = $cliente['ativo_virtuoso'];
    $_SESSION['ativo_cote'] = $cliente['ativo_cote'];

    // Busca moeda do cliente
    $mneu_cli = $cliente['mneu_cli'];
    $busca_uma_moeda = "SELECT *
        FROM cmnet_integration.moeda_cliente
        INNER JOIN cmnet_integration.moeda ON cmnet_integration.moeda_cliente.moeda = cmnet_integration.moeda.id
        WHERE cliente = '$mneu_cli'";
    $result_uma_moeda = pg_exec($conn, $busca_uma_moeda);
    $achou_moeda = pg_numrows($result_uma_moeda);

    if ($achou_moeda != 0) {
        $moeda_info = pg_fetch_assoc($result_uma_moeda);
        $_SESSION['selected_moeda'] = $moeda_info['simbolo'] . ' ' . $moeda_info['nome'] . ' ';
    } else {
        $_SESSION['selected_moeda'] = "US$ Dollar";
    }

    // Verifica se tem acesso ao booking online
    $reserva_online = "SELECT usa_reservas_online
        FROM booking_ws.controle_acesso_ws
        INNER JOIN tarifario.cadastro_clientes ON booking_ws.controle_acesso_ws.pk_controle_acesso_ws = tarifario.cadastro_clientes.fk_controle_acesso_ws
        WHERE pk_cad_cli = $pk_cad_cli";
    $result_reserva_online = pg_exec($conn, $reserva_online);
    $reserva_online_recordcount = pg_numrows($result_reserva_online);

    if ($reserva_online_recordcount == 0) {
        $_SESSION['online'] = 0;
    } else {
        $reserva_info = pg_fetch_assoc($result_reserva_online);
        $_SESSION['online'] = ($reserva_info['usa_reservas_online'] == 't') ? 1 : 0;
    }

    // Registra log no tarifário
    $area = 8;
    $complemento = 'Tarifario';
    $user = $pk_cad_cli;

    // Insere log de acesso ao tarifário
    $ano = date("Y");
    $mes = date("m");
    $dia = date("d");
    $data_now = $ano . '-' . $mes . '-' . $dia;

    $query_log_tar = "INSERT INTO tarifario.log_tarifario (fk_usuario, area, data, complemento)
                      VALUES ('$user', '$area', '$data_now', '$complemento')";
    pg_query($conn, $query_log_tar);

    // Fecha conexão
    pg_close($conn);


    if ($_POST['redirect_report_url']) {
        $url_inpector =  $_POST['redirect_report_url'];
        header('Location: ' . $url_inpector);
        exit;
    }

    // Redireciona para o sistema apropriado
    if ($imgbnk == 1) {
        header('Location: bankimage.php');
    } else {
        if (isset($_SESSION['urlorig'])) {
            header('Location:../client_area_2021/index.php');
        } else {
            header('Location: index.php');
        }
    }
    echo 'aaaa';
    exit();
}
