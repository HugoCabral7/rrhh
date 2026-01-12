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
$query = "SELECT name_user, foto FROM usuarios WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$stmt->bind_result($name_user, $foto);
$stmt->fetch();
$stmt->close();

// Si el usuario no tiene foto, usar una imagen por defecto
$foto_path = $foto ? 'img/user/' . $foto : 'img/user/default.jpg';

// Obtener los datos necesarios para los select (cargos, tipos de contrato, personas)
$query_cargos = "SELECT id_cargo, descrip_cargo FROM cargo";
$query_tipos_contrato = "SELECT id_tp_contrato, tp_contrato FROM tipo_contrato";
$query_personas = "SELECT id_persona, CONCAT(nombre, ' ', apellido) AS nombre_completo FROM persona";

$cargos_result = $conn->query($query_cargos);
$tipos_contrato_result = $conn->query($query_tipos_contrato);
$personas_result = $conn->query($query_personas);

// Verificar si se ha recibido un ID de contrato para editar
if (isset($_GET['id_contrato'])) {
    $id_contrato = $_GET['id_contrato'];

    // Obtener los datos actuales del contrato
    $query_contrato = "SELECT id_persona, id_cargo, id_tp_contrato, fecha_inicio, fecha_fin, salario, jornada, estado
                       FROM contrato WHERE id_contrato = ?";
    $stmt = $conn->prepare($query_contrato);
    $stmt->bind_param("i", $id_contrato);
    $stmt->execute();
    $stmt->bind_result($id_persona, $id_cargo, $id_tp_contrato, $fecha_inicio, $fecha_fin, $salario, $jornada, $estado);
    $stmt->fetch();
    $stmt->close();
} else {
    // Redirigir si no se ha proporcionado un ID de contrato
    header("Location: vista_contrato.php?error=sin_contrato");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibir los datos del formulario
    $id_persona = $_POST['id_persona'];
    $id_cargo = $_POST['id_cargo'];
    $id_tp_contrato = $_POST['id_tp_contrato'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $salario = $_POST['salario'];
    $jornada = $_POST['jornada'];
    $estado = $_POST['estado']; // Usar el estado recibido del formulario

    // Actualizar los datos del contrato en la base de datos
    $query_update = "UPDATE contrato 
                 SET id_persona = ?, id_cargo = ?, id_tp_contrato = ?, fecha_inicio = ?, fecha_fin = ?, salario = ?, jornada = ?, estado = ?, act_contrato = NOW(), id_user = ? 
                 WHERE id_contrato = ?";
$stmt = $conn->prepare($query_update);
$stmt->bind_param("iiisssssii", $id_persona, $id_cargo, $id_tp_contrato, $fecha_inicio, $fecha_fin, $salario, $jornada, $estado, $id_user, $id_contrato);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Contrato actualizado con éxito.";
        header("Location: vista_contrato.php");
        exit();
    } else {
        $_SESSION['error'] = "Hubo un error al actualizar el contrato.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Contrato</title>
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
                        <h1 class="h3 mb-0 text-gray-800">Editar Contrato</h1>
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
                                    Permisos de acceso
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#confirmLogoutModal">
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

                    <form action="editar_contrato.php?id_contrato=<?php echo $id_contrato; ?>" method="POST">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Datos del Contrato</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="id_persona">Persona</label>
                                            <select class="form-control" id="id_persona" name="id_persona" required>
                                                <option value="" disabled>Seleccione una persona</option>
                                                <?php while ($persona = $personas_result->fetch_assoc()): ?>
                                                    <option value="<?php echo $persona['id_persona']; ?>" <?php if ($persona['id_persona'] == $id_persona) echo 'selected'; ?>>
                                                        <?php echo $persona['nombre_completo']; ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="id_cargo">Cargo</label>
                                            <select class="form-control" id="id_cargo" name="id_cargo" required>
                                                <option value="" disabled>Seleccione un cargo</option>
                                                <?php while ($cargo = $cargos_result->fetch_assoc()): ?>
                                                    <option value="<?php echo $cargo['id_cargo']; ?>" <?php if ($cargo['id_cargo'] == $id_cargo) echo 'selected'; ?>>
                                                        <?php echo $cargo['descrip_cargo']; ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="id_tp_contrato">Tipo de Contrato</label>
                                            <select class="form-control" id="id_tp_contrato" name="id_tp_contrato" required>
                                                <option value="" disabled>Seleccione un tipo de contrato</option>
                                                <?php while ($tipo_contrato = $tipos_contrato_result->fetch_assoc()): ?>
                                                    <option value="<?php echo $tipo_contrato['id_tp_contrato']; ?>" <?php if ($tipo_contrato['id_tp_contrato'] == $id_tp_contrato) echo 'selected'; ?>>
                                                        <?php echo $tipo_contrato['tp_contrato']; ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="fecha_inicio">Fecha de Inicio</label>
                                            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="<?php echo $fecha_inicio; ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="fecha_fin">Fecha de Fin</label>
                                            <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="<?php echo $fecha_fin; ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="salario">Salario</label>
                                            <input type="text" class="form-control" id="salario" name="salario" value="<?php echo $salario; ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="jornada">Jornada</label>
                                            <select class="form-control" id="jornada" name="jornada" required>
                                                <option value="Completa" <?php if ($jornada == 'Completa') echo 'selected'; ?>>Completa</option>
                                                <option value="Parcial" <?php if ($jornada == 'Parcial') echo 'selected'; ?>>Parcial</option>
                                                <option value="Por turnos" <?php if ($jornada == 'Por turnos') echo 'selected'; ?>>Por turnos</option>
                                                <option value="Intensiva" <?php if ($jornada == 'Intensiva') echo 'selected'; ?>>Intensiva</option>
                                                <option value="Estandar" <?php if ($jornada == 'Estandar') echo 'selected'; ?>>Estandar</option>
                                                <option value="Nocturna" <?php if ($jornada == 'Nocturna') echo 'selected'; ?>>Nocturna</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Campo de estado -->
                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label for="estado">Estado</label>
                                            <span class="form-control-plaintext"><?php echo $estado; ?></span>
                                            <input type="hidden" name="estado" value="<?php echo $estado; ?>">
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-success">Guardar Cambios</button>
                                <a href="vista_contrato.php" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </div>
                    </form>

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

    <!-- Modal de Confirmación para Cerrar Sesión -->
    <div class="modal fade" id="confirmLogoutModal" tabindex="-1" role="dialog" aria-labelledby="confirmLogoutModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmLogoutModalLabel">Estás seguro?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    ¿Deseas cerrar tu sesión?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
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
