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

// Verificar si se ha pasado el id del cargo para editar
if (isset($_GET['id_tp_sancion'])) {
    $id_cargo = $_GET['id_tp_sancion'];

    // Obtener la información actual del cargo
    $query = "SELECT descrip_sancion FROM tipo_sancion WHERE id_tp_sancion = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_cargo);
    $stmt->execute();
    $stmt->bind_result($descrip_cargo);
    $stmt->fetch();
    $stmt->close();
} else {
    // Si no se pasa el id, redirigir a la tabla de cargos
    header("Location: vista_tipo_sancion.php");
    exit();
}

// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descrip_cargo = $_POST['descrip_sancion'];

    // Validar que el campo no esté vacío
    if (!empty($descrip_cargo)) {
        // Verificar si ya existe una descripción igual en la base de datos
        $query_check = "SELECT COUNT(*) FROM tipo_sancion WHERE descrip_sancion = ? AND id_tp_sancion != ?";
        $stmt_check = $conn->prepare($query_check);
        $stmt_check->bind_param("si", $descrip_cargo, $id_cargo);
        $stmt_check->execute();
        $stmt_check->bind_result($count);
        $stmt_check->fetch();
        $stmt_check->close();

        // Si ya existe la descripción, mostrar un mensaje de error
        if ($count > 0) {
            $_SESSION['error'] = "La descripción de la sanción ya existe. Por favor ingrese una descripción diferente.";
        } else {
            // Si no existe, proceder a actualizar la descripción
            $query = "UPDATE tipo_sancion SET descrip_sancion = ? WHERE id_tp_sancion = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("si", $descrip_cargo, $id_cargo);

            if ($stmt->execute()) {
                $_SESSION['success'] = "Tipo de sanción actualizado correctamente.";
                header("Location: editar_tipo_sancion.php"); // Redirigir con el id correcto
                exit();
            } else {
                $_SESSION['error'] = "Error al actualizar el tipo de sanción. Intente nuevamente.";
            }
            $stmt->close();
        }
    } else {
        $_SESSION['error'] = "Por favor, ingrese una descripción para el tipo de sanción.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cargo</title>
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
                        <h1 class="h3 mb-0 text-gray-800">Editar Tipo de sanción</h1>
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

                    <!-- Formulario para editar un cargo -->
                    <div class="card shadow mb-4" style="max-width: 400px; margin: 0 auto;">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Formulario para editar un tipo de sanción</h6>
                        </div>
                        <div class="card-body">
                            <form action="editar_tipo_sancion.php?id_tp_sancion=<?php echo $id_cargo; ?>" method="POST">
                                <div class="form-group">
                                    <label for="descrip_sancion">Descripción del Tipo de Sanción</label>
                                    <input type="text" class="form-control" id="descrip_sancion" name="descrip_sancion" value="<?php echo htmlspecialchars($descrip_cargo); ?>" required>
                                </div>

                                <button type="submit" class="btn btn-primary">Actualizar Tipo de Sanción</button>
                                <a href="vista_tipo_sancion.php" class="btn btn-secondary">Cancelar</a>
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
