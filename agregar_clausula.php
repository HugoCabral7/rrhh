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

// Obtener todos los tipos de cláusulas para mostrarlos en el formulario
$query = "SELECT id_tp_clausula, clau_tp_descrip FROM tp_clausula";
$stmt = $conn->prepare($query);
$stmt->execute();
$stmt->bind_result($id_tp_clausula, $clau_tp_descrip);
$tipos_clausulas = [];
while ($stmt->fetch()) {
    $tipos_clausulas[] = ['id_tp_clausula' => $id_tp_clausula, 'clau_tp_descrip' => $clau_tp_descrip];
}
$stmt->close();

// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descrip_clausula = $_POST['descripcion_clausula'];
    $id_tp_clausula = $_POST['id_tp_clausula'];

    // Validar que los campos no estén vacíos
    if (!empty($descrip_clausula) && !empty($id_tp_clausula)) {
        // Verificar si la cláusula ya existe en la base de datos
        $query = "SELECT COUNT(*) FROM clausulas WHERE descrip_clau = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $descrip_clausula);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();

        if ($count > 0) {
            // Si la cláusula ya existe, mostrar un mensaje de error
            $_SESSION['error'] = "La cláusula ya existe en la base de datos.";
        } else {
            // Insertar la nueva cláusula en la base de datos
            $query = "INSERT INTO clausulas (descrip_clau, id_tp_clausula) VALUES (?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("si", $descrip_clausula, $id_tp_clausula);

            if ($stmt->execute()) {
                $_SESSION['success'] = "Cláusula agregada correctamente.";
            } else {
                $_SESSION['error'] = "Error al agregar la cláusula. Intente nuevamente.";
            }
            $stmt->close();
        }
    } else {
        $_SESSION['error'] = "Por favor, ingrese una descripción para la cláusula y seleccione el tipo de cláusula.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Cláusula</title>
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
                        <h1 class="h3 mb-0 text-gray-800">Agregar Cláusula</h1>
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

                    <!-- Formulario para agregar una nueva cláusula -->
                    <div class="card shadow mb-4" style="max-width: 400px; margin: 0 auto;">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Formulario para agregar una cláusula</h6>
                        </div>
                        <div class="card-body">
                            <form action="agregar_clausula.php" method="POST">
                            <div class="form-group">
                                <label for="descripcion_clausula">Descripción de la Cláusula</label>
                                <textarea class="form-control" id="descripcion_clausula" name="descripcion_clausula" rows="4" required></textarea>
                            </div>
                                <div class="form-group">
                                    <label for="id_tp_clausula">Tipo de Cláusula</label>
                                    <select class="form-control" id="id_tp_clausula" name="id_tp_clausula" required>
                                        <option value="">Seleccione el tipo de cláusula</option>
                                        <?php foreach ($tipos_clausulas as $tipo) { ?>
                                            <option value="<?php echo $tipo['id_tp_clausula']; ?>"><?php echo $tipo['clau_tp_descrip']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary">Agregar Cláusula</button>
                                <a href="vista_clausula.php" class="btn btn-secondary">Cancelar</a>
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
