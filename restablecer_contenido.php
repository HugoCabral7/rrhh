<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña</title>

    <!-- Incluir el archivo CSS de SB Admin 2 -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet" type="text/css">

    <!-- Estilo CSS personalizado para el fondo azul -->
    <style>
        body {
            background-color: #007bff; /* Azul */
        }

        .card {
            background-color: #ffffff; /* Fondo blanco para el formulario */
        }

        .card-header {
            background-color: #0056b3; /* Un tono más oscuro de azul para la cabecera */
            color: #fff; /* Texto blanco en la cabecera */
        }

        .btn-primary {
            background-color: #0056b3; /* Azul oscuro para los botones */
            border-color: #004085; /* Color del borde del botón */
        }

        .btn-primary:hover {
            background-color: #004085; /* Color del botón al pasar el ratón */
            border-color: #003366; /* Cambio del borde al pasar el ratón */
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-10">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header text-center">
                        <h3 class="font-weight-light my-4">Restablecer Contraseña</h3>
                    </div>
                    <div class="card-body">
                        <!-- Aquí pasamos el token a través de la URL -->
                        <form action="restablecer.php?token=<?php echo $_GET['token']; ?>" method="POST">
                            <div class="form-group">
                                <label for="new_password">Nueva Contraseña</label>
                                <input type="password" class="form-control" name="new_password" id="new_password" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirmar Contraseña</label>
                                <input type="password" class="form-control" name="confirm_password" id="confirm_password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Actualizar Contraseña</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Incluir el archivo JS de SB Admin 2 -->
    <script src="js/sb-admin-2.min.js"></script>
</body>
</html>
