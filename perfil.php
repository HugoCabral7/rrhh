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

// Consultar los datos del usuario
$query = "SELECT username, name_user, email, telefono, foto FROM usuarios WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$stmt->bind_result($username, $name_user, $email, $telefono, $foto);
$stmt->fetch();
$stmt->close();

// Si el usuario no tiene foto, usar una imagen por defecto
$foto_path = $foto ? 'img/user/' . $foto : 'img/user/user-default.png';

// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los nuevos valores del formulario
    $new_username = $_POST['username'];
    $new_name_user = $_POST['name_user'];
    $new_email = $_POST['email'];
    $new_telefono = $_POST['telefono'];
    $new_foto = $_FILES['foto']['name'];
    
    // Subir la nueva foto si se ha seleccionado una
    if ($new_foto) {
        // Validación del archivo de imagen
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = $_FILES['foto']['type'];
        $file_tmp = $_FILES['foto']['tmp_name'];
        $file_error = $_FILES['foto']['error'];
        $file_size = $_FILES['foto']['size'];

        // Verificar si el archivo es una imagen válida
        if (!in_array($file_type, $allowed_types)) {
            $_SESSION['error'] = "Solo se permiten imágenes (JPG, PNG, GIF).";
            header("Location: perfil.php");
            exit();
        }

        // Verificar si el archivo tiene algún error
        if ($file_error !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = "Hubo un error al subir la imagen. Intenta nuevamente.";
            header("Location: perfil.php");
            exit();
        }

        // Limitar el tamaño del archivo a 2MB
        if ($file_size > 2 * 1024 * 1024) { // 2MB
            $_SESSION['error'] = "La imagen no debe superar los 2MB.";
            header("Location: perfil.php");
            exit();
        }

        // Renombrar la imagen para evitar colisiones de nombres
        $new_foto = uniqid() . '.' . pathinfo($new_foto, PATHINFO_EXTENSION);
        $target_dir = "img/user/";
        $target_file = $target_dir . $new_foto;

        // Mover la imagen a la carpeta de destino
        if (!move_uploaded_file($file_tmp, $target_file)) {
            $_SESSION['error'] = "Error al guardar la imagen. Intenta nuevamente.";
            header("Location: perfil.php");
            exit();
        }
    } else {
        // Mantener la foto anterior si no se sube una nueva
        $new_foto = $foto;
    }

    // Actualizar los datos en la base de datos
    $update_query = "UPDATE usuarios SET username = ?, name_user = ?, email = ?, telefono = ?, foto = ? WHERE id_user = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("sssssi", $new_username, $new_name_user, $new_email, $new_telefono, $new_foto, $id_user);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Perfil actualizado correctamente!";
        header("Location: perfil.php"); // Redirigir para mostrar el mensaje de éxito
        exit();
    } else {
        $_SESSION['error'] = "Error al actualizar el perfil. Intenta de nuevo.";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Perfil</title>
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
                        <h1 class="h3 mb-0 text-gray-800">Modificar Perfil</h1>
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

                    <!-- Formulario de modificación de perfil -->
                    <div class="card shadow mb-4" style="max-width: 600px; margin: 0 auto;">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Actualizar tu perfil</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" value="<?php echo $username; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="name_user">Nombre</label>
                                    <input type="text" class="form-control" id="name_user" name="name_user" value="<?php echo $name_user; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Correo Electrónico</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="telefono">Teléfono</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono" value="<?php echo $telefono; ?>">
                                </div>

                                <div class="form-group">
                                    <label for="foto">Foto de Perfil</label>
                                    <input type="file" class="form-control" id="foto" name="foto">
                                    <small>Dejar en blanco si no desea cambiar la foto.</small>
                                </div>

                                <button type="submit" class="btn btn-primary btn-block">Actualizar Perfil</button>
                                <button type="button" class="btn btn-secondary btn-block" onclick="window.location.href='vista_perfil.php';">Cancelar</button>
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
