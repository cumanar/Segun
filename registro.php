<?php
session_start(); 

// Mostrar errores (útil en desarrollo, no en producción)
ini_set('display_errors', 1); // Activa la visualización de errores de PHP.
ini_set('display_startup_errors', 1); // Activa errores durante el inicio.
error_reporting(E_ALL); // Reporta todos los niveles de error (E_NOTICE, E_WARNING, E_ERROR, etc.).

// URL del proyecto Supabase (REST API)
$project_url = "https://wrrczxhzmvywrrqdwobd.supabase.co"; // Dirección base de tu proyecto Supabase.

// Clave pública (anon) de Supabase
$apikey = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6IndycmN6eGh6bXZ5d3JycWR3b2JkIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTMzMjIwNTAsImV4cCI6MjA2ODg5ODA1MH0.bfG7m6B6OWv7CkVUQSY6gmNu28kpyQKeA1yUPsa-f_4"; 
// Esta es la "anon key". NO uses la service_role en cliente/servidor inseguro. Guarda esto en variables de entorno si puedes.

// -------------------------------------------------
// Función genérica para llamar a la REST API de Supabase
// -------------------------------------------------
function supabaseQuery($endpoint, $method = "GET", $data = null) {
    global $project_url, $apikey; // Trae las variables globales definidas arriba dentro de la función.

    // Construye la URL final apuntando a la tabla/endpoint en /rest/v1/
    $url = $project_url . "/rest/v1/" . $endpoint;

    // Encabezados HTTP necesarios por Supabase: apikey y autorización Bearer
    $headers = [
        "apikey: $apikey", // header con la apikey
        "Authorization: Bearer $apikey", // autorización (Bearer) con la misma clave
        "Content-Type: application/json", // tipo de contenido: JSON
        "Prefer: return=representation" // pide la representación devuelta (útil para recibir fila insertada)
    ];

    // Inicializa cURL con la URL construida
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Devuelve la respuesta como string en vez de imprimirla.
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method); // Define el método HTTP (GET, POST, PATCH, DELETE).
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); // Añade los headers definidos arriba.

    // Si se pasa $data, lo codifica a JSON y lo envía como cuerpo (para POST/PATCH).
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    // Ejecuta la petición cURL y captura la respuesta
    $response = curl_exec($ch);

    // Obtiene el código HTTP devuelto por la petición (200, 201, 400, 401, etc.)
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // Cierra el handle de cURL
    curl_close($ch);

    // Devuelve un arreglo con el código de estado y la data decodificada desde JSON a array PHP
    return ["status" => $httpcode, "data" => json_decode($response, true)];
}

// -------------------------------------------------
// Procesamiento del formulario de registro
// -------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") { // Comprueba si el formulario fue enviado vía POST, suele hacerse para registro o login
    $usuario = $_POST["usuario"]; // Recupera el campo 'usuario' del formulario.
    $correo = $_POST["correo"]; // Recupera el campo 'correo' del formulario.
    $contrasenaPlano = $_POST["contrasena"]; // Recupera la contraseña en texto plano enviada por el formulario.

    // Encriptar la contraseña con bcrypt antes de guardarla en la base de datos
    $contrasenaHash = password_hash($contrasenaPlano, PASSWORD_BCRYPT);
    // password_hash aplica bcrypt por defecto cuando se usa PASSWORD_BCRYPT.
    // Esto evita almacenar contraseñas en texto plano. Para verificar luego usar password_verify().

    // Construye el arreglo que se mandará a Supabase (coincide con columnas de la tabla 'usuarios')
    $nuevoUsuario = [
        "usuario" => $usuario, // Columna 'usuario' recibe el valor de $usuario
        "correo" => $correo,   // Columna 'correo' recibe el valor de $correo
        "contrasena" => $contrasenaHash // Columna 'contrasena' recibe el hash generado
    ];

    // Llama a la función supabaseQuery para insertar (POST) en la tabla 'usuarios'
    $insert = supabaseQuery("usuarios", "POST", $nuevoUsuario);

    // Si Supabase devuelve 201 = Created → registro exitoso
    if ($insert["status"] == 201) {
        $_SESSION["usuario"] = $usuario; // Guarda el nombre de usuario en la sesión
        $_SESSION["correo"] = $correo; // Guarda el correo en la sesión
        header("Location: index.php"); // Redirige al usuario a index.php
        exit; // Termina la ejecución del script para evitar que se envíe más HTML
    } else {
        // Si no fue 201, guarda un mensaje de error con el código HTTP para mostrar en pantalla.
        $error = "Error al registrar: HTTP {$insert["status"]}";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"> <!-- Define el conjunto de caracteres como UTF-8 -->
  <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Hace el sitio responsive -->
  <title>Registro - Universidad Central</title> <!-- Título de la pestaña -->
  <!-- Link a Bootstrap CDN para estilos (rápido y cómodo) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #26698dff;"> <!-- Fondo de la página con color -->
<main class="container my-5"> <!-- Contenedor central con margen vertical -->
  <section class="text-center p-4 shadow rounded bg-white"> <!-- Tarjeta centrada, con padding, sombra y fondo blanco -->
    <h2 class="mb-4">Registro de Usuarios</h2> <!-- Título del formulario -->

    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <!-- Si la variable $error está definida y no vacía, la muestra en una alerta bootstrap -->

    <form method="POST"> <!-- Formulario que envía datos por POST al mismo archivo -->
      <div class="form-row"> <!-- Fila de formulario (Bootstrap) -->
        <div class="form-group col-md-4"> <!-- Columna 1 -->
          <label for="usuario">Usuario</label> <!-- Etiqueta para el input usuario -->
          <input type="text" name="usuario" id="usuario" class="form-control" required> 
          <!-- Campo de texto para 'usuario'. required obliga a completarlo -->
        </div>
        <div class="form-group col-md-4"> <!-- Columna 2 -->
          <label for="correo">Correo</label> <!-- Etiqueta para email -->
          <input type="email" name="correo" id="correo" class="form-control" required>
          <!-- Campo tipo email (valida formato) -->
        </div>
        <div class="form-group col-md-4"> <!-- Columna 3 -->
          <label for="contrasena">Contraseña</label> <!-- Etiqueta para contraseña -->
          <input type="password" name="contrasena" id="contrasena" class="form-control" required>
          <!-- Campo tipo password (oculta el texto) -->
        </div>
      </div>
      <button type="submit" class="btn btn-primary">Registrar</button> 
      <!-- Botón submit que envía el formulario por POST -->
    </form>

    <footer class="text-center mt-5 mb-3 text-muted">
        <p>&copy; 2025 Universidad Central</p> <!-- Pie con copyright -->
        <p>Correo: <a href="mailto:info@uc.ac.cr">info@uc.ac.cr</a></p> <!-- Mail de contacto -->
    </footer>
  </section>
</main>
</body>
</html>
