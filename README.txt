INSTRUCCIONES DE EJECUCIÓN - PROYECTO SIGME
1. Contenido de la entrega

-Archivo de base de datos en formato .sql (exportado desde phpMyAdmin).

2. Importar la base de datos en XAMPP / phpMyAdmin
Abre el panel de control de XAMPP e inicia los servicios de Apache y MySQL.

-Ingresa en tu navegador a http://localhost/phpmyadmin.

-Crea una nueva base de datos con el nombre indicado en el archivo de conexión (db_sigme).

-Entra a la base de datos creada, haz clic en la pestaña Importar, selecciona el archivo .sql incluido en la entrega y ejecuta la importación.

3. Ejecutar el proyecto en localhost
Copia la carpeta del proyecto dentro de la ruta htdocs de XAMPP (por ejemplo: C:\xampp\htdocs\sigme).

Verifica en el archivo de conexión (conexion.php) que los parámetros coincidan con el entorno local:

-Host: localhost

-Usuario: root

-Contraseña: "" (vacía por defecto en XAMPP)

Nombre de la base de datos: el mismo importado en phpMyAdmin (db_sigme).

Abre el navegador y accede a http://localhost/nombre_de_carpeta/.