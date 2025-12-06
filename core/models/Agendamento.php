<?php

namespace core\models;

use core\classes\Database;
use core\classes\Store;

class Agendamento
{

    public function guardar_agendamento($dados_agendamento)
    {

        $db = new Database();

        // id pessoa
        $id_pessoa = '';

        // verifica se é para guardar os dados da pessoa
        // verifica se tem cliente logado   
        if (!Store::clienteLogado()) {

            // se não tiver usuario cria a pessoa e devolve o seu id
            //----------------------------------------
            // guardar os  dados na tabela pessoa
            $parametros = [
                ':nome' => $dados_agendamento['nome'],
                ':email' => $dados_agendamento['email'],
                ':morada' => $dados_agendamento['morada']
            ];

            $db->insert(
                "
                INSERT INTO tb_pessoa VALUES(
                    0,
                    :nome,
                    Null,
                    Null,
                    Null,
                    Null,
                    Null,
                    Null,
                    Null,
                    Null,
                    Null,
                    :morada,
                    Null,
                    NULL,
                    Null,
                    Null,
                    :email,
                    Null,
                    NOW(),
                    NOW()
                )
                ",
                $parametros
            );

            // guardar o telefone
            $id_pessoa = $db->select("SELECT MAX(id_pessoa) id_pessoa from tb_pessoa")[0]->id_pessoa;

            $parametros = [
                ':id_pessoa' => $id_pessoa,
                ':numero' => $dados_agendamento['telefone']
            ];

            $db->insert("INSERT INTO tb_telefone VALUES(
                0,
                :numero,
                1,
                Now(),
                :id_pessoa
            )", $parametros);
        } else {

            // se ja tiver um usuario busca o seu id-pessoa
            // buscar o id da pessoa que esta associado ao cliente
            $cliente = new Clientes();
            $id_pessoa = $cliente->buscar_id_pessoa($_SESSION['cliente']);

            // actualizar a morada do cliente
            $parametros = [
                ':morada' => $dados_agendamento['morada'],
                ':id_pessoa' => $id_pessoa
            ];

            $db->update("
                UPDATE tb_pessoa SET comuna = :morada WHERE id_pessoa = :id_pessoa
            ", $parametros);

            // actualizar o numero do telefone
            $parametros = [
                ':telefone' => $dados_agendamento['telefone'],
                ':id_pessoa' => $id_pessoa
            ];

            $db->update("
                UPDATE tb_telefone SET numero = :telefone WHERE tb_pessoa_id_pessoa = :id_pessoa
            ", $parametros);
            
        }

        // ------------------------------
        // Guardar o agendamento
        $parametros = [
            ':status' => 'PENDENTE',
            ':codigo' => $dados_agendamento['codigo'],
            ':id_horario' => $dados_agendamento['id_horario'],
            ':id_pessoa' => $id_pessoa,
            ':id_servico' => $dados_agendamento['id_servico'],
        ];

        $db->insert("
            INSERT INTO tb_agendamento VALUES(
                0,
                :status,
                :codigo,
                :id_horario,
                :id_servico,
                :id_pessoa,
                Now(),
                Now()
            )
        ", $parametros);

        $id = $db->select("
            SELECT MAX(id_agendamento) id_agendamento FROM tb_agendamento
        ")[0]->id_agendamento;

        return $db->select("SELECT created_at FROM tb_agendamento WHERE id_agendamento = :id", [':id' => $id])[0]->created_at;
    }

    public function buscar_historico_agendamentos($cliente)
    {


        $bd = new Database();

        // bucar o id da pessoa
        $clientes = new Clientes();
        $id_pessoa = $clientes->buscar_id_pessoa($cliente);



        // buscar o histório de agendamento do cliente = id_cliente
        $parametros = [
            ':id_pessoa' => $id_pessoa
        ];

        $resultados = $bd->select("
            SELECT 
                a.id_agendamento, status, codigo, tb_horarios_id, tb_servicos_id_servico, tb_pessoa_id_pessoa, a.updated_at, a.created_at,
                p.id_pessoa, nome, sobrenome, email,
                s.id_servico, designacao, fins, preco,
                h.id_hora, hora, data
            FROM tb_agendamento a
            JOIN tb_pessoa p on p.id_pessoa = a.tb_pessoa_id_pessoa
            JOIN tb_servicos s on s.id_servico = a.tb_servicos_id_servico
            JOIN tb_horarios h on h.id_hora = a.tb_horarios_id 
            WHERE a.tb_pessoa_id_pessoa = :id_pessoa
            ORDER BY a.created_at DESC
        ", $parametros);

        return $resultados;
    }

    public function cancelar_agendamento($id_agendamento)
    {

        $db = new Database();
        $db->update("UPDATE tb_agendamento SET status = 'CANCELADO' WHERE id_agendamento = :id", [':id' => $id_agendamento]);
    }
    public function buscar_detalhe_agendamento($id_agendamento) {}
}
