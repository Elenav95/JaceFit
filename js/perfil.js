// gestiona el panel de perfil del usuario: verifica la sesión, carga los datos,
// controla la navegación entre secciones y gestiona los formularios

// arranca todas las funciones del perfil al cargar la página
inicializarPerfil();

function inicializarPerfil() {
  verificarSesion();
  configurarNavegacion();
  configurarFormularios();
  configurarLogout();
}

// verifica si el usuario tiene sesión activa
// si no está logueado redirige al login
function verificarSesion() {
  fetch('/php/check_sesion.php', {
    credentials: 'include',
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.logueado) {
        actualizarBienvenida(data.nombre);
        cargarDatosUsuario();
      } else {
        window.location.href = 'login.html';
      }
    })
    .catch((error) => {
      console.error('Error al verificar sesión:', error);
      window.location.href = 'login.html';
    });
}

// cambia el texto de saludo con el nombre real del usuario
function actualizarBienvenida(nombre) {
  const bienvenida = document.getElementById('bienvenida');
  if (bienvenida) {
    bienvenida.textContent = `Bienvenido/a ${nombre} a tu perfil`;
  }
}

// carga los datos del usuario desde la bd y rellena el formulario
function cargarDatosUsuario() {
  mostrarSeccion('mis-datos');

  fetch('/php/obtener_datos_usuario.php', {
    credentials: 'include',
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        completarFormulario(data.usuario);
      }
    })
    .catch((error) => {
      console.error('Error al cargar datos:', error);
    });
}

// rellena los inputs del formulario con los datos recibidos del servidor
function completarFormulario(usuario) {
  const campos = {
    nombre: document.getElementById('nombre'),
    apellidos: document.getElementById('apellidos'),
    email: document.getElementById('email'),
    telefono: document.getElementById('telefono'),
    direccion: document.getElementById('direccion'),
    codigo_postal: document.getElementById('codigo_postal'),
    ciudad: document.getElementById('ciudad'),
    provincia: document.getElementById('provincia'),
  };

  // recorre el objeto y asigna cada valor a su input correspondiente
  for (const [key, elemento] of Object.entries(campos)) {
    if (elemento && usuario[key] !== undefined) {
      elemento.value = usuario[key] || '';
    }
  }
}

// configura los clicks del menú lateral para cambiar de sección
function configurarNavegacion() {
  const opciones = document.querySelectorAll('.perfil-option');

  opciones.forEach((opcion) => {
    opcion.addEventListener('click', function () {
      const seccion = this.dataset.section;
      mostrarSeccion(seccion);
      marcarOpcionActiva(this);
    });
  });
}

// muestra la sección seleccionada y oculta el resto
function mostrarSeccion(seccionId) {
  const secciones = document.querySelectorAll('.perfil-section');
  secciones.forEach((seccion) => {
    seccion.classList.remove('active');
  });

  const seccionActiva = document.getElementById(seccionId);
  if (seccionActiva) {
    seccionActiva.classList.add('active');
  }

  if (seccionId === 'pedidos') cargarPedidos();
  if (seccionId === 'suscripcion') cargarSuscripcion();
}

function marcarOpcionActiva(opcion) {
  const opciones = document.querySelectorAll('.perfil-option');
  opciones.forEach((opt) => {
    opt.classList.remove('active');
  });
  opcion.classList.add('active');
}

// cierra la sesión del usuario y redirige al login
function configurarLogout() {
  const btnCerrarSesion = document.getElementById('btn-cerrar-sesion');
  if (btnCerrarSesion) {
    btnCerrarSesion.addEventListener('click', function () {
      fetch('/php/cerrar_sesion.php', {
        method: 'POST',
        credentials: 'include',
      })
        .then(() => {
          window.location.href = 'login.html';
        })
        .catch((error) => {
          console.error('Error al cerrar sesión:', error);
          window.location.href = 'login.html';
        });
    });
  }
}

// asigna los eventos submit a cada formulario del perfil
function configurarFormularios() {
  const formDatos = document.getElementById('form-datos');
  const formDireccion = document.getElementById('form-direccion');
  const formPassword = document.getElementById('form-password');

  if (formDatos) {
    formDatos.addEventListener('submit', function (e) {
      e.preventDefault();
      guardarDatos(this);
    });
  }

  if (formDireccion) {
    formDireccion.addEventListener('submit', function (e) {
      e.preventDefault();
      guardarDireccion(this);
    });
  }

  if (formPassword) {
    formPassword.addEventListener('submit', function (e) {
      e.preventDefault();
      cambiarPassword(this);
    });
  }
}

function guardarDatos(form) {
  const formData = new FormData(form);

  fetch('/php/actualizar_datos.php', {
    method: 'POST',
    credentials: 'include',
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        mostrarToast(data.message || 'Datos guardados correctamente', 'success');
        actualizarBienvenida(formData.get('nombre'));
      } else {
        mostrarToast(data.message || 'Error al guardar los datos', 'danger');
      }
    })
    .catch((error) => {
      console.error('Error:', error);
      mostrarToast('Error al guardar los datos', 'danger');
    });
}

function guardarDireccion(form) {
  const formData = new FormData(form);

  fetch('/php/actualizar_direccion.php', {
    method: 'POST',
    credentials: 'include',
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        mostrarToast('Dirección guardada correctamente', 'success');
      } else {
        mostrarToast(data.message || 'Error al guardar la dirección', 'danger');
      }
    })
    .catch((error) => {
      console.error('Error:', error);
      mostrarToast('Error al guardar la dirección', 'danger');
    });
}

// verifica que las contraseñas coinciden antes de enviar al servidor
function cambiarPassword(form) {
  const formData = new FormData(form);
  const nueva = formData.get('password_nueva');
  const confirmar = formData.get('password_confirmar');

  if (nueva !== confirmar) {
    mostrarToast('Las contraseñas no coinciden', 'danger');
    return;
  }

  if (nueva.length < 6) {
    mostrarToast('La contraseña debe tener al menos 6 caracteres', 'danger');
    return;
  }

  fetch('/php/cambiar_password.php', {
    method: 'POST',
    credentials: 'include',
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        mostrarToast('Contraseña cambiada correctamente', 'success');
        form.reset();
      } else {
        mostrarToast(data.message || 'Error al cambiar la contraseña', 'danger');
      }
    })
    .catch((error) => {
      console.error('Error:', error);
      mostrarToast('Error al cambiar la contraseña', 'danger');
    });
}

// muestra un toast de éxito o error en la parte inferior de la pantalla
function mostrarToast(mensaje, tipo = 'success') {
  const toastElement = document.getElementById('toast-perfil');
  const toastMensaje = document.getElementById('toast-mensaje');

  if (!toastElement || !toastMensaje) return;

  toastMensaje.textContent = mensaje;
  toastElement.classList.remove('bg-success', 'bg-danger');
  toastElement.classList.add(tipo === 'success' ? 'bg-success' : 'bg-danger');

  const toast = new bootstrap.Toast(toastElement);
  toast.show();
}

// carga los pedidos del usuario desde la bd y los muestra en la sección pedidos
function cargarPedidos() {
  const listaPedidos = document.getElementById('lista-pedidos');
  if (!listaPedidos) return;

  listaPedidos.innerHTML =
    '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div></div>';

  fetch('/php/obtener_pedidos.php', {
    credentials: 'include',
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success && data.pedidos.length > 0) {
        renderizarPedidos(data.pedidos);
      } else {
        listaPedidos.innerHTML = `
          <div class="text-center text-muted py-5">
            <i class="fas fa-shopping-bag fa-3x mb-3"></i>
            <p>No tienes pedidos aún</p>
            <a href="tienda.php" class="btn btn-outline-primary">Ir a la tienda</a>
          </div>
        `;
      }
    })
    .catch((error) => {
      console.error('Error al cargar pedidos:', error);
      listaPedidos.innerHTML = '<div class="text-center text-danger py-5">Error al cargar los pedidos</div>';
    });
}

function renderizarPedidos(pedidos) {
  const listaPedidos = document.getElementById('lista-pedidos');
  if (!listaPedidos) return;

  let html = '<div class="row g-3">';

  pedidos.forEach((pedido) => {
    const fecha = new Date(pedido.fecha).toLocaleDateString('es-ES');
    const estadoClass = pedido.estado === 'entregado' ? 'bg-success' : 'bg-warning';

    html += `
      <div class="col-12">
        <div class="pedido-card">
          <div class="row align-items-center">
            <div class="col-md-3">
              <strong>Pedido #${pedido.id}</strong>
            </div>
            <div class="col-md-3">
              <small class="text-muted">${fecha}</small>
            </div>
            <div class="col-md-3">
              <span class="badge ${estadoClass}">${pedido.estado}</span>
            </div>
            <div class="col-md-3 text-md-end">
              <strong>${parseFloat(pedido.total).toFixed(2)}€</strong>
            </div>
          </div>
        </div>
      </div>
    `;
  });

  html += '</div>';
  listaPedidos.innerHTML = html;
}

// carga la suscripción activa del usuario y muestra el plan contratado
function cargarSuscripcion() {
  const infoSuscripcion = document.getElementById('info-suscripcion');
  if (!infoSuscripcion) return;

  fetch('/php/obtener-suscripcion.php', {
    credentials: 'include',
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.success && data.plan) {
        // se convierten las características separadas por | en lista html
        const caracteristicas = data.plan.caracteristicas
          .split('|')
          .map((c) => `<li>${c.trim()}</li>`)
          .join('');

        infoSuscripcion.innerHTML = `
          <div class="text-center mb-4">
            <span class="badge bg-success fs-6 px-4 py-2">Plan ${data.plan.nombre} activo</span>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <p class="text-muted mb-1">Plan actual</p>
              <h4>${data.plan.nombre}</h4>
            </div>
            <div class="col-md-6">
              <p class="text-muted mb-1">Precio</p>
              <h4>${parseFloat(data.plan.precio).toFixed(2)}€</h4>
            </div>
          </div>
          <hr>
          <h5 class="mb-3">Incluye:</h5>
          <ul class="list-unstyled">${caracteristicas}</ul>
          <div class="mt-4">
            <a href="suscripcion.html" class="btn btn-outline-primary">Cambiar plan</a>
          </div>
        `;
      } else {
        infoSuscripcion.innerHTML = `
          <div class="text-center text-muted py-5">
            <i class="fas fa-crown fa-3x mb-3"></i>
            <p>No tienes ningún plan activo</p>
            <a href="suscripcion.html" class="btn btn-primary">Ver planes</a>
          </div>
        `;
      }
    })
    .catch((err) => {
      console.error('Error:', err);
      infoSuscripcion.innerHTML = '<div class="text-center text-danger py-5">Error al cargar la suscripción</div>';
    });
}
