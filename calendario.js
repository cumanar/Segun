// Arreglo con los nombres de los días de la semana en español
const diasSemana = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];

// Función principal que genera el calendario
function generarCalendario(fecha) {
  // Referencias a los elementos del DOM donde se mostrará el calendario
  const calendarioHeader = document.getElementById('calendar-header');
  const calendarioBody = document.getElementById('calendar-body');
  
  // Limpiar el cuerpo del calendario para volver a dibujar
  calendarioBody.innerHTML = '';

  // Obtener el año y el mes de la fecha proporcionada
  const año = fecha.getFullYear();
  const mes = fecha.getMonth(); // Los meses en JS van de 0 (enero) a 11 (diciembre)

  // Obtener el nombre del mes en español
  const nombreMes = fecha.toLocaleString('es-ES', { month: 'long' });
  // Mostrar el mes con la primera letra en mayúscula y el año en el header
  calendarioHeader.textContent = `${nombreMes.charAt(0).toUpperCase() + nombreMes.slice(1)} ${año}`;

  // Crear los encabezados de los días de la semana
  for (let i = 0; i < 7; i++) {
    const diaNombre = document.createElement('div'); // Crear un div para cada día
    diaNombre.className = 'day-name'; // Clase CSS para estilo
    diaNombre.textContent = diasSemana[i]; // Poner el nombre del día
    calendarioBody.appendChild(diaNombre); // Agregar al DOM
  }

  // Obtener el índice del primer día del mes (0=domingo, 1=lunes, etc.)
  const primerDia = new Date(año, mes, 1).getDay();
  // Obtener el total de días del mes
  const diasEnMes = new Date(año, mes + 1, 0).getDate();

  // Agregar espacios en blanco antes del primer día para alinear correctamente
  for (let i = 0; i < primerDia; i++) {
    const espacio = document.createElement('div');
    espacio.className = 'day'; // Clase para los días
    calendarioBody.appendChild(espacio);
  }

  // Obtener la fecha de hoy para marcarla en el calendario
  const hoy = new Date();

  // Recorrer todos los días del mes y agregarlos al calendario
  for (let dia = 1; dia <= diasEnMes; dia++) {
    const celda = document.createElement('div'); // Crear div para cada día
    celda.className = 'day'; // Clase CSS

    // Verificar si el día actual es hoy
    if (
      dia === hoy.getDate() &&
      mes === hoy.getMonth() &&
      año === hoy.getFullYear()
    ) {
      const circulo = document.createElement('div'); // Crear un div dentro para resaltar hoy
      circulo.className = 'today'; // Clase CSS que resalta el día actual
      circulo.textContent = dia; // Mostrar número del día
      celda.appendChild(circulo); // Agregar al div del día
    } else {
      celda.textContent = dia; // Si no es hoy, solo poner el número
    }

    // Agregar la celda al calendario
    calendarioBody.appendChild(celda);
  }
}

// Ejecutar la función cuando el DOM esté completamente cargado
document.addEventListener("DOMContentLoaded", () => {
  generarCalendario(new Date()); // Generar calendario con la fecha actual
});

