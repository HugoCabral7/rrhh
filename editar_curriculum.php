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

// Verificar si se pasó el ID del curriculum a editar
if (!isset($_GET['id_cv'])) {
    header("Location: vista_curriculum.php?error=curriculum_no_encontrado");
    exit();
}

$id_curriculum = $_GET['id_cv'];

// Obtener el currículum a editar
$query = "SELECT cv_nombre, cv_apellido, cv_fecha_nacimiento, id_ciudad, cv_telefono, cv_email, cv_ci, archivo 
          FROM curriculum WHERE id_cv = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_curriculum);
$stmt->execute();
$stmt->bind_result($cv_nombre, $cv_apellido, $cv_fecha_nacimiento, $id_ciudad, $cv_telefono, $cv_email, $cv_ci, $archivo);
$stmt->fetch();
$stmt->close();

// Si no se encuentra el currículum, redirigir
if (!$cv_nombre) {
    header("Location: vista_curriculum.php?error=curriculum_no_encontrado");
    exit();
}

// Obtener las ciudades y departamentos
$query = "SELECT c.id_ciudad, c.ciudad_descrip, d.depart_descrip 
          FROM ciudad c
          JOIN departamento d ON c.id_departamento = d.id_departamento";
$result = $conn->query($query);
$ciudades = $result->fetch_all(MYSQLI_ASSOC);

// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cv_nombre = $_POST['cv_nombre'];
    $cv_apellido = $_POST['cv_apellido'];
    $cv_fecha_nacimiento = $_POST['cv_fecha_nacimiento'];
    $id_ciudad = $_POST['id_ciudad'];
    $cv_telefono = $_POST['cv_telefono'];
    $cv_email = $_POST['cv_email'];
    $cv_ci = $_POST['cv_ci'];

    // Validar que los campos no estén vacíos
    if (!empty($cv_nombre) && !empty($cv_apellido) && !empty($cv_fecha_nacimiento) && !empty($cv_telefono) && !empty($cv_email) && !empty($cv_ci)) {
        // Manejo de archivo
        if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['archivo']['tmp_name'];
            $fileName = $_FILES['archivo']['name'];
            $fileSize = $_FILES['archivo']['size'];
            $fileType = $_FILES['archivo']['type'];

            // Definir la carpeta de destino
            $uploadPath = 'uploads/' . $fileName;

            // Validar el tipo de archivo
            $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            if (in_array($fileType, $allowedTypes)) {
                // Mover el archivo a la carpeta de destino
                if (move_uploaded_file($fileTmpPath, $uploadPath)) {
                    // Actualizar el currículum con el nuevo archivo
                    $query = "UPDATE curriculum 
                              SET cv_nombre = ?, cv_apellido = ?, cv_fecha_nacimiento = ?, id_ciudad = ?, cv_telefono = ?, cv_email = ?, cv_ci = ?, archivo = ?, id_user = ? 
                              WHERE id_cv = ?";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("ssssssssii", $cv_nombre, $cv_apellido, $cv_fecha_nacimiento, $id_ciudad, $cv_telefono, $cv_email, $cv_ci, $fileName, $id_user, $id_curriculum);
                    if ($stmt->execute()) {
                        $_SESSION['success'] = "Curriculum actualizado correctamente.";
                    } else {
                        $_SESSION['error'] = "Error al actualizar el curriculum. Intente nuevamente.";
                    }
                    $stmt->close();
                } else {
                    $_SESSION['error'] = "Error al cargar el archivo. Intente nuevamente.";
                }
            } else {
                $_SESSION['error'] = "El tipo de archivo no es válido. Sólo se permiten PDF y DOCX.";
            }
        } else {
            // Si no se carga un nuevo archivo, se actualiza sin cambiar el archivo existente
            $query = "UPDATE curriculum 
                      SET cv_nombre = ?, cv_apellido = ?, cv_fecha_nacimiento = ?, id_ciudad = ?, cv_telefono = ?, cv_email = ?, cv_ci = ?, id_user = ? 
                      WHERE id_cv = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssssssiii", $cv_nombre, $cv_apellido, $cv_fecha_nacimiento, $id_ciudad, $cv_telefono, $cv_email, $cv_ci, $id_user, $id_curriculum);
            if ($stmt->execute()) {
                $_SESSION['success'] = "Curriculum actualizado correctamente.";
            } else {
                $_SESSION['error'] = "Error al actualizar el curriculum. Intente nuevamente.";
            }
            $stmt->close();
        }
    } else {
        $_SESSION['error'] = "Por favor, complete todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Curriculum</title>
    <link rel="icon" href="img/favicon.png" type="image/png">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div id="wrapper">
    <?php include 'sidebar.php'; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>
                <div class="container-fluid">
                    <h1 class="h3 mb-0 text-gray-800">Editar Curriculum</h1>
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

                <div class="card shadow mb-4" style="max-width: 400px; margin: 0 auto;">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Formulario para editar un curriculum</h6>
                    </div>
                    <div class="card-body">
                        <form action="editar_curriculum.php?id_cv=<?php echo $id_curriculum; ?>" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="cv_nombre">Nombre</label>
                                <input type="text" class="form-control" id="cv_nombre" name="cv_nombre" value="<?php echo $cv_nombre; ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="cv_apellido">Apellido</label>
                                <input type="text" class="form-control" id="cv_apellido" name="cv_apellido" value="<?php echo $cv_apellido; ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="cv_fecha_nacimiento">Fecha de Nacimiento</label>
                                <input type="date" class="form-control" id="cv_fecha_nacimiento" name="cv_fecha_nacimiento" value="<?php echo $cv_fecha_nacimiento; ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="id_ciudad">Ciudad</label>
                                <select class="form-control" id="id_ciudad" name="id_ciudad" required>
                                    <option value="">Seleccione una ciudad</option>
                                    <?php foreach ($ciudades as $ciudad): ?>
                                        <option value="<?php echo $ciudad['id_ciudad']; ?>" <?php echo ($ciudad['id_ciudad'] == $id_ciudad) ? 'selected' : ''; ?>><?php echo $ciudad['ciudad_descrip'] . ' - ' . $ciudad['depart_descrip']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="cv_telefono">Teléfono</label>
                                <input type="text" class="form-control" id="cv_telefono" name="cv_telefono" value="<?php echo $cv_telefono; ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="cv_email">Correo Electrónico</label>
                                <input type="email" class="form-control" id="cv_email" name="cv_email" value="<?php echo $cv_email; ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="cv_ci">Cedula de Identidad</label>
                                <input type="text" class="form-control" id="cv_ci" name="cv_ci" value="<?php echo $cv_ci; ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="archivo">Subir Nuevo Archivo (Opcional)</label>
                                <input type="file" class="form-control" id="archivo" name="archivo">
                                <small>Archivo actual: <?php echo $archivo ? $archivo : 'Ninguno'; ?></small>
                            </div>

                            <button type="submit" class="btn btn-primary">Actualizar Curriculum</button>
                            <a href="vista_curriculum.php" class="btn btn-secondary">Cancelar</a>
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
