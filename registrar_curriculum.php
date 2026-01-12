<?php
// Iniciar sesión
session_start();

// Mostrar mensaje si existe
if (isset($_SESSION['mensaje'])) {
    $tipo_mensaje = $_SESSION['tipo_mensaje'] === 'success' ? 'alert-success' : 'alert-danger';
    echo "<div class='alert $tipo_mensaje alert-dismissible fade show text-center' role='alert'>
            " . $_SESSION['mensaje'] . "
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Cerrar'></button>
          </div>";
    unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); // Limpiar mensaje
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Currículum</title>

    <!-- Favicon -->
    <link rel="icon" href="img/favicon.png" type="image/png">

    <!-- Custom fonts for this template -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,900" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles -->
    <style>
        .form-container {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .input-group .form-control {
            border-radius: 0.375rem;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .btn-terms {
            cursor: pointer;
            text-decoration: underline;
            color: #007bff;
        }

        .btn-terms:hover {
            color: #0056b3;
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

    <div class="container my-5">
        <div class="form-container">
            <h1 class="h4 text-gray-900 mb-4 text-center font-weight-bold">Registrar Currículum</h1>

            <form action="guardar_curriculum.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" id="cv_nombre" name="cv_nombre" placeholder="Ingrese su nombre" required>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" id="cv_apellido" name="cv_apellido" placeholder="Ingrese su apellido" required>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                    <input type="date" class="form-control" id="cv_fecha_nacimiento" name="cv_fecha_nacimiento" required>
                </div>
                <div class="mb-3">
                    <label for="id_ciudad" class="form-label">Ciudad</label>
                    <select class="form-select" id="id_ciudad" name="id_ciudad" required>
                        <option value="">Seleccione una ciudad</option>
                        <?php
                        include 'conexion.php';
                        $query = "SELECT c.id_ciudad, c.ciudad_descrip, d.depart_descrip 
                                  FROM ciudad c 
                                  JOIN departamento d ON c.id_departamento = d.id_departamento";
                        $result = mysqli_query($conn, $query);

                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='{$row['id_ciudad']}'>{$row['ciudad_descrip']} - {$row['depart_descrip']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
                    <input type="tel" class="form-control" id="cv_telefono" name="cv_telefono" placeholder="Ingrese su número de teléfono" required>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control" id="cv_email" name="cv_email" placeholder="Ingrese su correo electrónico" required>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                    <input type="text" class="form-control" id="cv_ci" name="cv_ci" placeholder="Ingrese su CI (sin puntos)" required>
                </div>
                <div class="mb-3">
                    <label for="archivo" class="form-label">Currículum (PDF)</label>
                    <input type="file" class="form-control" id="archivo" name="archivo" accept=".pdf" required>
                </div>
                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="accept_terms" name="accept_terms" required>
                    <label for="accept_terms" class="form-check-label">
                        Acepto los <span class="btn-terms" data-toggle="modal" data-target="#termsModal">términos y condiciones</span>.
                    </label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Enviar Currículum</button>
                <a href="index.php" class="btn btn-secondary btn-block">Cancelar</a>
            </form>
        </div>

        <div class="footer">
            Copyright © 2025 Todos los derechos reservados | Sistema RRHH
        </div>
    </div>

    <!-- Modal Términos y Condiciones -->
    <div class="modal fade" id="termsModal" tabindex="-1" role="dialog" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Términos y Condiciones</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Aquí van los términos y condiciones -->
                    <ol>
                        <li>No se recibirá currículum de personas menores de 18 años.</li>
                        <li>La entrevista y preselección del personal estará a cargo de la empresa/institución interesada.</li>
                        <li>La empresa/institución no asegura ni garantiza al postulante que obtendrá un empleo a través de la difusión del currículum.</li>
                        <li>El/La postulante puede solicitar la suspensión de la difusión de su currículum.</li>
                        <li>El/La postulante es el único/a responsable por el contenido de la información proporcionada.</li>
                        <li>El/La postulante conoce y acepta que los datos proporcionados pueden ser compartidos con empresas/instituciones interesadas.</li>
                        <li>El/La postulante está de acuerdo en resguardar la imagen de la empresa/institución ante cualquier reclamo.</li>
                        <li>La empresa/institución no se responsabiliza por el uso que las empresas/instituciones den a los datos del currículum.</li>
			            <li>La empresa/institución no se responsabiliza por el uso que las empresas/instituciones apliquen a los datos consignados en el curriculum.</li>
			            <li>En este sentido, de acuerdo a los puntos detallados anteriormente, autorizo de forma expresa a la empresa/institución para que trate, conserve y/o ceda los datos contenidos en mi Curriculum Vitae con el objeto de participar en procesos de selección de personales para la propia institución u otras empresas interesadas.</li>
                    </ol>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

<!-- Bootstrap core JavaScript -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript -->
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages -->
<script src="js/sb-admin-2.min.js"></script>

</body>

</html>
