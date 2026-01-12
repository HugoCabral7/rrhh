<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos
require('libs/fpdf/fpdf.php'); // Incluir la librería FPDF

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Obtener el nombre y foto del usuario desde la sesión
$id_user = $_SESSION['id_user'];
$query = "SELECT name_user, foto FROM usuarios WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$stmt->bind_result($name_user, $foto);
$stmt->fetch();
$stmt->close();

// Si el usuario no tiene foto, usar una imagen por defecto
$foto_path = $foto ? 'img/user/' . $foto : 'img/user/default.jpg';

// Obtener las personas con contratos activos y existentes
$query = "SELECT p.id_persona, p.nombre, p.apellido
          FROM persona p
          JOIN contrato c ON p.id_persona = c.id_persona
          WHERE c.estado = 'activo'
          AND c.fecha_inicio <= CURDATE() 
          AND (c.fecha_fin >= CURDATE() OR c.fecha_fin IS NULL)";
$stmt = $conn->prepare($query);
$stmt->execute();
$stmt->bind_result($id_persona, $nombre, $apellido);
$personas = [];
while ($stmt->fetch()) {
    $personas[] = ['id_persona' => $id_persona, 'nombre' => $nombre, 'apellido' => $apellido];
}
$stmt->close();

// Verificar si se ha enviado el formulario de búsqueda
$search_persona = isset($_GET['persona']) ? (int)$_GET['persona'] : 0;
$search_mes = isset($_GET['mes']) ? (int)$_GET['mes'] : 0;

// Configuración de los nombres de los meses en español
$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
    7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];

// Configuración de la consulta de descuentos por persona y mes
$descuentos = [];
$salario = 0;
if ($search_persona && $search_mes) {
    // Filtrar solo los descuentos de contratos activos
    $query = "
        SELECT p.id_persona, p.nombre, p.apellido, 
               d.id_descuento, m.motivo_descrip, d.descu_descrip, 
               d.monto, d.fecha, c.salario
        FROM descuentos d
        JOIN motivo m ON d.id_motivo = m.id_motivo
        JOIN contrato c ON d.id_contrato = c.id_contrato
        JOIN persona p ON c.id_persona = p.id_persona
        WHERE p.id_persona = ? 
        AND MONTH(d.fecha) = ? 
        AND c.estado = 'activo' 
        AND c.fecha_inicio <= CURDATE() 
        AND (c.fecha_fin >= CURDATE() OR c.fecha_fin IS NULL) 
        ORDER BY d.fecha DESC
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $search_persona, $search_mes);
    $stmt->execute();
    $stmt->bind_result($id_persona, $nombre, $apellido, $id_descuento, $motivo_descrip, $descu_descrip, $monto, $fecha, $salario);
    
    $total_descuentos = 0; // Variable para sumar los montos de los descuentos
    while ($stmt->fetch()) {
        // Convertir monto a tipo numérico y sumarlo
        $monto = (float) str_replace(',', '', $monto); // Eliminar comas si es necesario
        $total_descuentos += $monto;

        $descuentos[] = [
            'id_descuento' => $id_descuento,
            'nombre' => $nombre,
            'apellido' => $apellido,
            'motivo_descrip' => $motivo_descrip,
            'descu_descrip' => $descu_descrip,
            'monto' => $monto,
            'fecha' => $fecha,
        ];
    }
    $stmt->close();

    // Verificar si no se encontraron descuentos
    if (empty($descuentos)) {
        $_SESSION['mensaje_error'] = "No se encontraron descuentos para el mes seleccionado.";
    }
}

// Generar el reporte en PDF si se han encontrado descuentos
if (!empty($descuentos)) {
    // Realizar la resta entre salario y el total de descuentos
    $salario = (float) str_replace(',', '', $salario); // Asegurarse de que el salario sea un número
    $saldo_final = $salario - $total_descuentos;

    // Crear instancia de FPDF
    $pdf = new FPDF();
    $pdf->AddPage();

    // Título del reporte
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(200, 10, 'Reporte de Descuentos', 0, 1, 'C');

    // Información de la persona y mes
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(200, 10, 'Persona: ' . htmlspecialchars($nombre . ' ' . $apellido), 0, 1, 'C');
    $pdf->Cell(200, 10, 'Mes: ' . $meses[$search_mes], 0, 1, 'C');
    $pdf->Ln(10);

    // Encabezado de la tabla
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(40, 10, 'Motivo', 1, 0, 'C');
    $pdf->Cell(70, 10, 'Descripcion', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Monto', 1, 0, 'C');
    $pdf->Cell(40, 10, 'Fecha', 1, 1, 'C');

    // Mostrar los descuentos
    $pdf->SetFont('Arial', '', 12);
    foreach ($descuentos as $descuento) {
        $pdf->Cell(40, 10, htmlspecialchars($descuento['motivo_descrip']), 1, 0, 'C');
        $pdf->Cell(70, 10, htmlspecialchars($descuento['descu_descrip']), 1, 0, 'C');
        $pdf->Cell(30, 10, number_format($descuento['monto'], 2, ',', '.'), 1, 0, 'C'); // Mostrar monto formateado
        $pdf->Cell(40, 10, date('d/m/Y', strtotime($descuento['fecha'])), 1, 1, 'C');
    }

    // Mostrar el total de descuentos y el saldo final
    $pdf->Ln(10);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(120, 10, 'Total Descuentos:', 0, 0, 'R');
    $pdf->Cell(30, 10, number_format($total_descuentos, 2, ',', '.'), 1, 1, 'C');
    $pdf->Cell(120, 10, 'Saldo Final (Salario - Total Descuentos):', 0, 0, 'R');
    $pdf->Cell(30, 10, number_format($saldo_final, 2, ',', '.'), 1, 1, 'C');

    // Salir el PDF
    $pdf->Output('I', 'reporte_descuentos.pdf');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Descuentos</title>
    <link rel="icon" href="img/favicon.png" type="image/png">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script>
        // Función para cerrar el mensaje de error
        function cerrarMensajeError() {
            document.getElementById('mensaje_error').style.display = 'none';
            // Almacenamos que el mensaje ha sido cerrado en la sesión
            <?php $_SESSION['mensaje_error_cerrado'] = true; ?>
        }
    </script>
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
                        <h1 class="h3 mb-0 text-gray-800">Reporte de Descuentos</h1>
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
                    <!-- Formulario de Selección -->
                    <form action="reporte_descuento.php" method="get" class="form-inline mb-4">
                        <select name="persona" class="form-control" required>
                            <option value="">Seleccionar Persona</option>
                            <?php foreach ($personas as $persona): ?>
                                <option value="<?php echo $persona['id_persona']; ?>" <?php echo $search_persona == $persona['id_persona'] ? 'selected' : ''; ?>>
                                    <?php echo $persona['nombre'] . ' ' . $persona['apellido']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <select name="mes" class="form-control ml-2" required>
                            <option value="">Seleccionar Mes</option>
                            <?php foreach ($meses as $mes_num => $mes_nombre): ?>
                                <option value="<?php echo $mes_num; ?>" <?php echo $search_mes == $mes_num ? 'selected' : ''; ?>><?php echo $mes_nombre; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary ml-2">Generar PDF</button>
                        <a href="vista_descuento.php" class="btn btn-secondary ml-2">Cancelar</a>
                    </form>

                    <!-- Mensaje de error si no se encontraron descuentos -->
                    <?php if (isset($_SESSION['mensaje_error'])): ?>
                        <div id="mensaje_error" class="alert alert-warning mt-3">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close" onclick="cerrarMensajeError();">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <?php echo $_SESSION['mensaje_error']; ?>
                        </div>
                        <?php unset($_SESSION['mensaje_error']); ?>
                    <?php endif; ?>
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
