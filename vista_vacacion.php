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

// Consultar el nombre y la foto del usuario
$query_user = "SELECT name_user, foto, permisos_acceso FROM usuarios WHERE id_user = ?";
$stmt = $conn->prepare($query_user);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$stmt->bind_result($name_user, $foto, $permisos_acceso);
$stmt->fetch();
$stmt->close();

// Si el usuario no tiene foto, usar una imagen por defecto
$foto_path = $foto ? 'img/user/' . $foto : 'img/user/default.jpg';

// Configuración de la paginación
$limit = 10;  // Número de registros por página
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;  // Página actual
$offset = ($page - 1) * $limit;  // Desplazamiento

// Búsqueda
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Para la consulta SQL, agregamos los porcentajes (%) para hacer la búsqueda parcial
$search_sql = '%' . $search . '%';

// Obtener la lista de vacaciones con búsqueda y paginación
$query_vacaciones = "
    SELECT v.id_vacaciones, v.fecha_inicio, v.fecha_fin, v.fecha_solicitud, v.estado, m.motivo_descrip, 
           p.nombre, p.apellido, c.id_contrato
    FROM vacaciones v
    INNER JOIN motivo m ON v.id_motivo = m.id_motivo
    INNER JOIN contrato c ON v.id_contrato = c.id_contrato
    INNER JOIN persona p ON c.id_persona = p.id_persona
    WHERE (p.nombre LIKE ? OR p.apellido LIKE ? OR v.fecha_inicio LIKE ?)
    LIMIT ?, ?
";

// Preparar la consulta
$stmt = $conn->prepare($query_vacaciones);
$stmt->bind_param("ssssi", $search_sql, $search_sql, $search_sql, $offset, $limit);
$stmt->execute();
$stmt->bind_result($id_vacaciones, $fecha_inicio, $fecha_fin, $fecha_solicitud, $estado, $motivo_descrip, $nombre, $apellido, $id_contrato);

// Recuperar los resultados
$vacaciones = [];
while ($stmt->fetch()) {
    $vacaciones[] = [
        'id_vacaciones' => $id_vacaciones,
        'fecha_inicio' => $fecha_inicio,
        'fecha_fin' => $fecha_fin,
        'fecha_solicitud' => $fecha_solicitud,
        'estado' => $estado,
        'motivo_descrip' => $motivo_descrip,
        'nombre' => $nombre,
        'apellido' => $apellido,
        'id_contrato' => $id_contrato
    ];
}
$stmt->close();

// Obtener el número total de vacaciones para paginación
$query_count = "SELECT COUNT(*) FROM vacaciones v
                INNER JOIN contrato c ON v.id_contrato = c.id_contrato
                INNER JOIN persona p ON c.id_persona = p.id_persona
                WHERE p.nombre LIKE ? OR p.apellido LIKE ? OR v.fecha_inicio LIKE ?";
$stmt = $conn->prepare($query_count);
$stmt->bind_param("sss", $search_sql, $search_sql, $search_sql);
$stmt->execute();
$stmt->bind_result($total_vacaciones);
$stmt->fetch();
$stmt->close();

// Calcular el número total de páginas
$total_pages = ceil($total_vacaciones / $limit);
?>

<!-- Aquí comienza el código HTML y PHP para la vista de las vacaciones -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista de Vacaciones</title>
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
                    <div class="container-fluid">
                        <h1 class="h3 mb-0 text-gray-800">Solicitudes de Vacaciones</h1>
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
                                <!-- Mostrar los permisos de acceso aquí -->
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

                    <!-- Mensajes de éxito o error -->
                    <?php
                        if (isset($_SESSION['success'])) {
                            echo "<div class='alert alert-success'>" . $_SESSION['success'] . "</div>";
                            unset($_SESSION['success']);
                        }

                        if (isset($_SESSION['error'])) {
                            echo "<div class='alert alert-danger'>" . $_SESSION['error'] . "</div>";
                            unset($_SESSION['error']);
                        }
                    ?>

                    <!-- Buscador -->
                    <form action="vista_vacacion.php" method="get" class="form-inline mb-4">
                        <input type="text" name="search" class="form-control" placeholder="Buscar vacaciones..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <button type="submit" class="btn btn-primary ml-2">Buscar</button>
                        <a href="imprimir_todos_vacaciones.php" class="btn btn-secondary ml-2">Imprimir</a>
                    </form>

                    <!-- Tabla de Vacaciones -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Listado de Solicitudes de Vacaciones</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nombre y Apellido</th>
                                            <th>Motivo</th>
                                            <th>Fecha Inicio</th>
                                            <th>Fecha Fin</th>
                                            <th>Fecha Solicitud</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($vacaciones as $vacacion): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($vacacion['nombre'] . ' ' . $vacacion['apellido']); ?></td>
                                                <td><?php echo htmlspecialchars($vacacion['motivo_descrip']); ?></td>
                                                <td><?php echo htmlspecialchars($vacacion['fecha_inicio']); ?></td>
                                                <td><?php echo htmlspecialchars($vacacion['fecha_fin']); ?></td>
                                                <td><?php echo htmlspecialchars($vacacion['fecha_solicitud']); ?></td>
                                                <td><?php echo ucfirst($vacacion['estado']); ?></td>
                                                <td>
                                                    <?php if ($vacacion['estado'] == 'pendiente'): ?>
                                                        <a href="cambiar_estado_vacacion.php?id_vacacion=<?php echo $vacacion['id_vacaciones']; ?>&estado=aprobado" class="btn btn-success btn-sm" title="Aprobar Vacación">
                                                            <i class="fas fa-check"></i> Aprobar
                                                        </a>
                                                    <?php elseif ($vacacion['estado'] == 'aprobado'): ?>
                                                        <a href="cambiar_estado_vacacion.php?id_vacacion=<?php echo $vacacion['id_vacaciones']; ?>&estado=rechazado" class="btn btn-danger btn-sm" title="Rechazar Vacación">
                                                            <i class="fas fa-times"></i> Rechazar
                                                        </a>
                                                    <?php elseif ($vacacion['estado'] == 'rechazado'): ?>
                                                        <a href="cambiar_estado_vacacion.php?id_vacacion=<?php echo $vacacion['id_vacaciones']; ?>&estado=aprobado" class="btn btn-success btn-sm" title="Aprobar Vacación">
                                                            <i class="fas fa-check"></i> Aprobar
                                                        </a>
                                                    <?php endif; ?>

                                                    <!-- Botón de impresión -->
                                                    <a href="imprimir_vacacion.php?id_vacacion=<?php echo $vacacion['id_vacaciones']; ?>" class="btn btn-secondary btn-sm" target="_blank" title="Imprimir Vacación">
                                                        <i class="fas fa-print"></i> Imprimir
                                                    </a>

                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Paginación -->
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo htmlspecialchars($search); ?>" tabindex="-1" aria-disabled="true">Anterior</a>
                            </li>
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search); ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php if ($page >= $total_pages) echo 'disabled'; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo htmlspecialchars($search); ?>">Siguiente</a>
                            </li>
                        </ul>
                    </nav>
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
