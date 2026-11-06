<?php
session_start();
if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== "maintenance") {
    header("Location:index.php");
    exit();
}

require_once 'datos.php';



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

    <div class="container main-content">
        <div class="container">
            <!--titulo de pestalña-->
            <div class="align-items-center mb-4 d-block justify-content-between d-sm-flex">
                <div class="mb-4">
                    <h3 class="fw-bold text-dark"><i class="bi bi-wrench text-primary me-2"></i> Gestión de ordenes</h3>
                    <p class="text-muted mb-0">Administra ordenes de mantenimiento y metrología.
                    </p>
                </div>
                <!-- Botón que activa la Ventana Modal para el formulario -->
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-primary shadow-sm " data-bs-toggle="modal"
                        data-bs-target="#modalCrearOrden">
                        <i class="bi bi-plus-circle me-1"></i> Nueva orden
                    </button>
                </div>
            </div>


            <!--LISTADO de ordenes-->
            <div class="card shadow-sm border-0">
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
                                    <th class="text-center">Acciones / Reporte</th>
                                </tr>
                            </thead>
                            <tbody>

                                <td>
                                    <strong class="text-primary">codigo</strong><br>
                                    <small class="text-muted">nombre</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">actividad</span>
                                </td>
                                <td>
                                    mes / año
                                </td>
                                <td>
                                    <!-- Estado con colores dinámicos -->
                                    <span class="badge bg-success"> Terminado/pendiente
                                    </span>
                                </td>
                                <td>
                                    <small class="d-block text-truncate" style="max-width: 200px;" title=" ">
                                        observación
                                    </small>
                                    <a href="#" target="_blank" class="text-danger small text-decoration-none">
                                        <i class="bi bi-file-pdf"></i> Ver PDF adjunto
                                    </a>

                                </td>
                                <td class="text-center">
                                    <!-- Botón para abrir el modal de reportar / cambiar estado -->
                                    <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal"
                                        data-bs-target="#modalReportar" title="Reportar / Gestionar">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Eliminar Orden"><i
                                            class="bi bi-trash"></i></button>
                                </td>
                                </tr>

                                <!-- MODAL PARA REPORTAR / SUBIR PDF Y CAMBIAR ESTADO -->
                                <div class="modal fade" id="modalReportar" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title"><i
                                                        class="bi bi-journal-check me-2"></i>Gestionar
                                                    Orden:id_orden</h5>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="actualizar_orden.php" method="POST"
                                                enctype="multipart/form-data">
                                                <input type="hidden" name="id_orden" value=" ">
                                                <div class="modal-body">

                                                    <!-- Cambiar Estado -->
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Estado de la
                                                            Orden:</label>
                                                        <select name="estado" class="form-select" required>
                                                            <option value="Pendiente">
                                                                Pendiente</option>
                                                            <option value="Terminado">
                                                                Terminado</option>
                                                        </select>
                                                    </div>

                                                    <!-- Observaciones -->
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Observaciones del
                                                            Mantenimiento:</label>
                                                        <textarea name="observacion" class="form-control" rows="3"
                                                            placeholder="Escriba los detalles de la actividad..."></textarea>
                                                    </div>

                                                    <!-- Subir archivo PDF -->
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Subir Informe /
                                                            Certificado
                                                            (PDF):</label>
                                                        <input type="file" name="archivo_pdf" class="form-control"
                                                            accept="application/pdf">
                                                        <small class="text-muted">Seleccione un archivo PDF si desea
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


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>




        </div>






    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>