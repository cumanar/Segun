// URL de tu proyecto Supabase
const supabaseUrl = "https://wrrczxhzmvywrrqdwobd.supabase.co";

// Clave pública anon de Supabase (NO usar service_role en frontend)
const supabaseKey = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6IndycmN6eGh6bXZ5d3JycWR3b2JkIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTMzMjIwNTAsImV4cCI6MjA2ODg5ODA1MH0.bfG7m6B6OWv7CkVUQSY6gmNu28kpyQKeA1yUPsa-f_4";

// Inicializar cliente Supabase con URL y clave
const supabase = window.supabase.createClient(supabaseUrl, supabaseKey);

// Referencias a elementos HTML
const contenedor = document.getElementById('contenedor-cursos'); // contenedor principal donde se mostrarán los cursos
const filtroSelect = document.getElementById('filtro-select');   // selector de filtro de cursos
const buscadorInput = document.getElementById('buscador');       // input de búsqueda por nombre
const ordenarSelect = document.getElementById('ordenar');        // selector de orden alfabético
const btnAgregar = document.getElementById('btn-agregar');       // botón para añadir curso

// Función para agregar un curso al DOM
function agregarFilaCurso(curso){
  const divCurso = document.createElement('div'); // Crear un div contenedor para el curso
  divCurso.className = 'curso';                   // Asignar clase CSS para estilo
  divCurso.dataset.id = curso.id;                 // Guardar el id del curso como atributo data-id

  // Definir el HTML interno del curso
  divCurso.innerHTML = `
    <div class="cabecera">${curso.nombre}</div> 
    <div class="info-curso">${curso.detalles || 'PRIMER CUATRIMESTRE · 2025'}</div>
    <div class="semanas">${[...Array(15).keys()].map(n=>`<div class="semana">${n+1}</div>`).join('')}</div>
    <button class="boton-eliminar">Eliminar</button>
  `;

  contenedor.appendChild(divCurso); // Añadir el curso al contenedor principal

  // Agregar listener al botón de eliminar
  divCurso.querySelector('.boton-eliminar').addEventListener('click', () => {
    eliminarCurso(curso.id, divCurso); // Llama a la función eliminarCurso con id y div del curso
  });

  // Agregar curso al filtro si aún no existe
  const yaExiste = Array.from(filtroSelect.options)
    .some(opt => opt.value.toLowerCase() === curso.nombre.toLowerCase());
  if(!yaExiste){
    const opcion = document.createElement('option');
    opcion.value = curso.nombre;
    opcion.textContent = curso.nombre;
    filtroSelect.appendChild(opcion); // Añadir opción al select
  }

  ordenarCursos(); // Ordenar los cursos en la vista
}

// Función para cargar cursos desde Supabase
async function cargarCursos(){
  const { data, error } = await supabase
    .from('cursos')
    .select('*')
    .order('id', {ascending:true}); // Ordenar por id ascendente

  if(error){ console.error('Error al cargar cursos:', error.message); return;}

  contenedor.innerHTML = ''; // Limpiar contenedor antes de mostrar
  data.forEach(c => agregarFilaCurso(c)); // Agregar cada curso al DOM
}
cargarCursos(); // Llamar función al cargar la página

// Función para agregar un nuevo curso mediante prompt
async function agregarCurso(){
  const nombreCurso = prompt("Escribe el nombre del nuevo curso:");
  if(!nombreCurso || nombreCurso.trim()===''){ 
    alert("Nombre inválido."); 
    return;
  }

  const { data, error } = await supabase
    .from('cursos')
    .insert([{nombre:nombreCurso}])
    .select()
    .single(); // Retorna el registro insertado

  if(error){ console.error('Error al guardar curso:', error.message); return;}
  agregarFilaCurso(data); // Mostrar curso en la página
}

// Función para eliminar un curso
async function eliminarCurso(id, cursoDiv) {
  const { error } = await supabase
    .from("cursos")
    .delete()
    .eq("id", id); // Borrar el curso por id
  if (error) { console.error(error.message); return; }

  if(cursoDiv) cursoDiv.remove(); // Eliminar del DOM

  // Verificar si ya no quedan cursos
  const { data } = await supabase.from("cursos").select("id");
  if(data.length === 0){
    await resetSecuenciaCursos(); // Reiniciar la secuencia de IDs
  }

  filtrarCursos(); // Aplicar filtros
  ordenarCursos(); // Reordenar
}

// Función para reiniciar la secuencia de IDs en Supabase
async function resetSecuenciaCursos() {
  const { error } = await supabase.rpc("reset_cursos_seq"); // Ejecuta función remota
  if(error){ console.error("Error al reiniciar secuencia:", error.message);}
  else{ console.log("Secuencia reiniciada correctamente"); }
}

// Función para filtrar cursos según select y buscador
function filtrarCursos(){
  const filtro = filtroSelect.value.toLowerCase(); // Valor del filtro
  const buscador = buscadorInput.value.toLowerCase(); // Valor del input buscador
  document.querySelectorAll('.curso').forEach(curso => {
    const nombre = curso.querySelector('.cabecera').textContent.toLowerCase();
    const mostrar = (filtro==='todos' || nombre.includes(filtro)) && nombre.includes(buscador);
    curso.style.display = mostrar ? 'block' : 'none';
  });
}

// Función para ordenar cursos alfabéticamente
function ordenarCursos(){
  const orden = ordenarSelect.value; // Obtener orden 'asc' o 'desc'
  const cursos = Array.from(contenedor.querySelectorAll('.curso')); // Convertir NodeList a array
  cursos.sort((a,b)=>{
    const aNombre = a.querySelector('.cabecera').textContent.toLowerCase();
    const bNombre = b.querySelector('.cabecera').textContent.toLowerCase();
    return orden==='asc' ? aNombre.localeCompare(bNombre) : bNombre.localeCompare(aNombre);
  });
  cursos.forEach(c => contenedor.appendChild(c)); // Reinsertar en DOM en nuevo orden
}

// Eventos para filtros, buscador, orden y agregar curso
filtroSelect.addEventListener('change', filtrarCursos);
buscadorInput.addEventListener('input', filtrarCursos);
ordenarSelect.addEventListener('change', ordenarCursos);
btnAgregar.addEventListener('click', agregarCurso);
