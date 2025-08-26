<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel del Profesor</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

  <header>
    <h1>UNIVERSIDAD CENTRAL</h1>
  </header>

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

  <section id="tabla-profesores">
    <h3>Listado de Profesores</h3>
    <table>
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Detalles</th>
        </tr>
      </thead>
      <tbody>
        <!-- Profesor 1 -->
        <tr>
          <td>Fabian Chinchilla</td>
          <td><button class="btn-detalle" onclick="mostrarDetalles(this)">Ver detalles</button></td>
        </tr>
        <tr class="fila-detalle">
          <td colspan="4">
            <strong>Nombre:</strong> Fabian Chinchilla<br>
            <strong>Correo:</strong> fchinchilla@edu.uc.ac.cr<br>
            <strong>Asignatura:</strong> Programación de Internet<br>
            <strong>Horario:</strong> Miércoles, 18:30 - 21:30<br>
            <strong>Teléfono:</strong> 8725-1478
          </td>
        </tr>

        <!-- Profesor 2 -->
        <tr>
          <td>Laura Jiménez</td>
          <td><button class="btn-detalle" onclick="mostrarDetalles(this)">Ver detalles</button></td>
        </tr>
        <tr class="fila-detalle">
          <td colspan="4">
            <strong>Nombre:</strong> Laura Jiménez<br>
            <strong>Correo:</strong> laura.jimenez@edu.uc.ac.cr<br>
            <strong>Asignatura:</strong> Matemáticas<br>
            <strong>Horario:</strong> Lunes, 17:00 - 19:00<br>
            <strong>Teléfono:</strong> 8811-3344
          </td>
        </tr>

        <!-- Profesor 3 -->
        <tr>
          <td>Carlos Méndez</td>
          <td><button class="btn-detalle" onclick="mostrarDetalles(this)">Ver detalles</button></td>
        </tr>
        <tr class="fila-detalle">
          <td colspan="4">
            <strong>Nombre:</strong> Carlos Méndez<br>
            <strong>Correo:</strong> carlos.mendez@edu.uc.ac.cr<br>
            <strong>Asignatura:</strong> Inglés<br>
            <strong>Horario:</strong> Viernes, 09:00 - 12:00<br>
            <strong>Teléfono:</strong> 8999-5566
          </td>
        </tr>

      </tbody>
    </table>
  </section>

  <footer>
    <p>&copy; 2025 Universidad Central</p>
    <p>Correo: <a href="mailto:info@uc.ac.cr">info@uc.ac.cr</a></p>
  </footer>

  <script>
    function mostrarDetalles(boton) {
      const filaDetalle = boton.closest('tr').nextElementSibling;
      const estaVisible = filaDetalle.style.display === 'table-row';

      // Oculta todas las filas de detalle
      document.querySelectorAll('.fila-detalle').forEach(fila => fila.style.display = 'none');
      document.querySelectorAll('.btn-detalle').forEach(btn => btn.textContent = 'Ver detalles');

      // Muestra solo la fila correspondiente si no estaba visible
      if (!estaVisible) {
        filaDetalle.style.display = 'table-row';
        boton.textContent = 'Ocultar detalles';
      }
    }
  </script>

</body>
</html>
