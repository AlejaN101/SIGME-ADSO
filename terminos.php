<?php
session_start();
if(!isset($_SESSION["username"]) || $_SESSION["rol"] !== "tecnico") {
    header("Location:index.php");
    exit();
}

require("conexion.php");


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

<body class="bg-contenido">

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
            <!-- Contenido Principal de Términos y Condiciones -->
            <div class="container my-5 flex-grow-1" style="max-width: 900px;">
                <div class="card shadow-sm border-0 p-4 p-md-5 bg-white">
                    <div class="mb-4 pb-3 border-bottom">
                        <h1 class="h3 fw-bold text-dark">Términos y Condiciones de Uso</h1>
                        <p class="text-muted small m-0">SIGME sistema de gestión de mantenimiento de equipos</p>
                        <p class="text-muted small">Última actualización: Noviembre de 2026</p>
                    </div>

                    <div class="text-secondary" style="font-size: 0.95rem; line-height: 1.7;">
                        <h5 class="text-dark fw-bold mt-4">1. Introducción y aceptación</h5>
                        <p>
                            Bienvenido al sistema de automatización y gestión del <strong>Laboratorio Clínico Salud
                                Vital</strong>. Al acceder, navegar o utilizar este software y sus módulos
                            complementarios (en
                            adelante, el "Sistema"), usted acepta expresamente quedar vinculado por los presentes
                            Términos y
                            Condiciones de Uso. Si no está de acuerdo con alguna de las disposiciones aquí descritas,
                            deberá
                            abstenerse de utilizar la plataforma.
                        </p>

                        <h5 class="h6 text-dark fw-bold mt-4">2. Objeto del software</h5>
                        <p>
                            El Sistema tiene como propósito centralizar, automatizar y optimizar la gestión técnica y
                            operativa del mantenimiento de equipos biomédicos en el Laboratorio Clínico Salud Vital,
                            fortaleciendo el control, la trazabilidad y la toma de decisiones en el área biomédica.

                            <strong>Objetivo general:</strong> Proveer una solución tecnológica independiente que
                            soporte y estandarice
                            los procesos de gestión técnica, mantenimiento e indicadores de equipos biomédicos del
                            laboratorio, alineada con las necesidades operativas y regulatorias vigentes
                        </p>
                        <p>Objetivos específicos:</p>
                        <ul>
                            <li>Administrar de forma estructurada los indicadores y el inventario de los equipos
                                biomédicos registrados en el Sistema</li>
                            <li>Gestionar y registrar las órdenes de servicio, mantenimientos preventivos y correctivos,
                                calibraciones y actividades de metrología.</li>
                            <li>Automatizar el cálculo y la generación de indicadores de desempeño a partir de los datos
                                operativos y las metas establecidas.</li>
                            <li>Facilitar el control y la trazabilidad de la información cargada al Sistema para apoyar
                                las decisiones gerenciales y de calidad del laboratorio.
                            </li>
                        </ul>

                        <h5 class="h6 text-dark fw-bold mt-4">3. Alcance del software</h5>
                        <p>
                            El Sistema opera como una solución tecnológica independiente y complementaria a los sistemas
                            centrales de gestión documental externos de la entidad. Su alcance incluye:
                        </p>
                        <ul>
                            <li>La carga, limpieza, estandarización y procesamiento de datos relacionados con el
                                inventario
                                de equipos biomédicos.</li>
                            <li>La administración de órdenes de servicio, actividades de mantenimiento preventivo,
                                correctivo, calibraciones y metrología.</li>
                            <li>La generación automática de indicadores de desempeño y soporte para la integración con
                                herramientas de análisis internos.</li>
                            <li>El cumplimiento operativo enfocado en mantener la disponibilidad tecnológica y los
                                estándares de calidad exigidos por la normativa vigente en Colombia (incluida la
                                Resolución
                                3100 de 2019).</li>
                        </ul>
                        <h5 class="h6 text-dark fw-bold mt-4">4. Cuentas, Credenciales y Responsabilidad de Acceso</h5>
                        <p>
                            El acceso a las funcionalidades de escritura, actualización y gestión (CRUD) está
                            restringido a
                            usuarios autorizados según su rol institucional (personal de técnico y administrativo).
                        </p>
                        <ul>
                            <li>El usuario es el único responsable de salvaguardar la confidencialidad de sus
                                credenciales de
                                acceso.</li>
                            <li>Todas las operaciones de creación, modificación de observaciones, cierres de órdenes o
                                subidas
                                de informes en PDF realizadas bajo una cuenta de usuario se considerarán legal y
                                operativamente
                                ejecutadas por dicho titular.</li>
                        </ul>

                        <h5 class="h6 text-dark fw-bold mt-4">5. Privacidad, integridad y tratamiento de la información
                        </h5>
                        <p>
                            La plataforma procesa información crítica sobre la infraestructura tecnológica del
                            laboratorio.
                        </p>
                        <ul>
                            <li>Los datos albergados en las bases de datos del sistema son de propiedad institucional y
                                se
                                gestionan bajo estrictos criterios de confidencialidad y seguridad operativa.</li>
                            <li>El Sistema actúa como un módulo analítico complementario y no altera de forma directa
                                los
                                sistemas centrales de gestión documental externos de la entidad, limitándose a procesar
                                los
                                flujos de datos autorizados para garantizar la oportunidad en la toma de decisiones
                                gerenciales
                                y de calidad.</li>
                        </ul>

                        <h5 class="h6 text-dark fw-bold mt-4">6. Propiedad intelectual</h5>
                        <p>
                            El diseño de la interfaz (Front-End responsive), la arquitectura del servidor (Back-End),
                            las
                            consultas estructuradas, la lógica de negocio y los logotipos asociados a la plataforma
                            SIGME son
                            desarrollados bajo los estándares técnicos de optimización y pertenecen al ecosistema de
                            software
                            implementado para el Laboratorio Clínico Salud Vital. Queda prohibida su reproducción,
                            ingeniería
                            inversa o distribución no autorizada.
                        </p>

                        <h5 class="h6 text-dark fw-bold mt-4">7. Modificaciones a los términos</h5>
                        <p>
                            La administración del sistema se reserva el derecho de modificar o actualizar estos Términos
                            y
                            Condiciones en cualquier momento con el fin de reflejar mejoras tecnológicas,
                            actualizaciones
                            regulatorias o cambios en las operaciones del área biomédica. El uso continuado del software
                            tras
                            dichas modificaciones constituirá su aceptación.
                        </p>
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
                    <a href="terminos.php" class="link-dark ms-2">Términos y condiciones</a>
                </p>
            </div>
        </footer>

    </div>








    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">

    </script>
</body>

</html>