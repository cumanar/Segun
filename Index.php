<?php
// Inicia la sesión de PHP para poder usar variables de sesión
session_start();

// Obtiene el nombre del usuario almacenado en la sesión.

$nombreUsuario = $_SESSION['usuario'] ;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <!-- Codificación de caracteres UTF-8 -->
  <meta charset="UTF-8" />
  <!-- Hace que la página sea responsive en móviles -->
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Título que aparece en la pestaña del navegador -->
  <title>Inicio - Universidad Central</title>
  <!-- Enlace al archivo de estilos CSS -->
  <link rel="stylesheet" href="estilos.css" />
</head>
<body>
  <!-- Encabezado principal con el nombre de la universidad -->
  <header>
    <h1>UNIVERSIDAD CENTRAL</h1>
  </header>

  <!-- Menú de navegación con enlaces a otras secciones -->
  <nav class="navbar">
    <ul>
      <li><a href="index.php">Inicio</a></li>
      <li><a href="registro.php">Registro</a></li>
      <li><a href="profesor.php">Profesor</a></li>
      <li><a href="estudiante.php">Estudiante</a></li>
      <li><a href="cursos.php">Cursos</a></li>
      <li><a href="calendario.php">Calendario</a></li>
    </ul>
  </nav>

  <!-- Contenido principal de la página -->
  <main>
    <h2>Bienvenido al sistema académico</h2>
    <!-- Se muestra el nombre del usuario de forma segura usando htmlspecialchars -->
    <p>
      Hola, <?php echo htmlspecialchars($nombreUsuario); ?>,
      accede a los paneles de estudiantes y profesores para ver la información de cursos y más.
    </p>
  </main>

  <!-- Pie de página -->
  <footer>
    <p>&copy; 2025 Universidad Central</p>
    <p>Correo: <a href="mailto:info@uc.ac.cr">info@uc.ac.cr</a></p>
  </footer>
</body>
</html>



