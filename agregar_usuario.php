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

// Variables de mensaje
$success_message = '';
$error_message = '';

// Procesar formulario de agregar usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $new_user_name = $_POST['name_user']; // Usar variable diferente para el nuevo usuario
    $password = md5($_POST['password']); // Encriptar la contraseña con MD5
    $permisos_acceso = $_POST['permisos_acceso'];
    $status = $_POST['status'];

    // Foto predeterminada
    $foto = 'user-default.png';

    // Validación básica
    if (empty($username) || empty($new_user_name) || empty($password) || empty($permisos_acceso) || empty($status)) {
        $error_message = 'Todos los campos son obligatorios.';
    } else {
        // Verificar si el username ya existe
        $query = "SELECT COUNT(*) FROM usuarios WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($username_count);
        $stmt->fetch();
        $stmt->close();

        if ($username_count > 0) {
            $error_message = 'El nombre de usuario ya está registrado. Por favor, elija otro.';
        } else {
            // Insertar el nuevo usuario en la base de datos
            $query = "INSERT INTO usuarios (username, name_user, password, permisos_acceso, status, foto) 
                      VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssssss", $username, $new_user_name, $password, $permisos_acceso, $status, $foto);
            
            if ($stmt->execute()) {
                $success_message = 'Usuario agregado exitosamente.';
            } else {
                $error_message = 'Error al agregar el usuario.';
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
    <title>Agregar Usuario</title>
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
                        <h1 class="h3 mb-0 text-gray-800">Agregar Usuario</h1>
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

                    <!-- Formulario para Agregar Usuario -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Formulario de Agregar Usuario</h6>
                        </div>
                        <div class="card-body">
                            <form action="agregar_usuario.php" method="post">
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" placeholder="Ingrese el username" required>
                                </div>

                                <div class="form-group">
                                    <label for="name_user">Nombre</label>
                                    <input type="text" class="form-control" id="name_user" name="name_user" placeholder="Ingrese el nombre del usuario" required>
                                </div>

                                <div class="form-group">
                                    <label for="password">Contraseña</label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Ingrese la contraseña" required>
                                </div>

                                <div class="form-group">
                                    <label for="permisos_acceso">Permisos de Acceso</label>
                                    <select class="form-control" id="permisos_acceso" name="permisos_acceso" required>
                                        <option value="super_admin">Super Admin</option>
                                        <option value="moderador">Moderador</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="status">Estado</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="activo">Activo</option>
                                        <option value="anulado">Anulado</option>
                                    </select>
                                </div>

                                <!-- Botones -->
                                <button type="submit" class="btn btn-success btn-block">Agregar Usuario</button>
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
