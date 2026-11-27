<?php
session_start();
if(!isset($_SESSION["username"]) || ($_SESSION["rol"] !== "tecnico" && $_SESSION["rol"] !== "administrativo")){
    header("Location:index.php");
    exit();
}

require("conexion.php");

/*-----------------LIMPIAR BUSQUEDA Y RECARGAR PAGINA-------------------------------*/
if(isset($_GET['recargar'])){
    header("Location: mantenimientos.php");
    exit();
}
/*------------------LEER DATOS DE FORM PARA CREAR ORDEN NUEVA-------------------------------------- */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['crear_orden'])) {
    $equipo_id        = $_POST['equipo_id'];
    $tipo_actividad   = $_POST['tipo_actividad'];
    $mes              = $_POST['mes'];
    $anio             = $_POST['anio'];
    $estado           = $_POST['estado'];

$toast_error="";



    $sql_insertar = "INSERT INTO tblmantenimiento (EquId_equipo, MantTipoActividad, MantMes, MantAnio, MantEstado) 
    VALUES ('$equipo_id', '$tipo_actividad', '$mes', '$anio', '$estado')";

if(mysqli_query($conexion,$sql_insertar)){
    $_SESSION['errorOrden'] = "Orden de mantenimiento creada exitosamente";
    $_SESSION['toast_color'] = "text-bg-success";
    
}
else{
    $_SESSION['errorOrden'] = "Error al crear la orden de mantenimiento: " . mysqli_error($conexion) . "";
    $_SESSION['toast_color'] = "text-bg-danger";
   /* echo "<script>alert('Error al crear la orden de mantenimiento: " . mysqli_error($conexion) . "');</script>";*/
   }

}
if(!empty($_SESSION['errorOrden'])){
    $toast_error=$_SESSION['errorOrden'];
    unset($_SESSION['errorOrden']);
}

/* PARA OBTENER EL LISTADO DE EQUIPOS DISPONIBLES PARA EL LISTADO EN LA VENTANA MODAL*/
$sql_equipos = "SELECT EquId_equipo, EquCodigo, EquNombre, EquMarca FROM tblequipobiomedico";
$resultado_equipos = mysqli_query($conexion, $sql_equipos);


 /*----------------VENTANA MODAL EDITAR ORDER UPDATE ----------------------------*/
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['guardar_reporte'])) {
    $observacion = $_POST['observacion'];
    $estado_actividad = $_POST['estado'];
    $id_mantenimiento = $_POST['id_mantenimiento'];
   

    $sql_actualizar = "UPDATE tblmantenimiento SET MantObservaciones = '$observacion', MantEstado = '$estado_actividad' WHERE MantId_mantenimiento = '$id_mantenimiento'";
    if (mysqli_query($conexion, $sql_actualizar)) {
       
          $_SESSION['errorOrden'] = "Reporte actualizado exitosamente.";
          $_SESSION['toast_color'] = "text-bg-success";
    } else {
        
        $_SESSION['errorOrden'] = "Error al actualizar el reporte: " . mysqli_error($conexion) . "";
        $_SESSION['toast_color'] = "text-bg-danger";
        }

}


/* PARA OBTENER EL LISTADO DE ÓRDENES DE MANTENIMIENTO CON UN INNER JOIN PARA TRAER DATOS DEL EQUIPO*/
/*consulta global*/
$sql_base = "SELECT m.*, e.EquCodigo, e.EquNombre, e.EquMarca, e.EquModelo 
                FROM tblmantenimiento m 
                INNER JOIN tblequipobiomedico e ON m.EquId_equipo = e.EquId_equipo";
$resultado = mysqli_query($conexion, $sql_base);

/*Consulta busqueda */
$condiciones_tabla=[];

if (isset($_GET['buscar_equipo']) && trim($_GET['busqueda']) !== "") {
    $buscar = mysqli_real_escape_string($conexion, trim($_GET['busqueda']));
    $condiciones_tabla[] = "(e.EquCodigo LIKE '%$buscar%' 
                      OR e.EquNombre LIKE '%$buscar%' 
                      OR e.EquMarca LIKE '%$buscar%' 
                      OR e.EquModelo LIKE '%$buscar%')";
}


$where_tabla = " ";
if(!empty($condiciones_tabla)){
    $where_tabla = " WHERE ".implode("AND", $condiciones_tabla);
}

$resultado_tarjetas = [];

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $resultado_tarjetas[] = $fila;
    }
    // Regresamos el puntero a 0 solo cuando sabemos que hay filas
    mysqli_data_seek($resultado, 0);
} else {
    if (!empty($error)) {
        $error = "No se encontraron resultados para los filtros seleccionados.";
    }
}

//paginacion para tabla-lista de equipos
//cuantos registros quiero mostrar por pagina
$registrosPorPagina = 10;

//numero de registros que se muestran por pagina
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

//condicional si pagina es -1
if($pagina<1){
    $pagina = 1;
}

//calculo desde donde comienza paginacion 
$inicio = ($pagina -1) * $registrosPorPagina;



$totalRegistros = count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['EquCodigo']);
}));
/*calular el total de paginas por registros*/

$totalpaginas = ceil($totalRegistros/$registrosPorPagina);


/*inicia la cantidad de registros por consulta*/
$sql_ordenes_final = $sql_base . $where_tabla . " LIMIT $inicio, $registrosPorPagina";
$resultado_ordenes_final = mysqli_query($conexion, $sql_ordenes_final);

/*-------------------MODAL ELIMINAR ORDEN -------------------------*/
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['eliminar_orden'])) {
    $id_mant  = $_POST['id_mtn_equipo'];

    echo "hgjhgdjfhgaskfgsa";



}







?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="./assets/css/styles.css?v=1.1">
    <title>Lista Mantenimientos</title>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg bg-contenido-azul fixed-top" data-bs-theme="light">
        <div class=" container-fluid ">
            <div class=" d-flex justify-content-start">
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar " aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon "></span>
                </button>
                <div class="d-flex justify-content-center ms-2">
                    <a class="navbar-brand  fw-bold" href="#">
                        <img src="./assets/img/LOGO.png" alt="Logo" width="40"
                            class="d-inline-block  bg-light rounded m-1 p-1">
                    </a>
                    <a href="#" class=" navbar-brand d-none d-lg-flex align-items-center text-white fw-bold">SIGME</a>
                </div>
            </div>

            <div>
                <!-- drop down menu para cerrar sesion-->
                <ul class="navbar-nav flex-row justify-content-end flex-grow-1 pe-3">

                    <li class="nav-item  text-w fw-bold">
                        <div class=" rounded-circle d-block d-sm-none bg-contenido-gris  d-flex align-items-center justify-content-center text-white"
                            style="width: 40px; height: 40px;">
                            <a href="#" class="nav-link  text-w"><?php
                                echo $_SESSION["nombre"][0];
                                ?></a>
                        </div>
                        <a href="#" class="nav-link d-none d-sm-block fw-semibold lh-1 text-w"><?php
                                echo $_SESSION["nombre"];
                                ?></a>
                    </li>
                    <li class="nav-item dropdown ">
                        <a class=" nav-link dropdown-toggle ps-2 text-w" href=" #" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">

                        </a>
                        <ul
                            class="dropdown-menu dropdown-menu-end position-absolute border-secondary shadow-sm border-0 bg-white text-gray">
                            <li class="text-gray">
                                <div class="d-flex">
                                    <a class="dropdown-item text-gray fw-bold" href="#">
                                        <?php
                                echo $_SESSION["nombre"];
                                ?>
                                    </a>
                                    <div class=" rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white"
                                        style="width: 40px; height: 40px;">
                                        <?php                   
                            if (!empty($_SESSION["imagen"])) {
                            ?>
                                        <img src="<?php echo $_SESSION["imagen"]; ?>" alt="Imagen de perfil"
                                            class="rounded-circle"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php
                        } else {
                                ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                                            <path fill-rule="evenodd"
                                                d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1" />
                                        </svg>
                                        <?php
                            }
                            ?>
                                    </div>
                                </div>
                            </li>

                            <hr class="dropdown-divider">
                            <li><a class="dropdown-item" href="logout.php">Cerrar Sesión</a>
                            </li>
                    </li>

                </ul>

            </div>
        </div>
    </nav>
    <!--sidebar-->
    <div id="appSidebar" class="bg-light">
        <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="offcanvasNavbar"
            aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header linea">
                <h5 class="offcanvas-title text-primary " id="offcanvasNavbarLabel "><span><img
                            src="./assets/img/LOGO.png" alt="Logo" width="40"
                            class="d-inline-block  bg-light rounded m-1 p-1"></span>SIGME</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#offcanvasNavbar"
                    aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-3 d-block">
                <!-- Logo interno del sidebar -->
                <div class="text-center mb-4 mt-4 d-none d-lg-block">
                    <img src="./assets/img/logo-lab.png" alt="logo-laboratorio" class="img-fluid mb-1"
                        style="max-width: 100px;">
                    <h5 class="card-title fs-6 linea" style="color:#6b7280;">Gestión de mantenimiento biomédico</h5>
                </div>

                <!-- Opciones del menú -->
                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item mb-1">
                        <a href="technical_dashboard.php" class="nav-link text-gray "><i
                                class="bi bi-speedometer2 me-2"></i>
                            Dashboard</a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="equipo.php" class="nav-link text-gray "><i class="bi bi-cpu me-2"></i>
                            Equipos biomédicos</a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="mantenimientos.php" class="nav-link active bg-active-link"><i
                                class="bi bi-wrench me-2"></i> Mantenimientos</a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="usuarios.php" class="nav-link text-gray"><i class="bi bi-people me-2"></i>
                            Usuarios
                            y roles</a>
                    </li>
                </ul>
            </div>



        </div>
    </div>


    <div class="main-content">
        <div class="container">
            <!--titulo de pestalña-->
            <div class="align-items-center mb-4 d-block justify-content-between d-sm-flex">
                <div class="mb-4">
                    <h3 class="fw-bold text-dark"><i class="bi bi-wrench text-primary me-2"></i> Gestión de ordenes</h3>
                    <p class="text-muted mb-0">Administra ordenes de mantenimiento y metrología.
                    </p>
                </div>
                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] != 'administrativo'): ?>
                <!-- Este bloque solo lo ve el rol tecnico -->
                <!-- Botón que activa la Ventana Modal para el formulario -->
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-primary shadow-sm " data-bs-toggle="modal"
                        data-bs-target="#modalCrearOrden">
                        <i class="bi bi-plus-circle me-1"></i> Nueva orden
                    </button>
                </div>
                <?php endif; ?>

            </div>



            <!--comtenedor tabla y busqueda-->
            <div class="card shadow-sm border-0 mb-4" id="listado_ordenes">
                <div class="card-header bg-white py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="m-0 fw-bold text-dark"><i class="bi bi-table me-2"></i> Listado de ordenes</h5>
                        </div>
                        <!-- Formulario de Búsqueda -->
                        <div class="col-md-6 mt-3 mt-md-0">
                            <form method="GET" action="" class="d-flex gap-2">
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                    <input type="text" name="busqueda" class="form-control"
                                        placeholder="Buscar por nombre, serie, código..." value="">
                                </div>
                                <button type="submit" class="btn btn-primary" name="buscar_equipo">Buscar</button>
                                <button class="btn btn-sm btn-outline-success" name="recargar"
                                    title="Recargar / Gestionar">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <!--tabla de ordenes-->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Equipo / Código</th>
                                    <th>Tipo de Actividad</th>
                                    <th>Mes / Año</th>
                                    <th>Estado</th>
                                    <th>Observación / Soporte PDF</th>
                                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] != 'administrativo'): ?>
                                    <!-- Este bloque solo lo ven los rol tecnico -->
                                    <th class="text-center">Acciones / Reporte</th>
                                    <?php endif; ?>

                                </tr>
                            </thead>
                            <tbody><?php if (mysqli_num_rows($resultado_ordenes_final) > 0):
                                while ($orden = mysqli_fetch_assoc($resultado_ordenes_final)): ?>
                                <tr>
                                    <!--codigo equipo y nombre-->
                                    <td>
                                        <strong
                                            class="text-primary"><?php echo htmlspecialchars($orden['EquCodigo']); ?></strong><br>
                                        <small
                                            class="text-muted"><?php echo htmlspecialchars($orden['EquNombre']); ?></small>
                                    </td>
                                    <!--tipo de actividad-->
                                    <td>
                                        <?php 
                                                $badge_bg = 'bg-secondary';
                                                if ($orden['MantTipoActividad'] === 'Preventivo') $badge_bg = 'text-bg-primary';
                                                if ($orden['MantTipoActividad'] === 'Correctivo') $badge_bg = 'text-bg-danger';
                                                if ($orden['MantTipoActividad'] === 'Calibración') $badge_bg = 'text-bg-secondary';
                                                if ($orden['MantTipoActividad'] === 'Calificación') $badge_bg = 'text-bg-secondary';
                                                if ($orden['MantTipoActividad'] === 'Validación') $badge_bg = 'text-bg-secondary';
                                                if ($orden['MantTipoActividad'] === 'Verificación') $badge_bg = 'text-bg-secondary';
                                            ?>
                                        <span
                                            class="badge <?php echo $badge_bg; ?>"><?php echo htmlspecialchars($orden['MantTipoActividad']); ?></span>
                                    </td>
                                    <!--mes y año-->
                                    <td>
                                        <strong
                                            class="text-primary"><?php echo htmlspecialchars($orden['MantMes']); ?></strong><br>
                                        <small
                                            class="text-muted"><?php echo htmlspecialchars($orden['MantAnio']); ?></small>
                                    </td>
                                    <!--estado actividad-->
                                    <td>
                                        <?php 
                                                $badge_bg = 'bg-secondary';
                                                if ($orden['MantEstado'] === 'Pendiente') $badge_bg = 'text-bg-danger';
                                                if ($orden['MantEstado'] === 'Terminado') $badge_bg = 'text-bg-success';
                                            ?>
                                        <span
                                            class="badge <?php echo $badge_bg; ?>"><?php echo htmlspecialchars($orden['MantEstado']); ?>
                                        </span>
                                    </td>
                                    <!--observaciones-->
                                    <td>
                                        <small
                                            class="text-muted d-block"><?php echo !empty($orden['MantObservaciones']) ? htmlspecialchars($orden['MantObservaciones']) : 'Sin observaciones'; ?></small>
                                        <?php if (!empty($orden['MantArchivoPdf'])): ?>
                                        <a href="./uploads/pdf/<?php echo htmlspecialchars($orden['MantArchivoPdf']); ?>"
                                            target="_blank" class="btn btn-sm btn-outline-danger mt-1 py-0 px-2"
                                            style="font-size: 0.75rem;">
                                            <i class="bi bi-file-earmark-pdf"></i> Ver PDF
                                        </a>
                                        <?php endif; ?>


                                    </td>
                                    <!--botones editar eliminar-->

                                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] != 'administrativo'): ?>
                                    <!-- Este bloque solo lo ven los rol tecnico -->
                                    <td class="text-center">
                                        <!-- Botón para abrir el modal de reportar / cambiar estado -->
                                        <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal"
                                            data-bs-target="#modalEditar<?php echo $orden['EquId_equipo'];?>"
                                            title="Reportar / Gestionar">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#modalEliminar<?php echo $orden['EquId_equipo']?>" title="
                                            Eliminar Orden">
                                            <i class="bi bi-trash"></i></button>

                                        <!-- MODAL PARA REPORTAR / SUBIR PDF Y CAMBIAR ESTADO -->
                                        <div class="modal fade" id="modalEditar<?php echo $orden['EquId_equipo']; ?>"
                                            tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-success text-white">
                                                        <h5 class="modal-title"><i
                                                                class="bi bi-journal-check me-2"></i>Gestionar
                                                            orden: <?php echo $orden['EquCodigo']; ?></h5>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action=" " method="POST">

                                                        <div class="modal-body">
                                                            <!-- Selección de equipo (Código y Nombre) -->
                                                            <div class="col-12">
                                                                <label for="actualizar_equipo_id"
                                                                    class="form-label fw-semibold">Seleccionar equipo
                                                                    (Código
                                                                    - Nombre):</label>
                                                                <select name="actualizar_equipo_id"
                                                                    id="actualizar_equipo_id" class="form-select"
                                                                    required>
                                                                    <option value="<?php echo $orden['EquCodigo'] ?>"
                                                                        selected disabled>
                                                                        <?php echo $orden['EquCodigo'] ?>
                                                                    </option>

                                                                </select>
                                                            </div>

                                                            <!-- input hidden para enviar el id de mantenimiento-->
                                                            <input type="hidden" name="id_mantenimiento"
                                                                value="<?php echo $orden['MantId_mantenimiento']; ?>">

                                                            <!-- Cambiar estado de actividad -->
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Estado de la
                                                                    orden:</label>
                                                                <select name="estado" class="form-select" required>
                                                                    <option value="<?php echo $orden['MantEstado'] ?>"
                                                                        selected>
                                                                        <?php echo $orden['MantEstado']; ?></option>
                                                                    <option
                                                                        value="<?php echo $orden['MantEstado'] === 'Pendiente' ? 'Terminado' : 'Pendiente'; ?>">
                                                                        <?php echo $orden['MantEstado'] === 'Pendiente' ? 'Terminado' : 'Pendiente'; ?>
                                                                    </option>
                                                                </select>
                                                            </div>

                                                            <!-- Observaciones -->
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Observaciones del
                                                                    mantenimiento:</label>
                                                                <textarea name="observacion" class="form-control"
                                                                    rows="3"
                                                                    placeholder="Escriba los detalles de la actividad..."></textarea>
                                                            </div>

                                                            <!-- Subir archivo PDF -->
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Subir Informe /
                                                                    Certificado
                                                                    (PDF):</label>
                                                                <input type="file" name="archivo_pdf"
                                                                    class="form-control" accept="application/pdf">
                                                                <small class="text-muted">Seleccione un archivo PDF si
                                                                    desea
                                                                    adjuntarlo o reemplazar el actual.</small>
                                                            </div>

                                                        </div>
                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit" name="guardar_reporte"
                                                                class="btn btn-success">Guardar Cambios</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- FIN MODAL REPORTAR -->


                                        <!-- MODAL PARA ELIMINAR ORDEN -->

                                        <div class="modal fade" id="modalEliminar<?php echo $orden['EquId_equipo']?>"
                                            tabindex="-1" aria-labelledby="eliminarModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content">

                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title">
                                                            <i class="bi bi-journal-check me-2"></i>Eliminar
                                                            orden: <?php echo $orden['EquCodigo'];?>
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>

                                                    <form action="" method="POST">

                                                        <div class="modal-body">

                                                            <p class="text-align-start">Esta seguro que desea eliminar
                                                                la
                                                                orden :</p>
                                                            <div class="table-responsive">
                                                                <table class="table table-sm table-striped">
                                                                    <thead class="table-dark">
                                                                        <tr>
                                                                            <th>Equipo</th>
                                                                            <th>Actividad</th>
                                                                            <th>Mes/Año</th>
                                                                            <th>Estado</th>
                                                                            <th>Observaciones</th>

                                                                        </tr>
                                                                    </thead>
                                                                    <?php

                                                                $orden_equipo= $orden['MantId_mantenimiento'];
                                                                $sql_ordenes_modal = "SELECT m.*, e.EquCodigo, e.EquNombre
                                                                                        FROM tblmantenimiento m 
                                                                                        INNER JOIN tblequipobiomedico e 
                                                                                        ON m.EquId_equipo = e.EquId_equipo  
                                                                                        WHERE m.MantId_mantenimiento='$orden_equipo'";
                                                                $resultado_ordenes_modal = mysqli_query($conexion,  $sql_ordenes_modal); 
                                                                ?>

                                                                    <tbody>
                                                                        <?php if (mysqli_num_rows($resultado_ordenes_modal) > 0): ?>
                                                                        <?php while ($modal = mysqli_fetch_assoc($resultado_ordenes_modal)):?>
                                                                        <tr>
                                                                            <td><?php echo $modal['EquNombre']?></td>
                                                                            <td>
                                                                                <?php 
                                                                                $badge_bg = 'bg-secondary';
                                                                                if ($modal['MantTipoActividad'] === 'Preventivo') $badge_bg = 'text-bg-primary';
                                                                                if ($modal['MantTipoActividad'] === 'Correctivo') $badge_bg = 'text-bg-danger';
                                                                                if ($modal['MantTipoActividad'] === 'Calibración') $badge_bg = 'text-bg-secondary';
                                                                                if ($modal['MantTipoActividad'] === 'Calificación') $badge_bg = 'text-bg-secondary';
                                                                                if ($modal['MantTipoActividad'] === 'Validación') $badge_bg = 'text-bg-secondary';
                                                                                if ($modal['MantTipoActividad'] === 'Verificación') $badge_bg = 'text-bg-secondary';
                                                                            ?>
                                                                                <span
                                                                                    class="badge <?php echo $badge_bg; ?>"><?php echo htmlspecialchars($modal['MantTipoActividad']); ?></span>
                                                                            </td>
                                                                            <td>
                                                                                <strong
                                                                                    class="text-primary"><?php echo htmlspecialchars($modal['MantMes']); ?></strong><br>
                                                                                <small
                                                                                    class="text-muted"><?php echo htmlspecialchars($modal['MantAnio']); ?></small>
                                                                            </td>
                                                                            <td>
                                                                                <?php 
                                                $badge_bg = 'bg-secondary';
                                                if ($modal['MantEstado'] === 'Pendiente') $badge_bg = 'text-bg-danger';
                                                if ($modal['MantEstado'] === 'Terminado') $badge_bg = 'text-bg-success';
                                            ?>
                                                                                <span
                                                                                    class="badge <?php echo $badge_bg; ?>"><?php echo htmlspecialchars($modal['MantEstado']); ?>
                                                                                </span>
                                                                            </td>
                                                                            <td><?php echo $modal['MantObservaciones']?>
                                                                            </td>
                                                                        </tr>


                                                                        <input type="hidden" name="id_mtn_equipo"
                                                                            value="<?php echo $modal['MantId_mantenimiento'];?>">
                                                                        <p><?php echo $modal['MantId_mantenimiento'];?>
                                                                        </p>

                                                                        <?php endwhile; ?>
                                                                        <?php endif; ?>
                                                                    </tbody>

                                                                </table>
                                                            </div>

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cerrar</button>
                                                            <button type="submit" class="btn btn-primary"
                                                                name="eliminar_orden">Eliminar</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>


                                    </td>
                                    <?php endif; ?>

                                </tr>

                                <?php endwhile; ?>

                                <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="bi bi-folder2-open fs-3 d-block mb-2"></i> No hay órdenes de
                                        mantenimiento registradas todavía.
                                    </td>
                                </tr>
                                <?php endif; ?>

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-bottom">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo ($pagina <= 1) ? "disabled" : '' ;?>">
                                <a class="page-link"
                                    href="?pagina=<?php echo $pagina - 1; ?>#listado_ordenes">Anterior</a>
                            </li>

                            <?php  for($i = 1; $i <= $totalpaginas ; $i++){ ?>

                            <li class="page-item <?php echo ($pagina == $i) ? 'active' : '' ;?>">
                                <a class="page-link" href="?pagina=<?php echo $i;?>#listado_ordenes">
                                    <?php echo $i;?>
                                </a>
                            </li>

                            <?php  } ?>

                            <li class="page-item <?php echo ($pagina >= $totalpaginas) ? 'disabled' : '' ;?>">
                                <a class="page-link"
                                    href="?pagina=<?php echo $pagina + 1; ?>#listado_ordenes">Siguiente</a>
                            </li>
                        </ul>
                    </nav>
                </div>

            </div>

            <!-- VENTANA MODAL PARA CREAR ORDENES -->
            <div class="modal fade" id="modalCrearOrden" tabindex="-1" aria-labelledby="modalCrearOrdenLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="modalCrearOrdenLabel">
                                <i class="bi bi-plus-square me-2"></i>Registrar nueva orden
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <!-- Formulario dentro del Modal -->
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="row g-3">

                                    <!-- 1. Selección de equipo (Código y Nombre) -->
                                    <div class="col-12">
                                        <label for="equipo_id" class="form-label fw-semibold">Seleccionar
                                            equipo
                                            (Código
                                            - Nombre):</label>
                                        <select name="equipo_id" id="equipo_id" class="form-select" required>
                                            <option value="" selected disabled>
                                                hello</option>
                                            <?php if (mysqli_num_rows($resultado_equipos) > 0){ 
                                                mysqli_data_seek($resultado_equipos, 0);
                                            while ($eq = mysqli_fetch_assoc($resultado_equipos)): ?>
                                            <option value="<?php echo $eq['EquId_equipo']; ?>">
                                                <?php echo htmlspecialchars($eq['EquCodigo'] . ' - ' . $eq['EquNombre'] . ' (' . $eq['EquMarca'] . ')'); ?>
                                            </option>
                                            <?php endwhile;} ?>
                                        </select>
                                    </div>



                                    <!-- 2. Tipo de Actividad -->
                                    <div class="col-md-6">
                                        <label for="tipo_actividad" class="form-label fw-semibold">Tipo de
                                            actividad:</label>
                                        <select name="tipo_actividad" id="tipo_actividad" class="form-select" required>
                                            <option value="" selected disabled>Seleccione el tipo...</option>
                                            <option value="Preventivo">Mantenimiento Preventivo</option>
                                            <option value="Correctivo">Mantenimiento Correctivo</option>
                                            <option value="Calibración">Calibración</option>
                                            <option value="Calificación">Calificación</option>
                                            <option value="Verificación">Verificación</option>
                                            <option value="Validación">Validación</option>
                                        </select>
                                    </div>

                                    <!-- 3. Estado de la Orden -->
                                    <div class="col-md-6">
                                        <label for="estado" class="form-label fw-semibold">Estado:</label>
                                        <select name="estado" id="estado" class="form-select" required>
                                            <option value="Pendiente" selected>Pendiente</option>
                                            <option value="Terminado">Terminado</option>
                                        </select>
                                    </div>

                                    <!-- 4. Mes -->
                                    <div class="col-md-6">
                                        <label for="mes" class="form-label fw-semibold">Mes:</label>
                                        <select name="mes" id="mes" class="form-select" required>
                                            <option value="" selected disabled>Seleccione el mes...</option>
                                            <option value="Enero">Enero</option>
                                            <option value="Febrero">Febrero</option>
                                            <option value="Marzo">Marzo</option>
                                            <option value="Abril">Abril</option>
                                            <option value="Mayo">Mayo</option>
                                            <option value="Junio">Junio</option>
                                            <option value="Julio">Julio</option>
                                            <option value="Agosto">Agosto</option>
                                            <option value="Septiembre">Septiembre</option>
                                            <option value="Octubre">Octubre</option>
                                            <option value="Noviembre">Noviembre</option>
                                            <option value="Diciembre">Diciembre</option>
                                        </select>
                                    </div>

                                    <!-- 5. Año -->
                                    <div class="col-md-6">
                                        <label for="anio" class="form-label fw-semibold">Año:</label>
                                        <input type="number" name="anio" id="anio" class="form-control" value="2026"
                                            min="2024" max="2030" required>
                                    </div>

                                </div>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" name="crear_orden" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i> Guardar Orden
                                </button>
                            </div>
                        </form>


                    </div>
                </div>
            </div>

            <!-- Toast de confirmación -->
            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                    <div
                        class="toast-header <?php echo isset($_SESSION['toast_color']) ? $_SESSION['toast_color'] : ''; ?>">

                        <strong class="me-auto">Mensaje</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                    </div>
                </div>
            </div>
            <!-- -->





        </div>
        <!--footer-->
        <footer class="bg-light py-2 mt-auto border-top">
            <div class="container text-center">
                <p class="mb-1 text-secondary" style="font-size: 0.9rem;">
                    &copy; 2026 SIGME — Sistema de gestión y mantenimiento de equipos
                </p>
                <p class="small mb-0">
                    <a href="terminos.php" class="link-dark ms-2">Términos y condiciones</a>
                </p>
            </div>
        </footer>






    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // cambiar el texto dinámicamente con el mensaje de la sesión
        const toastBody = document.querySelector('#liveToast .toast-body');
        toastBody.textContent = "<?php echo ($toast_error !== "") ? htmlspecialchars($toast_error): " "; ?>";


        // mostrar el toast automáticamente al cargar la página
        const toastLiveExample = document.getElementById('liveToast');
        const toast = new bootstrap.Toast(toastLiveExample);
        toast.show();
    });
    </script>

</body>

</html>