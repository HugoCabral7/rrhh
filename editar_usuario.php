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

// Obtener el nombre, foto y permisos del usuario logueado (para mostrar en el Topbar)
$query = "SELECT name_user, foto, permisos_acceso FROM usuarios WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$stmt->bind_result($name_user, $foto, $permisos_acceso);
$stmt->fetch();
$stmt->close();

// Variable para el nombre del usuario logueado
$logged_in_name = $name_user; // Nombre del usuario logueado

// Si el usuario no tiene foto, usar una imagen por defecto
$foto_path = $foto ? 'img/user/' . $foto : 'img/user/default.jpg';

// Variables de mensaje
$success_message = '';
$error_message = '';

// Verificar si se ha solicitado editar un usuario
if (isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];

    // Obtener los datos del usuario a editar
    $query = "SELECT username, name_user, permisos_acceso, status, foto FROM usuarios WHERE id_user = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_to_edit);
    $stmt->execute();
    $stmt->bind_result($username, $name_user, $permisos_acceso, $status, $foto);
    $stmt->fetch();
    $stmt->close();
}

// Procesar formulario de editar usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $name_user = $_POST['name_user'];
    $password = $_POST['password'] ? md5($_POST['password']) : null; // Encriptar la contraseña si se ha ingresado
    $permisos_acceso = $_POST['permisos_acceso'];
    $status = $_POST['status'];

    // Foto predeterminada si no se sube una nueva
    $foto = $foto ?: 'user-default.png';

    // Validación básica
    if (empty($username) || empty($name_user) || empty($permisos_acceso) || empty($status)) {
        $error_message = 'Todos los campos son obligatorios.';
    } else {
        // Validación de username único
        $query = "SELECT id_user FROM usuarios WHERE username = ? AND id_user != ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $username, $id_to_edit);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error_message = 'El username ya está en uso por otro usuario.';
        } else {
            // Actualizar los datos en la base de datos
            if ($password) {
                $query = "UPDATE usuarios SET username = ?, name_user = ?, password = ?, permisos_acceso = ?, status = ?, foto = ? WHERE id_user = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ssssssi", $username, $name_user, $password, $permisos_acceso, $status, $foto, $id_to_edit);
            } else {
                $query = "UPDATE usuarios SET username = ?, name_user = ?, permisos_acceso = ?, status = ?, foto = ? WHERE id_user = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("sssssi", $username, $name_user, $permisos_acceso, $status, $foto, $id_to_edit);
            }

            if ($stmt->execute()) {
                $success_message = 'Usuario editado exitosamente.';
            } else {
                $error_message = 'Error al editar el usuario.';
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link rel="icon" href="img/favicon.png" type="image/png">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        .card {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .btn-block {
            width: 100%;
        }
        .card-header {
            font-size: 1.25rem;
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
                        <h1 class="h3 mb-0 text-gray-800">Editar Usuario</h1>
                    </div>

                    <!-- User Info Dropdown -->
                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $logged_in_name; ?></span>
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
                                <!-- Botón para abrir el modal de cierre de sesión -->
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
                    if ($success_message) {
                        echo "<div class='alert alert-success'>$success_message</div>";
                    }

                    if ($error_message) {
                        echo "<div class='alert alert-danger'>$error_message</div>";
                    }
                    ?>

                    <!-- Formulario para Editar Usuario -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Formulario de Editar Usuario</h6>
                        </div>
                        <div class="card-body">
                            <form action="editar_usuario.php?id=<?php echo $id_to_edit; ?>" method="post">
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" value="<?php echo $username; ?>" placeholder="Ingrese el username" required>
                                </div>

                                <div class="form-group">
                                    <label for="name_user">Nombre</label>
                                    <input type="text" class="form-control" id="name_user" name="name_user" value="<?php echo $name_user; ?>" placeholder="Ingrese el nombre del usuario" required>
                                </div>

                                <div class="form-group">
                                    <label for="password">Contraseña (dejar en blanco si no desea cambiarla)</label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Ingrese la nueva contraseña">
                                </div>

                                <div class="form-group">
                                    <label for="permisos_acceso">Permisos de Acceso</label>
                                    <select class="form-control" id="permisos_acceso" name="permisos_acceso" required>
                                        <option value="super_admin" <?php echo ($permisos_acceso == 'super_admin') ? 'selected' : ''; ?>>Super Admin</option>
                                        <option value="moderador" <?php echo ($permisos_acceso == 'moderador') ? 'selected' : ''; ?>>Moderador</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="status">Estado</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="activo" <?php echo ($status == 'activo') ? 'selected' : ''; ?>>Activo</option>
                                        <option value="anulado" <?php echo ($status == 'anulado') ? 'selected' : ''; ?>>Anulado</option>
                                    </select>
                                </div>

                                <!-- Botones -->
                                <button type="submit" class="btn btn-success btn-block">Actualizar Usuario</button>
                                <a href="administrar_usuarios.php" class="btn btn-secondary btn-block mt-2">Cancelar</a>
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

    <!-- Modal de confirmación de cierre de sesión -->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Estás seguro?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Selecciona "Cerrar sesión" si estás listo para salir de tu sesión.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <a href="logout.php" class="btn btn-primary">Cerrar sesión</a>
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
