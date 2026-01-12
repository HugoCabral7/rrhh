<?php
session_start();
require('libs/fpdf/fpdf.php');
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Obtener el ID del usuario desde la sesión
$id_user = $_SESSION['id_user'];

// Obtener el nombre, foto y permisos de acceso del usuario
$query_user = "SELECT name_user, foto, permisos_acceso FROM usuarios WHERE id_user = ?";
$stmt_user = $conn->prepare($query_user);
$stmt_user->bind_param("i", $id_user);
$stmt_user->execute();
$stmt_user->bind_result($name_user, $foto, $permisos_acceso);
$stmt_user->fetch();
$stmt_user->close();

// Si el usuario no tiene foto, usar una imagen por defecto
$foto_path = $foto ? 'img/user/' . $foto : 'img/user/default.jpg';

// Si se ha enviado el formulario con las fechas
if (isset($_GET['fecha_inicio']) && isset($_GET['fecha_fin'])) {
    $fecha_inicio = $_GET['fecha_inicio'];
    $fecha_fin = $_GET['fecha_fin'];

    // Crear una instancia de FPDF en formato horizontal
    $pdf = new FPDF('L'); // 'L' para apaisado
    $pdf->AddPage();

    // Establecer título del reporte
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(280, 10, 'Reporte de Solicitudes de Vacaciones', 0, 1, 'C'); // Ajustar tamaño del título

    // Establecer la fuente para el cuerpo del reporte
    $pdf->SetFont('Arial', '', 12);

    // Encabezado de la tabla con celdas más anchas
    $pdf->Cell(70, 10, 'Empleado', 1);
    $pdf->Cell(50, 10, 'Motivo', 1);
    $pdf->Cell(40, 10, 'Fecha Inicio', 1);
    $pdf->Cell(40, 10, 'Fecha Fin', 1);
    $pdf->Cell(40, 10, 'Fecha Solicitud', 1);
    $pdf->Cell(30, 10, 'Estado', 1);
    $pdf->Ln();

    // Obtener los registros de vacaciones entre las fechas seleccionadas
    $query = "
        SELECT p.nombre, p.apellido, m.motivo_descrip, v.fecha_inicio, v.fecha_fin, v.fecha_solicitud, v.estado 
        FROM vacaciones v
        JOIN motivo m ON v.id_motivo = m.id_motivo
        JOIN contrato c ON v.id_contrato = c.id_contrato
        JOIN persona p ON c.id_persona = p.id_persona
        WHERE v.fecha_inicio BETWEEN ? AND ? OR v.fecha_fin BETWEEN ? AND ?
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssss", $fecha_inicio, $fecha_fin, $fecha_inicio, $fecha_fin);
    $stmt->execute();
    $stmt->bind_result($nombre, $apellido, $motivo_descrip, $fecha_inicio_vac, $fecha_fin_vac, $fecha_solicitud, $estado);

    // Imprimir los resultados en el reporte
    while ($stmt->fetch()) {
        $pdf->Cell(70, 10, $nombre . ' ' . $apellido, 1);
        $pdf->Cell(50, 10, $motivo_descrip, 1);
        $pdf->Cell(40, 10, date('d-m-Y', strtotime($fecha_inicio_vac)), 1);
        $pdf->Cell(40, 10, date('d-m-Y', strtotime($fecha_fin_vac)), 1);
        $pdf->Cell(40, 10, date('d-m-Y', strtotime($fecha_solicitud)), 1);
        $pdf->Cell(30, 10, ucfirst($estado), 1);
        $pdf->Ln();
    }

    // Cerrar la consulta
    $stmt->close();

    // Generar el archivo PDF y enviarlo al navegador
    $pdf->Output();
} else {
    // Si no se han recibido las fechas, mostrar el formulario
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Generar Reporte de Vacaciones</title>
        <link rel="icon" href="img/favicon.png" type="image/png">
        <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
        <link href="css/sb-admin-2.min.css" rel="stylesheet">
        <style>
            /* Limitar el ancho del formulario */
            .form-reporte {
                max-width: 500px; /* Establecer un ancho máximo para el formulario */
                margin: 0 auto;   /* Centrar el formulario horizontalmente */
            }

            /* Reducir el tamaño de las cajas de texto */
            .form-reporte .form-control {
                max-width: 100%;   /* Asegurarse de que las cajas no se estiren más allá del ancho del formulario */
                width: 100%;       /* Hacer que las cajas ocupen todo el ancho disponible */
                padding: 10px;     /* Ajustar el relleno de las cajas */
            }

            /* Establecer un tamaño más pequeño para los botones */
            .form-reporte button {
                width: auto; /* Ajusta los botones para que no se estiren más de lo necesario */
                padding: 8px 15px; /* Asegurarse de que los botones no sean demasiado grandes */
            }
        </style>
    </head>
    <body id="page-top">
        <div id="wrapper">
            <!-- Sidebar -->
            <?php include 'sidebar.php'; ?>

            <div id="content-wrapper" class="d-flex flex-column">
                <div id="content">
                    <!-- Topbar -->
                    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>

                        <div class="container-fluid">
                            <h1 class="h3 mb-0 text-gray-800">Generar Reporte de Vacaciones</h1>
                        </div>
                                                <!-- User Info Dropdown -->
                                                <ul class="navbar-nav ml-auto">
                            <div class="topbar-divider d-none d-sm-block"></div>
                            <li class="nav-item dropdown no-arrow">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $name_user; ?></span>
                                    <img class="img-profile rounded-circle" src="<?php echo $foto_path; ?>" alt="Foto de perfil" style="width: 40px; height: 40px;">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                    <a class="dropdown-item" href="vista_perfil.php">
                                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Perfil
                                    </a>
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Permisos de acceso: <?php echo $permisos_acceso; ?>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Cerrar Sesión
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </nav>

                    <div class="container-fluid">
                        <!-- Formulario para seleccionar fechas -->
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Seleccionar Fechas para el Reporte</h6>
                            </div>
                            <div class="card-body">
                                <!-- Agregar la clase 'form-reporte' al formulario -->
                                <form action="imprimir_todos_vacaciones.php" method="get" class="form-reporte" target="_blank">
                                    <div class="form-group">
                                        <label for="fecha_inicio">Fecha de Inicio:</label>
                                        <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="fecha_fin">Fecha de Fin:</label>
                                        <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" required>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Generar Reporte</button>
                                    <!-- Botón cancelar -->
                                    <a href="vista_vacacion.php" class="btn btn-secondary ml-2">Cancelar</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Footer -->
                <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="copyright text-center my-auto">
                            <span>Sistema de Recursos Humanos 2024</span><br>
                            <span>Copyright &copy; Nicolás Notario</span>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

            <!-- Modal de Confirmación de Cierre de Sesión -->
            <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="logoutModalLabel">Estás seguro?</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">Selecciona "Cerrar sesión" si estás listo para salir de tu sesión.</div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                        <a class="btn btn-primary" href="logout.php">Cerrar sesión</a>
                    </div>
                </div>
            </div>
        </div>

        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
        <script src="js/sb-admin-2.min.js"></script>
    </body>
    </html>
<?php
}
?>
