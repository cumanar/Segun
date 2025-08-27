// URL pública de tu proyecto Supabase (base URL del API)
const supabaseUrl = "https://wrrczxhzmvywrrqdwobd.supabase.co";

// Clave pública (anon key) de Supabase.
const supabaseKey = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6IndycmN6eGh6bXZ5d3JycWR3b2JkIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTMzMjIwNTAsImV4cCI6MjA2ODg5ODA1MH0.bfG7m6B6OWv7CkVUQSY6gmNu28kpyQKeA1yUPsa-f_4";

// Inicializa el cliente de Supabase usando la librería cargada en window.supabase
// createClient recibe la URL y la key y devuelve un objeto para interactuar con la BDD
const supabase = window.supabase.createClient(supabaseUrl, supabaseKey);

// Referencias DOM: botón que muestra/oculta el formulario
const btnMostrarForm = document.getElementById('btn-mostrar-form');

// Referencia DOM: la sección que contiene el formulario de agregar profesor
const formAgregar = document.getElementById('agregar-profesor');

// Referencia DOM: el formulario que captura los datos del profesor
const formProfesor = document.getElementById('form-profesor');

// Referencia DOM: el <tbody> de la tabla donde se insertan las filas de profesores
// (se asume que el elemento con id "tablaProfesores" tiene un <tbody> en su interior)
const tablaProfesores = document.getElementById('tablaProfesores').querySelector('tbody');

// Agrega un listener al botón "Agregar Profesor" para mostrar u ocultar el formulario
btnMostrarForm.addEventListener('click', () => {
  // Si el estilo inline display está en 'none' (oculto), lo mostramos
  if(formAgregar.style.display === 'none') {
    formAgregar.style.display = 'block'; // mostrar la sección del formulario
    btnMostrarForm.textContent = 'Cancelar'; // cambiar texto del botón a "Cancelar"
  } else {
    formAgregar.style.display = 'none'; // ocultar el formulario
    btnMostrarForm.textContent = 'Agregar Profesor'; // volver el texto original
  }
});

// Función para mostrar/ocultar la fila de detalles asociada a un profesor
function mostrarDetalles(boton) {
  // Desde el botón, subimos a la fila (<tr>) y luego tomamos la siguiente fila (detalle)
  const filaDetalle = boton.closest('tr').nextElementSibling;

  // Determinar si esa fila detalle ya está visible comparando style.display
  const estaVisible = filaDetalle.style.display === 'table-row';

  // Primero ocultar todas las filas de detalle (para que solo una se muestre a la vez)
  document.querySelectorAll('.fila-detalle').forEach(fila => fila.style.display = 'none');

  // Resetear todos los botones "Ver detalles" a su texto por defecto
  document.querySelectorAll('.btn-detalle').forEach(btn => btn.textContent = 'Ver detalles');

  // Si no estaba visible, mostrarla y cambiar el texto del botón que la activó
  if (!estaVisible) {
    filaDetalle.style.display = 'table-row'; // mostrar la fila detalle (diseñada como fila de tabla)
    boton.textContent = 'Ocultar detalles'; // cambiar texto del botón
  }
  // Si ya estaba visible, el código anterior la ocultó y se dejó el texto en 'Ver detalles'
}

// Función que crea y agrega las filas de la tabla (fila principal + fila detalle)
function agregarFilaTabla(prof) {
  // Crear la fila principal que mostrará el nombre y botones de acción
  const fila = document.createElement('tr');
  fila.innerHTML = `
    <td>${prof.nombre}</td>
    <td>
      <button class="btn-detalle" onclick="mostrarDetalles(this)">Ver detalles</button>
      <button class="btn-borrar" onclick="borrarProfesor(this, '${prof.id}')">Eliminar</button>
    </td>
  `;
  // Explicación:
  // - ${prof.nombre} y ${prof.id} son plantillas literales que insertan datos del objeto prof.
  // - El onclick llama a funciones globales (mostrarDetalles, borrarProfesor) pasando "this" o id.

  // Crear la fila que contendrá los detalles ampliados del profesor (oculta por defecto)
  const filaDetalle = document.createElement('tr');
  filaDetalle.classList.add('fila-detalle'); // añade clase para poder seleccionar/estilarla
  filaDetalle.style.display = "none"; // oculta inicialmente la fila detalle
  filaDetalle.innerHTML = `
    <td colspan="2">
      <strong>Nombre:</strong> ${prof.nombre}<br>
      <strong>Correo:</strong> ${prof.correo}<br>
      <strong>Asignatura:</strong> ${prof.asignatura}<br>
      <strong>Horario:</strong> ${prof.horario}<br>
      <strong>Teléfono:</strong> ${prof.telefono}
    </td>
  `;
  // Nota: usamos colspan="2" para que esta celda ocupe las dos columnas de la tabla.

  // Añadir ambas filas al <tbody> de la tabla (primero la principal, luego la de detalle)
  tablaProfesores.appendChild(fila);
  tablaProfesores.appendChild(filaDetalle);
}

// Función asíncrona que carga los profesores desde Supabase al iniciar la página
async function cargarProfesores() {
  // Consulta la tabla 'profesores', selecciona todas las columnas y ordena por 'id' ascendente
  const { data, error } = await supabase.from('profesores').select('*').order('id', { ascending: true });

  // Si hay error, lo mostramos por consola y salimos de la función
  if(error) { console.error(" Error al cargar:", error.message); return; }

  // Limpiar el tbody antes de agregar filas (evita duplicados)
  tablaProfesores.innerHTML = "";

  // Para cada registro recibido, llamamos a agregarFilaTabla para renderizarlo en la tabla
  data.forEach(p => agregarFilaTabla(p));
}
// Llamada inicial para poblar la tabla al cargar el script
cargarProfesores();

// Listener para el submit del formulario de agregar profesor
formProfesor.addEventListener('submit', async function(e) {
  e.preventDefault(); // Evita que el formulario recargue la página (comportamiento por defecto)

  // Obtener valores de los inputs por su id
  const nombre = document.getElementById('nombre').value;
  const correo = document.getElementById('correo').value;
  const asignatura = document.getElementById('asignatura').value;
  const horario = document.getElementById('horario').value;
  const telefono = document.getElementById('telefono').value;

  // Insertar un nuevo registro en la tabla 'profesores' en Supabase
  const { data, error } = await supabase
    .from('profesores')
    .insert([{ nombre, correo, asignatura, horario, telefono }])
    .select(); // .select() con return representation para obtener la fila insertada

  // Si ocurre un error al insertar, alertar al usuario y salir
  if(error) { alert(" Error al guardar: " + error.message); return; }

  // Si se insertó correctamente, data[0] contiene el objeto del profesor recién creado
  agregarFilaTabla(data[0]); // agregar dinamicamente la nueva fila a la tabla en la UI

  // Resetear el formulario (limpia los campos)
  formProfesor.reset();

  // Ocultar el formulario nuevamente y ajustar el texto del botón
  formAgregar.style.display = 'none';
  btnMostrarForm.textContent = 'Agregar Profesor';
});

// Función asíncrona para eliminar un profesor por id
async function borrarProfesor(boton, id) {
  // Llamada a Supabase para eliminar el registro donde id = provided id
  const { error } = await supabase.from('profesores').delete().eq('id', id);

  // Si hay error al eliminar, mostrar alerta y no continuar
  if(error) { alert(" Error al eliminar: " + error.message); return; }

  // Si eliminación exitosa, borrar las filas correspondientes en la tabla del DOM
  const fila = boton.closest('tr'); // fila principal del profesor
  const filaDetalle = fila.nextElementSibling; // fila detalle asociada
  fila.remove(); // eliminar la fila principal
  if(filaDetalle && filaDetalle.classList.contains('fila-detalle')) filaDetalle.remove(); // eliminar detalle si existe

  // ---------------------------
  // Reiniciar la secuencia si no hay registros
  // ---------------------------
  // Consulta el conteo exacto de filas en 'profesores'
  const { count } = await supabase.from('profesores').select('id', { count: 'exact' });

  // Si el conteo es 0 (tabla vacía), llamamos a la función RPC (Postgres) para reiniciar secuencia
  if(count === 0) {
    // Llamada a la función almacenada en la base: reset_profesores_seq()
    const { error: seqError } = await supabase.rpc('reset_profesores_seq');

    // Manejo de errores/logging
    if(seqError) console.error("Error al reiniciar secuencia:", seqError.message);
    else console.log("Secuencia reiniciada correctamente");
  }
}
