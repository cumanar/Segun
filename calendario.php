

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Calendario</title>
  <link rel="stylesheet" href="estilos.css" />

   
<header class="text-center py-4">
    <h1 class="text-center">Calendario</h1>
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
<body>


<div class="calendar">
  <div class="calendar-header" id="calendar-header"></div>
  <div class="calendar-body" id="calendar-body"></div>
</div>

<script>
  const diasSemana = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];

  function generarCalendario(fecha) {
    const calendarioHeader = document.getElementById('calendar-header');
    const calendarioBody = document.getElementById('calendar-body');
    calendarioBody.innerHTML = '';

    const año = fecha.getFullYear();
    const mes = fecha.getMonth(); // 0 = enero

    const nombreMes = fecha.toLocaleString('es-ES', { month: 'long' });
    calendarioHeader.textContent = `${nombreMes.charAt(0).toUpperCase() + nombreMes.slice(1)} ${año}`;

    // Encabezados de días
    for (let i = 0; i < 7; i++) {
      const diaNombre = document.createElement('div');
      diaNombre.className = 'day-name';
      diaNombre.textContent = diasSemana[i];
      calendarioBody.appendChild(diaNombre);
    }

    const primerDia = new Date(año, mes, 1).getDay();
    const diasEnMes = new Date(año, mes + 1, 0).getDate();

    // Espacios en blanco antes del primer día del mes
    for (let i = 0; i < primerDia; i++) {
      const espacio = document.createElement('div');
      espacio.className = 'day';
      calendarioBody.appendChild(espacio);
    }

    const hoy = new Date();

    for (let dia = 1; dia <= diasEnMes; dia++) {
      const celda = document.createElement('div');
      celda.className = 'day';
      
      if (
        dia === hoy.getDate() &&
        mes === hoy.getMonth() &&
        año === hoy.getFullYear()
      ) {
        const circulo = document.createElement('div');
        circulo.className = 'today';
        circulo.textContent = dia;
        celda.appendChild(circulo);
      } else {
        celda.textContent = dia;
      }

      calendarioBody.appendChild(celda);
    }
  }

  generarCalendario(new Date());
</script>
</body>
</html>

 <footer>
    <p>&copy; 2025 Universidad Central</p>
    <p>Correo: <a href="mailto:info@uc.ac.cr">info@uc.ac.cr</a></p>
  </footer>