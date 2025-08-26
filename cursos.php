

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mis Cursos</title>
  <link rel="stylesheet" href="estilos.css" />
</head>
<body>

  <h1>Mis cursos</h1>
  <div class="subtitulo">Vista general de curso</div>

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

  <div class="filtros">
    <select id="filtro-select">
      <option value="todos">Todos</option>
      <option value="Cálculo I">Cálculo I</option>
      <option value="Matemáticas II">Matemáticas II</option>
      <option value="Programación de internet">Programación de internet</option>
      <option value="Comunicación">Comunicación</option>
    </select>

    <input type="text" id="buscador" placeholder="Buscar curso..." />

    <select id="ordenar">
      <option value="asc">Ordenar por nombre A-Z</option>
      <option value="desc">Ordenar por nombre Z-A</option>
    </select>
  </div>

  <div class="contenedor-cursos" id="contenedor-cursos">
    <!-- Cursos base -->
    <div class="curso">
      <div class="cabecera">Cálculo I</div>
      <div class="info-curso">PRIMER CUATRIMESTRE · 2025</div>
      <div class="semanas">
         <div class="semana">1</div><div class="semana">2</div><div class="semana">3</div>
        <div class="semana">4</div><div class="semana">5</div><div class="semana">6</div>
        <div class="semana">7</div><div class="semana">8</div><div class="semana">9</div>
        <div class="semana">10</div><div class="semana">11</div><div class="semana">12</div>
        <div class="semana">13</div><div class="semana">14</div><div class="semana">15</div>
      </div>
      <button class="boton-eliminar" onclick="eliminarCurso(this)">Eliminar</button>
    </div>

    <div class="curso">
      <div class="cabecera">Matemáticas II</div>
      <div class="info-curso">PRIMER CUATRIMESTRE · 2025</div>
      <div class="semanas">
        <div class="semana">1</div><div class="semana">2</div><div class="semana">3</div>
        <div class="semana">4</div><div class="semana">5</div><div class="semana">6</div>
        <div class="semana">7</div><div class="semana">8</div><div class="semana">9</div>
        <div class="semana">10</div><div class="semana">11</div><div class="semana">12</div>
        <div class="semana">13</div><div class="semana">14</div><div class="semana">15</div>
      </div>
      <button class="boton-eliminar" onclick="eliminarCurso(this)">Eliminar</button>
    </div>

    <div class="curso">
      <div class="cabecera">Programación de internet</div>
      <div class="info-curso">PRIMER CUATRIMESTRE · 2025</div>
      <div class="semanas">
       <div class="semana">1</div><div class="semana">2</div><div class="semana">3</div>
        <div class="semana">4</div><div class="semana">5</div><div class="semana">6</div>
        <div class="semana">7</div><div class="semana">8</div><div class="semana">9</div>
        <div class="semana">10</div><div class="semana">11</div><div class="semana">12</div>
        <div class="semana">13</div><div class="semana">14</div><div class="semana">15</div>
      </div>
      <button class="boton-eliminar" onclick="eliminarCurso(this)">Eliminar</button>
    </div>

    <div class="curso">
      <div class="cabecera">Comunicación</div>
      <div class="info-curso">PRIMER CUATRIMESTRE · 2025</div>
      <div class="semanas">
        <div class="semana">1</div><div class="semana">2</div><div class="semana">3</div>
        <div class="semana">4</div><div class="semana">5</div><div class="semana">6</div>
        <div class="semana">7</div><div class="semana">8</div><div class="semana">9</div>
        <div class="semana">10</div><div class="semana">11</div><div class="semana">12</div>
        <div class="semana">13</div><div class="semana">14</div><div class="semana">15</div>
      </div>
      <button class="boton-eliminar" onclick="eliminarCurso(this)">Eliminar</button>
    </div>
  </div>
      <button class="boton-agregar" onclick="agregarCurso()">Añadir Curso</button>

  <footer>
    <p>&copy; 2025 Universidad Central</p>
    <p>Correo: <a href="mailto:info@uc.ac.cr">info@uc.ac.cr</a></p>
  </footer>

  <!-- Scripts -->
  <script>
    function agregarCurso() {
      const nombreCurso = prompt("Escribe el nombre del nuevo curso:");
      if (!nombreCurso || nombreCurso.trim() === "") {
        alert("Nombre inválido. No se agregó el curso.");
        return;
      }

      const contenedor = document.getElementById('contenedor-cursos');
      const nuevoCurso = document.createElement('div');
      nuevoCurso.className = 'curso';
      nuevoCurso.innerHTML = `
        <div class="cabecera">${nombreCurso}</div>
        <div class="info-curso">PRIMER CUATRIMESTRE · 2025</div>
        <div class="semanas">
          ${[...Array(15).keys()].map(n => `<div class="semana">${n + 1}</div>`).join('')}
        </div>
        <button class="boton-eliminar" onclick="eliminarCurso(this)">Eliminar</button>
      `;
      contenedor.appendChild(nuevoCurso);

      // Verificar si ya existe en el filtro
      const filtro = document.getElementById('filtro-select');
      const opciones = Array.from(filtro.options);
      const yaExiste = opciones.some(opt => opt.value.toLowerCase() === nombreCurso.toLowerCase());

      if (!yaExiste) {
        const nuevaOpcion = document.createElement('option');
        nuevaOpcion.value = nombreCurso;
        nuevaOpcion.textContent = nombreCurso;
        filtro.appendChild(nuevaOpcion);
      }

      ordenarCursos(); // Reordenar si aplica
    }

    function eliminarCurso(boton) {
      const curso = boton.closest('.curso');
      if (curso) curso.remove();
    }

    function filtrarCursos() {
      const filtro = document.getElementById('filtro-select').value.toLowerCase();
      const buscador = document.getElementById('buscador').value.toLowerCase();
      const cursos = document.querySelectorAll('.curso');

      cursos.forEach(curso => {
        const nombre = curso.querySelector('.cabecera').textContent.toLowerCase();
        const coincideFiltro = filtro === 'todos' || nombre.includes(filtro);
        const coincideBusqueda = nombre.includes(buscador);
        curso.style.display = (coincideFiltro && coincideBusqueda) ? 'block' : 'none';
      });
    }

    function ordenarCursos() {
      const orden = document.getElementById('ordenar').value;
      const contenedor = document.getElementById('contenedor-cursos');
      const cursos = Array.from(contenedor.querySelectorAll('.curso'));

      cursos.sort((a, b) => {
        const nombreA = a.querySelector('.cabecera').textContent.toLowerCase();
        const nombreB = b.querySelector('.cabecera').textContent.toLowerCase();
        return orden === 'asc'
          ? nombreA.localeCompare(nombreB)
          : nombreB.localeCompare(nombreA);
      });

      cursos.forEach(curso => contenedor.appendChild(curso));
    }

    document.getElementById('filtro-select').addEventListener('change', filtrarCursos);
    document.getElementById('buscador').addEventListener('input', filtrarCursos);
    document.getElementById('ordenar').addEventListener('change', ordenarCursos);
  </script>
</body>
</html>




