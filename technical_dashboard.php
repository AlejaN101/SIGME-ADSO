<?php
session_start();
if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== "tecnico") {
    header("Location:index.php");
    exit();
}

require("conexion.php");

$sql = "SELECT * FROM tblequipobiomedico";
$resultado = mysqli_query($conexion, $sql);

/*para crear equipo nuevo en tblEquipos boton crear_equipo*/
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_GET['buscar_equipo'])) {
    $equipo     = $_POST['equipo'];
    $marca      = $_POST['marca'];
    $modelo     = $_POST['modelo'];
    $serie      = $_POST['serie'];
    $codigo     = $_POST['codigo'];
    $sede       = $_POST['sede'];
    $ubicacion  = $_POST['ubicacion'];
    }

    /*
if(isset($_GET['buscar_equipo'])){
    /*toma el texto y limpia los caracteres especiales antes de meterlos en la consulta (tambien es usado por seguridad) */
  /*  $buscar=mysqli_real_escape_string($conexion,$_GET['busqueda']);
    if(!empty($buscar)){
        $sql_busqueda="SELECT * FROM equipo WHERE EqNombre LIKE '%$buscar%' OR EqSerie LIKE '%$buscar%' OR EqCodigo LIKE '%$buscar%'";
        $resultado_busqueda=mysqli_query($conexion,$sql_busqueda);
        if(!$resultado_busqueda){
            die("Error en la consulta: " . mysqli_error($conexion));
        }
    }
    }
    */

/*
$equipos = [
    [
        'nombre' => 'Osciloscopio Digital',
        'marca' => 'Tektronix',
        'modelo' => 'TBS1052B',
        'serie' => 'TK-98412',
        'codigo' => 'EQ-001',
        'actividad' => 'Mantenimiento',
        'estado' => 'Operativo',
        'observacion' => 'Calibrado y funcionando correctamente.'
    ],
    [
        'nombre' => 'Multímetro Digital',
        'marca' => 'Fluke',
        'modelo' => '87V',
        'serie' => 'FL-44210',
        'codigo' => 'EQ-002',
        'actividad' => 'Metrología',
        'estado' => 'En revisión',
        'observacion' => 'Pendiente certificado de calibración anual.'
    ],
    [
        'nombre' => 'Fuente de Poder DC',
        'marca' => 'GW Instek',
        'modelo' => 'GPS-3030',
        'serie' => 'GW-11029',
        'codigo' => 'EQ-003',
        'actividad' => 'Correctivo',
        'estado' => 'Fuera de servicio',
        'observacion' => 'Falla en el fusible de la fuente interna.'
    ],
    [
        'nombre' => 'Generador de Funciones',
        'marca' => 'Keysight',
        'modelo' => '33210A',
        'serie' => 'KS-55678',
        'codigo' => 'EQ-004',
        'actividad' => 'Mantenimiento',
        'estado' => 'Operativo',
        'observacion' => 'Sin novedades en la última revisión.'
    ],
    [
        'nombre' => 'Analizador de Espectros',
        'marca' => 'Rohde & Schwarz',
        'modelo' => 'FPC1000',
        'serie' => 'RS-77890',
        'codigo' => 'EQ-005',
        'actividad' => 'Metrología',
        'estado' => 'Operativo',
        'observacion' => 'Mantenimiento preventivo completado.'
    ]
];*/


$total_equipos=20;
$total_mantenimientos=15;
$total_metrologia=5;
$total_correctivos=5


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
                        <a href="#" class="nav-link active bg-active-link "><i class="bi bi-speedometer2 me-2"></i>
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

    <div class="container main-content" style:"height:100vh">
        <div class="container">
            <div class="d-block justify-content-between d-sm-flex mb-2">
                <div>
                    <h3 class="fw-bold mb-1">
                        <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard
                    </h3>
                    <p class="text-muted mb-2">Monitoreo de indicadores de gestión</p>
                </div>

                <div class="d-flex justify-content-end align-items-center gap-3  ">
                    <div class="dropdown">
                        <button class="btn bg-white dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Mes
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </div>
                    <div class="dropdown">
                        <button class="btn bg-white dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Sede
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!--tarjetas-->
            <div class="container">
                <div class="row g-3 mb-4">

                    <!-- Tarjeta 1: Total de Equipos -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow-sm border-0 bg-white p-3 h-100 border-start border-primary border-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-0 text-dark"><?php echo $total_equipos; ?></h3>
                                    <h6 class="text-muted mb-1" style="font-size: 0.85rem;">Total de Equipos</h6>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                                    <i class="bi bi-cpu fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tarjeta 2: Total de Mantenimientos -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow-sm border-0 bg-white p-3 h-100 border-start border-warning border-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-0 text-dark"><?php echo $total_mantenimientos; ?></h3>
                                    <h6 class="text-muted mb-1" style="font-size: 0.85rem;">Total Mantenimientos</h6>
                                </div>

                                <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning">
                                    <i class=" bi bi-wrench fs-4"></i>
                                </div>


                            </div>
                        </div>
                    </div>

                    <!-- Tarjeta 3: Total de Metrología -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow-sm border-0 bg-white p-3 h-100 border-start border-success border-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-0 text-dark"><?php echo $total_metrologia; ?></h3>
                                    <h6 class="text-muted mb-1" style="font-size: 0.85rem;">Total Metrología</h6>
                                </div>
                                <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                                    <i class="bi bi-journal-check fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tarjeta 4: Total de Correctivos -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card shadow-sm border-0 bg-white p-3 h-100 border-start border-danger border-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-0 text-dark"><?php echo $total_correctivos; ?></h3>
                                    <h6 class="text-muted mb-1" style="font-size: 0.85rem;">Total Correctivos</h6>
                                </div>
                                <div class="bg-danger bg-opacity-10 p-3 rounded-circle text-danger">
                                    <i class="bi bi-exclamation-triangle fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-7 col-md-6">
                        <div class="card shadow-sm border-0 bg-white p-3 h-100 border-start border-danger border-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-0 text-dark"><?php echo $total_correctivos; ?></h3>
                                    <h6 class="text-muted mb-1" style="font-size: 0.85rem;">Total Correctivos</h6>
                                </div>
                                <div class="bg-danger bg-opacity-10 p-3 rounded-circle text-danger">
                                    <i class="bi bi-exclamation-triangle fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>

            <!--listado ordenes-->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="m-0 fw-bold text-dark"><i class="bi bi-table me-2"></i> Listado e Inventario de
                                Equipos</h5>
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
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Código</th>
                                    <th>Equipo / Marca / Modelo</th>
                                    <th>Serie</th>
                                    <th>Actividad</th>
                                    <th>Estado</th>
                                    <th>Observación</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    foreach ($equipos as $eq): ?>
                                <tr>
                                    <td><span class="fw-bold "><?php echo ($eq['codigo']); ?></span>
                                    </td>
                                    <td>
                                        <strong><?php echo ($eq['nombre']); ?></strong><br>
                                        <small class="text-muted"><?php echo ($eq['marca']); ?> -
                                            <?php echo ($eq['modelo']); ?></small>
                                    </td>
                                    <td><small class="text-muted"><?php echo ($eq['serie']); ?></small></td>
                                    <td>

                                        <span
                                            class="badge bg-light text-dark border "><?php echo ($eq['actividad']); ?></span>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-light text-dark border"><?php echo ($eq['estado']); ?></span>
                                    </td>
                                    <td><small class="text-muted"><?php echo ($eq['observacion']); ?></small>
                                    </td>

                                </tr>
                                <?php endforeach; ?>

                            </tbody>
                        </table>
                    </div>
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

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>