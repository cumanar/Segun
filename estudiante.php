

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Panel de Estudiante</title>
  <link rel="stylesheet" href="estilos.css" />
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
    <section id="tabla-estudiantes">
      <h3>Listado de Estudiantes</h3>
      <table id="tabla">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Correo</th>
            <th>Código</th>
          </tr>
        </thead>
        <tbody id="tabla-body">
          <tr>
            <td>Juan</td>
            <td>Pérez</td>
            <td>juan.perez@uc.ac.cr</td>
            <td>2085</td>
          </tr>
          <tr>
            <td>Maria</td>
            <td>López</td>
            <td>maria.lopez@uc.ac.cr</td>
            <td>2025</td>
          </tr>
        </tbody>
      </table>
    </section>

    <section id="agregar-estudiante">
      <h3>Agregar Nuevo Estudiante</h3>
      <form id="form-estudiante">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" required>

        <label for="apellido">Apellido:</label>
        <input type="text" id="apellido" required>

        <label for="correo">Correo:</label>
        <input type="email" id="correo" required>

        <label for="codigo">Código:</label>
        <input type="text" id="codigo" required>

        <button type="submit">Agregar Estudiante</button>
      </form>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 Universidad Central</p>
    <p>Correo: <a href="mailto:info@uc.ac.cr">info@uc.ac.cr</a></p>
  </footer>

  <!-- JavaScript para agregar estudiantes -->
  <script>
    document.getElementById("form-estudiante").addEventListener("submit", function(event) {
      event.preventDefault(); // Evita recargar la página

      // Obtener los valores del formulario
      const nombre = document.getElementById("nombre").value;
      const apellido = document.getElementById("apellido").value;
      const correo = document.getElementById("correo").value;
      const codigo = document.getElementById("codigo").value;

      // Crear una nueva fila
      const nuevaFila = document.createElement("tr");
      nuevaFila.innerHTML = `
        <td>${nombre}</td>
        <td>${apellido}</td>
        <td>${correo}</td>
        <td>${codigo}</td>
      `;

      // Agregar la fila a la tabla
      document.getElementById("tabla-body").appendChild(nuevaFila);

      // Limpiar el formulario
      this.reset();
    });
  </script>
</body>
</html>
