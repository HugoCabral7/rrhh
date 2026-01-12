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

// Verificar si se ha recibido un ID de sanción para editar
if (isset($_GET['id_sancion'])) {
    $id_sancion = $_GET['id_sancion'];

    // Obtener los detalles de la sanción
    $query_sancion = "SELECT s.id_motivo, s.id_tp_sancion, s.fecha_sancion, s.inicio_sancion, s.fin_sancion, s.estado, s.id_contrato, m.motivo_descrip, t.descrip_sancion 
                      FROM sancion s
                      JOIN motivo m ON s.id_motivo = m.id_motivo
                      JOIN tipo_sancion t ON s.id_tp_sancion = t.id_tp_sancion
                      WHERE s.id_sancion = ?";
    $stmt = $conn->prepare($query_sancion);
    $stmt->bind_param("i", $id_sancion);
    $stmt->execute();
    $stmt->bind_result($id_motivo, $id_tp_sancion, $fecha_sancion, $inicio_sancion, $fin_sancion, $estado, $id_contrato, $motivo_descrip, $tipo_sancion);
    $stmt->fetch();
    $stmt->close();
}

// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_motivo = $_POST['id_motivo'];
    $id_tp_sancion = $_POST['id_tp_sancion'];
    $fecha_sancion = $_POST['fecha_sancion'];
    $inicio_sancion = $_POST['inicio_sancion'];
    $fin_sancion = $_POST['fin_sancion'];
    $estado = $_POST['estado'];
    $id_contrato = $_POST['id_contrato'];

    // Validar que los campos no estén vacíos
    if (!empty($id_motivo) && !empty($id_tp_sancion) && !empty($fecha_sancion) && !empty($inicio_sancion) && !empty($fin_sancion) && !empty($estado) && !empty($id_contrato)) {
        // Actualizar la sanción en la base de datos
        $query_update = "UPDATE sancion 
                         SET id_motivo = ?, id_tp_sancion = ?, fecha_sancion = ?, inicio_sancion = ?, fin_sancion = ?, estado = ?, id_contrato = ? 
                         WHERE id_sancion = ?";
        $stmt = $conn->prepare($query_update);
        $stmt->bind_param("iissssii", $id_motivo, $id_tp_sancion, $fecha_sancion, $inicio_sancion, $fin_sancion, $estado, $id_contrato, $id_sancion);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Sanción actualizada correctamente.";
        } else {
            $_SESSION['error'] = "Error al actualizar la sanción. Intente nuevamente.";
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "Por favor, complete todos los campos.";
    }
}

// Obtener los motivos para el combo-box
$query_motivos = "SELECT id_motivo, motivo_descrip FROM motivo ORDER BY motivo_descrip";
$result_motivos = $conn->query($query_motivos);

// Obtener los tipos de sanción
$query_tipo_sancion = "SELECT id_tp_sancion, descrip_sancion FROM tipo_sancion ORDER BY descrip_sancion";
$result_tipo_sancion = $conn->query($query_tipo_sancion);

// Obtener los contratos activos y la persona asociada (nombre y apellido)
$query_contratos = "SELECT contrato.id_contrato, CONCAT(persona.nombre, ' ', persona.apellido) AS persona_nombre
                    FROM contrato 
                    JOIN persona ON contrato.id_persona = persona.id_persona
                    WHERE contrato.estado = 'activo' 
                    ORDER BY persona.nombre, persona.apellido";
$result_contratos = $conn->query($query_contratos);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Sanción</title>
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
                        <h1 class="h3 mb-0 text-gray-800">Editar Sanción</h1>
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

                    <!-- Formulario para editar una sanción -->
                    <div class="card shadow mb-4" style="max-width: 400px; margin: 0 auto;">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Formulario para editar una sanción</h6>
                        </div>
                        <div class="card-body">
                            <form action="editar_sancion.php?id_sancion=<?php echo $id_sancion; ?>" method="POST">
                                <div class="form-group">
                                    <label for="id_contrato">Nombre del contratado</label>
                                    <select class="form-control" id="id_contrato" name="id_contrato" required>
                                        <option value="">Seleccione una Persona</option>
                                        <?php while ($row = $result_contratos->fetch_assoc()) { ?>
                                            <option value="<?php echo $row['id_contrato']; ?>" <?php echo ($row['id_contrato'] == $id_contrato) ? 'selected' : ''; ?>>
                                                <?php echo $row['persona_nombre']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="id_motivo">Motivo de la Sanción</label>
                                    <select class="form-control" id="id_motivo" name="id_motivo" required>
                                        <option value="">Seleccione un Motivo</option>
                                        <?php while ($row = $result_motivos->fetch_assoc()) { ?>
                                            <option value="<?php echo $row['id_motivo']; ?>" <?php echo ($row['id_motivo'] == $id_motivo) ? 'selected' : ''; ?>>
                                                <?php echo $row['motivo_descrip']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="id_tp_sancion">Tipo de Sanción</label>
                                    <select class="form-control" id="id_tp_sancion" name="id_tp_sancion" required>
                                        <option value="">Seleccione un Tipo de Sanción</option>
                                        <?php while ($row = $result_tipo_sancion->fetch_assoc()) { ?>
                                            <option value="<?php echo $row['id_tp_sancion']; ?>" <?php echo ($row['id_tp_sancion'] == $id_tp_sancion) ? 'selected' : ''; ?>>
                                                <?php echo $row['descrip_sancion']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="fecha_sancion">Fecha de Sanción</label>
                                    <input type="date" class="form-control" id="fecha_sancion" name="fecha_sancion" value="<?php echo $fecha_sancion; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="inicio_sancion">Fecha de Inicio</label>
                                    <input type="date" class="form-control" id="inicio_sancion" name="inicio_sancion" value="<?php echo $inicio_sancion; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="fin_sancion">Fecha de Fin</label>
                                    <input type="date" class="form-control" id="fin_sancion" name="fin_sancion" value="<?php echo $fin_sancion; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="estado">Estado</label>
                                    <select class="form-control" id="estado" name="estado" required>
                                        <option value="en revision" <?php echo ($estado == 'en revision') ? 'selected' : ''; ?>>En revision</option>
                                        <option value="cumplido" <?php echo ($estado == 'cumplido') ? 'selected' : ''; ?>>Cumplido</option>
                                        <option value="anulado" <?php echo ($estado == 'anulado') ? 'selected' : ''; ?>>Anulado</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary">Actualizar Sanción</button>
                                <a href="vista_sancion.php" class="btn btn-secondary">Cancelar</a>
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
