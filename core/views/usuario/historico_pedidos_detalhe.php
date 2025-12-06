<body>
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!-- header / navbar -->
        <?php include(__DIR__ . '/layouts/header.php') ?>

        <!-- Sliderbar menu -->
        <?php include(__DIR__ . '/layouts/menu.php') ?>



        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <div class="container-fluid">

                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Detalhe do Pedido de emissão de documento!</h4>
                            <p class="mb-0">Detalhe do pedidos de emissão do usuário</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="?a=painel">Inicio</a></li>
                            <li class="breadcrumb-item active"><a href="?a=historico_pedidos">Histórico de Pedidos</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Detalhe do Pedido</a></li>
                        </ol>
                    </div>
                </div>
                <!-- row -->

                <?php setlocale(LC_TIME, 'pt_BR', 'pt_BR_utf-8', 'portuguese'); ?>
                <div class="container-fluid">
                    <div class="row card">
                        <div class="col-12 card-body">

                            <h3 class="">Detalhe do Pedido de emissão de Documento</h3>
                            <hr>

                            <div class="row text-dark">
                                <div class="col ">
                                    <div class="p-2 my-3">
                                        <span><strong>Data do Pedido</strong></span><br>
                                        <?= $dados_emissao->created_at ?>
                                    </div>

                                    <div class="p-2 my-3">
                                        <span><strong>Nome</strong></span><br>
                                        <?= $dados_emissao->nome ?>
                                    </div>
                                    <div class="p-2 my-3">
                                        <span><strong>Bilhete</strong></span><br>
                                        <?= $dados_emissao->bilhete ?>
                                    </div>
                                    <div class="p-2 my-3">
                                        <span><strong>Telefone</strong></span><br>
                                        <?= !empty($dados_emissao->telefone) ? $dados_emissao->telefone : '&nbsp;' ?>
                                    </div>
                                    <div class="p-2 my-3">
                                        <span><strong>RUP - Serviço de Pagamento de Imposto </strong></span><br>
                                        <?= $dados_emissao->rup ? number_format($dados_emissao->rup, 0, '', ' ') : '<small class="text-success">Comprovativo submetido!</small>' ?>

                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-2 my-3">
                                        <span><strong>Serviço</strong></span><br>
                                        <?= $dados_emissao->designacao ?>
                                    </div>
                                    <div class="p-2 my-3">
                                        <span><strong>Efeito</strong></span><br>
                                        <?= $dados_emissao->fins ?>
                                    </div>
                                    <div class="p-2 my-3">
                                        <span><strong>Preço</strong></span><br>
                                        <?= $dados_emissao->preco ?>
                                    </div>
                                    <div class="p-2 my-3">
                                        <span><strong>Código de Validação</strong></span><br>
                                        <?= $dados_emissao->codigo ?>
                                    </div>
                                    <div class="p-2 my-3">
                                        <span><strong>Data de vencimento - <small>Data de Vencimento da submissão do comprovativo de pagamento</small> </strong></span><br>
                                        <?= strftime('%d de %B de %Y', strtotime($dados_emissao->rup_exit)) ?>
                                    </div>
                                </div>
                                <div class="col align-self-center">
                                    <div class="mb-1">
                                        <strong>ESTADO DO PEDIDO</strong>
                                    </div>
                                    <div>
                                        <h4 class=""><?= $dados_emissao->status ?></h4>
                                        <?php if ($dados_emissao->status == "CONCLUIDO"): ?>
                                            <a target="_blank" href="?a=emitir_registro_pdf&e=<?= core\classes\Store::aesEncriptar($dados_emissao->id_emissao) ?>" class="btn btn-dark"><i class="fas fa-download mx-2"></i> Gerar PDF</a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="mt-4">
                                        <?php if (isset($_SESSION['alert'])): ?>
                                            <div class="alert alert-success text-center p-2">
                                                <?= $_SESSION['alert'] ?>
                                                <?php unset($_SESSION['alert']) ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (isset($_SESSION['erro'])): ?>
                                            <div class="alert alert-danger text-center p-2">
                                                <?= $_SESSION['erro'] ?>
                                                <?php unset($_SESSION['erro']) ?>
                                            </div>
                                        <?php endif; ?>

                                        <strong>Submeter Comprovativo de Pagamento </strong>
                                        <form class="form-control" action="?a=submeter_pagamento" method="post" enctype="multipart/form-data">
                                            <input type="number" name="id_emissao" value="<?= $dados_emissao->id_emissao ?>" hidden>
                                            <input type="file" name="comprovativo" required>
                                            <button type="submit" class="btn btn-primary mt-3">Submeter</button><br>

                                            <?= $dados_emissao->rup == NULL ? '<small class="text-success">Se já submeteu o comprovativo não submeta novamente!</small>' : '<small class="text-danger">Se já submeteu o comprovativo não submeta novamente!</small>' ?>
                                        </form>
                                    </div>
                                </div>
                            </div>




                            <div class="row">
                                <div class="col text-center mb-5">
                                    <a href="?a=historico_pedidos" class="btn btn-primary">Voltar</a>
                                </div>
                                <div class="mb-5">
                                    &nbsp;
                                </div>
                            </div>










                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->