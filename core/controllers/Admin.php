<?php

namespace core\controllers;

use core\classes\Database;
use core\classes\EnviarEmail;
use core\classes\PDF;
use core\classes\Store;
use core\models\AdminModel;
use core\models\Servicos;
use UConverter;

class admin
{
    // ===========================================================
    // usuário admin: admin@admin.com
    // senha:         123456
    // ===========================================================
    public function index()
    {


        // echo password_hash('123456', PASSWORD_DEFAULT);
        // die();
        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        // verificar se existem pedidos em estado PENDENTE
        $ADMIN = new AdminModel();
        $total_agendamentos_pendentes = $ADMIN->total_agendamentos_pendentes();
        $total_agendamentos_concluidas = $ADMIN->total_agendamentos_concluidas();
        $total_agendamentos_canceladas = $ADMIN->total_agendamentos_canceladas();
        $total_agendamentos_processamento = $ADMIN->total_agendamentos_processamento();
        $total_agendamentos_perdidos = $ADMIN->total_agendamentos_perdidos();


        // resumo de pedidos
        $resumos_pedidos = $ADMIN->resumos_pedidos();

        $data = [
            'total' => count($ADMIN->lista_agendamento()),
            'total_agendamentos_pendentes' => $total_agendamentos_pendentes,
            'total_agendamentos_processamento' => $total_agendamentos_processamento,
            'total_agendamentos_canceladas' => $total_agendamentos_canceladas,
            'total_agendamentos_concluidas' => $total_agendamentos_concluidas,
            'total_agendamentos_perdidos' => $total_agendamentos_perdidos,

            'resumos_emissao' => $resumos_pedidos
        ];

        // já existe um admin logado
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/home',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }



    // ===========================================================
    // AUTENTICAÇÃO
    // ===========================================================
    public function admin_login()
    {

        if (Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // apresenta o quadro de login
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/login_frm',
            'admin/layouts/html_footer',
        ]);
    }

    // ===========================================================
    public function admin_login_submit()
    {
        // verifica se já existe um utilizador logado
        if (Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verifica se foi efetuado o post do formulário de login do admin
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('inicio', true);
            return;
        }

        // validar se os campos vieram corretamente preenchidos
        if (
            !isset($_POST['text_admin']) ||
            !isset($_POST['text_senha']) ||
            !filter_var(trim($_POST['text_admin']), FILTER_VALIDATE_EMAIL)
        ) {
            // erro de preenchimento do formulário
            $_SESSION['erro'] = 'Login inválido';
            Store::redirect('admin_login', true);
            return;
        }

        // prepara os dados para o model
        $admin = trim(strtolower($_POST['text_admin']));
        $senha = trim($_POST['text_senha']);

        // carrega o model e verifica se login é válido
        $admin_model = new AdminModel();
        $resultado = $admin_model->validar_login($admin, $senha);

        // analisa o resultado
        if (is_bool($resultado)) {

            // login inválido
            $_SESSION['erro'] = 'Login inválido';
            Store::redirect('login', true);
            return;
        } else {

            // login válido. Coloca os dados na sessão do admin
            $_SESSION['admin'] = $resultado->id_pessoa;
            $_SESSION['admin_usuario'] = $resultado->email;
            $_SESSION['admin_foto'] = $resultado->foto;

            // redirecionar para a página inicial do backoffice
            Store::redirect('inicio', true);
        }
    }

    // ===========================================================
    public function admin_logout()
    {

        // faz o logout do admin da sessão
        unset($_SESSION['admin']);
        unset($_SESSION['admin_usuario']);
        unset($_SESSION['admin_foto']);

        // redirecionar para o início
        Store::redirect('inicio', true);
    }

    // ===========================================================
    public function perfil_admin()
    {

        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }


        // buscar dados do usuario
        $admin_model = new AdminModel();
        $dados = ['usuario' => $admin_model->buscar_admin($_SESSION['admin'])];
        // Store::printData($dados);
        // já existe um admin logado
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/parfil_admin',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }


    // Funcionalidade

    //horarios
    public function horarios()
    {
        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        $admin_model = new AdminModel();

        $dados = [
            'horarios' => $admin_model->lista_horarios()
        ];

        // já existe um admin logado
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/horarios',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function criar_horarios()
    {
        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        // verificar post
        if (!$_SERVER['REQUEST_METHOD'] === 'POST') {
            Store::redirect('horarios', true);
            return;
        }

        $admin_model = new AdminModel();

        if ($_POST['data'] <= date('Y-m-d H:i:s')) {
            $_SESSION['erro'] = 'Não Pode enserir datas passadas';
            Store::redirect('horarios', true);
            return;
        }

    
        // verifica se ja tem horario nessa data
        if ($admin_model->verificar_horario($_POST['data'])) {

            Store::redirect('horarios', true);
            return;
        }

        // Store::printData($_POST);
        $data = $_POST['data'];
        $hora_inicio = $_POST['hora_inicio'];
        $hora_fim = $_POST['hora_fim'];
        $intervalo = $_POST['intervalo'];
        $capacidade = $_POST['capacidade'];

        $admin_model->criar_horarios($data, $hora_inicio, $hora_fim, $intervalo, $capacidade);

        Store::redirect('horarios', true);
    }

    // ===========================================================
    public function delete_horario()
    {

        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        $id = $_GET['id'];
        $admin_model = new AdminModel();
        $admin_model->delete_horario($id);

        Store::redirect('horarios', true);
    }

    // Agendamento
    public function lista_agendamento()
    {

        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        $filtros = [
            'pendente' => 'PENDENTE',
            'em_processamento' => 'EM PROCESSAMENTO',
            'cancelada' => 'CANCELADO',
            'enviada' => 'ENVIADA',
            'concluido' => 'CONCLUIDO',
        ];

        $filtro = '';
        if (isset($_GET['f'])) {


            // verifica se a variável é uma key dos filtros
            if (key_exists($_GET['f'], $filtros)) {
                
                $filtro = $filtros[$_GET['f']];
            }
        }

        $admin_model = new AdminModel();

        $dados = [
            'agendamentos' => $admin_model->lista_agendamento($filtro),
            'filtro' => $filtro
        ];

        // Store::printData($dados);
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/agendamento',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function detalhe_agendamento()
    {

        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        $admin_model = new AdminModel();

        //buscar o id_agendamento
        $id_agendamento = null;

        if (isset($_GET['e'])) {
            $id_agendamento = Store::aesDesencriptar($_GET['e']);
        }
        if (gettype($id_agendamento) != 'string') {
            Store::redirect('inicio', true);
            return;
        }
        $dados = [
            'detalhe_agendamento' => $admin_model->buscar_detalhes_agendamento($id_agendamento)
        ];

        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/detalhe_agendamento',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function agendamento_alterar_estado()
    {
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        //buscar o id_agendamento
        $id_agendamento = null;
        if (isset($_GET['e'])) {
            $id_agendamento = Store::aesDesencriptar($_GET['e']);
        }
        if (gettype($id_agendamento) != 'string') {
            Store::redirect('inicio', true);
            return;
        }

        // buscar o novo estado
        $estado = null;
        if (isset($_GET['s'])) {
            $estado = $_GET['s'];
        }
        if (!in_array($estado, STATUS)) {
            Store::redirect('inicio', true);
            return;
        }

        // regras de negócio para gerir a encomenda (novo estado)

        // atualizar o estado da encomenda na base de dados
        $admin_model = new AdminModel();
        $admin_model->atualizar_status_agendamento($id_agendamento, $estado);

        // redireciona para a página da própria encomenda
        Store::redirect('detalhe_agendamento&e=' . $_GET['e'], true);
    }


    // emissao
    public function lista_pedido_emissao()
    {
        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        $filtros = [
            'pendente' => 'PENDENTE',
            'em_processamento' => 'EM PROCESSAMENTO',
            'cancelada' => 'CANCELADA',
            'enviada' => 'ENVIADA',
            'concluido' => 'CONCLUIDO',
        ];

        $filtro = '';
        if (isset($_GET['f'])) {

            // verifica se a variável é uma key dos filtros
            if (key_exists($_GET['f'], $filtros)) {
                $filtro = $filtros[$_GET['f']];
            }
        }

        $admin_model = new AdminModel();

        $dados = [
            'lista_pedidos' => $admin_model->lista_pedidos_emissao($filtro),
            'filtro' => $filtro
        ];

        // Store::printData($dados);
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/lista_pedido_emissao',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    public function detalhe_emissao()
    {

        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        $admin_model = new AdminModel();

        //buscar o id_agendamento
        $id_documento = null;

        if (isset($_GET['e'])) {
            $id_documento = Store::aesDesencriptar($_GET['e']);
        }
        if (gettype($id_documento) != 'string') {
            Store::redirect('inicio', true);
            return;
        }



        // Store::printData($admin_model->buscar_detalhes_emissao($id_documento)->nome);
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/detalhe_emissao',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], ['detalhe_emissao' => $admin_model->buscar_detalhes_emissao($id_documento)]);
    }

    // emissao_alterar_estado
    // ===========================================================
    public function emissao_alterar_estado()
    {
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        //buscar o id_agendamento
        $id_documento = null;
        if (isset($_GET['e'])) {
            $id_documento = Store::aesDesencriptar($_GET['e']);
        }
        if (gettype($id_documento) != 'string') {
            Store::redirect('inicio', true);
            return;
        }

        // buscar o novo estado
        $estado = null;
        if (isset($_GET['s'])) {
            $estado = $_GET['s'];
        }
        if (!in_array($estado, STATUS)) {
            Store::redirect('inicio', true);
            return;
        }

        // regras de negócio para gerir a encomenda (novo estado)

        // atualizar o estado da encomenda na base de dados
        $admin_model = new AdminModel();
        $admin_model->atualizar_status_emissao($id_documento, $estado);

        // redireciona para a página da própria encomenda
        Store::redirect('detalhe_emissao&e=' . $_GET['e'], true);
    }


    static public function averbamento($id_documento)
    {

        $model = new Servicos();
        $dados = $model->detalhes_do_pedido($id_documento);

        // criar o PDF com os detalhes do documento
        setlocale(LC_TIME, 'pt_BR', 'pt_BR_utf-8', 'portuguese');
        $timestemp = strtotime($dados->created_at);
        $data = strftime('%d de %B de %Y', $timestemp);

        $timestemp = strtotime($dados->data_emissao_bilhete);
        $data_emissao_bilhete = strftime('%d de %B de %Y', $timestemp);

        $timestemp = strtotime($dados->data_nasc);
        $data_nasc = strftime('%d de %B de %Y', $timestemp);

        $mpdf = new \Mpdf\Mpdf();

        $mpdf->WriteHTML('
            <!DOCTYPE html>
            <html lang="pt">
                <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Certificado do Registo Criminal</title>
            <style>
                body {
                    font-family: Arial, sans-serif;    }
                    p{
                    font-size: 15px;
                    line-height: 2.8;
                    text-align: justify;
                    font-style: italic;
                    }
                .header, .footer {
                    text-align: center;
                }
                .content {
                    margin: 20px 0;
                }
                .certificado {
                    padding: 20px;
                }

                img{
                width: 70px;
                height: 70px;
                }

                    </style>
                    </head>
                    <body>
                    
                    <div class="header">
                        <center><img src="../assets/img/angola.png" alt=""></center>
                        <h5 style="margin-top: 30px;">REPÚBLICA DE ANGOLA</h5>
                        <h5 style="margin: 0;">MINISTÉRIO DA JUSTIÇA E DOS DIREITOS HUMANOS</h5>
                        <h5 style="margin: 0;">Direcção Nacional do Arquivo de Identificação Civil e Criminal</h5>
                    </div>

                    <div class="content">
                        <div class="certificado">

                            <p>Certificado N°: <strong>' . $dados->numero_certificado . '</strong></p>

                            <strong>Certifico para os devidos fins que:</strong>
                            <p>
                                Nome: <strong>' . $dados->nome . ' ' . $dados->sobrenome . ' </strong><br>
                                Número de Identificação: <strong>' . $dados->bilhete . '</strong><br>
                                Serviço Escolhido: <strong>' . $dados->designacao . '</strong><br>
                                Data do Registro: <strong>' . $data . '</strong><br>
                            </p>
                            <p>
                                O referido cliente solicitou o serviço mencionado acima, e este foi devidamente registrado no sistema da instituição responsável, conforme protocolo interno.
                            </p>
                            <p>
                                Este documento é válido para fins de comprovação junto aos órgãos competentes ou qualquer outra finalidade legal.
                            </p>

                            <i><p style="text-align: center; margin-top: 20px;">Luanda, ' . $data . '</p></i>


                            <p style="text-align: right; margin-top: 40px;">
                                <strong>A Directora Nacional,</strong><br>
                                <img style="width: 200px;" src="../assets/img/assinatura.jpg" alt="">
                            </p>
                            <p>Este certificado é válido por 90 dias
                            <strong>Código de Validação:</strong> ' . $dados->codigo . '</p>


                    </div>
                    </div>

                    </body>
                    </html>
        ');
        // <?php echo date('D, M d / Y', strtotime($data));

        $mpdf->Output();
    }

    public function criar_pdf_emissao()
    {

        // vai buscar os dados  do documento
        $id_documento = Store::aesDesencriptar($_GET['e']);
        $model = new Servicos();
        $dados = $model->detalhes_do_pedido($id_documento);

        // se for averbamneto mostrar
        if ($dados->designacao != 'Registro Criminal') {

            $this->averbamento($id_documento);
        }

        // Store::printData($dados);
        // criar o PDF com os detalhes do documento
        setlocale(LC_TIME, 'pt_BR', 'pt_BR_utf-8', 'portuguese');
        $timestemp = strtotime($dados->created_at);
        $data = strftime('%d de %B de %Y', $timestemp);

        $timestemp = strtotime($dados->data_emissao_bilhete);
        $data_emissao_bilhete = strftime('%d de %B de %Y', $timestemp);

        $timestemp = strtotime($dados->data_nasc);
        $data_nasc = strftime('%d de %B de %Y', $timestemp);


        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML('
            <!DOCTYPE html>
            <html lang="pt">
                <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Certificado do Registo Criminal</title>
            <style>
                body {
                    font-family: Arial, sans-serif;    }
                    p{
                    font-size: 15px;
                    line-height: 2.8;
                    text-align: justify;
                    font-style: italic;
                    }
                .header, .footer {
                    text-align: center;
                }
                .content {
                    margin: 20px 0;
                }
                .certificado {
                    padding: 20px;
                }

                img{
                width: 70px;
                height: 70px;
                }

                    </style>
                    </head>
                    <body>
                    <div class="header">
                        <center><img src="../assets/img/angola.png" alt=""></center>
                        <h5 style="margin-top: 30px;">REPÚBLICA DE ANGOLA</h5>
                        <h5 style="margin: 0;">MINISTÉRIO DA JUSTIÇA E DOS DIREITOS HUMANOS</h5>
                        <h5 style="margin: 0;">Direcção Nacional do Arquivo de Identificação Civil e Criminal</h5>
                    </div>

                    <div class="content">
                        <div class="certificado">
                            <h2 style="text-align: center;">CERTIFICADO DO REGISTO CRIMINAL</h2>

                            <p style="margin-bottom: 50px;"><strong>Certificado N°: ' . $dados->numero_certificado . '</strong></p>

                            <p style="margin-top: 50px;">Este certificado destina-se a ' . $dados->fins . '.</p>

                            <p style="margin-top: 50px;">Certifico que da base de dados desta Direcção nada consta a 
                            respeito de <strong>' . $dados->nome . ' ' . $dados->sobrenome . '</strong>, 
                            titular do Bilhete de Identidade <strong>' . $dados->bilhete . '</strong>, emitido em 
                            NOSSO CENTRO, aos ' . $data_emissao_bilhete . ', filho de ' . $dados->nome_pai . ' 
                            e de ' . $dados->nome_mae . ', nascido a ' . $data_nasc . ', 
                            estado civil ' . $dados->estado_civil . ', natural da Província de ' . $dados->provincia . ', 
                            Município de ' . $dados->municipio . ', Comuna de ' . $dados->comuna . '.</p>

                            <i><p style="text-align: center; margin-top: 20px;">Luanda, ' . $data . '</p></i>


                            <p style="text-align: right; margin-top: 40px;">
                                <strong>A Directora Nacional,</strong><br>
                                <img style="width: 200px;" src="../assets/img/assinatura.jpg" alt="">
                            </p>
                            <p>Este certificado é válido por 90 dias
                            <strong>Código de Validação:</strong> ' . $dados->codigo . '</p>


                    </div>
                    </div>

                    </body>
                    </html>
        ');
        // <?php echo date('D, M d / Y', strtotime($data));

        $mpdf->Output();
    }

    public function ver_anexo()
    {

        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // verificar se veio o mone do bilhete
        if (!isset($_GET['n'])) {
            //redirecina para a pagina do detalhe insrição
            Store::redirect('inicio', true);
        }

        $nome_bilhete = $_GET['n'];

        // die($nome_bilhete);
        $pdf = new PDF();
        if (pathinfo($nome_bilhete, PATHINFO_EXTENSION) == 'pdf') {

            $pdf->set_template(ANEXOS_PATH . $nome_bilhete);
            $pdf->apresentar_pdf();
        } else {

            $pdf->set_imagem(ANEXOS_PATH . $nome_bilhete);
            $pdf->apresentar_pdf();
        }
    }







    // Serviços
    public function servicos()
    {
        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        $admin_model = new AdminModel();
        $dados = ['servicos' => $admin_model->servicos()];

        // já existe um admin logado
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/servicos',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    // ver servico
    public function ver_servico()
    {
        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        $id = $_GET['id'];
        $admin_model = new AdminModel();
        $dados = ['servico' => $admin_model->buscar_servicos($id), 'requisitos' => $admin_model->requisitos($id)];

        // já existe um admin logado
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/detalhe_servico',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    //alterar o estado do serviço
    public function marcar_agendado()
    {

        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        if (!isset($_GET['id'])) {
            Store::redirect('inicio');
            return;
        }

        $id = $_GET['id'];
        $acao = $_GET['opcao'];

        $admin_model = new AdminModel();

        if ($acao == 'desativar') {
            $admin_model->desativar_servico_agendado($id);
        } elseif ($acao == 'ativar') {

            $admin_model->ativar_servico_agendado($id);
        }

        Store::redirect('lista_servicos', true);
        return;
    }


    public function marcar_emissao()
    {

        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        if (!isset($_GET['id'])) {
            Store::redirect('inicio');
            return;
        }

        $id = $_GET['id'];
        $acao = $_GET['opcao'];

        $admin_model = new AdminModel();

        if ($acao == 'desativar') {
            $admin_model->desativar_servico_emissao($id);
        } elseif ($acao == 'ativar') {

            $admin_model->ativar_servico_emissao($id);
        }

        Store::redirect('lista_servicos', true);
        return;
    }


    // adicionar_requisitos
    public function adicionar_requisitos()
    {
        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        $id = $_POST['id_servico'];
        if (!$_SERVER['REQUEST_METHOD'] === 'POST') {
            Store::redirect('servicos', true);
            return;
        }

        if (empty($_POST['documento'])) {
            $this->novo_servico();
            $_SESSION['mensagem'] = 'Todos os campos obrigatórios';
            return;
        }

        if (empty($_POST['status'])) {
            $this->novo_servico();
            $_SESSION['mensagem'] = 'Todos os campos obrigatórios';
            return;
        }

        // guardar na base de dados
        $admin_model = new AdminModel();
        $admin_model->salvar_requisitos();

        Store::redirect('ver_servico&id=' . $id, true);
    }


    //adiconar
    public function novo_servico()
    {
        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        // já existe um admin logado
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/novo_servico',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ]);
    }

    // ===========================================================
    public function adicionar_servico_submit()
    {

        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        if (!$_SERVER['REQUEST_METHOD'] === 'POST') {
            Store::redirect('servicos', true);
            return;
        }

        if (empty($_POST['servico'])) {
            $_SESSION['mensagem'] = 'Todos os campos obrigatórios';
            $this->novo_servico();
            return;
        }

        if (empty($_POST['preco'])) {
            $_SESSION['mensagem'] = 'Todos os campos obrigatórios';
            $this->novo_servico();
            return;
        }



        // guardar na base de dados
        $admin_model = new AdminModel();
        $admin_model->salvar_servico();

        Store::redirect('lista_servicos', true);
    }

    // ===========================================================
    public function editar_servico()
    {
        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        $admin_model = new AdminModel();

        $dados = ['servico' => $admin_model->buscar_servicos($_GET['id'])];

        // já existe um admin logado
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/editar_servico',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function editar_servico_submit()
    {
        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        if (!$_SERVER['REQUEST_METHOD'] === 'POST') {
            Store::redirect('lista_servicos', true);
            return;
        }

        if (empty($_POST['servico'])) {
            $this->novo_servico();
            $_SESSION['mensagem'] = 'Todos os campos obrigatórios';
            return;
        }

        if (empty($_POST['preco'])) {
            $this->novo_servico();
            $_SESSION['mensagem'] = 'Todos os campos obrigatórios';
            return;
        }



        // guardar na base de dados
        $admin_model = new AdminModel();
        $admin_model->servico_editar();

        Store::redirect('lista_servicos', true);
    }

    // ===========================================================
    // CLIENTES
    // ===========================================================
    public function lista_usuarios()
    {
        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // vai buscar a lista de clientes
        $ADMIN = new AdminModel();
        $usuarios = $ADMIN->lista_usuarios();

        // Store::printData($usuarios);
        $data = [
            'usuarios' => $usuarios
        ];

        // apresenta a página da lista de clientes
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/lista_usuario',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ], $data);
    }

    public function novo_utilizador()
    {
        if (!Store::adminLogado()) {
            Store::redirect('login', true);
            return;
        }

        // já existe um admin logado
        Store::Layout_admin([
            'admin/layouts/html_header',
            'admin/novo_utilizador',
            'admin/layouts/footer',
            'admin/layouts/html_footer',
        ]);
    }

    public function cadastar_admin_submit()
    {

        // verifica se existe um admin logado
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        // print_r($_POST);
        // die();
        //Verificar se houve submissão de um formulario
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('lista_usuarios', true);
            return;
        }


        // validações dos campos 
        $camposObrigatorios = ['nome', 'sobrenome', 'telefone', 'endereco', 'text_senha_1', 'text_email'];
        $erros = [];

        // Verificar cada campo individualmente
        foreach ($camposObrigatorios as $campo) {
            if (empty($_POST[$campo])) {
                $erros[] = ucfirst(str_replace('_', ' ', $campo)) . " é obrigatório.";
            }
        }

        // Se houver erros, armazenar e redirecionar
        if (!empty($erros)) {
            $_SESSION['erro'] = implode('<br>', $erros);
            $this->novo_utilizador();
            return;
        }

        // telefone
        if (!Store::validar_numero($_POST['telefone'])) {
            $_SESSION['erro'] = "Número Invalido";
            $this->novo_utilizador();
            return;
        }


        if (!filter_var(trim($_POST['text_email']), FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro'] = 'Email Invalido.';
            $this->novo_utilizador();
            return;
        }

        // verifica se senha 1 = senha 2
        if ($_POST['text_senha_1'] !== $_POST['text_senha_2']) {
            // as passwords são diferentes
            $_SESSION['erro'] = 'As senhas não estão iguais.';
            $this->novo_utilizador();
            return;
        }



        //2. Verificar se existe um user com o mesmo email
        $admin_model = new AdminModel();
        if ($admin_model->verificar_email_existe($_POST['text_email'])) {
            $_SESSION['erro'] = 'Já existe um email associado a essa conta';
            Store::redirect('novo_utilizador', true);
            return;
        }

        //enserir usuario na base de dados e devolver a senha
        $admin_model->registar_admin();

        Store::redirect('lista_usuarios', true);
    }


    public function atualizar_foto()
    {

        //Verifica se ja existe sessão
        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        $admin_model = new AdminModel();
        $admin_model->actualizar_foto_perfil();


        $_SESSION['admin_foto'] = $admin_model->buscar_admin($_SESSION['admin'])['dados_pessoais']->foto;
        Store::redirect('perfil_admin', true);
    }

    public function editar_admin_submit()
    {

        // verifica se existiu submissão de formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('', true);
            return;
        }

        // validações dos campos 
        $camposObrigatorios = ['nome', 'sobrenome', 'email', 'endereco'];
        $erros = [];

        // Verificar cada campo individualmente
        foreach ($camposObrigatorios as $campo) {
            if (empty($_POST[$campo])) {
                $erros[] = ucfirst(str_replace('_', ' ', $campo)) . " é obrigatório.";
            }
        }

        // Se houver erros, armazenar e redirecionar
        if (!empty($erros)) {
            $_SESSION['erro'] = implode('<br>', $erros);
            Store::redirect('perfil_admin', true);
            return;
        }



        if (!filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro'] = 'Email Invalido.';
            Store::redirect('perfil_admin', true);
            return;
        }
        // validar se este email já existe noutra conta de cliente
        $admin_model = new AdminModel();
        $existe_noutra_conta = $admin_model->verificar_email_existe($_SESSION['admin'], $_POST['email']);
        if ($existe_noutra_conta) {
            $_SESSION['erro'] = "O email já pertence a outro usuario.";
            Store::redirect('perfil_admin', true);
            return;
        }


        // atualizar os dados do admin na base de dados
        $admin_model->atualizar_dados_perfil();

        // atualizar os dados do cliente na sessao
        $_SESSION['admin_usuario'] = $_POST['email'];

        // redirecionar para a página do perfil
        Store::redirect('perfil_admin', true);
    }


    public function buscar_numero()
    {
        // Verificar se o ID do evento foi fornecido na requisição
        if (isset($_GET['id'])) {
            // Supondo que você tenha uma lógica para buscar os detalhes do evento no banco de dados
            $id = $_GET['id'];

            // Aqui você busca os detalhes do evento com o ID fornecido
            $admin_model = new AdminModel();

            // e os envia de volta como uma resposta JSON
            $telefone = $admin_model->buscar_telefone($id); // Função fictícia para buscar detalhes do evento

            // Enviar os detalhes do evento como resposta JSON
            echo json_encode($telefone);
        } else {
            // Se o ID do evento não foi fornecido, envie uma resposta de erro
            http_response_code(400); // Bad Request
            echo json_encode(array('mensagem' => 'ID do telefone não fornecido.'));
        }
    }


    public function editar_numero_admin()
    {


        // Verificar se a requisição é do tipo POST
        if (!$_SERVER["REQUEST_METHOD"] == "POST") {
            echo json_encode(array("erro" => "Requisição inválida."));
        }


        // Verificar se os dados do evento foram recebidos
        if (!isset($_POST["numero"])) {

            echo json_encode(array("erro" => "Dados do evento não foram recebidos."));
        }

        // Recuperar os dados do evento
        $id = $_POST["id"];
        $numero = $_POST["numero"];

        // Processar esses dados e salvá-los no banco de dados
        $admin_model = new AdminModel();
        $admin_model->editar_telefone($id, $numero);


        // Sucesso! Os dados do evento foram salvos no banco de dados
        echo json_encode(array("mensagem" => "Evento atualizado com sucesso $id. $numero"));
    }

    public function novo_numero()
    {

        $dados = filter_input_array(INPUT_POST, FILTER_DEFAULT);

        //Verifica se um admim esta logado
        if (!Store::adminLogado()) {
            Store::redirect('admin_login', true);
            return;
        }

        $numero = trim($dados['numero']);


        $admin_model = new AdminModel();
        $admin_model->adicionar_telefone_admin($numero, $_SESSION['admin']);

        Store::redirect('perfil_admin', true);
    }


    public function delete_numero()
    {

        if (!Store::adminLogado()) {
            Store::redirect('', true);
            return;
        }

        $id = $_GET['id'];

        $parametro = [
            ':id' => $id
        ];

        $db = new Database();
        $db->update("UPDATE tb_telefone SET ativo = 0 WHERE id = :id", $parametro);

        Store::redirect('perfil_admin', true);
    }

    public function ativar_desativar_usuario()
    {


        if (!Store::adminLogado()) {
            Store::redirect('inicio', true);
            return;
        }

        $opcao = $_GET['opcao'];
        $id = $_GET['id'];

        $admin_model = new AdminModel();

        //verificação
        if(!$admin_model->validar_delete($id)) {

            Store::redirect('lista_usuarios', true);
            return;
        }

        switch ($opcao) {
            case 'off':
                # desativar
                $admin_model->desativar_usuario($id);
                break;

            case 'on':
                # ativar
                $admin_model->ativar_usuario($id);
                break;
        }


        Store::redirect('lista_usuarios', true);
    }
}
