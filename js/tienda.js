// gestiona los favoritos y el carrito de la tienda
// permite marcar productos como favoritos y añadirlos al carrito

// alterna el estado de favorito de un producto
// si no hay sesión muestra el modal de login
function toggleFavorito(event, productoId) {
  event.preventDefault();
  event.stopPropagation();

  const heart = event.currentTarget.querySelector('i');

  // envía el id del producto al servidor para añadir o quitar de favoritos
  fetch('php/toggle-favorito.php', {
    method: 'POST',
    credentials: 'include',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ producto_id: productoId }),
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.success) {
        if (data.favorito) {
          // se muestra el corazón relleno al añadir a favoritos
          heart.className = 'fas fa-heart';
          heart.style.color = '#e74c3c';
        } else {
          // muestra el corazón vacío al quitar de favoritos
          heart.className = 'far fa-heart';
          heart.style.color = '';
        }
      } else if (data.error === 'no_sesion') {
        // se muestra modal avisando que hay que iniciar sesión
        const modal = new bootstrap.Modal(document.getElementById('modal-no-sesion'));
        modal.show();
      }
    })
    .catch((err) => console.error('Error:', err));
}

// añade un producto al carrito y muestra el sidebar de confirmación
function openCartMenu(event) {
  event.preventDefault();
  event.stopPropagation();

  // obtiene los datos del producto desde los atributos del botón
  const btn = event.currentTarget;
  const nombre = btn.getAttribute('data-nombre');
  const precio = parseFloat(btn.getAttribute('data-precio'));
  const imagen = btn.getAttribute('data-imagen');

  // obtiene el carrito actual o crea uno vacío
  let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

  // si el producto ya existe aumenta la cantidad, si no lo añade
  const existente = carrito.find((item) => item.nombre === nombre);
  if (existente) {
    existente.cantidad += 1;
  } else {
    carrito.push({ nombre, precio, cantidad: 1, imagen });
  }

  localStorage.setItem('carrito', JSON.stringify(carrito));
  actualizarBadgeCarrito();

  // muestra el sidebar de confirmación
  document.getElementById('cartSidebar').classList.add('active');
  document.getElementById('sidebarOverlay').classList.add('active');
}

// cierra el sidebar del carrito
function cerrarCartMenu() {
  document.getElementById('cartSidebar').classList.remove('active');
  document.getElementById('sidebarOverlay').classList.remove('active');
}
