<?php
session_start();
if(!isset($_SESSION["username"])) {
    header("Location:index.php");
    exit();
}

require("conexion.php");
$error = "";

/*para recar pagina y borrar busqueda en tabla */
if(isset($_GET['recargar'])){
    header("Location: technical_dashboard.php");
    exit();
}

/* PARA OBTENER EL LISTADO DE ÓRDENES DE MANTENIMIENTO CON UN INNER JOIN PARA TRAER DATOS DEL EQUIPO*/
$sql_base = "SELECT m.*, e.EquCodigo, e.EquNombre, e.EquMarca, e.EquModelo 
                FROM tblmantenimiento m 
                INNER JOIN tblequipobiomedico e ON m.EquId_equipo = e.EquId_equipo";

/*CONDICIONES SOLO PARA MES U OTROS FILTROS QUE PUEDA PONER */
$condiciones_globales = [];
if (isset($_GET['mes']) && $_GET['mes'] !== ""  && $_GET['mes'] !== "todos") {
    $mes = mysqli_real_escape_string($conexion, $_GET['mes']);
    $condiciones_globales[] = "m.MantMes = '$mes'";
}

/*Unir condiciones si hay al menos un filtro activo*/
$where_sql = "";
if (!empty($condiciones_globales)) {
    $where_sql = " WHERE " . implode(" AND ", $condiciones_globales);
}


/*CONDICIONES SOLO PARA EL LISTADO-TABLA */
$condiciones_tabla= $condiciones_globales;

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

/*-------------------CONSULTA -------------------------------------*/

/*Consulta para dashboard-tarjetas */

$sql_tarjetas = $sql_base . $where_sql . " ORDER BY m.MantId_mantenimiento DESC";
$res_tarjetas = mysqli_query($conexion, $sql_tarjetas);


/*Array para resultados */
$resultado_tarjetas = [];

if ($res_tarjetas && mysqli_num_rows($res_tarjetas) > 0) {
    while ($fila = mysqli_fetch_assoc($res_tarjetas)) {
        $resultado_tarjetas[] = $fila;
    }
    // Regresamos el puntero a 0 solo cuando sabemos que hay filas
    mysqli_data_seek($res_tarjetas, 0);
} else {
    if (!empty($condiciones_globales)) {
        $error = "No se encontraron resultados para los filtros seleccionados.";
    }
}


//paginacion para tabla-lista de equipos
//cuantos registros quiero mostrar por pagina
$registrosPorPagina = 3;

//numero de registros que se muestran por pagina
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

//condicional si pagina es -1
if($pagina<1){
    $pagina = 1;
}

//calculo desde donde comienza paginacion 
$inicio = ($pagina -1) * $registrosPorPagina;

$totalRegistros = count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['MantEstado']);
}));
/*calular el total de paginas por registros*/

$totalpaginas = ceil($totalRegistros/$registrosPorPagina);

/*Consulta cantidad de registros por consulta*/
$sql_ordenes_final = $sql_base . $where_tabla . " ORDER BY m.MantId_mantenimiento DESC LIMIT $inicio, $registrosPorPagina";
$resultado_ordenes_final = mysqli_query($conexion, $sql_ordenes_final);




?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width
    , initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="./assets/css/styles.css?v=1.1">
    <link rel="shortcut icon" href="./assets/img/logo.png" type="png">
    <title>Dashboard</title>
</head>

<body class="bg-contenido ">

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
                        <a href="technical_dashboard.php" class="nav-link active bg-active-link "><i
                                class="bi bi-speedometer2 me-2"></i>
                            Dashboard</a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="equipo.php" class="nav-link text-gray"><i class="bi bi-cpu me-2"></i> Equipos
                            biomédicos</a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="mantenimientos.php" class="nav-link text-gray"><i class="bi bi-wrench me-2"></i>
                            Mantenimientos</a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="usuarios.php" class="nav-link  text-gray"><i class="bi bi-people me-2"></i>
                            Usuarios
                            y roles</a>
                    </li>
                </ul>
            </div>



        </div>
    </div>
    <!--contenido principal-->
    <div class=" main-content">
        <div class="container mb-5">
            <!--titulo y filtros-->
            <div class="d-block justify-content-between d-sm-flex mb-2">
                <div>
                    <h3 class="fw-bold mb-1">
                        <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard
                    </h3>
                    <p class="text-muted mb-2">Monitoreo de indicadores de gestión </p>
                </div>



                <!--filtros-->
                <?php $mes_seleccionado = isset($_GET['mes']) ? $_GET['mes']: 'todos' ;?>
                <form method="GET" action="" id="filtrosForm">
                    <div class="d-flex justify-content-end align-items-center gap-3  ">


                        <select name="mes" id="mes" class="form-select" onchange="this.form.submit()" required>
                            <option value="todos"
                                <?php  echo ($mes_seleccionado === 'todos' || $mes_seleccionado === '') ? 'selected' : ''?>>
                                Mes
                            </option>
                            <option value="enero" <?php  echo ($mes_seleccionado === 'enero') ? 'selected' : '';?>>Enero
                            </option>
                            <option value="febrero" <?php  echo ($mes_seleccionado === 'febrero') ? 'selected' : '';?>>
                                Febrero</option>
                            <option value="marzo" <?php  echo ($mes_seleccionado === 'marzo') ? 'selected' : '';?>>Marzo
                            </option>
                            <option value="abril" <?php  echo ($mes_seleccionado === 'abril') ? 'selected' : '';?>>Abril
                            </option>
                            <option value="mayo" <?php  echo ($mes_seleccionado === 'mayo') ? 'selected' : '';?>>Mayo
                            </option>
                            <option value="junio" <?php  echo ($mes_seleccionado === 'junio') ? 'selected' : '';?>>Junio
                            </option>
                            <option value="julio" <?php  echo ($mes_seleccionado === 'julio') ? 'selected' : '';?>>Julio
                            </option>
                            <option value="agosto" <?php  echo ($mes_seleccionado === 'agosto') ? 'selected' : '';?>>
                                Agosto</option>
                            <option value="septiembre"
                                <?php  echo ($mes_seleccionado === 'septiembre') ? 'selected' : '';?>>Septiembre
                            </option>
                            <option value="octubre" <?php  echo ($mes_seleccionado === 'octubre') ? 'selected' : '';?>>
                                Octubre</option>
                            <option value="noviembre"
                                <?php  echo ($mes_seleccionado === 'noviembre') ? 'selected' : '';?>>Noviembre</option>
                            <option value="diciembre"
                                <?php  echo ($mes_seleccionado === 'diciembre') ? 'selected' : '';?>>Diciembre</option>
                        </select>
                    </div>


                </form>

            </div>
            <div>
                <?php if ($error != ""): ?>
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
            </div>

            <!--tarjetas-->
            <div class="container">
                <div class="row g-4 mb-4">
                    <!-- COLUMNA IZQUIERDA -->
                    <div class="col-12 col-xl-8">

                        <div class="row g-4">

                            <!-- Total ordenes -->
                            <div class="col-12 col-md-6">
                                <div
                                    class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white border-start border-primary border-4">

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h3 class="fw-bold mb-0 text-dark">
                                                <?php $total_equipos = count(array_filter($resultado_tarjetas, function($row) {
    return !empty($row['EquCodigo']);
}));
echo $total_equipos ?></h3>
                                            <h6 class="text-muted mb-1" style="font-size: 0.85rem;">Total de ordenes
                                            </h6>
                                        </div>
                                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                                            <i class="bi bi-cpu fs-4"></i>
                                        </div>
                                    </div>

                                </div>
                            </div>


                            <!-- Tarjeta ordenes terminadas-->
                            <div class="col-12 col-md-6">
                                <div
                                    class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white border-start border-success border-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h3 class="fw-bold mb-0 text-dark">
                                                <?php $total_met = count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['MantEstado']) && $row['MantEstado'] === 'Terminado';
}));
echo $total_met ?></h3>
                                            <h6 class="text-muted mb-1" style="font-size: 0.85rem;">Órdenes
                                                terminadas
                                            </h6>
                                        </div>
                                        <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                                            <i class="bi bi-journal-check fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Total ordenes pendientes -->
                            <div class="col-12 col-md-6">
                                <div
                                    class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white border-start border-warning border-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h3 class="fw-bold mb-0 text-dark">
                                                <?php $total_mantenimientos = count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['MantEstado']) && $row['MantEstado'] === 'Pendiente';
}));
echo $total_mantenimientos
                                                 
                                                ?>
                                            </h3>
                                            <h6 class="text-muted mb-1" style="font-size: 0.85rem;">Órdenes pendientes
                                            </h6>
                                        </div>

                                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning">
                                            <i class=" bi bi-wrench fs-4"></i>
                                        </div>


                                    </div>
                                </div>
                            </div>

                            <!-- Cumplimiento global terminadas /total -->
                            <div class="col-12 col-md-6">
                                <div
                                    class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white border-start border-danger border-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h3 class="fw-bold mb-0 text-dark">
                                                <?php if($total_equipos>0){
                                                    $cumplimiento_global= $total_met/$total_equipos;
                                                    echo round(($cumplimiento_global*100), 2) . "%";
                                                }else{
                                                    echo "0%";
                                                } ?></h3>
                                            <h6 class="text-muted mb-1" style="font-size: 0.85rem;">Cumplimiento global
                                            </h6>
                                        </div>
                                        <div class="bg-danger bg-opacity-10 p-3 rounded-circle text-danger">
                                            <i class="bi bi-exclamation-triangle fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- procentajes cumplimiento-->
                            <div class="col-12">
                                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="card-title fw-bold text-dark m-0">
                                            <i class="bi bi-bar-chart-fill text-primary me-2"></i> Comparativa por tipo
                                            de
                                            actividad
                                        </h5>

                                    </div>

                                    <!-- Contenedor responsivo para Chart.js -->
                                    <div style="position: relative; height: 300px; width: 100%;">
                                        <canvas id="graficaActividades"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="card-title fw-bold text-dark m-0">
                                            <i class="bi bi-graph-up-arrow text-primary me-2"></i> Indicadores de
                                            cumplimiento
                                        </h5>

                                    </div>
                                    <p class="text-muted small mb-4">Porcentaje de órdenes cerradas exitosamente frente
                                        al total programado.</p>
                                    <!-- porcentaje cumplimiento correctivos terminados -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="fw-bold text-muted">Mantenimiento correctivo</span>
                                            <span class="text-success fw-bold">
                                                <?php $total_correctivo_terminado = count(array_filter($resultado_tarjetas, function($row) {
                                                    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Correctivo' && $row['MantEstado'] === 'Terminado';
                                                        })); 
                                                  $total_mant_correctivo= count(array_filter($resultado_tarjetas, function($row) {
                                                    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Correctivo';
                                                        }));
                                                    $cumplimiento_correctivo="";
                                                    if($total_mant_correctivo>0){
                                                    $cumplimiento_correctivo= $total_correctivo_terminado/$total_mant_correctivo;
                                                    $cumplimiento_correctivo= ceil(($cumplimiento_correctivo*100)) . "%";
                                                    echo $cumplimiento_correctivo ;
                                                }else{
                                                    $cumplimiento_correctivo ="0%";
                                                    echo $cumplimiento_correctivo;
                                                }?>
                                            </span>
                                        </div>
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                style="width:<?php echo $cumplimiento_correctivo; ?> "
                                                aria-valuenow="<?php echo $cumplimiento_correctivo; ?>"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="fw-bold text-muted">Mantenimiento preventivo</span>
                                            <span class="text-success fw-bold">
                                                <?php $total_mant_terminado = count(array_filter($resultado_tarjetas, function($row) {
                                                    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Preventivo' && $row['MantEstado'] === 'Terminado';
                                                        })); 
                                                  $total_mant_preventivo= count(array_filter($resultado_tarjetas, function($row) {
                                                    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Preventivo';
                                                        }));
                                                    $cumplimiento_mant="";
                                                    if($total_equipos>0){
                                                    $cumplimiento_mant= $total_mant_terminado/$total_mant_preventivo;
                                                    $cumplimiento_mant= ceil(($cumplimiento_mant*100)) . "%";
                                                    echo $cumplimiento_mant ;
                                                }else{
                                                    $cumplimiento_mant ="0%";
                                                    echo $cumplimiento_mant;
                                                }?>
                                            </span>
                                        </div>
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width:
                                            <?php echo $cumplimiento_mant?>
                                            
                                            ;" aria-valuenow="<?php echo $cumplimiento_mant?>" aria-valuemin="0"
                                                aria-valuemax="100">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-0">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="fw-bold text-muted">Metrología</span>
                                            <span class="text-success fw-bold">
                                                <?php $total_metr_terminado = count(array_filter($resultado_tarjetas, function($row) {
                                                    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Calibración' || 
                                                    $row['MantTipoActividad'] === 'Verificación' || $row['MantTipoActividad'] === 'Calificación' || $row['MantTipoActividad'] === 'Validación' && $row['MantEstado'] === 'Terminado';
                                                        })); 
                                                        
                                                  $total_metrologia= count(array_filter($resultado_tarjetas, function($row) {
                                                    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Calibración' || 
                                                    $row['MantTipoActividad'] === 'Verificación' || $row['MantTipoActividad'] === 'Calificación' || $row['MantTipoActividad'] === 'Validación';
                                                        }));
                                                        
                                                    $cumplimiento_metr="";
                                                    if($total_metrologia>0){
                                                    $cumplimiento_metr= $total_metr_terminado/$total_metrologia;
                                                    $cumplimiento_metr= ceil(($cumplimiento_metr*100)) . "%";
                                                    echo $cumplimiento_metr ;
                                                }else{
                                                    $cumplimiento_metr ="0%";
                                                    echo $cumplimiento_metr;
                                                }?>
                                            </span>
                                        </div>
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                style="width: <?php echo $cumplimiento_metr; ?>;"
                                                aria-valuenow="<?php echo $cumplimiento_metr; ?>" aria-valuemin="0"
                                                aria-valuemax="100"></div>
                                        </div>
                                    </div>




                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- COLUMNA DERECHA -->
                    <div class="col-12 col-xl-4">
                        <div class="row g-4">

                            <!-- Tarjeta Superior Derecha (Estilo Product Statistic / Dona Anidada) -->
                            <div class="col-12">
                                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">

                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="card-title fw-bold text-dark m-0">
                                            <i class="bi bi-exclamation-octagon-fill text-danger me-2"></i> Top
                                            5: Equipos con
                                            Más Correctivos
                                        </h5>
                                        <span
                                            class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Atención
                                            Crítica</span>
                                    </div>
                                    <p class="text-muted small mb-3">Equipos que registran mayor número de
                                        fallas y visitas de
                                        correctivo en el periodo.</p>

                                    <!-- Lista visual de equipos críticos -->
                                    <div class="list-group list-group-flush">

                                        <!-- Item 1 -->
                                        <div
                                            class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                                            <div>
                                                <span class="fw-bold text-dark">Centrifuga
                                                    Laboratorio</span><br>
                                                <small class="text-muted">Código: EQ-012 | Serie:
                                                    CNT-8890</small>
                                            </div>
                                            <span class="badge bg-danger rounded-pill px-3 py-2">5
                                                correctivos</span>
                                        </div>

                                        <!-- Item 2 -->
                                        <div
                                            class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                                            <div>
                                                <span class="fw-bold text-dark">Espectrofotómetro
                                                    UV-Vis</span><br>
                                                <small class="text-muted">Código: EQ-005 | Serie:
                                                    ESP-4412</small>
                                            </div>
                                            <span class="badge bg-danger rounded-pill px-3 py-2">4
                                                correctivos</span>
                                        </div>

                                        <!-- Item 3 -->
                                        <div
                                            class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                                            <div>
                                                <span class="fw-bold text-dark">Baño de María</span><br>
                                                <small class="text-muted">Código: EQ-021 | Serie:
                                                    BM-1029</small>
                                            </div>
                                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">3
                                                correctivos</span>
                                        </div>

                                        <!-- Item 4 -->
                                        <div
                                            class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                                            <div>
                                                <span class="fw-bold text-dark">Autoclave de Mesa</span><br>
                                                <small class="text-muted">Código: EQ-003 | Serie:
                                                    AUT-5567</small>
                                            </div>
                                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">2
                                                correctivos</span>
                                        </div>

                                        <!-- Item 5 -->
                                        <div
                                            class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                            <div>
                                                <span class="fw-bold text-dark">Agitador Vortex</span><br>
                                                <small class="text-muted">Código: EQ-030 | Serie:
                                                    VTX-3321</small>
                                            </div>
                                            <span class="badge bg-secondary rounded-pill px-3 py-2">2
                                                correctivos</span>
                                        </div>

                                    </div>


                                </div>
                            </div>

                            <!-- Tarjeta Inferior Derecha (Customer Growth / Burbujas o Listado) -->
                            <div class="col-12">
                                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                                    <div class="card-header bg-white py-3">
                                        <h5 class="m-0 fw-bold text-dark"><i class="bi bi-pie-chart-fill me-2"></i>
                                            Estado de
                                            Órdenes</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Elemento Canvas donde se dibuja la gráfica -->
                                        <canvas id="graficaOrdenes" style="max-height: 300px;"></canvas>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <!--listado ordenes-->
                <div class="card shadow-sm border-0" id="listado_ordenes">
                    <div class="card-header bg-white py-3">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5 class="m-0 fw-bold text-dark"><i class="bi bi-table me-2"></i> Listado de ordenes
                                </h5>
                            </div>
                            <!-- Formulario de Búsqueda -->
                            <div class="col-md-6 mt-3 mt-md-0">
                                <form method="GET" action="technical_dashboard.php#listado_ordenes"
                                    class="d-flex gap-2">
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
                                        <th>Equipo / Código</th>
                                        <th>Tipo de Actividad</th>
                                        <th>Mes / Año</th>
                                        <th>Estado</th>
                                        <th>Observación / Soporte PDF</th>
                                    </tr>
                                </thead>
                                <tbody><?php if (mysqli_num_rows($resultado_ordenes_final) > 0): ?>
                                    <?php while ($orden = mysqli_fetch_assoc($resultado_ordenes_final)): ?>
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
                                            <span class="badge <?php echo $badge_bg; ?>">
                                                <?php echo htmlspecialchars($orden['MantEstado']); ?>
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



            </div>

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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    //grafica de circulo doughnut
    const terminadoCount = <?php $total_terminados = count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['MantEstado']) && $row['MantEstado'] === 'Terminado';
}));
echo $total_terminados ?>;
    const pendienteCount = <?php $total_pendiente = count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['MantEstado']) && $row['MantEstado'] === 'Pendiente';
}));
echo $total_pendiente ?>;
    const ctx = document.getElementById('graficaOrdenes').getContext('2d');
    const pendienteLabel = `Pendiente ${pendienteCount}`;
    const terminadoLabel = `Terminado ${terminadoCount}`;

    const graficaOrdenes = new Chart(ctx, {

        type: 'doughnut',
        data: {
            labels: [
                pendienteLabel,
                terminadoLabel
            ],
            datasets: [{
                label: 'Ordenes de Mantenimiento',
                data: [pendienteCount, terminadoCount],
                backgroundColor: [
                    'rgb(255, 99, 132)',
                    'rgb(54, 162, 235)'
                ],
                hoverOffset: 4
            }]
        }
    });

    //grafica Tipo de actividades(barras)


    const mantenimietoCount = <?php $total_mant = count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Preventivo';
}));

echo $total_mant ?>;
    const correctivoCount = <?php $total_correctivo= count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Correctivo';
}));
echo $total_correctivo ?>;

    const calibracionCount = <?php $total_calibracion = count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Calibración';
})); echo $total_calibracion ?>;

    const calificacionCount = <?php $total_calificacion = count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Calificación';
})); echo $total_calificacion ?>;

    const verificacionCount = <?php $total_verificacion = count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Verificación';
})); echo $total_verificacion ?>;
    const validacionCount = <?php $total_validacion = count(array_filter($resultado_tarjetas, function($row) {
    return isset($row['MantTipoActividad']) && $row['MantTipoActividad'] === 'Validación';
})); echo $total_validacion?>;


    const ctxBarras = document.getElementById('graficaActividades').getContext('2d');
    const graficaActividades = new Chart(ctxBarras, {
        type: 'bar', // Tipo de gráfica: barras verticales
        data: {
            labels: ['Preventivos', 'Correctivos', 'Calibración', 'Calificación', 'Verificación', 'Validación'],
            datasets: [{
                label: 'Número de Órdenes',
                data: [mantenimietoCount, correctivoCount, calibracionCount, calificacionCount,
                    verificacionCount,
                    validacionCount
                ],
                backgroundColor: [
                    'rgba(13, 110, 253, 0.8)', // Azul (Preventivos)
                    'rgba(255, 193, 7, 0.8)', // Amarillo (Calibraciones)
                    'rgba(13, 110, 253, 0.8)', // Azul (Preventivos)
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(13, 110, 253, 0.8)', // Azul (Preventivos)
                    'rgba(255, 193, 7, 0.8)'

                ],
                borderColor: [
                    'rgb(13, 110, 253)',
                    'rgb(255, 193, 7)',
                    'rgb(13, 110, 253)',
                    'rgb(255, 193, 7)',
                    'rgba(13, 110, 253, 0.8)', // Azul (Preventivos)
                    'rgba(255, 193, 7, 0.8)'
                ],
                borderWidth: 1,
                borderRadius: 5 // Bordes redondeados modernos para las barras
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // Ocultamos la leyenda superior ya que las etiquetas del eje X son claras
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 5 // Salto numérico en el eje Y
                    }
                }
            }
        }
    });

    const ctxTop = document.getElementById('graficaTopCorrectivos').getContext('2d');
    new Chart(ctxTop, {
        type: 'bar', // Barra horizontal cambiando indexAxis a 'y'
        data: {
            labels: ['Centrífuga Lab', 'Espectrofotómetro', 'Baño de María', 'Autoclave',
                'Agitador Vortex'
            ],
            datasets: [{
                label: 'Nº de Mantenimientos Correctivos',
                data: [5, 4, 3, 2, 2],
                backgroundColor: 'rgba(220, 53, 69, 0.7)', // Rojo Bootstrap de alerta
                borderColor: 'rgb(220, 53, 69)',
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y', // <--- Esto convierte la barra en horizontal (ideal para rankings)
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
    </script>
</body>

</html>