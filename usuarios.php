<?php
session_start();
require("./conexion.php");
if(!isset($_SESSION["username"]) || ($_SESSION["rol"] !== "tecnico" && $_SESSION["rol"] !== "administrativo")) {
    header("Location:index.php");
    exit();
}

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
    <title>Usuario</title>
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
                        <a href="technical_dashboard.php" class="nav-link text-gray "><i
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
                        <a href="usuarios.php" class="nav-link  active bg-active-link "><i
                                class="bi bi-people me-2"></i>
                            Usuarios
                            y roles</a>
                    </li>
                </ul>
            </div>



        </div>
    </div>

    <div class=" main-content ">
        <div class="container mb-4">
            <div class="d-flex justify-content-between align-items-center  mb-2">
                <div>
                    <h3 class="fw-bold mb-1">
                        <i class="bi bi-person-gear me-2 text-primary"></i>Perfil de Usuario
                    </h3>
                    <p class="text-muted mb-0">
                        Gestiona y actualiza tu información personal y de cuenta.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <!-- COLUMNA IZQUIERDA: Tarjeta de Presentación / Foto -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm text-center p-4 h-100">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center">

                            <div class="position-relative mb-3">
                                <?php if (!empty($_SESSION["imagen"]) && file_exists($_SESSION["imagen"])): ?>
                                <img src="<?php echo $_SESSION["imagen"]; ?>" alt="Foto de perfil"
                                    class="rounded-circle img-thumbnail shadow-sm"
                                    style="width: 130px; height: 130px; object-fit: cover;">
                                <?php else: ?>
                                <div class="rounded-circle bg-primary bg-gradient text-white d-flex justify-content-center align-items-center shadow-sm fw-bold"
                                    style="width: 130px; height: 130px; font-size: 2.5rem;">
                                    <?php echo $_SESSION["nombre"][0];
                                ?>
                                </div>
                                <?php endif; ?>
                            </div>

                            <h5 class="fw-bold mb-1"><?php echo $_SESSION["nombre"]?></h5>
                            <p class="text-muted small mb-2"><?php echo $_SESSION["username"]; ?></p>

                            <!-- Insignias de Rol y Estado -->
                            <div class="mb-3">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1">
                                    <i class="bi bi-shield-check me-1"></i><?php echo $_SESSION["rol"]; ?>
                                </span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-circle-fill me-1"
                                        style="font-size: 0.5rem;"></i><?php echo "Activo";?>
                                </span>
                            </div>

                            <!-- Botón para actualizar la foto -->
                            <form action="actualizar_foto.php" method="POST" enctype="multipart/form-data"
                                class="w-100 mt-2">
                                <label for="inputFoto" class="btn btn-outline-primary btn-sm w-100">
                                    <i class="bi bi-camera me-1"></i>Cambiar Foto
                                </label>
                                <input type="file" id="inputFoto" name="foto" class="d-none">
                            </form>

                        </div>
                    </div>
                </div>

                <!-- COLUMNA DERECHA: Formulario de Datos / Edición -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm p-3 p-md-4">
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-4 pb-2 border-bottom">
                                <i class="bi bi-sliders me-2 text-secondary"></i>Información
                                detallada
                            </h5>

                            <form action=" " method="POST">
                                <div class="row g-3">
                                    <!-- Nombres -->
                                    <div class="col-md-6">
                                        <label for="nombres"
                                            class="form-label fw-semibold text-secondary">Nombres</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i
                                                    class="bi bi-person"></i></span>
                                            <input type="text" class="form-class form-control" id="nombres"
                                                name="nombres" value="<?php echo $_SESSION["nombre"]; ?>" required />
                                        </div>
                                    </div>

                                    <!-- Usuario -->
                                    <div class="col-md-6">
                                        <label for="usuario" class="form-label fw-semibold text-secondary">Nombre de
                                            Usuario</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted">@</span>
                                            <input type="text" class="form-control bg-light" id="usuario"
                                                value="<?php echo $_SESSION["username"]; ?>" readonly />
                                        </div>
                                        <div class="form-text" style="font-size: 0.75rem">
                                            El nombre de usuario no es modificable.
                                        </div>
                                    </div>


                                    <!-- Teléfono -->
                                    <div class="col-md-6">
                                        <label for="telefono" class="form-label fw-semibold text-secondary">Teléfono /
                                            Celular</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i
                                                    class="bi bi-telephone"></i></span>
                                            <input type="tel" class="form-control" id="telefono" name="telefono"
                                                value="<?php echo $_SESSION["celular"]; ?>" />

                                        </div>

                                    </div>

                                    <!-- Rol -->
                                    <div class="col-md-6">
                                        <label for="especialidad"
                                            class="form-label fw-semibold text-secondary">Rol</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i
                                                    class="bi bi-briefcase"></i></span>
                                            <input type="text" class="form-control bg-light" id="especialidad"
                                                name="especialidad" value="<?php echo $_SESSION["rol"]; ?>" readonly />
                                        </div>
                                        <div class="form-text" style="font-size: 0.75rem">
                                            El rol de usuario no es modificable.
                                        </div>
                                    </div>

                                    <!-- Separador para eguridad -->
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold mb-3 text-secondary border-bottom pb-2">
                                            <i class="bi bi-key me-2"></i>Seguridad
                                        </h6>
                                    </div>

                                    <!-- Cambiar contraseña -->
                                    <div class="col-md-6">
                                        <label for="password" class="form-label fw-semibold text-secondary">Nueva
                                            Contraseña</label>
                                        <input type="password" class="form-control" id="password" name="password"
                                            placeholder="Dejar en blanco para conservar la actual" />
                                    </div>

                                    <div class="col-md-6">
                                        <label for="confirm_password"
                                            class="form-label fw-semibold text-secondary">Confirmar Contraseña</label>
                                        <input type="password" class="form-control" id="confirm_password"
                                            name="confirm_password" placeholder="Repite la nueva contraseña" />
                                    </div>

                                    <!-- Botones de acción -->
                                    <div class="col-12 d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                        <button type="button" class="btn btn-outline-secondary">
                                            Cancelar
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-floppy me-1"></i>Guardar Cambios
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
</body>

</html>