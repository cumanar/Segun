<!DOCTYPE html>
<html lang="es">
<head>
  <!-- Codificación de caracteres UTF-8 -->
  <meta charset="UTF-8" />
  <!-- Adaptar vista a dispositivos móviles -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mis Cursos</title>
  <link rel="stylesheet" href="estilos.css" />
</head>
<body>

  <!-- Título principal de la página -->
  <h1>Mis cursos</h1>
  <!-- Subtítulo de la sección -->
  <div class="subtitulo">Vista general de curso</div>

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

  <!-- Filtros y buscador de cursos -->
  <div class="filtros">
    <!-- Selector para filtrar por categoría u otro criterio -->
    <select id="filtro-select">
      <option value="todos">Todos</option>
    </select>

    <!-- Input de búsqueda por nombre de curso -->
    <input type="text" id="buscador" placeholder="Buscar curso..." />

    <!-- Selector para ordenar los cursos alfabéticamente -->
    <select id="ordenar">
      <option value="asc">Ordenar por nombre A-Z</option>
      <option value="desc">Ordenar por nombre Z-A</option>
    </select>
  </div>

  <!-- Contenedor donde se cargarán dinámicamente los cursos desde Supabase -->
  <div class="contenedor-cursos" id="contenedor-cursos">
    <!-- Cursos se cargarán desde Supabase -->
  </div>

  <!-- Botón para agregar un nuevo curso -->
  <button class="boton-agregar" id="btn-agregar">Añadir Curso</button>

  <!-- Pie de página -->
  <footer>
    <p>&copy; 2025 Universidad Central</p>
  </footer>

  <!-- Librería oficial de Supabase para JS -->
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2.44.4/dist/umd/supabase.min.js"></script>
  <!-- Archivo JS externo donde irán las funciones para manejar los cursos -->
  <script src="cursos.js"></script>
</body>
</html>

