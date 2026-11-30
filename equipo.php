<?php
session_start();
if(!isset($_SESSION["username"])) {
    header("Location:index.php");
    exit();
}

require("./conexion.php");
$error = "";

$sql_base = "SELECT * FROM tblequipobiomedico";
$resultado = mysqli_query($conexion, $sql_base);

/*PARA CREAR EQUIPO NUEVO en tblEquipos boton crear_equipo*/
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['crear_equipo'])) {
    $equipo     = $_POST['equipo'];
    $marca      = $_POST['marca'];
    $modelo     = $_POST['modelo'];
    $serie      = $_POST['serie'];
    $codigo     = $_POST['codigo'];
    $sede       = $_POST['sede'];
    $ubicacion  = $_POST['ubicacion'];

    /*sentencia de sql */

$sql_verificar = "SELECT * FROM tblequipobiomedico WHERE EquCodigo = '$codigo'";   

$resultado_verificar = mysqli_query($conexion, $sql_verificar);

$toast_error="";
if (mysqli_num_rows($resultado_verificar) > 0) {
    $_SESSION['errorCodigo'] = "No se pudo registrar el equipo. Es probable que el código interno $codigo  ya se encuentre registrado.";
    $_SESSION['toast_color'] = "text-bg-danger";
    header("Location: equipo.php");
    exit();
    } else {
        $sql_insertar = "INSERT INTO tblequipobiomedico (EquNombre, EquMarca, EquModelo, EquSerie, EquCodigo, EquSede, EquUbicacion) 
            VALUES ('$equipo', '$marca', '$modelo', '$serie', '$codigo', '$sede', '$ubicacion')";
        $resultado_insertar = mysqli_query($conexion, $sql_insertar);
        if ($resultado_insertar) {
            $_SESSION['errorCodigo'] = "Equipo registrado exitosamente.";
            $_SESSION['toast_color'] = "text-bg-success";
            header("Location: equipo.php?exito=true");
            exit();
        } else {
            $error = "Error al registrar el equipo: " . mysqli_error($conexion);
            header("Location: equipo.php");
            exit();
        }
        
    } 
    
}
if(!empty($_SESSION['errorCodigo'])){
    $toast_error=$_SESSION['errorCodigo'];
    unset($_SESSION['errorCodigo']);
}

/*CONSULTA PARA BUSCAR COINCIDENCIA*/
$condiciones_tabla= [];
if (isset($_GET['buscar_equipo']) && trim($_GET['busqueda']) !== "") {
    $buscar = mysqli_real_escape_string($conexion, trim($_GET['busqueda']));
    $condiciones_tabla[] = "(EquCodigo LIKE '%$buscar%' 
                      OR EquNombre LIKE '%$buscar%' 
                      OR EquMarca LIKE '%$buscar%' 
                      OR EquModelo LIKE '%$buscar%')";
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
    return isset($row['EquNombre']);
}));
/*calular el total de paginas por registros*/

$totalpaginas = ceil($totalRegistros/$registrosPorPagina);

/*inicia la cantidad de registros por consulta*/
$sql_ordenes_final = $sql_base . $where_tabla . " LIMIT $inicio, $registrosPorPagina";
$resultado_ordenes_final = mysqli_query($conexion, $sql_ordenes_final);


 /*----------------VENTANA MODAL EDITAR EQUIPO UPDATE ----------------------------*/
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['actualizar_equipo'])) {
    $equipo     = $_POST['equipo'];
    $marca      = $_POST['marca'];
    $modelo     = $_POST['modelo'];
    $serie      = $_POST['serie'];
    $codigo     = $_POST['codigo'];
    $sede       = $_POST['sede'];
    $ubicacion  = $_POST['ubicacion'];
    $id_equipo  = $_POST['id_equipo'];

   

    $sql_actualizar = "UPDATE tblequipobiomedico SET EquNombre = '$equipo', EquSerie = '$serie', EquMarca = '$marca',EquModelo = '$modelo', EquSede = '$sede',EquUbicacion = '$ubicacion' WHERE EquId_equipo = '$id_equipo'";
    if (mysqli_query($conexion, $sql_actualizar)) {
       
          $_SESSION['errorOrden'] = "Reporte actualizado exitosamente.";
          $_SESSION['toast_color'] = "text-bg-success";
          echo "<script>alert('reporte actualizado ');</script>";
    } else {
        
        $_SESSION['errorOrden'] = "Error al actualizar el reporte: " . mysqli_error($conexion) . "";
        $_SESSION['toast_color'] = "text-bg-danger";
        }

}

$lista_tipos_equipos = [
    "Osciloscopio Digital",
    "Multímetro Digital",
    "Fuente de Poder DC",
    "Generador de Funciones",
    "Analizador de Espectros",
    "Pinza Amperimétrica",
    "Termómetro Infrarrojo"
];
$lista_sedes = [
    "Sede Central",
    "Sede Norte",
    "Sede Sur",
    "Laboratorio de Metrología"
];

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
    <title>Document</title>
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
                        <a href="equipo.php" class="nav-link  active bg-active-link "><i class="bi bi-cpu me-2"></i>
                            Equipos biomédicos</a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="mantenimientos.php" class="nav-link text-gray"><i class="bi bi-wrench me-2"></i>
                            Mantenimientos</a>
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
            <div class="align-items-center mb-4 d-block justify-content-between d-sm-flex">
                <div class="mb-4">
                    <h3 class="fw-bold text-dark"><i class="bi bi-cpu text-primary me-2"></i> Gestión de Equipos</h3>
                    <p class="text-muted mb-0">Administra el inventario de equipos y registra nuevas incorporaciones.
                    </p>
                </div>
                <!-- Botón que activa la Ventana Modal para el formulario -->
                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] != 'administrativo'): ?>
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-primary shadow-sm " data-bs-toggle="modal"
                        data-bs-target="#modalCrearEquipo">
                        <i class="bi bi-plus-circle me-1"></i> Nuevo equipo
                    </button>
                </div>
                <?php endif; ?>


            </div>


            <!--listado base de datos -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="m-0 fw-bold text-dark"><i class="bi bi-table me-2"></i> Listado de equipos
                            </h5>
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
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Código / Equipo</th>
                                    <th>Marca</th>
                                    <th>Modelo</th>
                                    <th>Serie</th>
                                    <th>Sede/Ubicación</th>
                                    <th>Historial de actividades</th>
                                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] != 'administrativo'): ?>
                                    <th class="text-center">Acciones</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($resultado_ordenes_final) > 0): ?>
                                <?php while ($equipo = mysqli_fetch_assoc($resultado_ordenes_final)):?>
                                <tr>
                                    <td>
                                        <strong
                                            class="fw-bold text-primary"><?php echo $equipo['EquCodigo']; ?></strong><br>
                                        <small
                                            class="text-muted"><?php echo htmlspecialchars($equipo['EquNombre']); ?></small>
                                    </td>

                                    <td>
                                        <small class="text-muted"><?php echo $equipo['EquMarca']; ?></small>
                                    </td>
                                    <td>
                                        <?php echo $equipo['EquModelo']; ?><br>
                                    </td>
                                    <td>
                                        <small class="text-muted">SN: <?php echo $equipo['EquSerie']; ?></small>
                                    </td>
                                    <td>
                                        <?php echo $equipo['EquSede']; ?><br>
                                        <small class="text-muted"><i class="bi bi-geo-alt"></i>
                                            <?php echo $equipo['EquUbicacion']; ?></small>
                                    </td>

                                    <td>
                                        <button type="button" class="btn btn-outline-info btn-sm rounded-pill"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalVerOrdenes<?php echo $equipo['EquId_equipo']; ?>">
                                            <i class="bi bi-clipboard-check me-1"></i>
                                            Ver ordenes
                                        </button>

                                        <!--ventana para ver ordenes-->
                                        <div class="modal fade"
                                            id="modalVerOrdenes<?php echo $equipo['EquId_equipo']; ?>" tabindex="-1"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content">
                                                    <!--titulo modal-->
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title">
                                                            <i class="bi bi-tools me-2"></i>Historial de actividades -
                                                            <?php echo $equipo['EquNombre']; ?>
                                                            (<?php echo $equipo['EquCodigo']; ?>)
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <!--tabla del modal-->
                                                    <div class="modal-body">
                                                        <p class="text-muted mb-3"><strong>Ubicación actual:</strong>
                                                            <?php echo $equipo['EquSede']; ?> -
                                                            <?php echo $equipo['EquUbicacion']; 
                                                            echo $equipo['EquCodigo'];
                                                            ?>
                                                        </p>

                                                        <!-- LISTADO DE ÓRDENES -->
                                                        <div class="table-responsive">
                                                            <table class="table table-sm table-striped">
                                                                <thead>
                                                                    <tr>
                                                                        <th>N° Orden</th>
                                                                        <th>Tipo de actividad</th>
                                                                        <th>Fecha</th>
                                                                        <th>Estado</th>
                                                                        <th>Sporte / Informe</th>
                                                                    </tr>
                                                                </thead>
                                                                <?php

                                                                $ord= $equipo['EquCodigo'];
                                                                $sql_ordenes_modal = "SELECT m.*, e.EquCodigo
                                                                                        FROM tblmantenimiento m 
                                                                                        INNER JOIN tblequipobiomedico e 
                                                                                        ON m.EquId_equipo = e.EquId_equipo  
                                                                                        WHERE e.EquCodigo='$ord'";
                                                                $resultado_ordenes_modal = mysqli_query($conexion,  $sql_ordenes_modal); 
                                                                ?>
                                                                <tbody>
                                                                    <?php if (mysqli_num_rows($resultado_ordenes_modal) > 0): ?>
                                                                    <?php while ($modal = mysqli_fetch_assoc($resultado_ordenes_modal)):?>
                                                                    <tr>
                                                                        <td>
                                                                            <strong
                                                                                class="fw-bold text-primary"><?php echo $modal['MantId_mantenimiento']; ?></strong><br>
                                                                        </td>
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

                                                                        <!--mes y año-->
                                                                        <td>
                                                                            <strong
                                                                                class="text-primary"><?php echo htmlspecialchars($modal['MantMes']); ?></strong><br>
                                                                            <small
                                                                                class="text-muted"><?php echo htmlspecialchars($modal['MantAnio']); ?></small>
                                                                        </td>
                                                                        <!--estado actividad-->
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
                                                                        <!--observaciones-->
                                                                        <td>
                                                                            <small
                                                                                class="text-muted d-block"><?php echo !empty($modal['MantObservaciones']) ? htmlspecialchars($modal['MantObservaciones']) : 'Sin observaciones'; ?></small>
                                                                            <?php if (!empty($modal['MantArchivoPdf'])): ?>
                                                                            <a href="./uploads/pdf/<?php echo htmlspecialchars($modal['MantArchivoPdf']); ?>"
                                                                                target="_blank"
                                                                                class="btn btn-sm btn-outline-danger mt-1 py-0 px-2"
                                                                                style="font-size: 0.75rem;">
                                                                                <i class="bi bi-file-earmark-pdf"></i>
                                                                                Ver PDF
                                                                            </a>
                                                                            <?php endif; ?>


                                                                        </td>
                                                                    </tr>

                                                                    <?php endwhile; ?>
                                                                    <?php else: ?>
                                                                    <tr>
                                                                        <td colspan="7"
                                                                            class="text-center py-4 text-muted">
                                                                            <i
                                                                                class="bi bi-folder2-open fs-3 d-block mb-2"></i>
                                                                            No hay órdenes de
                                                                            mantenimiento registradas todavía.
                                                                        </td>
                                                                    </tr>
                                                                    <?php endif; ?>

                                                                </tbody>
                                                            </table>
                                                        </div>

                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cerrar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!--Para editar o eliminat-->
                                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] != 'administrativo'): ?>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal"
                                            data-bs-target="#modalEditar<?php echo $equipo['EquId_equipo']; ?>"
                                            title="Editar"><i class="bi bi-pencil"></i></button>
                                        <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i
                                                class="bi bi-trash"></i></button>
                                        <!--ventana para modificar equipo-->
                                        <div class="modal fade" id="modalEditar<?php echo $equipo['EquId_equipo']; ?>"
                                            tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content">
                                                    <!--header del modal-->
                                                    <div class="modal-header bg-warning text-dark">
                                                        <h5 class="modal-title">
                                                            <i class="bi bi-pencil-square me-2"></i>Editar Equipo:
                                                            <?php echo $equipo['EquCodigo']; ?>
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>

                                                    <!-- Formulario de Edición con los valores precargados  -->
                                                    <form action=" " method="POST">

                                                        <div class="modal-body">
                                                            <div class="row g-3">

                                                                <input type="hidden" name="id_equipo"
                                                                    value="<?php echo $equipo['EquId_equipo']; ?>">
                                                                <!-- 1. Equipo (Select precargado) -->
                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">Tipo de
                                                                        equipo:</label>
                                                                    <select name="equipo" class="form-select" required>
                                                                        <option
                                                                            value="<?php echo $equipo['EquNombre']?>"
                                                                            <?php if($equipo['EquNombre'] == $equipo['EquNombre']  ) echo 'selected'; ?>>
                                                                            <?php echo $equipo['EquNombre']?>
                                                                        </option>
                                                                        <?php foreach ($lista_tipos_equipos as $nombre_eq): ?>
                                                                        <option value="<?php echo $nombre_eq; ?>">
                                                                            <?php echo $nombre_eq; ?></option>
                                                                        <?php endforeach; ?>

                                                                    </select>
                                                                </div>

                                                                <!-- 2. Código (Input precargado) -->
                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">Código
                                                                        interno:</label>
                                                                    <input type="text" name="codigo"
                                                                        class="form-control"
                                                                        value="<?php echo $equipo['EquCodigo']; ?>"
                                                                        required>
                                                                </div>

                                                                <!-- 3. Marca (Input precargado) -->
                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">Marca:</label>
                                                                    <input type="text" name="marca" class="form-control"
                                                                        value="<?php echo $equipo['EquMarca']; ?>"
                                                                        required>
                                                                </div>

                                                                <!-- 4. Modelo (Input precargado) -->
                                                                <div class="col-md-6">
                                                                    <label
                                                                        class="form-label fw-semibold">Modelo:</label>
                                                                    <input type="text" name="modelo"
                                                                        class="form-control"
                                                                        value="<?php echo $equipo['EquModelo']; ?>"
                                                                        required>
                                                                </div>

                                                                <!-- 5. Serie (Input precargado) -->
                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">Número de
                                                                        Serie:</label>
                                                                    <input type="text" name="serie" class="form-control"
                                                                        value="<?php echo $equipo['EquSerie']; ?>"
                                                                        required>
                                                                </div>

                                                                <!-- 6. Sede (Select precargado) VERIFICAR LOGICA -->
                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">Sede:</label>
                                                                    <select name="sede" class="form-select" required>
                                                                        <option value="<?php echo $equipo['EquSede']?>"
                                                                            <?php if($equipo['EquSede'] == $equipo['EquSede'] ) echo 'selected'; ?>>
                                                                            <?php echo $equipo['EquSede']?>
                                                                        </option>
                                                                        <?php foreach ($lista_sedes as $sede): ?>
                                                                        <option value="<?php echo $sede; ?>">
                                                                            <?php echo $sede; ?></option>
                                                                        <?php endforeach; ?>

                                                                    </select>
                                                                </div>

                                                                <!-- 7. Ubicación (Input precargado) -->
                                                                <div class="col-12">
                                                                    <label class="form-label fw-semibold">Ubicación
                                                                        Específica:</label>
                                                                    <input type="text" name="ubicacion"
                                                                        class="form-control"
                                                                        value="<?php echo $equipo['EquUbicacion']; ?>"
                                                                        required>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit" name="actualizar_equipo"
                                                                class="btn btn-warning text-dark fw-semibold">
                                                                <i class="bi bi-arrow-clockwise me-1"></i> Guardar
                                                                Cambios
                                                            </button>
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

            <!-- VENTANA MODAL PARA CREAR EQUIPO -->
            <div class="modal fade" id="modalCrearEquipo" tabindex="-1" aria-labelledby="modalCrearEquipoLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="modalCrearEquipoLabel">
                                <i class="bi bi-plus-square me-2"></i>Registrar nuevo equipo
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <!-- Formulario dentro del Modal -->
                        <form action="" method="POST">
                            <div class="modal-body">
                                <div class="row g-3">
                                    <?php if ($error != ""): ?>
                                    <div class="alert alert-danger" role="alert">
                                        <?php echo $error; ?>
                                    </div>
                                    <?php endif; ?>

                                    <!-- 1. Equipo (Select) -->
                                    <div class="col-md-6">
                                        <label for="equipo" class="form-label fw-semibold">Tipo de equipo:</label>
                                        <select name="equipo" id="equipo" class="form-select" required>
                                            <option value="" selected disabled>Seleccione un equipo...</option>
                                            <?php foreach ($lista_tipos_equipos as $tipo): ?>
                                            <option value="<?php echo $tipo; ?>"><?php echo $tipo; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <!-- 2. Código (Input) -->
                                    <div class="col-md-6">
                                        <label for="codigo" class="form-label fw-semibold">Código interno:</label>
                                        <input type="text" name="codigo" id="codigo" class="form-control"
                                            placeholder="Ej: EQ-006" required>
                                    </div>

                                    <!-- 3. Marca (Input) -->
                                    <div class="col-md-6">
                                        <label for="marca" class="form-label fw-semibold">Marca:</label>
                                        <input type="text" name="marca" id="marca" class="form-control"
                                            placeholder="Ej: Fluke, Tektronix..." required>
                                    </div>

                                    <!-- 4. Modelo (Input) -->
                                    <div class="col-md-6">
                                        <label for="modelo" class="form-label fw-semibold">Modelo:</label>
                                        <input type="text" name="modelo" id="modelo" class="form-control"
                                            placeholder="Ej: 87V, TBS1052B..." required>
                                    </div>

                                    <!-- 5. Serie (Input) -->
                                    <div class="col-md-6">
                                        <label for="serie" class="form-label fw-semibold">Número de serie:</label>
                                        <input type="text" name="serie" id="serie" class="form-control"
                                            placeholder="Ej: SN-44210" required>
                                    </div>

                                    <!-- 6. Sede (Select) -->
                                    <div class="col-md-6">
                                        <label for="sede" class="form-label fw-semibold">Sede:</label>
                                        <select name="sede" id="sede" class="form-select" required>
                                            <option value="" selected disabled>Seleccione una sede...</option>
                                            <?php foreach ($lista_sedes as $sede): ?>
                                            <option value="<?php echo $sede; ?>"><?php echo $sede; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <!-- 7. Ubicación (Input) -->
                                    <div class="col-12">
                                        <label for="ubicacion" class="form-label fw-semibold">Ubicación:</label>
                                        <input type="text" name="ubicacion" id="ubicacion" class="form-control"
                                            placeholder="Ej: Laboratorio de Electrónica, Banco de Pruebas 2..."
                                            required>
                                    </div>

                                </div>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" name="crear_equipo" class="btn btn-primary" id="liveToastBtn">
                                    <i class="bi bi-save me-1"></i> Guardar Equipo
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
                    <a href="terminos.php" class="link-dark ms-2" target="_blank">Términos y condiciones</a>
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