<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Formulario Bootstrap - Universidad Central</title>
  <link rel="stylesheet" href="estilos.css" />
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Estilos personalizados -->
   <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2">
</head>

<style>
   {
    background-image: url("https://www.dlrgroup.com/media/2023/01/24_21104_10_N16_weblg-1536x864.jpg");
    background-size: cover;            
    background-repeat: no-repeat;       
    background-position: center center; 
  }
</style>

<!-- Encabezado principal -->
<header class="text-center py-4">
  <h1 class="text-center">UNIVERSIDAD CENTRAL</h1>
</header>

<!-- Contenedor principal del formulario -->
<main class="container md-5 my-5">
  <section class="text-center p-4 shadow rounded">
    <h2 class="mb-4 text-center">Registro de Usuario</h2>
    <form>
      <div class="form-row">
        <!-- Campo para ingresar el usuario -->
        <div class="form-group col-md-4">
          <label for="usuario">Usuario</label>
          <input type="text" class="form-control" id="usuario" placeholder="Ingrese su usuario" required>
        </div>

        <!-- Campo para ingresar el correo electrónico -->
        <div class="form-group col-md-4">
          <label for="correo">Correo electrónico</label>
          <input type="email" class="form-control" id="correo" placeholder="ejemplo@correo.com" required>
        </div>

        <!-- Campo para ingresar la contraseña -->
        <div class="form-group col-md-4">
          <label for="contraseña">Contraseña</label>
          <input type="password" class="form-control" id="contraseña" placeholder="Ingrese su contraseña" required>
        </div>
      </div>

      <!-- Botón para enviar el formulario -->
      <div class="text-center mt-4">
        <button type="submit" class="btn btn-primary">Acceder</button>
      </div>

      <script>
        // Valores válidos para autenticar al usuario
        const usuariovalido = "Carlos";
        const correovalido = "Carlos@gmail.com";
        const contraseñavalida = "12345";

        // Función que se ejecuta al enviar el formulario para validar los datos
        function autenticar(event) {
          event.preventDefault(); // Evita que el formulario se envíe y recargue la página

          // Obtener valores ingresados en el formulario
          const usuario = document.getElementById("usuario").value;
          const correo = document.getElementById("correo").value;
          const contraseña = document.getElementById("contraseña").value;

          // Comparar los datos ingresados con los datos válidos definidos
          if (usuario === usuariovalido && correo === correovalido && contraseña === contraseñavalida) {
            // Si los datos coinciden, redirigir al usuario a la página principal
            window.location.href = "index.php";
          } else {
            // Si alguno es incorrecto, mostrar alerta de error
            alert("Usuario, correo o contraseña incorrectos");
          }
        }

        // Al cargar la página, enfoca el cursor en el campo usuario
        window.onload = () => {
          document.getElementById("usuario").focus();
        };

        // Asignar la función autenticar al evento submit del formulario
        document.querySelector("form").addEventListener("submit", autenticar);
      </script>

      <!-- Pie de página con información de contacto -->
      <footer class="text-center mt-5 mb-3 text-muted">
        <p>&copy; 2025 Universidad Central</p>
        <p>Correo: <a href="mailto:info@uc.ac.cr">info@uc.ac.cr</a></p>
      </footer>

    </form>
  </section>
</main>
