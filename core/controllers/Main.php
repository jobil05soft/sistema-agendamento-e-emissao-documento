<?php

namespace core\controllers;

use core\classes\Store;
use core\classes\PDF;
use core\models\Agendamento;
use core\models\Clientes;
use core\models\Servicos;
use DateTime;

class Main
{


    public function not_fund()
    {
        Store::Layout([
            'layouts/html_header',
            'not_fund',
            'layouts/html_footer',
        ]);
    }
    // ===========================================================
    public function index()
    {

        // limpar sessões
        if (isset($_SESSION['dados_agendamento'])) {
            unset($_SESSION['dados_agendamento']);
            unset($_SESSION['dados']);
        }

        $servicos = new Servicos();

        // buscar informação à base de dados
        $lista_servicos = $servicos->lista_servicos();

        $dados = [
            'servicos' => $lista_servicos
        ];

        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'inicio',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    public function lista_servicos()
    {
        $ser = new Servicos();
        $dados['servicos'] = $ser->lista_servicos();

        Store::Layout([
            'layouts/html_header',
            'lista_servicos',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function detalhe_servico()
    {

        $id = Store::aesDesencriptar($_GET['id']);
        // buscar a lista de produtos disponíveis
        $servicos = new Servicos();

        // buscar informação à base de dados
        $servico = $servicos->detalhe_servico($id);

        // Store::printData($requisito);
        $dados = [
            'servico' => $servico
        ];

        Store::Layout([
            'layouts/html_header',
            'detalhe_servicos',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
        // Store::Layout(['servicos']);
    }

    // ===========================================================
    public function novo_cliente()
    {

        // verifica se já existe sessão aberta
        if (Store::clienteLogado()) {
            $this->index();
            return;
        }

        // apresenta o layout para criar um novo utilizador
        Store::Layout([
            'criar_cliente'
        ]);
    }

    // ===========================================================
    public function criar_cliente()
    {

        // verifica se já existe sessao
        if (Store::clienteLogado()) {
            $this->index();
            return;
        }

        // verifica se houve submissão de um formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->index();
            return;
        }

        // validações dos campos 
        $camposObrigatorios = ['nome', 'sobrenome'];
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
            $this->novo_cliente();
            return;
        }
        // verifica se senha 1 = senha 2
        if ($_POST['text_senha_1'] !== $_POST['text_senha_2']) {

            // as passwords são diferentes
            $_SESSION['erro'] = 'As senhas não estão iguais.';
            $this->novo_cliente();
            return;
        }

        if (!filter_var(trim($_POST['text_email']), FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro'] = 'Email Invalido.';
            $this->novo_cliente();
            return;
        }

        // verifica na base de dados se existe cliente com mesmo email
        $cliente = new Clientes();

        if ($cliente->verificar_email_existe($_POST['text_email'])) {

            $_SESSION['erro'] = 'Já existe um cliente com o mesmo email.';
            $this->novo_cliente();
            return;
        }

        // inserir novo cliente na base de dados
        $cliente->registar_cliente();

        // apresenta o layout para informar o envio do email
        Store::Layout([
            'layouts/html_header',
            'criar_cliente_sucesso',
            'layouts/footer',
            'layouts/html_footer',
        ]);
    }



    // ===========================================================
    public function login()
    {

        // verifica se já existe um utilizador logado
        if (Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // apresentação do formulário de login
        Store::Layout([
            'login_frm',
        ]);
    }

    // ===========================================================
    public function login_submit()
    {

        // verifica se já existe um utilizador logado
        if (Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // verifica se foi efetuado o post do formulário de login
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('inicio');
            return;
        }

        // validar se os campos vieram corretamente preenchidos
        if (
            !isset($_POST['text_usuario']) ||
            !isset($_POST['text_senha']) ||
            !filter_var(trim($_POST['text_usuario']), FILTER_VALIDATE_EMAIL)
        ) {
            // erro de preenchimento do formulário
            $_SESSION['erro'] = 'Login inválido';
            Store::redirect('login');
            return;
        }

        // prepara os dados para o model
        $usuario = trim(strtolower($_POST['text_usuario']));
        $senha = trim($_POST['text_senha']);

        // carrega o model e verifica se login é válido
        $cliente = new Clientes();
        $resultado = $cliente->validar_login($usuario, $senha);


        // analisa o resultado
        if (is_bool($resultado)) {

            // login inválido
            $_SESSION['erro'] = 'Login inválido';
            Store::redirect('login');
            return;
        } else {

            // busca o id do cliente para colocar na sessão
            $id_cliente = $cliente->buscar_id_cliente($resultado->id_pessoa);

            // login válido. Coloca os dados na sessão
            $_SESSION['cliente'] = $id_cliente;
            $_SESSION['usuario'] = $resultado->email;
            $_SESSION['nome_cliente'] = $resultado->nome;
            $_SESSION['cliente_foto'] = $resultado->foto;


            // redirecionar para o local correto
            if (isset($_SESSION['tmp'])) {

                // remove a variável temporária da sessão
                unset($_SESSION['tmp']);

                // redireciona 
                Store::redirect('emitir');
            } else {

                // redirectionamento para a loja
                Store::redirect('inicio');
            }
        }
    }


    // ===========================================================
    public function logout()
    {

        // remove as variáveis da sessão
        unset($_SESSION['cliente']);
        unset($_SESSION['usuario']);
        unset($_SESSION['nome_cliente']);
        unset($_SESSION['cliente_foto']);

        // redireciona para o início da loja
        Store::redirect('inicio');
    }

    // ===========================================================
    // REGRAS DE AGENDAMENTO
    // ===========================================================
    public function pagina_agendamento()
    {

        // verifica se tem dados na sessão do agendamento
        if (isset($_SESSION['dados_agendamento'])) {

            unset($_SESSION['dados_agendamento']);
        }

        $dados = [];
        // verificar se ter cliente logado
        if (Store::clienteLogado()) {

            // buscar dados do cliente
            $cliente = new Clientes();

            $dados = [
                'cliente' => $cliente->buscar_dados_cliente($_SESSION['cliente']),
            ];
        }

        // buscar os serviços que podem ser agendados
        $ser = new Servicos();


        $dados['servicos'] = $ser->lista_servicos_agendados();

        Store::Layout([
            'layouts/html_header',
            'pagina_agendamento',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    public function pagina_agendamento_submit()
    {

        // verifica se houve submissão de um formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->index();
            return;
        }


        // validações dos campos 
        $camposObrigatorios = ['nome', 'telefone', 'email', 'morada', 'servico'];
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
            $this->pagina_agendamento();
            return;
        }

        // telefone
        if (!Store::validar_numero($_POST['telefone'])) {
            $_SESSION['erro'] = 'Numero do telefone Invalido.';
            $this->pagina_agendamento();
        }

        if (!filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro'] = 'Email Invalido.';
            $this->pagina_agendamento();
            return;
        }

        // guarda os dados na sessão
        $_SESSION['dados_agendamento'] = [
            'nome' => $_POST['nome'],
            'email' => $_POST['email'],
            'telefone' => $_POST['telefone'],
            'morada' => $_POST['morada'],
            'id_servico' => $_POST['servico']
        ];

        Store::redirect('agendamento_seguinte');
    }


    public function agendamento_seguinte()
    {
        // verifica se tem dados na sessão do agendamento
        if (!isset($_SESSION['dados_agendamento'])) {
            Store::redirect('inicio');
            return;
        }

        // buscar nome do serviço para aparecer na pagina
        $ser = new Servicos();
        $servico = $ser->detalhe_servico($_SESSION['dados_agendamento']['id_servico'])->designacao;
        $fim = $ser->detalhe_servico($_SESSION['dados_agendamento']['id_servico'])->fins;

        $dados = [
            // 'horarios' => $horario
            'servico' => $servico,
            'efeito' => $fim
        ];

        Store::Layout([
            'layouts/html_header',
            'escolher_horario',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    public function definir_horario()
    {

        // receber os dados via AJAX(axios)
        // $post = json_decode(file_get_contents('php://input'), true);

        // adiciona ou altera na sessão a variável 

        $_SESSION['dados_agendamento']['horario'] = $_GET['id_horario'];

        Store::redirect('agendamento_resumo');
    }

    public function cancelar()
    {

        unset($_SESSION['dados_agendamento']);
        $this->pagina_agendamento();
    }

    public function agendamento_resumo()
    {
        // verifica se tem o id do horario
        if (!isset($_SESSION['dados_agendamento']['horario'])) {

            if (!isset($_SESSION['dados_agendamento']) || count($_SESSION['dados_agendamento']) == 0) {
                Store::redirect('inicio');
                return;
            }

            Store::redirect('agendamento_seguinte');
        }

        // if (!isset($_SESSION['dados_agendamento']) || count($_SESSION['dados_agendamento']) == 0) {
        //     Store::redirect('inicio');
        //     return;
        // }

        // preparar os dados
        $dados_agendamento = [];
        $dados_agendamento['nome'] = $_SESSION['dados_agendamento']['nome'];
        $dados_agendamento['email'] = $_SESSION['dados_agendamento']['email'];
        $dados_agendamento['telefone'] = $_SESSION['dados_agendamento']['telefone'];
        $dados_agendamento['morada'] = $_SESSION['dados_agendamento']['morada'];


        $id_horario =  $_SESSION['dados_agendamento']['horario'];

        //codigo
        if (!isset($_SESSION['codigo'])) {
            $codigo = Store::gerarCodigo();
            $_SESSION['codigo'] = $codigo;
        }

        $dados_agendamento['codigo'] = $_SESSION['codigo'];

        $servico = new Servicos();
        $horario = $servico->data($id_horario);

        Store::Layout([
            'layouts/html_header',
            'resumo_agendamento',
            'layouts/footer',
            'layouts/html_footer',
        ], ['dados' => $dados_agendamento, 'horario' => $horario]);
    }

    public function concluir_agendamento()
    {

        if (!isset($_SESSION['dados_agendamento']) || count($_SESSION['dados_agendamento']) == 0) {
            Store::redirect('inicio');
            return;
        }

        // preparar os dados
        $dados_agendamento = [];
        $dados_agendamento['nome'] = $_SESSION['dados_agendamento']['nome'];
        $dados_agendamento['email'] = $_SESSION['dados_agendamento']['email'];
        $dados_agendamento['telefone'] = $_SESSION['dados_agendamento']['telefone'];
        $dados_agendamento['morada'] = $_SESSION['dados_agendamento']['morada'];

        $dados_agendamento['id_horario']  = $_SESSION['dados_agendamento']['horario'];
        $dados_agendamento['id_servico']  = $_SESSION['dados_agendamento']['id_servico'];

        //codigo
        $dados_agendamento['codigo'] = $_SESSION['codigo'];

        // guardar o agendamento na base de dados
        $agendamento = new Agendamento();
        $created_at = $agendamento->guardar_agendamento($dados_agendamento);

        
        // tiar os dados da sessão
        unset($_SESSION['dados_agendamento']);
        unset($_SESSION['codigo']);


        // ------------------------------------------------------------------------
        // GERA O PDF
        // MECAMISMO DO PDF


        $ser = new Servicos();

        // buscar data e hora
        $dados_agendamento['data'] = $ser->data($dados_agendamento['id_horario'])->data;
        $dados_agendamento['hora'] = $ser->data($dados_agendamento['id_horario'])->hora;

        // buscar o servico
        $servico = $ser->detalhe_servico($dados_agendamento['id_servico']);

        // instancia da classe pdf
        $pdf = new PDF();
        $pdf->set_template(getcwd() . '/assets/Templates/comprovativo_agendamento.pdf');

        //prepara as configurações base do pdf
        $pdf->set_font_family('Arial');
        $pdf->set_size('14px');
        $pdf->set_font_weight('bold');

        // data
        $data = new DateTime($created_at);
        $pdf->posicao_dimensao(188, 337, 160, 20);
        $pdf->escrever($data->format("d/m/Y H:i"));

        // Código
        $pdf->posicao_dimensao(585, 337, 160, 20);
        $pdf->escrever($dados_agendamento['codigo']);

        // Nome
        $pdf->posicao_dimensao(213, 445, 500, 20);
        $pdf->escrever($dados_agendamento['nome']);

        // Telefone
        $pdf->posicao_dimensao(160, 475, 500, 20);
        $pdf->escrever($dados_agendamento['telefone']);

        // Email
        $pdf->posicao_dimensao(140, 504, 500, 20);
        $pdf->escrever($dados_agendamento['email']);

        // morada
        $pdf->posicao_dimensao(165, 533, 500, 20);
        $pdf->escrever($dados_agendamento['morada']);

        // Serviço
        $pdf->posicao_dimensao(151, 639, 500, 20);
        $pdf->escrever($servico->designacao . ' - ' . $servico->fins);

        // Data do agendamento
        $pdf->posicao_dimensao(136, 669, 500, 20);
        $pdf->escrever(date('d/m/Y', strtotime($dados_agendamento['data'])));

        // hora
        $pdf->posicao_dimensao(137, 699, 500, 20);
        $pdf->escrever(date('H:i', strtotime($dados_agendamento['hora'])));

        // APP NAME
        $pdf->posicao_dimensao(600, 1010, 500, 20);
        $pdf->set_font_weight('regular');
        $pdf->escrever('Sistema web ' . '<strong>SAO</strong>');

        $permissoes = [
            'print'
        ];

        $pdf->set_permissoes($permissoes);

        // nome do pdf
        $ficheiro = 'AG-comprovativo-AG ' . $dados_agendamento['codigo'] . '_' . date('ymdHis') . '.pdf';
        $pdf->salvar_pdf($ficheiro);

        
        Store::Layout([
            'layouts/html_header',
            'agendamento_sucesso',
            'layouts/footer',
            'layouts/html_footer',
        ], ['ficheiro' => $ficheiro]);
    }

    public function baixar_comprovativo()
    {

        if (!isset($_GET['n'])) {

            Store::redirect('inicio');
            return;
        }

        $ficheiro = $_GET['n'];

        $caminhoa_completo = PDF_PATH . $ficheiro;

        // verifica se o arquivo exixte
        if (!file_exists($caminhoa_completo)) {
            die('não encontrado');
            Store::redirect('inicio');
            return;
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($caminhoa_completo) . '"');
        header('Content-Length: ' . filesize($caminhoa_completo));
        readfile($caminhoa_completo);

        // apagar o file
        unlink($caminhoa_completo);


        Store::redirect('inicio');
    }


    // ===========================================================
    // REGRAS DE EMISSÃO
    // ===========================================================

    public function verificacao_emissao()
    {
        // verifica se existe cliente logado
        if (!isset($_SESSION['cliente'])) {

            // coloca na sessão um referrer temporário
            $_SESSION['tmp'] = true;

            // redirecionar para o quadro de login
            Store::redirect('login');
        } else {

            Store::redirect('emitir');
        }
    }


    public function emitir()
    {
        // buscar a lista dos serviços disponíveis
        $ser = new Servicos();
        $cliente = new Clientes();

        // buscar informação à base de dados
        $servicos = $ser->lista_servicos_emitidos();

        // Store::printData($servicos);
        $dados = [
            'servicos' => $servicos,
            'cliente' => $cliente->buscar_dados_cliente($_SESSION['cliente'])
            // 'tipos_certificados' => $ser->tipos_certificados()
        ];

        Store::Layout([
            'layouts/html_header',
            'pagina_emissao',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }


    public function emissao_sbumit()
    {
        //Verificar se houve submissão de um formulario
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('inicio');
            return;
        }



        // validações dos campos 
        $camposObrigatorios = ['nome', 'sobrenome', 'telefone', 'numero_bilhte', 'data_emissao', 'nome_do_pai', 'nome_da_mae', 'data_nascimento', 'estado_civil'];
        $erros = [];

        // Verificar cada campo individualmente
        foreach ($camposObrigatorios as $campo) {
            if (empty($_POST[$campo])) {
                $erros[] = '<li class="my-0">' . ucfirst(str_replace('_', ' ', $campo)) . " é obrigatório." . '</li>';
            }
        }

        // Se houver erros, armazenar e redirecionar
        if (!empty($erros)) {
            $_SESSION['erro'] = implode('<br>', $erros);
            $this->emitir();
            return;
        }

        if (!Store::validar_numero($_POST['telefone'])) {
            $_SESSION['erro'] = "Telefone Invalido";
            $this->emitir();
            return;
        }

        if (!Store::validar_bilhete($_POST['numero_bilhte'])) {
            $_SESSION['erro'] = "Número do Bilhete Invalido";
            $this->emitir();
            return;
        }

        if (!Store::validar_data_nascimento($_POST['data_nascimento'])) {
            $_SESSION['erro'] = "Data de nascminento Invalido";
            $this->emitir();
            return;
        }



        // buscar nome do documento
        $servico = new Servicos();
        $dados_servico['nome_servico'] = $servico->detalhe_servico($_POST['servico'])->designacao;
        $dados_servico['preco_servico'] = $servico->detalhe_servico($_POST['servico'])->preco;
        $dados_servico['fim'] = $servico->detalhe_servico($_POST['servico'])->fins;




        // echo $nome_servico . ' - ' . $preco_servico. ' - ' . $fim;
        // die();

        // pdf do BI
        if (isset($_FILES)) {
            $formatos = [
                'image/png',
                'image/jpeg',
                'application/pdf'
            ];

            foreach ($_FILES as $file) {

                if (!in_array($file['type'], $formatos)) continue;

                $ficheiro = date('ymdhis') . $file['name'];
                move_uploaded_file($file['tmp_name'], ANEXOS_PATH . $ficheiro);
            }
        }

        // salvar na base de dados

        $rup = $servico->salvar_pedido_emissao($ficheiro, $dados_servico);

        // enviar email 


        $_SESSION['dados'] = [
            'rup' => $rup,
            'preco' => $dados_servico['preco_servico']
        ];

        Store::redirect('pedido_emissao_sucesso');
    }


    public function pedido_emissao_sucesso()
    {

        if (!isset($_SESSION['dados'])) {
            Store::redirect('inicio');
            return;
        }

        $rup = $_SESSION['dados']['rup'];
        $valor = $_SESSION['dados']['preco'];

        unset($_SESSION['dados']);

        Store::Layout([
            'layouts/html_header',
            'pedido_emissao_sucesso',
            'layouts/footer',
            'layouts/html_footer',
        ], ['rup' => $rup, 'valor' => $valor]);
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
                        <center><img src="assets/img/Ínsignia de Angola.jpg" alt=""></center>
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
                                <img style="width: 200px;" src="assets/img/assinatura.jpg" alt="">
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

    // ===========================================================
    // PAINEL DO USUARIO
    // ===========================================================

    public function painel()
    {

        // buscar os pedidos pendetes
        $ser = new Servicos();
        $pedidos = $ser->pedidos_pendetes($_SESSION['cliente']);
        $agendamento = $ser->agendamentos_pendetes($_SESSION['cliente']);


        Store::Layout([
            'usuario/layouts/html_header',
            'usuario/home',
            'usuario/layouts/footer',
            'usuario/layouts/html_footer',
        ], [
            'pedidos' => $pedidos,
            'agendamento' => $agendamento
        ]);
    }

    // ===========================================================
    public function perfil()
    {

        // verifica se existe um utilizador logado
        if (!Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // buscar informações do client
        $cliente = new Clientes();
        $dtemp = $cliente->buscar_dados_cliente($_SESSION['cliente']);

        $dados_cliente = [
            'Email' => $dtemp->email,
            'Nome completo' => $dtemp->nome . ' ' . $dtemp->sobrenome,
            'Telefone' => $dtemp->telefone,
            'Morada' => $dtemp->comuna,
            'Tipo de Usuario' => $dtemp->tipo_user
        ];

        $dados = [
            'dados_cliente' => $dados_cliente
        ];

        // apresentação da página de perfil
        Store::Layout([
            'usuario/layouts/html_header',
            'usuario/perfil',
            'usuario/layouts/footer',
            'usuario/layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function alterar_dados_pessoais()
    {
        // verifica se existe um utilizador logado
        if (!Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // vai buscar os dados pessoais
        $cliente = new Clientes();
        $dados = [
            'dados_pessoais' => $cliente->buscar_dados_cliente($_SESSION['cliente'])
        ];

        // apresentação da página de perfil
        Store::Layout([
            'usuario/layouts/html_header',
            'usuario/editar_dados',
            'usuario/layouts/footer',
            'usuario/layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function alterar_dados_pessoais_submit()
    {
        // verifica se existe um utilizador logado
        if (!Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // verifica se existiu submissão de formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('inicio');
            return;
        }

        // validar dados
        $email = trim(strtolower($_POST['text_email']));
        $nome_completo = trim($_POST['text_nome_completo']);
        $telefone = trim($_POST['text_telefone']);
        $sobrenome = trim($_POST['text_sobrenome']);
        $morada = trim($_POST['text_morada']);


        // validar se é email válido
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro'] = "Endereço de email inválido.";
            $this->alterar_dados_pessoais();
            return;
        }

        // validar rapidamente os restantes campos
        if (empty($nome_completo)) {
            $_SESSION['erro'] = "Preencha corretamente o formulário.";
            $this->alterar_dados_pessoais();
            return;
        }

        // validar rapidamente os restantes campos
        if (empty($morada)) {
            $_SESSION['erro'] = "Preencha corretamente o formulário.";
            $this->alterar_dados_pessoais();
            return;
        }

        // validar numero
        if (!Store::validar_numero($_POST['text_telefone'])) {
            $_SESSION['erro'] = "Numero Invalido.";
            $this->alterar_dados_pessoais();
            return;
        }
        // validar se este email já existe noutra conta de cliente
        $cliente = new Clientes();
        $id_pessoa = $cliente->buscar_id_pessoa($_SESSION['cliente']);
        $existe_noutra_conta = $cliente->verificar_se_email_existe_noutra_conta($id_pessoa, $email);
        if ($existe_noutra_conta) {
            $_SESSION['erro'] = "O email já pertence a outro cliente.";
            $this->alterar_dados_pessoais();
            return;
        }

        // atualizar os dados do cliente na base de dados
        $cliente->atualizar_dados_cliente($email, $nome_completo, $telefone, $sobrenome, $morada);

        // atualizar os dados do cliente na sessao
        $_SESSION['usuario'] = $email;
        $_SESSION['nome_cliente'] = $nome_completo;

        // redirecionar para a página do perfil
        Store::redirect('perfil');
    }

    // ===========================================================
    public function alterar_password()
    {
        // verifica se existe um utilizador logado
        if (!Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // apresentação da página de alteração da password
        // apresentação da página de perfil
        Store::Layout([
            'usuario/layouts/html_header',
            'usuario/editar_password',
            'usuario/layouts/footer',
            'usuario/layouts/html_footer',
        ]);
    }

    // ===========================================================
    public function alterar_password_submit()
    {
        // verifica se existe um utilizador logado
        if (!Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // verifica se existiu submissão de formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('inicio');
            return;
        }

        // validar dados
        $senha_atual = trim($_POST['text_senha_atual']);
        $nova_senha = trim($_POST['text_nova_senha']);
        $repetir_nova_senha = trim($_POST['text_repetir_nova_senha']);

        // validar se a nova senha vem com dados
        if (strlen($nova_senha) < 5) {
            $_SESSION['erro'] = "A a nova senha tem que ter mais de 6.";
            $this->alterar_password();
            return;
        }

        // verificar se a nova senha a a sua repetição coincidem
        if ($nova_senha != $repetir_nova_senha) {
            $_SESSION['erro'] = "A nova senha e a sua repetição não são iguais.";
            $this->alterar_password();
            return;
        }

        // verificar se a senha atual está correta
        $cliente = new Clientes();

        // buscar id_pessoa 
        $id_pessoa = $cliente->buscar_id_pessoa($_SESSION['cliente']);
        if (!$cliente->ver_se_senha_esta_correta($id_pessoa, $senha_atual)) {
            $_SESSION['erro'] = "A senha atual está errada.";
            $this->alterar_password();
            return;
        }

        // verificar se a nova senha é diferente da senha atual
        if ($senha_atual == $nova_senha) {
            $_SESSION['erro'] = "A nova senha é igual à senha atual.";
            $this->alterar_password();
            return;
        }

        // atualizar a nova senha
        $cliente->atualizar_a_nova_senha($id_pessoa, $nova_senha);

        // redirecionar para a página do perfil
        Store::redirect('perfil');
    }

    public function actualizar_foto()
    {
        // verifica se existe um utilizador logado
        if (!Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // apresentação da página de alteração da password
        Store::Layout([
            'usuario/layouts/html_header',
            'usuario/actualizar_foto',
            'usuario/layouts/footer',
            'usuario/layouts/html_footer',
        ]);
    }

    // ===========================================================
    public function atualizar_foto_submit()
    {

        // verifica se existe um utilizador logado
        if (!Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // verifica se existiu submissão de formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('inicio');
            return;
        }

        $cliente = new Clientes();
        $cliente->actualizar_foto_perfil();
        $_SESSION['cliente_foto'] = $cliente->buscar_dados_cliente($_SESSION['cliente'])->foto;
        Store::redirect('perfil');
    }

    // ===========================================================
    public function historico_pedidos()
    {
        // verifica se existe um utilizador logado
        if (!Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // carrega o histórico dos pedidos
        $servicos = new Servicos();
        $historico_pedidos = $servicos->buscar_historico_pedidos($_SESSION['cliente']);

        // Store::printData($historico_pedidos);

        $data = [
            'historico_pedidos' => $historico_pedidos
        ];

        // apresentar a view com o histórico dos pedidos
        Store::Layout([
            'usuario/layouts/html_header',
            'usuario/historico_pedidos',
            'usuario/layouts/footer',
            'usuario/layouts/html_footer',
        ], $data);
    }

    // ===========================================================
    public function detalhe_pedido()
    {

        // verifica se existe um utilizador logado
        if (!Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // verificar se veio indicado um id (encriptado)
        if (!isset($_GET['id'])) {
            Store::redirect('inicio');
            return;
        }

        $id_documento = null;

        // verifica se o id é uma string com 32 caracteres
        if (strlen($_GET['id']) != 32) {
            Store::redirect('inicio');
            return;
        } else {
            $id_documento = Store::aesDesencriptar($_GET['id']);
            if (empty($id_documento)) {
                Store::redirect('inicio');
                return;
            }
        }

        // verifica se o pedido pertence a este cliente
        $servicos = new Servicos();


        // vamos buscar os dados de detalhe do pedido.
        $detalhe_pedido = $servicos->detalhes_do_pedido($id_documento);


        $data = [
            'dados_emissao' => $detalhe_pedido
        ];

        // Store::printData($data);
        // vamos apresentar a nova view com esses dados.
        Store::Layout([
            'usuario/layouts/html_header',
            'usuario/historico_pedidos_detalhe',
            'usuario/layouts/footer',
            'usuario/layouts/html_footer',
        ], $data);
    }

    // ===========================================================
    public function submeter_pagamento()
    {

        // verifica se existe um utilizador logado
        if (!Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }


        // verifica se existiu submissão de formulário
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Store::redirect('inicio');
            return;
        }

        $servico = new Servicos;
        $id_emissao = trim($_POST['id_emissao']);

        // verificar se estas apto para o pagamento
        $emissao = $servico->detalhes_do_pedido($id_emissao);


        if (!isset($_FILES['comprovativo']) || $_FILES['comprovativo']['error'] != 0) {
            $_SESSION['erro'] = 'Por favor, envie o comprovativo de pagamento.';
            Store::redirect('detalhe_pedido&id=' . Store::aesEncriptar($id_emissao));
            return;
        }

        // verificar se estas apto para o pagamento

        if (date('Y-m-d H:i:s') > $emissao->rup_exit) {
            $_SESSION['erro'] = 'Data para o pagamento expirada.';
            Store::redirect('detalhe_pedido&id=' . Store::aesEncriptar($id_emissao));
            return;
        }


        // if (!(date('Y-m-d') <= date('Y-m-d', strtotime($emissao->rup_exit)))) {

        //     $_SESSION['erro'] = 'Data para o pagamento expirada.';
        //     Store::redirect('detalhe_pedido&id=' . Store::aesEncriptar($id_emissao));
        //     return;
        // }

        //1. verificar se existe o upload de imagem

        $ficheiro = '';

        // Store::printData($_FILES);
        if (isset($_FILES)) {
            $formatos = [
                'image/png',
                'image/jpeg',
                'application/pdf'
            ];

            foreach ($_FILES as $file) {

                if (!in_array($file['type'], $formatos)) continue;

                $ficheiro = 'CP_' . date('ymdhis') . $file['name'];
                move_uploaded_file($file['tmp_name'], ANEXOS_PATH . $ficheiro);
            }
        }

        $servico->salvar_recibo_pagamento($ficheiro, $id_emissao);

        $_SESSION['alert'] = 'Comprovativo de pagamento enviado com sucesso. <br>Nota: Não submeta novamente';
        Store::redirect('detalhe_pedido&id=' . Store::aesEncriptar($id_emissao));
    }

    // ===========================================================
    public function emitir_registro_pdf()
    {

        // vai buscar os dados  do documento
        $id_documento = Store::aesDesencriptar($_GET['e']);
        $model = new Servicos();
        $dados = $model->detalhes_do_pedido($id_documento);


        // Registro Criminal

        
        // se for averbamneto mostrar
        if ($dados->designacao != 'Registro Criminal') {

            $this->averbamento($id_documento);
        }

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
                font-family: Arial, sans-serif;
                
            }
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
             <center><img src="assets/img/angola.png" alt=""></center>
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
                    <img style="width: 200px;" src="assets/img/assinatura.jpg" alt="">
                </p>
                <p>Este certificado é válido por 90 dias
                <strong>Código de Validação:</strong> ' . $dados->codigo . '</p>
        
            
        </div>
         </div>

        </body>
        </html>
        ');
        // <?php echo date('D, M d / Y', strtotime($data));

        // $mpdf->Output();
        $mpdf->Output("RC_" . $dados->numero_certificado . "_" . $dados->codigo . '.pdf', 'D');
    }

    // ===========================================================
    public function historico_agendamentos()
    {

        // verifica se existe um utilizador logado
        if (!Store::clienteLogado()) {
            Store::redirect('inicio');
            return;
        }

        // carrega o histórico dos pedidos
        $id_cliente = $_SESSION['cliente'];
        $agendamentos = new Agendamento;
        $historico_agendamentos = $agendamentos->buscar_historico_agendamentos($id_cliente);

        // Store::printData($historico_agendamentos);

        $data = [
            'historico_agendamentos' => $historico_agendamentos
        ];

        // apresentar a view com o histórico dos pedidos
        Store::Layout([
            'usuario/layouts/html_header',
            'usuario/historico_agendamentos',
            'usuario/layouts/footer',
            'usuario/layouts/html_footer',
        ], $data);
    }

    public function cancelar_agendamento()
    {
        if (!isset($_GET['id'])) {
            Store::redirect('inicio');
            return;
        }

        $id = null;

        // verifica se o id é uma string com 32 caracteres
        if (strlen($_GET['id']) != 32) {
            Store::redirect('inicio');
            return;
        } else {
            $id = Store::aesDesencriptar($_GET['id']);
            if (empty($id)) {
                Store::redirect('inicio');
                return;
            }
        }

        $agendamento = new Agendamento();
        $agendamento->cancelar_agendamento($id);

        Store::redirect('historico_agendamento');
    }

    public function criar_pdf()
    {

        // instancia da classe pdf
        $pdf = new PDF();
        $pdf->set_template(getcwd() . '/assets/Templates/comprovativo_agendamento.pdf');

        //prepara as configurações base do pdf
        $pdf->set_font_family('Arial');
        $pdf->set_size('14px');
        $pdf->set_font_weight('bold');

        // data
        $pdf->posicao_dimensao(188, 337, 160, 20);
        $pdf->escrever('hh');

        // Código
        $pdf->posicao_dimensao(585, 337, 160, 20);
        $pdf->escrever('AC2012');

        // Nome
        $pdf->posicao_dimensao(213, 445, 500, 20);
        $pdf->escrever('Jobil Jorge Pagamento Manuel');

        // Telefone
        $pdf->posicao_dimensao(160, 475, 500, 20);
        $pdf->escrever('987 654 321');

        // Email
        $pdf->posicao_dimensao(140, 504, 500, 20);
        $pdf->escrever('emailemail@gmail.com');

        // morada
        $pdf->posicao_dimensao(165, 533, 500, 20);
        $pdf->escrever('Golf 2');

        // Serviço
        $pdf->posicao_dimensao(151, 639, 500, 20);
        $pdf->escrever('Bilhete de identidade');

        // Data do agendamento
        $pdf->posicao_dimensao(136, 669, 500, 20);
        $pdf->escrever('7896-1236-4545');

        // hora
        $pdf->posicao_dimensao(137, 699, 500, 20);
        $pdf->escrever('12-23');

        // APP NAME
        $pdf->posicao_dimensao(600, 1010, 500, 20);
        $pdf->set_font_weight('regular');
        $pdf->escrever('Sistema web ' . '<strong>SAO</strong>');

        $permissoes = [
            'print'
        ];

        $pdf->set_permissoes($permissoes);
        $pdf->apresentar_pdf();
        // nome do pdf
        $ficheiro = 'AG-comprovativo-AG ac1236' . '_' . date('ymdHis') . '.pdf';
        // $pdf->download_pdf($ficheiro);
    }
}
