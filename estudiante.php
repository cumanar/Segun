<!DOCTYPE html>
<html lang="es">
<head>

  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Panel de Estudiantes</title>
  <link rel="stylesheet" href="estilos.css" />
</head>
<body>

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

<!-- Sección que contiene la tabla de estudiantes -->
<section id="tabla-estudiantes">
  <h3>Listado de Estudiantes</h3>
  <!-- Botón para mostrar/ocultar el formulario de agregar estudiante -->
  <button id="btn-mostrar-form">Agregar Estudiante</button>

  <!-- Tabla que mostrará los estudiantes -->
  <table id="tablaEstudiantes">
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <!-- Aquí se cargarán los estudiantes desde Supabase mediante JavaScript -->
    </tbody>
  </table>
</section>

<!-- Sección del formulario para agregar un nuevo estudiante -->
<section id="agregar-estudiante">
  <h3>Agregar Nuevo Estudiante</h3>
  <form id="form-estudiante">
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" required><br>

    <label for="apellido">Apellido:</label>
    <input type="text" id="apellido" required><br>

    <label for="correo">Correo:</label>
    <input type="email" id="correo" required><br>

    <label for="codigo">Código:</label>
    <input type="text" id="codigo" required><br><br>

    <!-- Botón para enviar el formulario -->
    <button type="submit">Agregar Estudiante</button>
  </form>
</section>

<!-- Pie de página con copyright -->
<footer class="text-center mt-5 mb-3 text-muted">
  <p>&copy; 2025 Universidad Central</p>
</footer>

<!-- Carga la librería oficial de Supabase -->
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2.44.4/dist/umd/supabase.min.js"></script>

<!-- Archivo externo JavaScript que controla la lógica de estudiantes -->
<script src="estudiante.js"></script>
</body>
</html>
