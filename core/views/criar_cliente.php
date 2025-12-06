<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= APP_NAME . ' ' . APP_VERSION ?></title>
    <!-- Favicon icon -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link href="assets/css/style.css" rel="stylesheet">
   
</head>

<body class="h-100 bg">
    <div class="authincation h-100">
        <div class="container-fluid h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form text-dark">
                                    <h3 class="text-center mb-4">Criar uma conta de usuário</h3>
                                    <form action="?a=criar_cliente" method="post">
                                        <div class="form-group">
                                            <label><strong>Nome</strong></label>
                                            <input name="nome" type="text" class="form-control" placeholder="Nome" required pattern="^[A-Za-zÀ-ÿ\s]+">
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Sobrenome</strong></label>
                                            <input name="sobrenome" type="text" class="form-control" placeholder="Sobrenome" required pattern="^[A-Za-zÀ-ÿ\s]+">
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Email</strong></label>
                                            <input name="text_email" type="email" class="form-control" placeholder="hello@example.com" required>
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Password</strong></label>
                                            <input name="text_senha_1" type="password" class="form-control" placeholder="****************" required>
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Repetir a Password</strong></label>
                                            <input name="text_senha_2" type="password" class="form-control" placeholder="****************" required>
                                        </div>
                                        <div class="text-center mt-4">
                                            <button type="submit" class="btn btn-warning btn-block">Criar conta</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3">
                                        <p>Ja tenho uma conta? <a class="text-warning" href="?a=login"><strong>Login</strong></a></p>
                                    </div>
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
    <!--endRemoveIf(production)-->
</body>

</html>