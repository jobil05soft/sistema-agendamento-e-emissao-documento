<?php

// coleção de rotas
$rotas = [
    'inicio' => 'admin@index',
    'login' => 'admin@admin_login',

    'admin_login_submit' => 'admin@admin_login_submit',
    'admin_logout' => 'admin@admin_logout',

    'perfil_admin' => 'admin@perfil_admin',
    'atualizar_foto' => 'admin@atualizar_foto',

    'lista_usuarios' => 'admin@lista_usuarios',

    // Horário
    'horarios' => 'admin@horarios',
    'criar_horarios' => 'admin@criar_horarios',
    'delete_horario' => 'admin@delete_horario',

    // Agendamento
    'lista_agendamento' => 'admin@lista_agendamento',
    'detalhe_agendamento' => 'admin@detalhe_agendamento',
    'agendamento_alterar_estado' => 'admin@agendamento_alterar_estado',

    // Novo Serviço
    'lista_servicos' => 'admin@servicos',
    'novo_servico' => 'admin@novo_servico',
    'adicionar_servico_submit' => 'admin@adicionar_servico_submit',

    'marcar_agendado' => 'admin@marcar_agendado',
    'marcar_emissao' => 'admin@marcar_emissao',

    'ver_servico' => 'admin@ver_servico',

    'adicionar_requisitos' => 'admin@adicionar_requisitos',
    'editar_servico' => 'admin@editar_servico',
    'editar_servico_submit' => 'admin@editar_servico_submit',


    // emissão
    'lista_pedido_emissao' => 'admin@lista_pedido_emissao',
    'detalhe_emissao' => 'admin@detalhe_emissao',
    'emissao_alterar_estado' => 'admin@emissao_alterar_estado',
    'criar_pdf_emissao' => 'admin@criar_pdf_emissao',

    // novo ussuario 
    'novo_utilizador' => 'admin@novo_utilizador',
    'cadastar_admin_submit' => 'admin@cadastar_admin_submit',

    'ver_anexo' => 'admin@ver_anexo',

    'editar_admin_submit' => 'admin@editar_admin_submit',
    'editar_numero_admin' => 'admin@editar_numero_admin',
    'delete_numero' => 'admin@delete_numero',

    'novo_numero' => 'admin@novo_numero',
    'buscar_numero' => 'admin@buscar_numero',

    'ativar_desativar_usuario' => 'admin@ativar_desativar_usuario',
];

// define ação por defeito
$acao = 'inicio';

// verifica se existe a ação na query string
if (isset($_GET['a'])) {

    // verifica se a ação existe nas rotas
    if (!key_exists($_GET['a'], $rotas)) {
        $acao = 'inicio';
    } else {
        $acao = $_GET['a'];
    }
}

// trata a definição da rota
$partes = explode('@', $rotas[$acao]);
$controlador = 'core\\controllers\\' . ucfirst($partes[0]);
$metodo = $partes[1];

$ctr = new $controlador();
$ctr->$metodo();
