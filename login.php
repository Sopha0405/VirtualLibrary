<?php
session_start();
$msg = '';
try {
    $connect = new PDO("mysql:host=localhost;dbname=biblioteca", "root", "123");
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['login'])) {
        $correo = $_POST['usuario'];
        $contraseña = $_POST['password'];

        // Verificar si el correo y la contraseña existen en la base de datos y que el estado sea 1
        $sql = "SELECT * FROM usuario WHERE correo = :correo AND contra = :contra AND estado = 1";
        $stmt = $connect->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':contraseña', $contraseña);
        $stmt->execute();
        
        // Verificar el resultado
        if ($datos = $stmt->fetch(PDO::FETCH_OBJ)) {
            $_SESSION["nombre"] = $datos->nombre; 
            $_SESSION["apellido"] = $datos->apellido; 
            header('Location: ./index.php?status=success');
            exit; 
        } else {
            header('Location: ./error.php');
            exit;
        }
    }
} catch (PDOException $error) {
    $msg = $error->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - Voler Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    
    <link rel="shortcut icon" href="assets/images/favicon1.svg" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
    <div id="auth">
<div class="container">
    <div class="row">
        <div class="col-md-5 col-sm-12 mx-auto">
            <div class="card pt-4">
                <div class="card-body">
                    <div class="text-center mb-5">
                        <img src="assets/images/favicon1.svg" height="48" class='mb-4'>
                        <h3>Iniciar Sesion</h3>
                        <p>Inice sesion para continuar</p>
                    </div>
                    <form method="POST" autocomplete="off" class="full-box logInForm">
                    <!-- Mensaje de error -->
                        <?php if ($msg): ?>
                            <div class="alert alert-danger text-center"><?php echo htmlspecialchars($msg); ?></div>
                        <?php endif; ?>
                        <div class="form-group position-relative has-icon-left">
                            <label for="username">Email</label>
                            <div class="position-relative">
                            <input class="form-control" id="usuario" name="usuario" type="email" required>
                            <div class="form-control-icon">
                                    <i data-feather="user"></i>
                                </div>
                            </div>
                        </div>
                        <div class="form-group position-relative has-icon-left">
                            <div class="clearfix">
                                <label for="password">Contraseña</label>
                                <a href="auth-forgot-password.html" class='float-right'>
                                    <small>¿Olvidaste tu contraseña?</small>
                                </a>
                            </div>
                            <div class="position-relative">
                            <input class="form-control" id="password" name="password" type="password" required>
                            <div class="form-control-icon">
                                    <i data-feather="lock"></i>
                                </div>
                            </div>
                        </div>

                        <div class='form-check clearfix my-4'>
                            <div class="checkbox float-left">
                                <input type="checkbox" id="checkbox1" class='form-check-input' >
                                <label for="checkbox1">Recordarme</label>
                            </div>
                            <div class="float-right">
                                <a href="auth-register.html">¿No tienes cuenta?</a>
                            </div>
                        </div>
                        <div class="clearfix">
                            <input id="login" name="login" type="submit" value="Iniciar sesión" class="btn btn-primary float-right">
                        </div>
                    </form>
                    <div class="divider">
                        <div class="divider-text">OR</div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 d-flex justify-content-center">
                            <a href="https://outlook.live.com/" target="_blank">
                                <button class="btn btn-block mb-2 btn-primary">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/52/Microsoft_Account_logo.png">
                                </button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>
    <script src="assets/js/feather-icons/feather.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>