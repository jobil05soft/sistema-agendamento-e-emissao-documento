<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= APP_NAME . ' ' . APP_VERSION ?></title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="./images/favicon.png">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">

    


</head>

<body class="h-100">
    <div class="authincation h-100">
        <div class="container-fluid h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form text-dark">
                                    <h3 class="text-center mb-4 " style="font-weight: bold;">Login do Cliente</h3>
                                    <form action="?a=login_submit" method="post">
                                        <div class="form-group">
                                            <label><strong>Email</strong></label>
                                            <input name="text_usuario" type="email" class="form-control php-email-form" placeholder="Usuario">
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Password</strong></label>
                                            <input name="text_senha" type="password" class="form-control" placeholder="password">
                                        </div>
                                        <div class="form-row d-flex justify-content-between mt-4 mb-2">
                                            <div class="form-group">
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input" type="checkbox" id="basic_checkbox_1">
                                                    <label class="form-check-label" for="basic_checkbox_1">Lembrar de mim</label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <a href="" class="text-dark">Esqueceste a password?</a>
                                            </div>
                                        </div>
                                        <div class="text-center offset-1 login">
                                            <button type="submit" class="btn btn-block btn-getstarted" style="width: 500px; font-weight: bold; font-size:large;">Login</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3 mx-0">
                                        <p>Ja tens uma conta de usuario? <a class="text-warning" href="?a=novo_cliente">Criar conta</a></p>
                                    </div>
                                    <a href="?a=inicio" class="text-warning">Voltar a Pagina</a>
                                    <?php if (isset($_SESSION['erro'])): ?>
                                        <div class="p-2 alert alert-danger text-center">
                                            <?= $_SESSION['erro'] ?>
                                            <?php unset($_SESSION['erro']); ?>
                                        </div>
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
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="assets/vendor/global/global.min.js"></script>
    <script src="assets/js/quixnav-init.js"></script>
    <script src="assets/js/custom.min.js"></script>

</body>

</html>