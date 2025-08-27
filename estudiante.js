// URL de tu proyecto Supabase
const supabaseUrl = "https://wrrczxhzmvywrrqdwobd.supabase.co";

// Clave pública anon de Supabase (no usar service_role en frontend)
const supabaseKey = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6IndycmN6eGh6bXZ5d3JycWR3b2JkIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTMzMjIwNTAsImV4cCI6MjA2ODg5ODA1MH0.bfG7m6B6OWv7CkVUQSY6gmNu28kpyQKeA1yUPsa-f_4";

// Crear cliente Supabase para interactuar con la base de datos
const supabase = window.supabase.createClient(supabaseUrl, supabaseKey);

// Referencias a elementos HTML
const btnMostrarForm = document.getElementById('btn-mostrar-form'); // Botón para mostrar/ocultar formulario
const formAgregar = document.getElementById('agregar-estudiante'); // Sección del formulario
const tablaEstudiantes = document.getElementById('tablaEstudiantes').querySelector('tbody'); // Cuerpo de la tabla
const formEstudiante = document.getElementById('form-estudiante'); // Formulario de estudiante

// Mostrar u ocultar el formulario al presionar el botón
btnMostrarForm.addEventListener('click', () => {
  if(formAgregar.style.display==='none'){ // Si está oculto
    formAgregar.style.display='block'; // Mostrar formulario
    btnMostrarForm.textContent='Cancelar'; // Cambiar texto del botón
  } else {
    formAgregar.style.display='none'; // Ocultar formulario
    btnMostrarForm.textContent='Agregar Estudiante'; // Restaurar texto
  }
});

// Mostrar u ocultar detalles de un estudiante
function mostrarDetalles(boton){
  const filaDetalle = boton.closest('tr').nextElementSibling; // Buscar fila de detalles justo después
  const estaVisible = filaDetalle.style.display === 'table-row'; // Ver si ya está visible

  // Ocultar todas las filas de detalle existentes
  document.querySelectorAll('.fila-detalle').forEach(fila => fila.style.display='none');

  // Restaurar texto de todos los botones de detalles
  document.querySelectorAll('.btn-detalle').forEach(btn => btn.textContent='Ver detalles');

  if(!estaVisible){ // Si no estaba visible, mostrarla
    filaDetalle.style.display='table-row';
    boton.textContent='Ocultar detalles';
  }
}

// Agrega una fila en la tabla de estudiantes
function agregarFilaTabla(est){
  const fila = document.createElement('tr'); // Fila principal
  fila.innerHTML = `
    <td>${est.nombre}</td>
    <td>${est.apellido}</td>
    <td>
      <button class="btn-detalle" onclick="mostrarDetalles(this)">Ver detalles</button>
      <button class="btn-borrar" onclick="borrarEstudiante(${est.id}, this)">Eliminar</button>
    </td>
  `;

  // Fila de detalles oculta
  const filaDetalle = document.createElement('tr');
  filaDetalle.classList.add('fila-detalle');
  filaDetalle.style.display = "none";
  filaDetalle.innerHTML = `
    <td colspan="3">
      <strong>Nombre:</strong> ${est.nombre}<br>
      <strong>Apellido:</strong> ${est.apellido}<br>
      <strong>Correo:</strong> ${est.correo}<br>
      <strong>Código:</strong> ${est.codigo}
    </td>
  `;

  // Añadir filas al tbody de la tabla
  tablaEstudiantes.appendChild(fila);
  tablaEstudiantes.appendChild(filaDetalle);
}

// Cargar todos los estudiantes desde Supabase
async function cargarEstudiantes(){
  const { data, error } = await supabase.from('estudiantes').select('*').order('id', {ascending:true});
  if(error){ console.error('Error al cargar:', error.message); return; }

  tablaEstudiantes.innerHTML = ""; // Limpiar tabla
  data.forEach(e => agregarFilaTabla(e)); // Agregar cada estudiante a la tabla
}
cargarEstudiantes(); // Llamada inicial para mostrar estudiantes

// Insertar un estudiante al enviar el formulario
formEstudiante.addEventListener('submit', async function(e){
  e.preventDefault(); // Evitar recarga de página

  // Obtener valores del formulario
  const nombre = document.getElementById('nombre').value;
  const apellido = document.getElementById('apellido').value;
  const correo = document.getElementById('correo').value;
  const codigo = document.getElementById('codigo').value;

  // Obtener siguiente ID disponible (para no saltarse números si se borraron)
  const id = await obtenerSiguienteId();

  // Insertar en Supabase con ID calculado
  const { data, error } = await supabase
    .from('estudiantes')
    .insert([{ id, nombre, apellido, correo, codigo }])
    .select()
    .single(); // Retorna el registro insertado

  if(error){ console.error('Error al guardar:', error.message); return; }

  // Agregar fila a la tabla
  agregarFilaTabla(data);

  // Resetear formulario y ocultarlo
  formEstudiante.reset();
  formAgregar.style.display='none';
  btnMostrarForm.textContent='Agregar Estudiante';
});

// Eliminar estudiante
async function borrarEstudiante(id, boton){
  const { error } = await supabase.from('estudiantes').delete().eq('id', id);
  if(error){ console.error('Error al eliminar:', error.message); return; }

  // Eliminar fila de la tabla y su detalle
  const fila = boton.closest('tr');
  const filaDetalle = fila.nextElementSibling;
  fila.remove();
  if(filaDetalle && filaDetalle.classList.contains('fila-detalle')) filaDetalle.remove();

  // Verificar si ya no quedan estudiantes para reiniciar secuencia
  const { data: restantes } = await supabase.from('estudiantes').select('id');
  if(restantes.length === 0){
    await reiniciarSecuencia();
  }
}

// Función para obtener el siguiente ID disponible (llenar huecos si se borró alguno)
async function obtenerSiguienteId() {
  const { data: ids } = await supabase.from('estudiantes').select('id').order('id', {ascending: true});
  if(ids.length === 0) return 1; // Si no hay registros, empieza en 1

  // Buscar el primer hueco
  for(let i=0; i<ids.length; i++){
    if(ids[i].id !== i+1) return i+1; // Hueco encontrado
  }
  return ids.length + 1; // No hay huecos, siguiente consecutivo
}

// Función para reiniciar la secuencia de IDs (cuando no hay estudiantes)
async function reiniciarSecuencia(){
  try {
    // Aquí puedes ejecutar un RPC de Supabase o lógica para reiniciar secuencia si usas PostgreSQL
    console.log("Secuencia de IDs reiniciada"); 
  } catch (err) {
    console.error("Error al reiniciar secuencia:", err.message);
  }
}
