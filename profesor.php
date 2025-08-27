<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel del Profesor</title>
  <link rel="stylesheet" href="estilos.css">

<body>
<!-- Cuerpo visible de la página: todo lo que verá el usuario va dentro de <body>. -->

<header>
  <!-- Encabezado principal de la página, normalmente incluye título, logo o navegación superior. -->
  <h1>UNIVERSIDAD CENTRAL</h1>
  <!-- Título grande de la página (semánticamente importante para SEO y lectores de pantalla). -->
</header>

<nav class="navbar">
  <!-- Barra de navegación. class="navbar" sirve para aplicar estilos desde CSS. -->
  <ul>
    <!-- Lista de enlaces de navegación -->
    <li><a href="index.php">Inicio</a></li>
    <!-- Enlace a la página de inicio (index.php). -->
    <li><a href="registro.php">Registro</a></li>
    <!-- Enlace a la página de registro. -->
    <li><a href="profesor.php">Profesor</a></li>
    <!-- Enlace a la página actual de profesores (puede resaltar si estás ahí). -->
    <li><a href="estudiante.php">Estudiante</a></li>
    <!-- Enlace a la página de estudiantes. -->
    <li><a href="cursos.php">Cursos</a></li>
    <!-- Enlace a la página de cursos. -->
    <li><a href="calendario.php">Calendario</a></li>
    <!-- Enlace a calendario. -->
  </ul>
</nav>

<section id="tabla-profesores">
  <!-- Sección para mostrar la tabla/listado de profesores. id permite seleccionarla desde CSS/JS. -->
  <h3>Listado de Profesores</h3>
  <!-- Título de la sección (más pequeño que h1). -->

  <button id="btn-mostrar-form">Agregar Profesor</button>
  <!-- Botón que, presumiblemente, muestra el formulario. Tiene id para enlazarlo con JavaScript-->
       

  <table id="tablaProfesores">
    <!-- Tabla donde se listarán los profesores. id usado por JS para poblarla dinámicamente. -->
    <thead>
      <!-- Encabezado de la tabla -->
      <tr>
        <th>Nombre</th>
        <!-- Columna que mostrará el nombre del profesor -->
        <th>Acciones</th>
        <!-- Columna para botones de acciones (editar, eliminar, ver, etc.) -->
      </tr>
    </thead>
    <tbody>
      <!-- Aquí se cargarán los profesores -->
      <!-- Este <tbody> se deja vacío en el HTML porque se rellenará vía JavaScript (fetch/Supabase). -->
    </tbody>
  </table>
</section>

<section id="agregar-profesor" style="display:none;">
  <!-- Sección con el formulario para agregar un nuevo profesor.
       style="display:none;" la oculta inicialmente; se muestra cuando el usuario presiona el botón. -->
  <h3>Agregar Nuevo Profesor</h3>

  <form id="form-profesor">
    <!-- Formulario con id para que JavaScript lo controle (validación, envío via fetch, etc.).
         Observación importante: los inputs NO tienen atributos name, por lo que si envías el form
         de forma tradicional (sin JS) no se enviarán valores; si trabajas con JS está OK leer por id. -->

    <label for="nombre">Nombre:</label>
    <!-- Etiqueta accesible que apunta al input por id -->
    <input type="text" id="nombre" required>
    <!-- Campo de texto para el nombre. required obliga a completarlo antes de enviar. -->

    <br>

    <label for="correo">Correo:</label>
    <input type="email" id="correo" required>
    <!-- Campo tipo email: el navegador validará el formato automáticamente. -->

    <br>

    <label for="asignatura">Asignatura:</label>
    <input type="text" id="asignatura" required>
    <!-- Campo para la asignatura que imparte el profesor. -->

    <br>

    <label for="horario">Horario:</label>
    <input type="text" id="horario" required>
    <!-- Campo para indicar horario. Podrías usar un input más específico (time, date) según necesidad. -->

    <br>

    <label for="telefono">Teléfono:</label>
    <input type="text" id="telefono" required>
    <!-- Campo para teléfono. Recomendación: usar type="tel" y/o un pattern para validar formato. -->

    <br><br>

    <button type="submit">Agregar Profesor</button>
    <!-- Botón dentro del formulario que envía (submit). Normalmente en JS se hace event.preventDefault()
         para manejar el envío por fetch/Supabase y evitar recargar la página. -->
  </form>
</section>

<footer class="text-center mt-5 mb-3 text-muted">
  <!-- Pie de página con clases que presumiblemente vienen de tu CSS o Bootstrap. -->
  <p>&copy; 2025 Universidad Central</p>
</footer>

<!-- Supabase -->
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2.44.4/dist/umd/supabase.min.js"></script>
<!-- Carga la librería oficial de Supabase desde un CDN. Necesaria si tu 'profesor.js' usa el cliente Supabase. -->


<!--  archivo externo -->
<script src="profesor.js"></script>

</body>
</html>

