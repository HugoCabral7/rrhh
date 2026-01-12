<?php
// Verificar permisos de acceso
if (!isset($_SESSION['permisos_acceso'])) {
    $permisos_acceso = ''; // Si no está definida la variable, asigna un valor por defecto
} else {
    $permisos_acceso = $_SESSION['permisos_acceso'];
}
?>

<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="start.php">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-clipboard-list"></i>
        </div>
        <div class="sidebar-brand-text mx-3">RRHH 2024</div>
    </a>

    <hr class="sidebar-divider my-0">
    <li class="nav-item active">
        <a class="nav-link" href="start.php">
            <i class="fas fa-home"></i>
            <span>Inicio</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Opciones para Super Admin -->
    <?php if ($permisos_acceso === 'super_admin'): ?>
    <div class="sidebar-heading">
        Super Admin
    </div>
    <li class="nav-item">
        <a class="nav-link" href="administrar_usuarios.php">
            <i class="fas fa-users-cog"></i>
            <span>Administrar Usuarios</span>
        </a>
    </li>

    <!-- Submenú de Referenciales Generales -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#referencialesGenerales" aria-expanded="true" aria-controls="referencialesGenerales">
            <i class="fas fa-cogs"></i>
            <span>Referenciales Generales</span>
        </a>
        <div id="referencialesGenerales" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Opciones:</h6>
                <!-- Solo Ciudades y Departamentos aquí -->
                <a class="collapse-item" href="vista_ciudad.php">Ciudades</a>
                <a class="collapse-item" href="vista_departamento.php">Departamentos</a>
            </div>
        </div>
    </li>

    <!-- Submenú de Referenciales Administrador (fuera de Referenciales Generales) -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#referencialesAdministrador" aria-expanded="true" aria-controls="referencialesAdministrador">
            <i class="fas fa-cogs"></i>
            <span>Referenciales Admin</span>
        </a>
        <div id="referencialesAdministrador" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Opciones:</h6>
                <a class="collapse-item" href="vista_clausula.php">Cláusulas</a>
                <a class="collapse-item" href="vista_cargo.php">Cargos</a>
                <a class="collapse-item" href="vista_motivo.php">Motivos</a>
                <a class="collapse-item" href="vista_persona.php">Personal</a>
                <a class="collapse-item" href="vista_tp_contrato.php">Tipos de Contrato</a>
                <a class="collapse-item" href="vista_tipo_permiso.php">Tipos de Permiso</a>
                <a class="collapse-item" href="vista_tipo_sancion.php">Tipos de Sanciones</a>
                <a class="collapse-item" href="vista_tipo_clausula.php">Tipos de Cláusulas</a>
            </div>
        </div>
    </li>
    <?php endif; ?>


    <!-- Opciones para Moderador -->
    <?php if ($permisos_acceso === 'moderador'): ?>
    <div class="sidebar-heading">
        Moderador
    </div>

    <!-- Submenú de Referenciales Generales -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#referencialesGenerales" aria-expanded="true" aria-controls="referencialesGenerales">
            <i class="fas fa-cogs"></i>
            <span>Referenciales Generales</span>
        </a>
        <div id="referencialesGenerales" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Opciones:</h6>
                <!-- Solo Ciudades y Departamentos para Moderador -->
                <a class="collapse-item" href="vista_ciudad.php">Ciudades</a>
                <a class="collapse-item" href="vista_departamento.php">Departamentos</a>
            </div>
        </div>
    </li>

    <!-- Submenú de Referenciales Básicas -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#referencialesBasicas" aria-expanded="true" aria-controls="referencialesBasicas">
            <i class="fas fa-file-alt"></i>
            <span>Referenciales Moderador</span>
        </a>
        <div id="referencialesBasicas" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Opciones:</h6>
                <a class="collapse-item" href="vista_cargo.php">Cargos</a>
                <a class="collapse-item" href="vista_clausula.php">Cláusulas</a>
                <a class="collapse-item" href="vista_motivo.php">Motivos</a>
                <a class="collapse-item" href="vista_persona.php">Personal</a>
            </div>
        </div>
    </li>
    <?php endif; ?>

    <!-- Opción de Manual de Usuario para ambos roles -->
    <li class="nav-item">
    <a class="nav-link" href="manual_usuario.html" target="_blank">
        <i class="fas fa-book"></i>
        <span>Manual Usuario</span>
    </a>
    </li>

    <!-- Opción de Cambiar Contraseña para todos los usuarios -->
    <li class="nav-item">
        <a class="nav-link" href="cambiar_contrasena.php">
            <i class="fas fa-key"></i>
            <span>Cambiar Contraseña</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
