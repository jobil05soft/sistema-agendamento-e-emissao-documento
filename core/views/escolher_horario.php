<style>
    #calendar {

        width: 100%;
        height: 500px;
    }

    #horarios {
        margin-top: 20px;
    }

    #horarios-list button {
        margin: 5px;
        padding: 10px;
        background-color:#4690BF;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    #horarios-list button:hover {
        background-color:rgb(97, 177, 226);
    }


    /* body {
        font-family: Arial, sans-serif;
    }

    .dia {
        margin-bottom: 20px;
    }

    .horario {
        display: flex;
        align-items: center;
        margin: 5px 0;
    }

    .horario input {
        margin-right: 10px;
    }

    .header-dia {
        background-color: black;
        color: white;
        padding: 5px;
    } */
</style>

<body class="starter-page-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <a href="?a=inicio" class="logo d-flex align-items-center me-auto">
                <img src="assets/img/logo.png" alt="">
                <h1 class="sitename"><?= APP_NAME ?></h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="?a=inicio" class="active">Home</a></li>
                    <li><a href="?a=lista_servicos" class="">Serviços</a></li>


                    <!-- verifica se existe cliente na sessao -->
                    <?php if (\core\classes\Store::clienteLogado()) : ?>

                        <a href="?a=perfil"><i class="fas fa-user"></i> <?= $_SESSION['usuario'] ?></a>
                        <a href="?a=logout" class="nav-item">Logout</a>

                    <?php else : ?>

                        <a href="?a=login" class="nav-item">Login</a>
                        <a href="?a=novo_cliente" class="nav-item">Criar conta</a>

                    <?php endif; ?>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <a class="btn-getstarted" href="?a=pagina_agendamento">Agendar</a>

        </div>
    </header>

    <main class="main">

        <!-- Page Title -->
        <div class="page-title" data-aos="fade">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Página de Agendamento</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="?a=inicio">Inicio</a></li>
                        <li class="current">Página de Agendamento</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section">



            <div class="container" data-aos="fade-up">
                <div class="row gy-2">
                    <div class="col-lg-10 ms-0" data-aos="fade-up" data-aos-delay="100" id="horario_agendamento">
                        <p><strong><?= $_SESSION['dados_agendamento']['nome'] ?></strong> Você pode encontrar abaixo uma lista dos intervalor disponivel para a emissão do <strong><?= $servico ?></strong></p>
                        <h5>Ecolha da Data & Hora</h5>
                        <hr>
                        
                        <?php setlocale(LC_TIME, 'pt_br', 'pt_BR_utf-8', 'portuguese') ?>

                        <div id="calendar"></div>

                        <div id="horarios">
                            <h3>Horários Disponíveis</h3>
                            <div id="horarios-list"></div>
                        </div>
                        <hr>

                        

                        <div class="text-center">
                            <a onclick="definir_horario()" class="btn btn-warning">Seguinte</a>
                            <a onclick="cancelar_agendamento()" class="btn btn-danger">Cancelar</a>
                        </div>
                    </div>
                </div>


            </div>

        </section><!-- /Starter Section Section -->

    </main>