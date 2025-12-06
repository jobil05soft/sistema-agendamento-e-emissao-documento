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
                            <h4>Agendamento</h4>
                            <p class="mb-0">Lista de Todos Agendamentos disponíveis</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="?a=lista_agendamento">Agendamentos</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Agendamento</a></li>
                        </ol>
                    </div>
                </div>



                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">


                                    <h4 class="card-title">Lista de Agendamentos</h4>


                                </div>

                            </div>
                            <div class="card-body">
                                <div class="row my-3">
                                    <div class="col">
                                        <a href="?a=lista_agendamento" class="btn btn-primary btn-sm">Ver todos os agendamentos</a>
                                    </div>
                                    <div class="col">
                                        <?php
                                        $f = '';
                                        if (isset($_GET['f'])) {
                                            $f = $_GET['f'];
                                        }
                                        ?>

                                        <div class="mb-3 row  text-dark">
                                            <label for="inputPassword" class="col-sm-4 text-end col-form-label">Escolher estado:</label>
                                            <div class="col-sm-8">
                                                <select id="combo-status" class="form-control" onchange="definir_filtro()">
                                                    <option value="" <?= $f == '' ? 'selected' : '' ?>></option>
                                                    <option value="pendente" <?= $f == 'pendente' ? 'selected' : '' ?>>Pendentes</option>
                                                    <option value="em_processamento" <?= $f == 'em_processamento' ? 'selected' : '' ?>>Em processamento</option>
                                                    <option value="enviada" <?= $f == 'enviada' ? 'selected' : '' ?>>Enviadas</option>
                                                    <option value="cancelada" <?= $f == 'cancelada' ? 'selected' : '' ?>>Canceladas</option>
                                                    <option value="concluido" <?= $f == 'concluida' ? 'selected' : '' ?>>Concluídas</option>
                                                </select>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                                <?php if (empty($agendamentos)): ?>
                                    <p class="mb-0">Nenhum agendamento a ser processado</p>
                                <?php else: ?>

                                    <table id="tabela" class="table table-striped table-sm display nowrap">
                                        <thead class="table-dark">
                                            <tr>
                                                <th class="text-light">Data - Hora</th>
                                                <th class="text-light">Codigo</th>
                                                <th class="text-light">Servico</th>
                                                <th class="text-light">Status</th>
                                                <th class="text-light">Actualizado Em</th>
                                                <th class="text-light">Detalhes</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-dark">
                                            <?php foreach ($agendamentos as $agendamento): ?>
                                                <tr>
                                                    <td><?= date('m/d/Y',  strtotime($agendamento->data)) ?> - <?= date('H:i', strtotime($agendamento->hora)) ?></td>
                                                    <td><?= $agendamento->codigo ?></td>
                                                    <td><?= $agendamento->designacao ?></td>
                                                    <td class="text-primary" style="text-decoration: underline;">
                                                        <strong><?= $agendamento->status ?></strong>
                                                    </td>
                                                    <td><?= date('m/d/Y - H:i', strtotime($agendamento->updated_at)) ?></td>
                                                    <td>
                                                        <a class="text-primary bold w-900" href="?a=detalhe_agendamento&e=<?= \core\classes\Store::aesEncriptar($agendamento->id_agendamento) ?>">Detalhes</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->


        <script>
            function definir_filtro() {
                var filtro = document.getElementById("combo-status").value;
                // reload da página com determinado filtro
                window.location.href = window.location.pathname + "?" + $.param({
                    'a': 'lista_agendamento',
                    'f': filtro
                });
            }
        </script>