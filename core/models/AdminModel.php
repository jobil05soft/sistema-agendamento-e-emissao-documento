<?php

namespace core\models;

use core\classes\Database;
use core\classes\Store;

class AdminModel
{

    public function buscar_telefone($id)
    {

        $db = new Database();

        return $db->select("SELECT * FROM tb_telefone WHERE id = :id", [':id' => $id])[0];
    }

    public function editar_telefone($id, $numero)
    {

        $db = new Database();
        $parametro = [
            ':id' => $id,
            ':numero' => $numero
        ];

        $db->update("UPDATE tb_telefone SET numero = :numero WHERE id = :id", $parametro);
    }

    public function adicionar_telefone_admin($numero, $id)
    {

        $db = new Database();

        $db->insert("
        INSERT INTO tb_telefone VALUES(0, :numero, :ativo, Now(), :id_pessoa)
        ", [':numero' => $numero, ':ativo' => 1, ':id_pessoa' => $id]);
    }

    // ===========================================================
    public function verificar_email_existe($email)
    {

        // verifica se já existe outra conta com o mesmo email
        $bd = new Database();
        $parametros = [
            ':e' => strtolower(trim($email))
        ];
        $resultados = $bd->select("
             SELECT email FROM tb_pessoa WHERE email = :e
         ", $parametros);

        // se o cliente já existe...
        if (count($resultados) != 0) {
            return true;
        } else {
            return false;
        }
    }

    // ===========================================================
    public function validar_login($usuario_admin, $senha)
    {

        // verificar se o login é válido
        $parametros = [
            ':email' => $usuario_admin
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT * FROM tb_pessoa 
            WHERE email = :email 
            AND ativo = '1'
            AND tipo_user = 'admin'
        ", $parametros);

        // Store::printData($resultados);
        if (count($resultados) != 1) {
            // não existe usuário admin
            return false;
        } else {

            // temos usuário admin. Vamos ver a sua password
            $usuario_admin = $resultados[0];

            // verificar a password
            if (!password_verify($senha, $usuario_admin->senha)) {

                // password inválida
                return false;
            } else {

                // login válido
                return $usuario_admin;
            }
        }
    }

    // ===========================================================
    public function verificar_horario($data)
    {

        $db = new Database();
        $parametros = ['data' => $data];
        $res = $db->select("SELECT data from tb_horarios WHERE data = :data", $parametros);

        if (count($res) == 0) {
            return false;
        }

        return true;
    }

    // ===========================================================
    public function criar_horarios($data, $hora_inicio, $hora_fim, $intervalo, $capacidade)
    {

        $db = new Database();


        $horario_actual = $hora_inicio;
        while (strtotime($horario_actual) < strtotime($hora_fim)) {
            $horario_actual = date('H:i:s', strtotime("+$intervalo minutes", strtotime($horario_actual)));
            $parametros = [
                ':data' => $data,
                ':hora' => $horario_actual,
                ':capacidade' => $capacidade
            ];

            $db->insert("INSERT INTO tb_horarios VALUES (0, :data, :hora, :capacidade, NOW())", $parametros);
        }
    }

    // ===========================================================
    public function lista_horarios()
    {
        $db = new Database();
        return $db->select("SELECT * from tb_horarios  WHERE data >= CURDATE() ");
    }

    // ===========================================================
    public function delete_horario($id)
    {
        $db = new Database();
        $db->delete("DELETE from tb_horarios WHERE id_hora = :id", [':id' => $id]);
    }


    // servicos
    public function servicos()
    {
        $db = new Database();
        return $db->select("SELECT * from tb_servicos");
    }

    // ===========================================================
    public function buscar_servicos($id)
    {

        $db = new Database();
        return $db->select("SELECT * from tb_servicos WHERE id_servico = :id", [':id' => $id])[0];
    }

    // ===========================================================
    public function ativar_servico_agendado($id)
    {

        $db = new Database();
        $db->update("UPDATE tb_servicos SET status_agendado = 'sim', updated_at = Now() WHERE id_servico = :id", [':id' => $id]);
    }

    // ===========================================================
    public function desativar_servico_agendado($id)
    {

        $db = new Database();
        $db->update("UPDATE tb_servicos SET status_agendado = 'nao', updated_at = Now() WHERE id_servico = :id", [':id' => $id]);
    }


    // ===========================================================
    public function ativar_servico_emissao($id)
    {

        $db = new Database();
        $db->update("UPDATE tb_servicos SET status_emissao = 'sim', updated_at = Now() WHERE id_servico = :id", [':id' => $id]);
    }

    // ===========================================================
    public function desativar_servico_emissao($id)
    {

        $db = new Database();
        $db->update("UPDATE tb_servicos SET status_emissao = 'nao', updated_at = Now() WHERE id_servico = :id", [':id' => $id]);
    }

    // ===========================================================
    public function requisitos($id)
    {

        $db = new Database();
        return $db->select("SELECT * from tb_requistos_documentos WHERE id_servico = :id", [':id' => $id]);
    }

    // ===========================================================
    // salvar_requisitos
    public function salvar_requisitos()
    {

        $bd = new Database();

        // parametros
        $parametros = [
            ':documento' => trim($_POST['documento']),
            ':status' => trim($_POST['status']),
            ':id_servico' => trim($_POST['id_servico'])
        ];

        $bd->insert("
        INSERT INTO tb_requistos_documentos VALUES(
        0,
        :id_servico,
        :documento,
        :status,
        NOW()
        )", $parametros);
    }

    // ===========================================================
    public function salvar_servico()
    {

        $bd = new Database();

        // parametros
        $parametros = [
            ':servico' => trim($_POST['servico']),
            ':fins' => trim($_POST['fim']),
            ':preco' => trim($_POST['preco']),
            ':status' => trim($_POST['status']),
            ':status' => trim($_POST['status']),
            ':status_e' => trim($_POST['status_e']),
        ];

        $bd->insert("
        INSERT INTO tb_servicos VALUES(
        0,
        :servico,
        :fins,
        :preco,
        :status,
        :status_e,
        NOW(),
        NOW()
        )", $parametros);
    }

    // servico_editar
    public function servico_editar()
    {

        $bd = new Database();

        // parametros
        $parametros = [
            ':servico' => trim($_POST['servico']),
            ':fins' => trim($_POST['fim']),
            ':preco' => trim($_POST['preco']),
            ':status' => trim($_POST['status']),
            ':status_e' => trim($_POST['status_e']),
            ':id' => trim($_POST['id']),
        ];

        $bd->update("
        UPDATE tb_servicos 
        SET
        designacao = :servico,
        fins = :fins,
        preco = :preco,
        status_agendado = :status,
        status_emissao = :status_e,
        updated_at = Now()
        WHERE id_servico = :id
        ", $parametros);
    }

    // ===========================================================
    public function buscar_admin($id_admin)
    {

        $parametros = [
            ':id' => $id_admin
        ];

        $bd = new Database();

        $resultados = $bd->select("
                SELECT p.*
                FROM tb_pessoa p
                WHERE p.id_pessoa = :id
            ", $parametros)[0];

        $numeros = $bd->select("select id, numero from tb_telefone where tb_pessoa_id_pessoa = :id AND ativo = 1", $parametros);

        return [
            'dados_pessoais' => $resultados,
            'telefones' => $numeros
        ];
    }


    // ===========================================================
    // AGENDAMENTO
    // ===========================================================
    public function total_agendamentos_pendentes()
    {

        // vai buscar a quantidade de pedidos pendentes
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM tb_agendamento
            WHERE status = 'PENDENTE'
        ");
        return $resultados[0]->total;
    }

    // total_agendamentos_processamento
    public function total_agendamentos_processamento()
    {

        // vai buscar a quantidade de pedidos pendentes
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM tb_agendamento
            WHERE status = 'EM PROCESSAMENTO'
        ");
        return $resultados[0]->total;
    }
    // ===========================================================
    public function total_agendamentos_concluidas()
    {

        // vai buscar a quantidade de pedidos em processamento
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM tb_agendamento
            WHERE status = 'CONCLUIDO'
        ");
        return $resultados[0]->total;
    }


    // ===========================================================
    public function total_agendamentos_canceladas()
    {

        // vai buscar a quantidade de pedidos em processamento
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM tb_agendamento
            WHERE status = 'CANCELADO'
        ");
        return $resultados[0]->total;
    }

    // ===========================================================
    public function total_agendamentos_perdidos()
    {

        // vai buscar a quantidade de pedidos em processamento
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM tb_agendamento a
            JOIN tb_horarios h on a.tb_horarios_id = h.id_hora
            WHERE a.status != 'CONCLUIDO'
            AND h.data <= CURDATE() 
        ");

        // Store::printData($resultados);
        return $resultados[0]->total;
    }


    public function resumos_pedidos()
    {
        $db = new Database;
        $dados = [];

        // Inicializa os valores dos estados como zero
        foreach (STATUS as $estado) {
            $dados[$estado] = 0;
        }

        // Busca os valores reais do banco de dados
        foreach (STATUS as $estado) {
            $dados[$estado] = $db->select("
                SELECT COUNT(*) as total FROM tb_emissao
                WHERE status = ?
            ", [$estado])[0]->total ?? 0;
        }

        // Calcula o total somando os valores dos estados
        $dados['total'] = array_sum($dados);

        return $dados;
    }



    // ===========================================================
    public function lista_agendamento($filtro = null)
    {
        $bd = new Database();
        $sql = "
        SELECT a.*, s.id_servico, designacao, h.* FROM tb_agendamento a 
        JOIN tb_horarios h on a.tb_horarios_id = h.id_hora
        JOIN tb_servicos s on a.tb_servicos_id_servico = s.id_servico 
        ";
        if ($filtro != '') {
            $sql .= "WHERE a.status = '$filtro'";
        }
        $sql .= " ORDER BY a.created_at desc";
        return $bd->select($sql);
    }


    public function lista_pedidos_emissao($filtro = null)
    {
        $bd = new Database();
        $sql = "
        SELECT e.*, s.designacao documento, s.fins FROM tb_emissao e 
        JOIN tb_servicos s
        ON e.tb_servicos_id_servico = s.id_servico
        ";
        if ($filtro != '') {
            $sql .= "WHERE e.status = '$filtro'";
        }
        $sql .= " ORDER BY e.created_at desc";

        return $bd->select($sql);
    }

    // ===========================================================
    public function buscar_detalhes_agendamento($id_agendamento)
    {
        // vai buscar os detalhes de uma encomenda
        $bd = new Database();

        $parametros = [
            ':id_agendamento' => $id_agendamento
        ];

        // buscar os dados do agendamento
        $dados_agendamento = $bd->select("
            SELECT a.*,
                h.id_hora, data, hora, 
                s.id_servico, designacao servico, fins, 
                p.id_pessoa, nome, sobrenome, email, comuna, 
                t.numero telefone
            FROM tb_agendamento a 
            JOIN tb_horarios h on a.tb_horarios_id = h.id_hora
            JOIN tb_servicos s on a.tb_servicos_id_servico = s.id_servico 
            JOIN tb_pessoa p on a.tb_pessoa_id_pessoa = p.id_pessoa
            JOIN tb_telefone t on t.tb_pessoa_id_pessoa = p.id_pessoa
            WHERE a.id_agendamento = :id_agendamento
        ", $parametros);

        // Store::printData($dados_agendamento);
        return $dados_agendamento[0];
    }

    // buscar_detalhes_emissao
    // ===========================================================
    public function buscar_detalhes_emissao($id_documento)
    {
        // vai buscar os detalhes de um pedido
        $bd = new Database();

        $parametros = [
            ':id_documento' => $id_documento
        ];

        // buscar os dados do agendamento
        $dados_emissao = $bd->select("
            SELECT e.*, c.id_cliente, c.tb_pessoa_id, p.*, s.designacao, s.fins, s.preco, t.numero telefone
            FROM tb_emissao e 
            JOIN tb_cliente c on e.tb_cliente_id_cliente = c.id_cliente
            JOIN tb_pessoa p on c.tb_pessoa_id = p.id_pessoa
            JOIN tb_telefone t on p.id_pessoa = t.tb_pessoa_id_pessoa
            JOIN tb_servicos s on s.id_servico = e.tb_servicos_id_servico
            WHERE e.id_emissao = :id_documento
        ", $parametros)[0];

        return $dados_emissao;
    }

    // ===========================================================
    public function atualizar_status_agendamento($id_agendamento, $estado)
    {
        // atualizar o estado do agendamendto
        $bd = new Database();

        $parametros = [
            ':id_agendamento' => $id_agendamento,
            ':status' => $estado
        ];

        $bd->update("
            UPDATE tb_agendamento
            SET
                status = :status,
                updated_at = NOW()
            WHERE id_agendamento = :id_agendamento
        ", $parametros);
    }

    // ===========================================================
    public function atualizar_status_emissao($id_documento, $estado)
    {
        // atualizar o estado do pedido
        $bd = new Database();

        $parametros = [
            ':id_documento' => $id_documento,
            ':status' => $estado
        ];

        $bd->update("
             UPDATE tb_emissao
             SET
                 status = :status,
                 updated_at = NOW()
             WHERE id_emissao = :id_documento
         ", $parametros);
    }

    public function lista_usuarios()
    {

        $db = new Database();


        return $db->select("
           SELECT 
    p.id_pessoa,
    p.nome,
    p.sobrenome,
    p.email,
    p.tipo_user,
    p.ativo,
    (
        SELECT t.numero
        FROM tb_telefone AS t
        WHERE t.tb_pessoa_id_pessoa = p.id_pessoa
          AND t.ativo = 1
        LIMIT 1
    ) AS numero
FROM tb_pessoa AS p
WHERE p.tipo_user IN ('admin', 'cliente')
ORDER BY p.nome ASC

            ");
    }

    public function registar_admin()
    {

        // regista o novo cliente na base de dados
        $bd = new Database();

        // FOTO DE PERFIL
        if (isset($_FILES)) {
            $formatos = [
                'image/png',
                'image/jpeg'
            ];

            foreach ($_FILES as $file) {

                if (!in_array($file['type'], $formatos)) continue;

                $foto = date('ymdhis') . $file['name'];
                move_uploaded_file($file['tmp_name'], PATH_FOTO . $foto);
            }
        }

        // parametros
        $parametros = [
            ':nome' => trim($_POST['nome']),
            ':sobrenome' => trim($_POST['sobrenome']),
            ':email' => strtolower(trim($_POST['text_email'])),
            ':endereco' => strtolower(trim($_POST['endereco'])),
            ':senha' => password_hash(trim($_POST['text_senha_1']), PASSWORD_DEFAULT),
            ':foto_perfil' => $foto,
            'tipo_user' => trim($_POST['tipo_user']),
            ':ativo' => 1
        ];

        $bd->insert("
            INSERT INTO tb_pessoa VALUES(
                0,
                :nome,
                :sobrenome,
                Null,
                Null,
                Null,
                Null,
                Null,
                Null,
                Null,
                Null,
                :endereco,
                :foto_perfil,
                NULL,
                :tipo_user,
                :senha,
                :email,
                :ativo,
                NOW(),
                NOW()
            )
        ", $parametros);

        $id_pessoa = $bd->select("SELECT MAX(id_pessoa) id_pessoa from tb_pessoa")[0]->id_pessoa;

        // guardar o telefone 
        $parametros = [
            ':id_pessoa' => $id_pessoa,
            ':telefone' => $_POST['telefone'],
            ':ativo' => 1
        ];

        $bd->insert("
            INSERT INTO tb_telefone VALUES(
                0, 
                :telefone, 
                :ativo,
                Now(), 
                :id_pessoa
            )
        ", $parametros);
    }


    public function actualizar_foto_perfil()
    {

        //1. verificar se existe o upload de imagem
        if (isset($_FILES)) {


            $formatos = [
                'image/png',
                'image/jpeg'
            ];

            foreach ($_FILES as $file) {

                if (!in_array($file['type'], $formatos)) continue;

                move_uploaded_file($file['tmp_name'], PATH_FOTO . $file['name']);
            }
        }

        $parametros = [
            ':id_usuario' => $_SESSION['admin'],
            ':imagem' => $file['name']
        ];

        $db = new Database();
        $db->update("
            UPDATE tb_pessoa set
                foto = :imagem
            WHERE id_pessoa = :id_usuario
        ", $parametros);
    }

    public function atualizar_dados_perfil()
    {
        // atualiza os dados
        $parametros = [
            ':id_admin' => $_SESSION['admin'],
            ':nome' => $_POST['nome'],
            ':sobrenome' => $_POST['sobrenome'],
            ':email' => $_POST['email'],
            ':endereco' => $_POST['endereco'],
        ];

        $bd = new Database();

        $bd->update("
            UPDATE tb_pessoa
            SET
                nome = :nome,
                sobrenome = :sobrenome,
                comuna = :endereco,
                email = :email,
                updated_at = NOW()
            WHERE id_pessoa = :id_admin
        ", $parametros);
    }

    public function desativar_usuario($id)
    {


        $db = new Database();

        $db->update("UPDATE tb_pessoa SET ativo = :ativo, updated_at = NOW() WHERE id_pessoa = :id", [':id' => $id, ':ativo' => 0]);
    }

    public function ativar_usuario($id)
    {


        $db = new Database();

        $db->update("UPDATE tb_pessoa SET ativo = :ativo, updated_at = NOW() WHERE id_pessoa = :id", [':id' => $id, ':ativo' => 1]);
    }


    public function validar_delete($id)
    {

        $db = new Database();
        $res = $db->select("SELECT id_pessoa FROM tb_pessoa where tipo_user = 'admin'");

        if (count($res) == 1) {
            return false;
        }

        // verifica se o que estas a eliminar é o activo

        if ($id == $_SESSION['admin']) {
            return false;
        }

        return true;
    }
}
