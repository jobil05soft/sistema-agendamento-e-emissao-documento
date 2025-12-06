<?php

// coleção de rotas
$rotas = [

    'not_fund' => 'main@not_fund', 
    'inicio' => 'main@index',
    'lista_servicos' => 'main@lista_servicos',

    // cliente
    'novo_cliente' => 'main@novo_cliente',
    'criar_cliente' => 'main@criar_cliente',
    'confirmar_email' => 'main@confirmar_email',

    // login
    'login' => 'main@login',
    'login_submit' => 'main@login_submit',
    'logout' => 'main@logout',

    // perfil
    'painel' => 'main@painel',
    'perfil' => 'main@perfil',
    'alterar_dados_pessoais' => 'main@alterar_dados_pessoais',
    'alterar_dados_pessoais_submit' => 'main@alterar_dados_pessoais_submit',
    'alterar_password' => 'main@alterar_password',
    'alterar_password_submit' => 'main@alterar_password_submit',
    'actualizar_foto' => 'main@actualizar_foto',
    'atualizar_foto_submit' => 'main@atualizar_foto_submit',

    'historico_pedidos' => 'main@historico_pedidos',
    'historico_agendamento' => 'main@historico_agendamentos',
    'detalhe_pedido' => 'main@detalhe_pedido',
    'submeter_pagamento' => 'main@submeter_pagamento',


    'verificacao_emissao' => 'main@verificacao_emissao',
    'emissao_sbumit' => 'main@emissao_sbumit',
    'pedido_emissao_sucesso' => 'main@pedido_emissao_sucesso',

    'detalhe_servico' => 'main@detalhe_servico',

    'pagina_agendamento' => 'main@pagina_agendamento',
    'dados_agendamento' => 'main@dados_agendamento',
    'agendamento_seguinte' => 'main@agendamento_seguinte',

    'cancelar' => 'main@cancelar',
    'concluir_agendamento' => 'main@concluir_agendamento',
    'definir_horario' => 'main@definir_horario',
    'agendamento_resumo' => 'main@agendamento_resumo',
    'baixar_comprovativo' => 'main@baixar_comprovativo',

    'emitir' => 'main@emitir',
    'buscar_requisitos' => 'main@buscar_requisitos',



    'pdf' => 'main@criar_pdf',

    'horarios-disponiveis' => 'main@horarios_disponiveis',
    'horarios_por_data' => 'main@horarios_por_data',

    'emitir_registro_pdf' => 'main@emitir_registro_pdf',


    //
    'pagina_agendamento_submit' => 'main@pagina_agendamento_submit',

    'cancelar_agendamento' => 'main@cancelar_agendamento',
];

// define ação por defeito
$acao = 'inicio';

// verifica se existe a ação na query string
if (isset($_GET['a'])) {

    // verifica se a ação existe nas rotas
    if (!key_exists($_GET['a'], $rotas)) {
        $acao = 'not_fund';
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
