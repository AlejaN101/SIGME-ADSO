<?php
session_start();
$usuarioRegistrado = "admin";
$contraseñaRegistrada = "admin123";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") { /**para verificar que el formulario fue enviado por POST */
    $username = $_POST["username"] ?? ''; /**ESTOS SON LOS VALORES DE LOS CAMPOS DEL FORMULARIO name */
    $password = $_POST["password"] ?? ''; /**para evitar que aparezca un error si el campo está vacío */

    if ($username == $usuarioRegistrado && $password == $contraseñaRegistrada) {
        
        $_SESSION["username"] = $username;/**para guardar el nombre de usuario en la sesión */
        
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Credenciales inválidas";
    }
}
?>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="./assets/css/styles.css">  
</head>
  <body data-bs-theme="light">
    <main>
        <div class="d-flex justify-content-center align-items-center" style="height: 100vh;">
            <div class="card mb-3  m-5" style="max-width: 840px;">
                <div class="row g-0">
                    <!-- Sección imagen -->
                    <div class="col-md-6  overflow-hidden d-none d-md-block">
                        <img src="./assets/img/login-hero.jpg" class="img-fluid rounded-start w-100  h-100 object-fit-cover" alt="imagen-login">
                    </div>
                    <!-- Sección de formulario -->
                    <div class="col-md-6 d-flex flex-column justify-content-center align-items-center mt-5 mb-3">
                        <img src="./assets/img/logo-laboratorio.png" alt="logo-laboratorio" class="img-fluid mb-1" style="max-width: 150px;">
                        <h5 class="card-title fs-6" style="color:#6b7280;">Gestión de mantenimiento biomédico</h5>
                        <div class="card-body d-flex flex-column  text-start w-100 p-4 justify-content-center">
                            <p class="card-text fw-bold fs-5 mb-1">Bienvenido</p>
                            <p class="card-text"style="color:#6b7280;">Por favor, ingrese sus credenciales para ingresar al sistema SIGME</p>
                            <?php if ($error != ""): ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo $error; ?>
                                </div>
                            <?php endif; ?>
                            <!-- Formulario de inicio de sesión -->
                            <form action="login.php" method="POST">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Usuario</label>
                                    <input type="text" class="form-control" id="username" placeholder="Pepito18" name="username" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Contraseña</label>
                                    <input type="password" class="form-control" id="password" placeholder="••••••••" name="password" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 mt-3">Iniciar sesión
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
                                    </svg>
                                </button>
                            </form>


                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        
    </main>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>

