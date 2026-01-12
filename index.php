<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>RRHH - Login</title>

    <!-- Favicon -->
    <link rel="icon" href="img/favicon.png" type="image/png">

    <!-- Custom fonts for this template -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        /* Estilo del cuadro de bienvenida */
        .welcome-box {
    background-color: #007bff; /* Fondo azul */
    color: #ffffff; /* Texto blanco */
    border: none; /* Sin bordes */
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    margin: auto;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
}


.welcome-box h2 {
    color: #ffffff; /* Asegura que el título sea blanco */
    font-weight: bold; /* Opcional: Hacerlo más visible */
}

        .welcome-box .btn {
            display: block;
            margin: 10px auto;
            width: 80%;
        }

        /* Estilo para el contenedor de la contraseña */
        .password-container {
            position: relative;
        }

        /* Estilo para el ícono dentro del input */
        .password-container .fas {
            position: absolute;
            right: 10px; /* Alineación a la derecha */
            top: 50%; /* Centrado vertical */
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }

        /* Estilo del input con espacio para el ícono */
        .password-container input {
            padding-right: 40px;
        }

        /* Fondo azul para el formulario */
        .form-container {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        /* Fondo azul para el contenedor principal (body) */
        body {
            background-color: #007bff; /* Fondo azul */
        }

        /* Estilo del footer con texto blanco */
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: white; /* Color del texto blanco */
            padding: 10px 0;
        }

        /* Estilo para los botones de "Aceptar términos" */
        .btn-terms {
            cursor: pointer;
            text-decoration: underline;
            color: #007bff;
        }

        .btn-terms:hover {
            color: #0056b3;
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
                            <!-- Contenido de bienvenida a la izquierda -->
                            <div class="col-lg-6 d-flex align-items-center justify-content-center">
                                <div class="welcome-box">
                                    <h2>Bienvenido/a al Panel de Gestion Personal</h2>
                                    <a href="marcar_asistencia.php" class="btn btn-primary">Registrar entrada/salida</a>
                                    <a href="registrar_curriculum.php" class="btn btn-info">Registrar currículum</a>
                                    <a href="solicitar_vacacion.php" class="btn btn-success">Solicitar vacaciones</a>
                                    <a href="solicitar_permiso.php" class="btn btn-warning">Solicitar permiso</a>
                                    <a href="Manual Empleado_Usuario.pdf" class="btn btn-secondary" target="_blank">Manual de ayuda</a>
                                </div>
                            </div>
                            <!-- Formulario -->
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4" style="font-weight: bold;">Inicio de Sesión RRHH</h1>
                                    </div>

                                    <form class="user" action="login-check.php" method="POST" id="loginForm">
                                        <div class="form-group">
                                            <input type="text" name="username" class="form-control form-control-user"
                                                id="username" placeholder="Ingresar nombre de usuario" required>
                                        </div>
                                        <div class="form-group password-container">
                                            <input type="password" name="password" class="form-control form-control-user"
                                                id="password" placeholder="Contraseña" required>
                                            <!-- Icono de mostrar/ocultar contraseña -->
                                            <i class="fas fa-eye" id="eye-icon"></i>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Ingresar
                                        </button>
                                        <hr>
                                    </form>

                                    <div class="text-center">
                                        <a class="small" href="recuperar_contraseña.php">Olvidaste tu contraseña?</a>
                                    </div>

                                    <!-- Contenedor de mensaje de error -->
                                    <div id="error-container" class="text-center" style="display: none;">
                                        <div class="alert alert-danger" role="alert" id="error-message-display"></div>
                                    </div>

                                    <!-- Mensaje de error con PHP -->
                                    <?php if (isset($_GET['error'])): ?>
                                        <div id="error-message" data-error="<?php echo $_GET['error']; ?>"></div>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript -->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages -->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Validación de formulario -->
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(event) {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            if (!username || !password) {
                event.preventDefault(); // Evita el envío del formulario
                alert('Por favor, complete todos los campos.');
            }
        });

        window.onload = function () {
            const errorMessageElement = document.getElementById("error-message");

            if (errorMessageElement) {
                const errorType = errorMessageElement.getAttribute('data-error');
                let message = '';

                switch (errorType) {
                    case 'campos_vacios':
                        message = 'Por favor, complete todos los campos.';
                        break;
                    case 'usuario_desactivado':
                        message = 'El usuario está desactivado.';
                        break;
                    case 'contraseña_incorrecta':
                        message = 'La contraseña es incorrecta.';
                        break;
                    case 'usuario_no_existente':
                        message = 'El usuario no existe.';
                        break;
                    default:
                        message = 'Ocurrió un error desconocido.';
                }

                document.getElementById('error-container').style.display = 'block';
                document.getElementById('error-message-display').innerText = message;
            }
        };

        // Alternar visibilidad de la contraseña
        const togglePassword = document.getElementById("eye-icon");
        const passwordField = document.getElementById("password");

        togglePassword.addEventListener("click", function () {
            const type = passwordField.type === "password" ? "text" : "password";
            passwordField.type = type;
            togglePassword.classList.toggle("fa-eye-slash");
        });
    </script>

</body>

</html>
