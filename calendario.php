<!DOCTYPE html>
<html lang="es"> <!-- Declarar que el contenido está en español -->
<head>
  <meta charset="UTF-8" /> <!-- Codificación de caracteres UTF-8 -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/> <!-- Adaptar vista a móviles -->
  <title>Calendario</title> 
  <link rel="stylesheet" href="estilos.css" /> 
</head>
<body>

  <!-- Encabezado principal -->
  <header class="text-center py-4">
    <h1 class="text-center">Calendario</h1>
  </header>

  <!-- Barra de navegación -->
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

  <!-- Contenedor principal del calendario -->
  <div class="calendar">
    <!-- Cabecera del calendario (mes, año, botones de navegación) -->
    <div class="calendar-header" id="calendar-header"></div>
    <!-- Cuerpo del calendario (días del mes) -->
    <div class="calendar-body" id="calendar-body"></div>
  </div>

  <!-- Importar el JavaScript externo que maneja la lógica del calendario -->
  <script src="calendario.js"></script>

  <!-- Pie de página -->
  <footer>
    <p>&copy; 2025 Universidad Central</p>
  </footer>

</body>
</html>

