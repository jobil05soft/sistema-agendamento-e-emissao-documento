<body>
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!-- header / navbar -->
        <?php include(__DIR__ . '/layouts/header.php') ?>

        <!-- Sliderbar menu -->
        <?php include(__DIR__ . '/layouts/admin_menu.php') ?>


        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <!-- row -->
            <div class="container-fluid">

                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Detalhe da Emissão</h4>
                            <p class="mb-0">Todas informações da emissão...</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Emissão</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Detalhe da Emissão</a></li>
                        </ol>
                    </div>
                </div>

                <?php setlocale(LC_TIME, 'pt_BR', 'pt_BR_utf-8', 'portuguese'); ?>


                <div class="row">


                    <div class="col-xl-8 col-lg-8 col-md-8">
                        <div class="card">

                            <div class="card-body text-dark">
                                <div class="row">

                                    <div class="col">
                                        <h5>Dados Pessoais</h5>
                                    </div>

                                </div>

                                <hr>
                                <div class="row">
                                    <div class="col">
                                        <h5 class="pb-2">Nome:<br><strong><?= $detalhe_emissao->nome ?></strong></h5>
                                        <h5 class="pb-2">Data de Nascimento:<br><strong><?= $detalhe_emissao->data_nasc ?></strong></h5>
                                        <h5 class="pb-2">Numero do Bilhete:<br><strong><?= $detalhe_emissao->bilhete ?></strong></h5>
                                        <h5 class="pb-2">Telefone:<br><strong><?= $detalhe_emissao->telefone ?></strong></h5>
                                    </div>

                                    <div class="col">
                                        <h5 class="pb-2">Data do pedido:<br><strong><?= $detalhe_emissao->created_at ?></strong></h5>
                                        <h5 class="pb-2">Email:<br><strong><?= $detalhe_emissao->email ?></strong></h5>
                                        <h5 class="pb-2">Endereço:<br><strong><?= $detalhe_emissao->comuna . ' - ' . $detalhe_emissao->municipio . ' - ' . $detalhe_emissao->provincia ?></strong></h5>
                                        <h5 class="pb-2">Anexo:<br><a target="_blank" href="?a=ver_anexo&n=<?= $detalhe_emissao->anexo ?>" class="text-primary" style="text-decoration: underline;"><strong><?= $detalhe_emissao->anexo ?></strong></a></h5>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>


                    <div class="col-xl-4 col-lg-4 col-md-4">
                        <div class="card">

                            <div class="card-body text-dark">
                                <div class="col">
                                    <h5 class="modal-title">Alterar Estado</h5>
                                    <hr>
                                    <button type="button" class="btn  btn-square btn-primary" onclick="apresentarModal()"><?= $detalhe_emissao->status ?></button>
                                    <hr>

                                    <?php if ($detalhe_emissao->status == 'CONCLUIDO'): ?>
                                        <div class="">
                                            <a target="_blank" href="?a=criar_pdf_emissao&e=<?= core\classes\Store::aesEncriptar($detalhe_emissao->id_emissao) ?>" class="btn btn-square btn-dark btn-sm">PDF</a>
                                        </div>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>
                    </div>


                    <div class="col-xl-6 col-lg-6 col-md-12">
                        <div class="card">

                            <div class="card-body text-dark">
                                <div class="row">

                                    <div class="col">
                                        <h5>Dados do Serviço</h5>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col">
                                        <h5>Documento: <strong><?= $detalhe_emissao->designacao ?></strong></h5>
                                        <h5>Efeito: <strong><?= $detalhe_emissao->fins ?></strong></h5>
                                        <h5>Valor a Pagar: <strong><?= $detalhe_emissao->preco ?></strong></h5>
                                    </div>

                                    <div class="col">
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-12">
                        <div class="card">

                            <div class="card-body text-dark">
                                <div class="row">

                                    <div class="col">
                                        <h5>Dados do Pagamento</h5>
                                    </div>

                                </div>


                                <div class="row">
                                    <div class="col">

                                        <?php if ($detalhe_emissao->rup == NULL): ?>
                                            <small>Comprovativo submetido!</small>
                                            <h5 class="pb-2">Comprovativo:<br><a target="_blank" href="?a=ver_anexo&n=<?= $detalhe_emissao->rup_comprovativo ?>" class="text-primary" style="text-decoration: underline;"><strong><?= $detalhe_emissao->rup_comprovativo ?></strong></a></h5>
                                        <?php else: ?>
                                            <small>Comprovativo não submetido!</small>
                                            <h5>Rup: <strong><?= $detalhe_emissao->rup ? number_format($detalhe_emissao->rup, 0, '', ' ') : '--' ?></strong></h5>

                                        <?php endif; ?>

                                    </div>

                                    <div class="col">
                                        <span>Data de Vencimento</span>
                                        <?php if (date('Y-m-d H:i:s') > $detalhe_emissao->rup_exit): ?>
                                            Data Para o pagamento expirada.
                                        <?php else: ?>
                                            <br><strong><?= strftime('%d de %B de %Y', strtotime($detalhe_emissao->rup_exit)) ?></strong>
                                        <?php endif; ?>
                                    </div>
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



        <style>
            .status {
                font-size: 16px !important;
            }

            .status-link {
                text-decoration: underline !important;
                font-size: 16px !important;

                color: blue;
            }
        </style>
        <!-- modal -->
        <div class="modal fade" id="modalStatus" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Alterar estado do Agendamento</h5>
                    </div>
                    <div class="modal-body">


                        <div class="text-center">
                            <?php foreach (STATUS as $estado): ?>

                                <?php if ($detalhe_emissao->status == $estado): ?>
                                    <p class="text-dark status"><?= $estado ?></p>
                                <?php else: ?>
                                    <p><a class="status-link" href="?a=emissao_alterar_estado&e=<?= core\classes\Store::aesEncriptar($detalhe_emissao->id_emissao) ?>&s=<?= $estado ?>"><?= $estado ?></a></p>
                                <?php endif; ?>


                            <?php endforeach; ?>
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function apresentarModal() {
                var modalStatus = new bootstrap.Modal(document.getElementById('modalStatus'));
                modalStatus.show();
            }
        </script>