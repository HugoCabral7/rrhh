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

// Verificar si el parámetro 'id_persona' está presente en la URL
if (isset($_GET['id_persona'])) {
    $id_persona = $_GET['id_persona'];

    // Obtener los datos de la persona que se va a editar
    $query = "SELECT id_persona, nombre, apellido, fecha_nacimiento, telefono, email, ci, id_ciudad 
              FROM persona WHERE id_persona = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_persona);
    $stmt->execute();
    $stmt->bind_result($id_persona, $nombre, $apellido, $fecha_nacimiento, $telefono, $email, $ci, $id_ciudad);
    $stmt->fetch();
    $stmt->close();
}

// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los nuevos valores del formulario
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $id_ciudad = $_POST['id_ciudad'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    $ci = $_POST['ci'];

    // Validar que los campos no estén vacíos
    if (!empty($nombre) && !empty($apellido) && !empty($fecha_nacimiento) && !empty($telefono) && !empty($email) && !empty($ci)) {

        // Verificar si el CI ya existe, excluyendo al usuario actual
        $query = "SELECT COUNT(*) FROM persona WHERE ci = ? AND id_persona != ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $ci, $id_persona);
        $stmt->execute();
        $stmt->bind_result($count_ci);
        $stmt->fetch();
        $stmt->close();

        // Verificar si el teléfono ya existe, excluyendo al usuario actual
        $query = "SELECT COUNT(*) FROM persona WHERE telefono = ? AND id_persona != ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $telefono, $id_persona);
        $stmt->execute();
        $stmt->bind_result($count_telefono);
        $stmt->fetch();
        $stmt->close();

        // Verificar si el email ya existe, excluyendo al usuario actual
        $query = "SELECT COUNT(*) FROM persona WHERE email = ? AND id_persona != ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $email, $id_persona);
        $stmt->execute();
        $stmt->bind_result($count_email);
        $stmt->fetch();
        $stmt->close();

        // Si algún campo existe, mostrar error
        if ($count_ci > 0) {
            $_SESSION['error'] = "La persona con ese CI ya existe.";
        } elseif ($count_telefono > 0) {
            $_SESSION['error'] = "El teléfono ingresado ya está registrado.";
        } elseif ($count_email > 0) {
            $_SESSION['error'] = "El correo electrónico ingresado ya está registrado.";
        } else {
            // Si todo está bien, actualizar la persona en la base de datos
            $query = "UPDATE persona 
                      SET id_ciudad = ?, nombre = ?, apellido = ?, fecha_nacimiento = ?, telefono = ?, email = ?, ci = ? 
                      WHERE id_persona = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sssssssi", $id_ciudad, $nombre, $apellido, $fecha_nacimiento, $telefono, $email, $ci, $id_persona);

            if ($stmt->execute()) {
                $_SESSION['success'] = "Persona actualizada correctamente.";
                header("Location: vista_persona.php");
                exit();
            } else {
                $_SESSION['error'] = "Error al actualizar la persona. Intente nuevamente.";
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
    <title>Editar Persona</title>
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
                        <h1 class="h3 mb-0 text-gray-800">Editar Persona</h1>
                    </div>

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

                    <!-- Formulario para editar una persona -->
                    <div class="card shadow mb-4" style="max-width: 400px; margin: 0 auto;">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Formulario para editar una persona</h6>
                        </div>
                        <div class="card-body">
                            <form action="editar_persona.php?id_persona=<?php echo $id_persona; ?>" method="POST">

                                <div class="form-group">
                                    <label for="nombre">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $nombre; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="apellido">Apellido</label>
                                    <input type="text" class="form-control" id="apellido" name="apellido" value="<?php echo $apellido; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo $fecha_nacimiento; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="id_ciudad">Ciudad</label>
                                    <select class="form-control" id="id_ciudad" name="id_ciudad" required>
                                        <option value="">Seleccione una ciudad</option>
                                        <?php 
                                        // Mostrar las ciudades junto con sus respectivos departamentos
                                        $query = "SELECT c.id_ciudad, c.ciudad_descrip, d.depart_descrip 
                                                  FROM ciudad c 
                                                  JOIN departamento d ON c.id_departamento = d.id_departamento";
                                        $result = $conn->query($query);
                                        while ($row = $result->fetch_assoc()) {
                                            $selected = ($row['id_ciudad'] == $id_ciudad) ? 'selected' : '';
                                            echo "<option value='{$row['id_ciudad']}' $selected>
                                                    {$row['ciudad_descrip']} - {$row['depart_descrip']}
                                                  </option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="telefono">Teléfono</label>
                                    <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo $telefono; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Correo Electrónico</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="ci">Cedula de Identidad</label>
                                    <input type="text" class="form-control" id="ci" name="ci" value="<?php echo $ci; ?>" required>
                                </div>

                                <button type="submit" class="btn btn-primary">Actualizar Persona</button>
                                <a href="vista_persona.php" class="btn btn-secondary">Cancelar</a>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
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
