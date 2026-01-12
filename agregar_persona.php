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

// Obtener las ciudades y departamentos
$query = "SELECT c.id_ciudad, c.ciudad_descrip, d.depart_descrip 
          FROM ciudad c
          JOIN departamento d ON c.id_departamento = d.id_departamento";
$result = $conn->query($query);
$ciudades = $result->fetch_all(MYSQLI_ASSOC);

// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $id_ciudad = $_POST['id_ciudad'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    $ci = $_POST['ci'];

    // Validar que los campos no estén vacíos
    if (!empty($nombre) && !empty($apellido) && !empty($fecha_nacimiento) && !empty($telefono) && !empty($email) && !empty($ci)) {
        
        // Verificar si el CI ya existe
        $query = "SELECT COUNT(*) FROM persona WHERE ci = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $ci);
        $stmt->execute();
        $stmt->bind_result($count_ci);
        $stmt->fetch();
        $stmt->close();

        // Verificar si el Teléfono ya existe
        $query = "SELECT COUNT(*) FROM persona WHERE telefono = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $telefono);
        $stmt->execute();
        $stmt->bind_result($count_telefono);
        $stmt->fetch();
        $stmt->close();

        // Verificar si el Email ya existe
        $query = "SELECT COUNT(*) FROM persona WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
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
            // Si todo está bien, insertar la nueva persona en la base de datos
            $query = "INSERT INTO persona (id_ciudad, nombre, apellido, fecha_nacimiento, telefono, email, ci, id_user) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);

            // Vincular los parámetros
            $stmt->bind_param("ssssssss", $id_ciudad, $nombre, $apellido, $fecha_nacimiento, $telefono, $email, $ci, $id_user);

            // Ejecutar la consulta
            if ($stmt->execute()) {
                $_SESSION['success'] = "Persona agregada correctamente.";
            } else {
                $_SESSION['error'] = "Error al agregar la persona. Intente nuevamente.";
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
    <title>Agregar Persona</title>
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
                        <h1 class="h3 mb-0 text-gray-800">Agregar Persona</h1>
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

<!-- Formulario para agregar una nueva persona -->
<div class="card shadow mb-4" style="max-width: 400px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Formulario para agregar una persona</h6>
    </div>
    <div class="card-body">
        <form action="agregar_persona.php" method="POST">
            <!-- Campo para seleccionar el curriculum -->
            <div class="form-group">
                <label for="id_cv">Curriculum</label>
                <select class="form-control" id="id_cv" name="id_cv">
                    <option value="">Seleccione un curriculum</option>
                    <?php 
                    // Obtener los curriculum aprobados
                    $query = "SELECT id_cv, cv_nombre, cv_apellido FROM curriculum WHERE estado = 'aprobado'";
                    $result = $conn->query($query);
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['id_cv']}'>{$row['cv_nombre']} {$row['cv_apellido']}</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Campos para los datos de la persona -->
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="apellido">Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido" required>
            </div>

            <div class="form-group">
                <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
            </div>

            <div class="form-group">
                <label for="id_ciudad">Ciudad</label>
                <select class="form-control" id="id_ciudad" name="id_ciudad" required>
                    <option value="">Seleccione una ciudad</option>
                    <?php 
                    // Mostrar las ciudades junto con sus respectivos departamentos
                    $query = "
                        SELECT c.id_ciudad, c.ciudad_descrip, d.depart_descrip 
                        FROM ciudad c 
                        JOIN departamento d ON c.id_departamento = d.id_departamento
                    ";
                    $result = $conn->query($query);
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['id_ciudad']}'>
                                {$row['ciudad_descrip']} - {$row['depart_descrip']}
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="text" class="form-control" id="telefono" name="telefono" required>
            </div>

            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="ci">Cedula de Identidad</label>
                <input type="text" class="form-control" id="ci" name="ci" required>
            </div>

            <button type="submit" class="btn btn-primary">Agregar Persona</button>
            <a href="vista_persona.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<!-- Script para autocompletar los campos al seleccionar un curriculum aprobado -->
<script>
// Obtener los datos del curriculum seleccionado
document.getElementById('id_cv').addEventListener('change', function() {
    var id_cv = this.value;
    
    if (id_cv) {
        // Usar AJAX para obtener los datos del curriculum seleccionado
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'get_curriculum_data.php?id_cv=' + id_cv, true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                var data = JSON.parse(xhr.responseText);
                if (data) {
                    // Si el estado es aprobado, autocompletar los campos con los datos obtenidos
                    document.getElementById('nombre').value = data.cv_nombre;
                    document.getElementById('apellido').value = data.cv_apellido;
                    document.getElementById('fecha_nacimiento').value = data.cv_fecha_nacimiento;
                    document.getElementById('telefono').value = data.cv_telefono;
                    document.getElementById('email').value = data.cv_email;
                    document.getElementById('ci').value = data.cv_ci;
                    document.getElementById('id_ciudad').value = data.id_ciudad; // Autocompletar la ciudad
                } else {
                    // Si no se encuentra o no está aprobado
                    alert("El curriculum seleccionado no está aprobado o no existe.");
                }
            }
        };
        xhr.send();
    }
});
</script>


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
