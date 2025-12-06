<?php

namespace core\models;

use core\classes\Database;
use core\classes\Store;
use DateInterval;
use DateTime;
use Exception;

class Servicos
{

    public function lista_servicos()
    {

        $db = new Database();

        return $db->select("SELECT * FROM tb_servicos");
    }

    public function lista_servicos_agendados()
    {
        $db = new Database();

        return $db->select("SELECT * FROM tb_servicos where status_agendado = 'sim' ");
    }

    public function lista_servicos_emitidos()
    {
        $db = new Database();

        return $db->select("SELECT * FROM tb_servicos where status_emissao = 'sim' ");
    }

    public function detalhe_servico($id)
    {

        $db = new Database();

        return $db->select("SELECT * FROM tb_servicos WHERE id_servico = :id", [':id' => $id])[0];
    }

    public function requisito($id)
    {
        $db = new Database();

        return $db->select("
        SELECT r.* FROM tb_servicos s
        JOIN tb_requistos_documentos r
        on r.id_servico = s.id_servico
        WHERE s.id_servico = :id", [':id' => $id]);
    }

    public function buscar_horarios()
    {

        $basedados = new Database;
        // Buscar horários com contagem de agendamentos
        $sql = "
            SELECT h.id_hora, h.data, h.hora, h.capacidade,
                COUNT(a.horario_id) AS agendados
            FROM tb_horarios h
            LEFT JOIN tb_agendamento a ON h.id_hora = a.horario_id
            WHERE h.data >= CURDATE() 
            GROUP BY h.id_hora
            ORDER BY h.data, h.hora
        ";

        // Obtém o resultado da consulta (que já é um array)
        $result = $basedados->select($sql);

        // Store::printData($result);
        // Inicializa o array que organizará os horários por data
        $horarios = [];

        // Itera sobre cada linha do resultado
        foreach ($result as $row) {

            // Se a data ainda não existe como chave no array $horarios, inicializa
            if (!key_exists($row->data, $horarios)) {
                $horarios[$row->data] = []; // Cria um array vazio para essa data
            }

            // Adiciona os detalhes do horário à data correspondente
            $horarios[$row->data][] = [
                'id_horario' => $row->id_horario,
                'hora' => $row->hora,
                'capacidade' => $row->capacidade,
                'agendados' => $row->agendados
            ];
        }

        return $horarios;
    }

    public function data($id_horario)
    {

        $db = new Database();
        return $db->select("SELECT data, hora FROM tb_horarios WHERE id_hora = :id", [':id' => $id_horario])[0];
    }

    public function salvar_pedido_emissao($ficheiro, $dados_servico)
    {

        $db = new Database();


        $cliente = new Clientes();
        $id_pessoa = $cliente->buscar_id_pessoa($_SESSION['cliente']);

        $parametros = [
            ':id_pessoa' => $id_pessoa,
            ':nome' => htmlspecialchars($_POST['nome']),
            ':sobrenome' => htmlspecialchars($_POST['sobrenome']),
            ':bilhete' => htmlspecialchars($_POST['numero_bilhte']),
            ':data_emissao_bilhete' => htmlspecialchars($_POST['data_emissao']),
            ':nome_pai' => htmlspecialchars($_POST['nome_do_pai']),
            ':nome_mae' => htmlspecialchars($_POST['nome_da_mae']),
            ':data_nasc' => htmlspecialchars($_POST['data_nascimento']),
            ':estado_civil' => htmlspecialchars($_POST['estado_civil']),
            ':provincia' => htmlspecialchars($_POST['provinca']),
            ':municipio' => htmlspecialchars($_POST['municipio']),
            ':comuna' => htmlspecialchars($_POST['comuna']),
            ':anexo' => $ficheiro
        ];

        $db->update("UPDATE tb_pessoa set            
            nome = :nome,
            sobrenome = :sobrenome,
            bilhete = :bilhete,
            data_emissao_bilhete = :data_emissao_bilhete,
            nome_pai = :nome_pai,
            nome_mae = :nome_mae,
            data_nasc = :data_nasc,
            estado_civil = :estado_civil,
            provincia = :provincia,
            municipio = :municipio,
            comuna = :comuna,
            anexo = :anexo,
            updated_at = NOW()
            WHERE id_pessoa = :id_pessoa
        ", $parametros);


        // BUSCAR O ID
        $id_cliente = $_SESSION['cliente'];

        // criação do rup
        $rup = Store::generateRandomCode(20);

        // calculo da data
        $dataMais30Dias = date('Y-m-d H:i:s', strtotime('+30 days'));

        $dataMais30Dias;


        //enserir os dados na tabela emissao
        $parametros = [
            ':id_servico' => $_POST['servico'],
            ':id_cliente' => $id_cliente,
            ':codigo' => Store::gerarCodigoValidacao(),
            ':numero_certificado' => Store::generateRandomCode(13),
            ':status' => 'PENDENTE',
            ':rup' => $rup,
            ':rup_exit' => $dataMais30Dias,
            ':rup_comprovativo' => ''

        ];

        $db->insert("INSERT INTO tb_emissao VALUES(
            0,
            :id_servico,
            :id_cliente,
            :codigo,
            :numero_certificado,
            :status,
            :rup,
            :rup_exit,
            :rup_comprovativo,
            Now(),
            Now()
        )", $parametros);


        // retorna o rup
        return $rup;
    }


    public function tipos_certificados()
    {

        $db = new Database();
        return $db->select("SELECT * FROM tipos_certificados");
    }

    // detalhe_certificados
    public function detalhe_certificados($id)
    {

        $db = new Database();

        return $db->select("SELECT * FROM tipos_certificados WHERE id = :id", [':id' => $id])[0];
    }


    public function buscar_historico_pedidos($id_cliente)
    {

        $bd = new Database();

        // buscar o histório de pedidos do cliente = id_cliente
        $parametros = [
            ':id_cliente' => $id_cliente
        ];

        $resultados = $bd->select("
            SELECT e.id_emissao, e.created_at, e.codigo, e.status
            FROM tb_emissao e
            JOIN tb_cliente c on c.id_cliente = e.tb_cliente_id_cliente
            JOIN tb_pessoa p on p.id_pessoa = c.tb_pessoa_id 
            WHERE c.id_cliente = :id_cliente
            ORDER BY created_at DESC
        ", $parametros);

        return $resultados;
    }

    public function pedidos_pendetes($id_cliente)
    {


        // buscar o histório de pedidos do cliente = id_cliente
        $parametros = [
            ':id_cliente' => $id_cliente
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total
            FROM tb_emissao
            WHERE tb_cliente_id_cliente = :id_cliente 
            AND status = 'PENDENTE'
        ", $parametros)[0]->total;

        //  SELECT COUNT(*) total FROM tb_agendamento
        //     WHERE status = 'PENDENTE'

        return $resultados;
    }


    public function agendamentos_pendetes($id_cliente)
    {

        $cliente = new Clientes();
        $id_pessoa = $cliente->buscar_id_pessoa($id_cliente);

        // buscar o histório de pedidos do cliente = id_cliente
        $parametros = [
            ':id_pessoa' => $id_pessoa
        ];


        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total
            FROM tb_agendamento
            WHERE tb_pessoa_id_pessoa = :id_pessoa
            AND status = 'PENDENTE'
        ", $parametros)[0]->total;


        return $resultados;
    }

    // ================================================================
    public function verificar_pedido_cliente($id_cliente, $id_pedido)
    {
        // verificar se a emissão pertence ao cliente identificado
        $parametros = [
            ':id_cliente' => $id_cliente,
            ':id' => $id_pedido
        ];

        $bd = new Database();
        $resultado = $bd->select("
         SELECT id
         FROM tb_emissao
         WHERE id_emissao = :id
         AND tb_cliente_id_cliente = :id_cliente
     ", $parametros);

        return count($resultado) == 0 ? false : true;
    }

    // ================================================================
    public function detalhes_do_pedido($id_pedido)
    {
        // vai buscar os dados da pedido
        $parametros = [
            ':id_documento' => $id_pedido
        ];

        // dados da pedido
        $bd = new Database();
        $emissao_dados = $bd->select("
            SELECT e.*, c.id_cliente, c.tb_pessoa_id, p.*, s.designacao, s.fins, s.preco, t.numero telefone
            FROM tb_emissao e 
            JOIN tb_cliente c on e.tb_cliente_id_cliente = c.id_cliente
            JOIN tb_pessoa p on c.tb_pessoa_id = p.id_pessoa
            JOIN tb_telefone t on p.id_pessoa = t.tb_pessoa_id_pessoa
            JOIN tb_servicos s on s.id_servico = e.tb_servicos_id_servico
            WHERE e.id_emissao = :id_documento
        ", $parametros)[0];

        return $emissao_dados;
    }


    public function salvar_recibo_pagamento($ficheiro, $id_emissao)
    {

        $parametros = [
            ':emissao' => $id_emissao,
            ':comprovativo' => $ficheiro
        ];

        $db = new Database();
        $db->update("
            UPDATE tb_emissao set
                rup = NULL,
                rup_comprovativo = :comprovativo,
                status = 'EM PROCESSAMENTO',
                updated_at = NOW()
            WHERE id_emissao = :emissao
        ", $parametros);
    }
}
