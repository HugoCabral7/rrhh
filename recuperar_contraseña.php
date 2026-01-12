<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>RRHH WEB - Recuperar contraseña</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        /* Asegura que la imagen ocupe todo el lado izquierdo de la tarjeta */
        .bg-password-image {
            background-image: url('img/4992489.png'); /* Cambia esta ruta por la de tu imagen */
            background-position: center;
            background-repeat: no-repeat;
            background-size: contain; /* La imagen cubre todo el contenedor */
            height: 100%; /* La imagen ocupa el 100% de la altura del contenedor */
        }

        /* Establece el tamaño de la tarjeta */
        .card-body {
            display: flex;
            height: 100%;
        }

        /* Columna que contiene la imagen y la tarjeta */
        .card-body .col-lg-6 {
            flex: 1; /* Asegura que la columna ocupe la mitad del espacio disponible */
            height: 100%; /* Ocupa toda la altura */
        }

        /* Asegura que el formulario se vea correctamente */
        .col-lg-6 {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <!-- Columna izquierda con la imagen -->
                            <div class="col-lg-6 d-none d-lg-block bg-password-image"></div>
                            <!-- Columna derecha con el formulario -->
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-2">Olvidaste tu contraseña?</h1>
                                        <p class="mb-4">Lo entendemos, suceden cosas. Simplemente ingrese su dirección de correo electrónico a continuación
                                            ¡Y te enviaremos un enlace para restablecer tu contraseña!</p>
                                    </div>
                                    <form class="user" method="POST" action="recuperar.php">
                                        <div class="form-group">
                                            <input type="email" name="email" class="form-control form-control-user"
                                                id="exampleInputEmail" aria-describedby="emailHelp"
                                                placeholder="Ingrese su correo electronico..." required>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Cambiar contraseña
                                        </button>
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="index.php">Volver al inicio de sesión.</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>
