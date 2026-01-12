<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Obtener el ID del usuario desde la sesión
$id_user = $_SESSION['id_user'];

// Obtener el nombre, foto y permisos de acceso del usuario
$query = "SELECT name_user, foto, permisos_acceso FROM usuarios WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$stmt->bind_result($name_user, $foto, $permisos_acceso);
$stmt->fetch();
$stmt->close();

// Si el usuario no tiene foto, usar una imagen por defecto
$foto_path = $foto ? 'img/user/' . $foto : 'img/user/default.jpg';

// Variable para mostrar información sobre el CI
$empleado_info = null;
$mensaje_error = "";

// Procesar el formulario si se ha enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ci'])) {
    $ci = $_POST['ci'];

    // Consulta SQL para obtener los datos relacionados con el CI
    $sql = "
    SELECT
        p.id_persona,
        p.nombre,
        p.apellido,
        p.fecha_nacimiento,
        p.telefono,
        p.email,
        p.ci,
        c.id_contrato,
        c.fecha_inicio AS contrato_fecha_inicio,
        c.fecha_fin AS contrato_fecha_fin,
        c.salario,
        c.jornada,
        c.estado AS estado_contrato,
        ca.descrip_cargo,
        tc.tp_contrato,
        ci.ciudad_descrip,
        d.depart_descrip,
        
        -- Contar cantidad de asistencias
        (SELECT COUNT(*) FROM asistencia a WHERE a.id_contrato = c.id_contrato) AS cantidad_asistencias,
        
        -- Contar cantidad de descuentos
        (SELECT COUNT(*) FROM descuentos d WHERE d.id_contrato = c.id_contrato) AS cantidad_descuentos,
        
        -- Contar cantidad de permisos aprobados
        (SELECT COUNT(*) FROM permiso p2 WHERE p2.id_contrato = c.id_contrato AND p2.estado = 'Aprobado') AS cantidad_permisos_aprobados,
        
        -- Contar cantidad de sanciones cumplidas
        (SELECT COUNT(*) FROM sancion s WHERE s.id_contrato = c.id_contrato AND s.estado = 'cumplido') AS cantidad_sanciones_cumplidas,
        
        -- Contar cantidad de días de vacaciones
        (SELECT SUM(DATEDIFF(v.fecha_fin, v.fecha_inicio)) FROM vacaciones v WHERE v.id_contrato = c.id_contrato AND v.estado = 'Aprobado') AS cantidad_dias_vacaciones
    FROM persona p
    JOIN contrato c ON p.id_persona = c.id_persona
    JOIN cargo ca ON c.id_cargo = ca.id_cargo
    JOIN tipo_contrato tc ON c.id_tp_contrato = tc.id_tp_contrato
    LEFT JOIN ciudad ci ON p.id_ciudad = ci.id_ciudad
    LEFT JOIN departamento d ON ci.id_departamento = d.id_departamento
    WHERE p.ci = ?
    AND c.estado = 'Activo';
    ";

    // Preparar y ejecutar la consulta SQL
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $ci);  // 's' para string (CI)
    $stmt->execute();
    $resultado = $stmt->get_result();
    $empleado_info = $resultado->fetch_assoc();
    $stmt->close();

    if (!$empleado_info) {
        $mensaje_error = "No se encontró información para el CI ingresado o el contrato no está activo.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legajo del Empleado</title>
    <link rel="icon" href="img/favicon.png" type="image/png">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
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
                        <h1 class="h3 mb-0 text-gray-800">Legajo del Empleado</h1>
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

                <!-- Formulario de búsqueda por CI -->
                <div class="container-fluid">
                    <!-- Formulario para ingresar CI -->
                    <h2>Buscar Empleado por CI</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="ci">Ingresa el CI del empleado:</label>
                            <input type="text" class="form-control" id="ci" name="ci" required style="width: 200px;">
                        </div>
                        <button type="submit" class="btn btn-primary">Buscar</button>
                        <a href="start.php" class="btn btn-secondary">Cancelar</a>
                    </form>
                    <!-- Mostrar la información del empleado -->
                    <?php if ($empleado_info): ?>
                        <br><h3>Información del Empleado</h3>
                        <p><strong>Nombre:</strong> <?php echo $empleado_info['nombre'] . ' ' . $empleado_info['apellido']; ?></p>
                        <p><strong>CI:</strong> <?php echo $empleado_info['ci']; ?></p>
                        <p><strong>Fecha de Nacimiento:</strong> <?php echo $empleado_info['fecha_nacimiento']; ?></p>
                        <p><strong>Ciudad:</strong> <?php echo $empleado_info['ciudad_descrip']; ?></p>
                        <p><strong>Departamento:</strong> <?php echo $empleado_info['depart_descrip']; ?></p>
                        <p><strong>Teléfono:</strong> <?php echo $empleado_info['telefono']; ?></p>
                        <p><strong>Email:</strong> <?php echo $empleado_info['email']; ?></p>
                        <p><strong>Fecha Inicio Contrato:</strong> <?php echo $empleado_info['contrato_fecha_inicio']; ?></p>
                        <p><strong>Fecha Fin Contrato:</strong> <?php echo $empleado_info['contrato_fecha_fin']; ?></p>
                        <p><strong>Salario:</strong> <?php echo $empleado_info['salario']; ?></p>
                        <p><strong>Jornada:</strong> <?php echo $empleado_info['jornada']; ?></p>
                        <p><strong>Tipo de Contrato:</strong> <?php echo $empleado_info['tp_contrato']; ?></p>
                        <p><strong>Cargo:</strong> <?php echo $empleado_info['descrip_cargo']; ?></p>

                        <h4>Detalles adicionales:</h4>
                        <ul>
                            <li><strong>Cantidad de Asistencias:</strong> <?php echo $empleado_info['cantidad_asistencias']; ?></li>
                            <li><strong>Cantidad de Descuentos:</strong> <?php echo $empleado_info['cantidad_descuentos']; ?></li>
                            <li><strong>Cantidad de Permisos Aprobados:</strong> <?php echo $empleado_info['cantidad_permisos_aprobados']; ?></li>
                            <li><strong>Cantidad de Sanciones Cumplidas:</strong> <?php echo $empleado_info['cantidad_sanciones_cumplidas']; ?></li>
                            <li><strong>Cantidad de Días de Vacaciones:</strong> <?php echo $empleado_info['cantidad_dias_vacaciones']; ?></li>
                        </ul>
                        <!-- Botón para generar PDF (Este enlace abrirá el PDF en una nueva pestaña) -->
                        <?php if ($empleado_info): ?>
                            <a href="generar_pdf.php?ci=<?php echo $empleado_info['ci']; ?>" target="_blank" class="btn btn-success">Generar PDF</a>
                        <?php endif; ?>
                    <?php elseif ($mensaje_error): ?>
                        <div class="alert alert-danger"><?php echo $mensaje_error; ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Sistema de Recursos Humanos 2024</span><br>
                        <span>Copyright &copy; Nicolas Notario</span>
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
