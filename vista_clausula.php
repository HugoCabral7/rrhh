<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos
require('libs/fpdf/fpdf.php'); // Incluir la librería FPDF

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

// Descripción dinámica y título basado en permisos_acceso
$role_description = "";
$title = ""; // Variable para el título

switch ($permisos_acceso) {
    case 'super_admin':
        $role_description = "Como Super Administrador, tienes control total sobre el sistema, pudiendo gestionar todos los usuarios y permisos.";
        $title = "Menú Super Admin";
        break;
    case 'moderador':
        $role_description = "Como Moderador, tienes la capacidad de supervisar y moderar el contenido del sistema.";
        $title = "Menú Moderador";
        break;
    default:
        $role_description = "Tu rol no está definido. Por favor, contacta al administrador para más información.";
        $title = "Menú de Usuario";
        break;
}

// Configuración de la paginación
$limit = 10; // Número de registros por página
$page = isset($_GET['page']) ? $_GET['page'] : 1; // Página actual (por defecto, página 1)
$offset = ($page - 1) * $limit; // Desplazamiento para la consulta

// Obtener el término de búsqueda si existe
$search_term = isset($_GET['search']) ? $_GET['search'] : '';

// Modificar la consulta para incluir un filtro de búsqueda
$query_clausulas = "SELECT c.id_clausula, c.descrip_clau, t.clau_tp_descrip 
                    FROM clausulas c 
                    JOIN tp_clausula t ON c.id_tp_clausula = t.id_tp_clausula
                    WHERE c.descrip_clau LIKE ? LIMIT ?, ?";
$stmt_clausulas = $conn->prepare($query_clausulas);
$search_term = "%" . $search_term . "%"; // Agregar los comodines de LIKE
$stmt_clausulas->bind_param("ssi", $search_term, $offset, $limit);
$stmt_clausulas->execute();
$result_clausulas = $stmt_clausulas->get_result();

// Modificar la consulta para contar los registros con el término de búsqueda
$query_total_clausulas = "SELECT COUNT(*) AS total FROM clausulas WHERE descrip_clau LIKE ?";
$stmt_total_clausulas = $conn->prepare($query_total_clausulas);
$stmt_total_clausulas->bind_param("s", $search_term);
$stmt_total_clausulas->execute();
$result_total_clausulas = $stmt_total_clausulas->get_result();
$total_clausulas = $result_total_clausulas->fetch_assoc()['total'];
$total_pages = ceil($total_clausulas / $limit); // Total de páginas

// Obtener los tipos de cláusulas para el combo-box
$query_tipos_clausulas = "SELECT id_tp_clausula, clau_tp_descrip FROM tp_clausula";
$result_tipos_clausulas = $conn->query($query_tipos_clausulas);

// Función para generar el PDF con todas las cláusulas
if (isset($_GET['generate_pdf'])) {
    // Crear el objeto FPDF
    $pdf = new FPDF();
    $pdf->AddPage();
    
    // Establecer título y cabecera
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Listado de Clausulas', 0, 1, 'C');
    
    // Establecer la fuente para el contenido
    $pdf->SetFont('Arial', '', 10);
    
    // Cabecera de la tabla
    $pdf->Cell(40, 10, 'ID Clausula', 1, 0, 'C');
    $pdf->Cell(80, 10, 'Descripcion', 1, 0, 'C');
    $pdf->Cell(70, 10, 'Tipo de Clausula', 1, 1, 'C');
    
    // Consultar todas las cláusulas sin paginación
    $query_clausulas_all = "SELECT c.id_clausula, c.descrip_clau, t.clau_tp_descrip FROM clausulas c 
                            JOIN tp_clausula t ON c.id_tp_clausula = t.id_tp_clausula WHERE c.descrip_clau LIKE ?";
    $stmt_clausulas_all = $conn->prepare($query_clausulas_all);
    $stmt_clausulas_all->bind_param("s", $search_term);
    $stmt_clausulas_all->execute();
    $result_clausulas_all = $stmt_clausulas_all->get_result();
    
    // Mostrar las cláusulas en el PDF
    while ($row = $result_clausulas_all->fetch_assoc()) {
        // Mostrar el ID de la cláusula
        $pdf->Cell(40, 10, $row['id_clausula'], 1, 0, 'C');
        
        // Guardar la posición actual
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        // Usar MultiCell para la descripción, permitiendo que el texto largo se ajuste automáticamente en varias líneas
        $pdf->MultiCell(80, 10, $row['descrip_clau'], 1, 'L');
        
        // Obtener la nueva posición Y después de la descripción
        $newY = $pdf->GetY();
        
        // Ajustar la posición de la celda de "Tipo de Clausula" para que se alinee correctamente
        $pdf->SetXY($x + 80, $newY - ($newY - $y)); // Mover la posición X y Y adecuadamente
        $pdf->Cell(70, $newY - $y, $row['clau_tp_descrip'], 1, 1, 'L');
    }
    
    // Output del PDF al navegador
    $pdf->Output();
    exit(); // Detener la ejecución del código después de generar el PDF
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="icon" href="img/favicon.png" type="image/png">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        td {
            word-wrap: break-word;
            white-space: normal;
            overflow: hidden;
            min-height: 40px; /* Ajusta según sea necesario */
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
                        <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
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

                <!-- Tabla de Cláusulas -->
                <div class="container-fluid">
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <strong>Gestión de Cláusulas</strong>
                        <p>Administra las cláusulas disponibles en el sistema.</p>
                    </div>

                                        <!-- Mostrar el mensaje de éxito o error si existe en la sesión -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>¡Éxito!</strong> <?php echo $_SESSION['success']; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php unset($_SESSION['success']); // Limpiar el mensaje después de mostrarlo ?>
<?php elseif (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error!</strong> <?php echo $_SESSION['error']; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php unset($_SESSION['error']); // Limpiar el mensaje después de mostrarlo ?>
<?php endif; ?>

                    <!-- Formulario de búsqueda -->
                    <form method="GET" action="">
                        <div class="form-group">
                            <input type="text" name="search" class="form-control" placeholder="Buscar Cláusula..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" style="max-width: 300px;">
                        </div>
                        <button type="submit" class="btn btn-primary">Buscar</button>
                    </form>

                    <!-- Formulario para agregar cláusula -->
                    <div class="mb-4">
                        <br><a href="agregar_clausula.php" class="btn btn-primary">Agregar Cláusula</a>
                        <a href="?generate_pdf=1" class="btn btn-success" target="_blank">Generar PDF</a>
                    </div>

                    <!-- Tabla de Cláusulas -->
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID Cláusula</th>
                                    <th>Descripción</th>
                                    <th>Tipo de Cláusula</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result_clausulas->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['id_clausula']; ?></td>
                                        <td><?php echo $row['descrip_clau']; ?></td>
                                        <td><?php echo $row['clau_tp_descrip']; ?></td>
                                        <td>
                                            <a href="editar_clausula.php?id_clausula=<?php echo $row['id_clausula']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                            <a href="eliminar_clausula.php?id_clausula=<?php echo $row['id_clausula']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta cláusula?');">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div class="pagination">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo ($page == 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo ($page - 1); ?>">Anterior</a>
                            </li>
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php echo ($page == $total_pages) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo ($page + 1); ?>">Siguiente</a>
                            </li>
                        </ul>
                    </div>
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
