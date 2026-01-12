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

// Obtener el nombre y la foto del usuario (para mostrar en el Topbar)
$query = "SELECT name_user, foto, permisos_acceso FROM usuarios WHERE id_user = ?";
$stmt = $conn->prepare($query);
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

// Obtener la lista de currículums con búsqueda y paginación
$query = "SELECT id_cv, cv_nombre, cv_apellido, cv_telefono, cv_email, cv_ci, archivo, estado, fecha_registro
          FROM curriculum 
          WHERE cv_nombre LIKE ? OR cv_apellido LIKE ? 
          LIMIT ?, ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssii", $search_sql, $search_sql, $offset, $limit);
$stmt->execute();
$stmt->bind_result($id_cv, $cv_nombre, $cv_apellido, $cv_telefono, $cv_email, $cv_ci, $archivo, $estado, $fecha_registro);

$curriculums = [];
while ($stmt->fetch()) {
    $curriculums[] = [
        'id_cv' => $id_cv,
        'cv_nombre' => $cv_nombre,
        'cv_apellido' => $cv_apellido,
        'cv_telefono' => $cv_telefono,
        'cv_email' => $cv_email,
        'cv_ci' => $cv_ci,
        'archivo' => $archivo,
        'estado' => $estado,
        'fecha_registro' => $fecha_registro,
    ];
}
$stmt->close();

// Obtener el número total de currículums para paginación
$query = "SELECT COUNT(*) FROM curriculum WHERE cv_nombre LIKE ? OR cv_apellido LIKE ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $search_sql, $search_sql);
$stmt->execute();
$stmt->bind_result($total_curriculums);
$stmt->fetch();
$stmt->close();

// Calcular el número total de páginas
$total_pages = ceil($total_curriculums / $limit);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Currículums</title>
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
                        <h1 class="h3 mb-0 text-gray-800">Administrar Currículums</h1>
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
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#confirmLogoutModal">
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
                    <form action="vista_curriculum.php" method="get" class="form-inline mb-4">
                        <input type="text" name="search" class="form-control" placeholder="Buscar currículums..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <button type="submit" class="btn btn-primary ml-2">Buscar</button>
                    </form>

                    <div>
                        <a href="agregar_curriculum.php" class="btn btn-success">
                            <i class="fas fa-plus-circle"></i> Agregar Currículum
                        </a>
                        <a href="imprimir_curriculum.php" class="btn btn-info">
                            <i class="fas fa-print"></i> Imprimir
                        </a>
                    </div>

                    <!-- Tabla de Currículums -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Listado de Currículums</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nombre y Apellido</th>
                                            <th>Teléfono</th>
                                            <th>Email</th>
                                            <th>CI</th>
                                            <th>Estado</th>
                                            <th>Fecha de Registro</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($curriculums as $cv): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($cv['cv_nombre'] . ' ' . $cv['cv_apellido']); ?></td>
                                                <td><?php echo htmlspecialchars($cv['cv_telefono']); ?></td>
                                                <td><?php echo htmlspecialchars($cv['cv_email']); ?></td>
                                                <td><?php echo htmlspecialchars($cv['cv_ci']); ?></td>
                                                <td><?php echo ucfirst($cv['estado']); ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($cv['fecha_registro'])); ?></td>
                                                <td>
                                                    <!-- Ver documento -->
                                                    <a href="ver_curriculum.php?id_cv=<?php echo $cv['id_cv']; ?>" class="btn btn-info btn-sm" title="Ver CV" target="_blank">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <!-- Cambiar estado -->
                                                    <a href="cambiar_estado_cv.php?id_cv=<?php echo $cv['id_cv']; ?>&estado=<?php echo $cv['estado'] == 'pendiente' ? 'aprobado' : 'rechazado'; ?>" class="btn btn-warning btn-sm" title="Cambiar estado">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                    <!-- Editar -->
                                                    <a href="editar_curriculum.php?id_cv=<?php echo $cv['id_cv']; ?>" class="btn btn-primary btn-sm" title="Editar CV">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <!-- Eliminar -->
                                                    <a href="eliminar_curriculum.php?id_cv=<?php echo $cv['id_cv']; ?>" class="btn btn-danger btn-sm" title="Eliminar CV" onclick="return confirm('¿Estás seguro de que deseas eliminar este currículum?');">
                                                        <i class="fas fa-trash"></i>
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

    <!-- Modal de Confirmación para Cerrar Sesión -->
    <div class="modal fade" id="confirmLogoutModal" tabindex="-1" role="dialog" aria-labelledby="confirmLogoutModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmLogoutModalLabel">Estás seguro?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Selecciona "Cerrar sesión" si estás listo para salir de tu sesión.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <a href="logout.php" id="logoutConfirmButton" class="btn btn-danger">Cerrar Sesión</a>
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
