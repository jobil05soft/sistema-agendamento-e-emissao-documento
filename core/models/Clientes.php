<?php

namespace core\models;

use core\classes\Database;
use core\classes\Store;

class Clientes
{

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
    public function registar_cliente()
    {

        // regista o novo cliente na base de dados
        $bd = new Database();

        // parametros
        $parametros = [
            ':nome' => trim($_POST['nome']),
            ':sobrenome' => trim($_POST['sobrenome']),
            ':email' => strtolower(trim($_POST['text_email'])),
            ':senha' => password_hash(trim($_POST['text_senha_1']), PASSWORD_DEFAULT),
            'tipo_user' => 'cliente',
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
                Null,
                Null,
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
            ':id_pessoa' => $id_pessoa
        ];

        $bd->insert("
            INSERT INTO tb_cliente VALUES(
                0, 
                :id_pessoa,
                Now() 
            )
        ", $parametros);

        $bd->insert("INSERT INTO tb_telefone VALUES(
            0,
            Null,
            1,
            Now(),
            :id_pessoa
        )", $parametros);
    }

    // ===========================================================
    public function validar_email($purl)
    {

        // validar o email do novo cliente
        $bd = new Database();
        $parametros = [
            ':purl' => $purl
        ];
        $resultados = $bd->select("
            SELECT * FROM tb_usuario 
            WHERE purl = :purl
        ", $parametros);

        // verifica se foi encontrado o cliente
        if (count($resultados) != 1) {
            return false;
        }

        // foi encontrado este cliente com o purl indicado
        $id_cliente = $resultados[0]->id_usuario;

        // atualizar os dados do cliente
        $parametros = [
            ':id_cliente' => $id_cliente
        ];
        $bd->update("
            UPDATE tb_usuario SET
            purl = NULL,
            ativo = 1,
            updated_at = NOW()
            WHERE id_usuario = :id_cliente
        ", $parametros);

        return true;
    }

    // ===========================================================
    public function validar_login($usuario, $senha)
    {

        // verificar se o login é válido
        $parametros = [
            ':usuario' => $usuario
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT * FROM tb_pessoa 
            WHERE email = :usuario 
            AND ativo = '1' 
            AND tipo_user = 'cliente'
        ", $parametros);

        if (count($resultados) != 1) {

            // não existe usuário
            return false;
        } else {

            // temos usuário. Vamos ver a sua password
            $usuario = $resultados[0];

            // verificar a password
            if (!password_verify($senha, $usuario->senha)) {

                // password inválida
                return false;
            } else {

                // login válido
                return $usuario;
            }
        }
    }

    // ===========================================================
    public function buscar_dados_cliente($id_cliente)
    {

        $parametros = [
            ':id_cliente' => $id_cliente
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT 
                p.*,
                t.numero telefone
            FROM tb_pessoa p left JOIN tb_telefone t
            on t.tb_pessoa_id_pessoa = p.id_pessoa
            JOIN tb_cliente c on c.tb_pessoa_id = p.id_pessoa
            WHERE c.id_cliente = :id_cliente
        ", $parametros);

        return $resultados[0];
    }

    // ===========================================================
    public function buscar_id_cliente($id_pessoa)
    {

        $parametros = [
            ':id_pessoa' => $id_pessoa
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT 
                c.id_cliente
            FROM tb_cliente c left JOIN tb_pessoa p
            on c.tb_pessoa_id = p.id_pessoa
            WHERE p.id_pessoa = :id_pessoa
        ", $parametros);

        return $resultados[0]->id_cliente;
    }

    // ===========================================================
    public function buscar_id_pessoa($id_cliente)
    {

        $parametros = [
            ':id_cliente' => $id_cliente
        ];

        $bd = new Database();
        $resultados = $bd->select("
              SELECT 
                  p.id_pessoa
              FROM tb_cliente c JOIN tb_pessoa p
              on c.tb_pessoa_id = p.id_pessoa
              WHERE c.id_cliente = :id_cliente
          ", $parametros);


        return $resultados[0]->id_pessoa;
    }


    // ===========================================================
    public function verificar_se_email_existe_noutra_conta($id_cliente, $email)
    {

        // verificar se existe a conta de email noutra conta de cliente
        $parametros = [
            ':email' => $email,
            ':id_cliente' => $id_cliente
        ];
        $bd = new Database();
        $resultados = $bd->select("
            SELECT id_pessoa
            FROM tb_pessoa
            WHERE id_pessoa <> :id_cliente
            AND email = :email
        ", $parametros);

        if (count($resultados) != 0) {
            return true;
        } else {
            return false;
        }
    }

    // ===========================================================
    public function atualizar_dados_cliente($email, $nome_completo, $telefone, $sobrenome, $morada)
    {

        // atualiza os dados do cliente na base de dados

        // buscar id pessoa
        $id_cliente = $this->buscar_id_pessoa($_SESSION['cliente']);

        $parametros = [
            ':id_pessoa' => $id_cliente,
            ':email' => $email,
            ':nome_completo' => $nome_completo,
            ':sobrenome' => $sobrenome,
            ':morada' => $morada
        ];

        $bd = new Database();

        $bd->update("
            UPDATE tb_pessoa
            SET
                email = :email,
                nome = :nome_completo,
                sobrenome = :sobrenome,
                comuna = :morada,
                updated_at = NOW()
            WHERE id_pessoa = :id_pessoa
        ", $parametros);


        $bd->update("
        UPDATE tb_telefone
        SET
            numero = :telefone
        WHERE tb_pessoa_id_pessoa = :id_pessoa
        ", [':telefone' => $telefone, ':id_pessoa' => $id_cliente]);
    }

    // ===========================================================
    public function ver_se_senha_esta_correta($id_cliente, $senha_atual)
    {

        // verifica se a senha atual está correta (de acordo com o que está na base de dados)
        $parametros = [
            ':id_pessoa' => $id_cliente
        ];

        $bd = new Database();

        $senha_na_bd = $bd->select("
            SELECT senha 
            FROM tb_pessoa 
            WHERE id_pessoa = :id_pessoa
        ", $parametros)[0]->senha;

        // verificar se a senha corresponde à senha atualmente na bd
        return password_verify($senha_atual, $senha_na_bd);
    }

    // ===========================================================
    public function atualizar_a_nova_senha($id_cliente, $nova_senha)
    {

        // atualização da senha do cliente
        $parametros = [
            ':id_cliente' => $id_cliente,
            ':nova_senha' => password_hash($nova_senha, PASSWORD_DEFAULT)
        ];

        $bd = new Database();
        $bd->update("
            UPDATE tb_pessoa
            SET
                senha = :nova_senha,
                updated_at = NOW()
            WHERE id_pessoa = :id_cliente
        ", $parametros);

    }

    // ===========================================================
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

        // buscar o id da pessoa
        $id_cliente = $this->buscar_id_pessoa($_SESSION['cliente']);

        $parametros = [
            ':cliente' => $id_cliente,
            ':imagem' => $file['name']
        ];

        $db = new Database();
        $db->update("
            UPDATE tb_pessoa set
                foto = :imagem
            WHERE id_pessoa = :cliente
        ", $parametros);
    }
}
