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

<body class="bg-light d-flex flex-column min-vh-100">


    <!-- Contenido Principal de Términos y Condiciones -->
    <main class="container my-5 flex-grow-1" style="max-width: 900px;">
        <div class="card shadow-sm border-0 p-4 p-md-5 bg-white">
            <div class="mb-4 pb-3 border-bottom">
                <h1 class="h3 fw-bold text-dark">Términos y Condiciones de Uso</h1>
                <p class="text-muted small m-0">Plataforma de Automatización y Análisis de Mantenimiento Biomédico</p>
                <p class="text-muted small">Última actualización: Junio de 2026</p>
            </div>

            <div class="text-secondary" style="font-size: 0.95rem; line-height: 1.7;">
                <h5 class="text-dark fw-bold mt-4">1. Introducción y Aceptación</h5>
                <p>
                    Bienvenido al sistema de automatización y gestión del <strong>Laboratorio Clínico Salud
                        Vital</strong>. Al acceder, navegar o utilizar este software y sus módulos complementarios (en
                    adelante, el "Sistema"), usted acepta expresamente quedar vinculado por los presentes Términos y
                    Condiciones de Uso. Si no está de acuerdo con alguna de las disposiciones aquí descritas, deberá
                    abstenerse de utilizar la plataforma.
                </p>

                <h5 class="h6 text-dark fw-bold mt-4">2. Objeto y Alcance del Software</h5>
                <p>
                    El Sistema opera como una solución tecnológica independiente diseñada para optimizar los procesos de
                    gestión técnica del laboratorio. Su alcance incluye:
                </p>
                <ul>
                    <li>La carga, limpieza, estandarización y procesamiento de datos relacionados con el inventario de
                        equipos biomédicos (<code>tblequipobiomedico</code>).</li>
                    <li>La administración de órdenes de servicio, actividades de mantenimiento preventivo, correctivo,
                        calibraciones y metrología (<code>tblmantenimiento</code>).</li>
                    <li>La generación automática de indicadores de desempeño y soporte para la integración con
                        herramientas de análisis externo (como Power BI).</li>
                    <li>El cumplimiento operativo enfocado en mantener la disponibilidad tecnológica y los estándares de
                        calidad exigidos por la normativa vigente en Colombia (incluida la Resolución 3100 de 2019).
                    </li>
                </ul>

                <h5 class="h6 text-dark fw-bold mt-4">3. Cuentas, Credenciales y Responsabilidad de Acceso</h5>
                <p>
                    El acceso a las funcionalidades de escritura, actualización y gestión (CRUD) está restringido a
                    usuarios autorizados según su rol institucional (personal de ingeniería biomédica, analistas de
                    servicio técnico y directiva).
                </p>
                <ul>
                    <li>El usuario es el único responsable de salvaguardar la confidencialidad de sus credenciales de
                        acceso.</li>
                    <li>Todas las operaciones de creación, modificación de observaciones, cierres de órdenes o subidas
                        de informes en PDF realizadas bajo una cuenta de usuario se considerarán legal y operativamente
                        ejecutadas por dicho titular.</li>
                </ul>

                <h5 class="h6 text-dark fw-bold mt-4">4. Privacidad, Integridad y Tratamiento de la Información</h5>
                <p>
                    La plataforma procesa información crítica sobre la infraestructura tecnológica del laboratorio.
                </p>
                <ul>
                    <li>Los datos albergados en las bases de datos del sistema son de propiedad institucional y se
                        gestionan bajo estrictos criterios de confidencialidad y seguridad operativa.</li>
                    <li>El Sistema actúa como un módulo analítico complementario y no altera de forma directa los
                        sistemas centrales de gestión documental externos de la entidad, limitándose a procesar los
                        flujos de datos autorizados para garantizar la oportunidad en la toma de decisiones gerenciales
                        y de calidad.</li>
                </ul>

                <h5 class="h6 text-dark fw-bold mt-4">5. Propiedad Intelectual</h5>
                <p>
                    El diseño de la interfaz (Front-End responsive), la arquitectura del servidor (Back-End), las
                    consultas estructuradas, la lógica de negocio y los logotipos asociados a la plataforma SIGME son
                    desarrollados bajo los estándares técnicos de optimización y pertenecen al ecosistema de software
                    implementado para el Laboratorio Clínico Salud Vital. Queda prohibida su reproducción, ingeniería
                    inversa o distribución no autorizada.
                </p>

                <h5 class="h6 text-dark fw-bold mt-4">6. Modificaciones a los Términos</h5>
                <p>
                    La administración del sistema se reserva el derecho de modificar o actualizar estos Términos y
                    Condiciones en cualquier momento con el fin de reflejar mejoras tecnológicas, actualizaciones
                    regulatorias o cambios en las operaciones del área biomédica. El uso continuado del software tras
                    dichas modificaciones constituirá su aceptación.
                </p>
            </div>

            <div class="mt-5 pt-3 border-top text-center">
                <a href="index.php" class="btn btn-dark px-5 py-2 fw-semibold shadow-sm">Entendido y Aceptar</a>
            </div>
        </div>
    </main>

    <!-- Footer Corporativo -->
    <footer class="bg-dark text-white-50 py-3 text-center border-top border-secondary">
        <div class="container">
            <p class="small m-0">&copy; 2026 Laboratorio Clínico Salud Vital &bull; Módulo de Automatización Biomédica
                (SIGME)</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">

    </script>
</body>

</html>