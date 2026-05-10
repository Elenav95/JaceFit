function toggleFavorito(event, productoId) {
  event.preventDefault();
  event.stopPropagation();

  const heart = event.currentTarget.querySelector('i');

  fetch('php/toggle-favorito.php', {
    method: 'POST',
    credentials: 'include',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ producto_id: productoId }),
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        if (data.favorito) {
          heart.className = 'fas fa-heart';
          heart.style.color = '#e74c3c';
        } else {
          heart.className = 'far fa-heart';
          heart.style.color = '';
        }
      } else if (data.error === 'no_sesion') {
        const modal = new bootstrap.Modal(document.getElementById('modal-no-sesion'));
        modal.show();
      }
    })
    .catch(err => console.error('Error:', err));
}

function openCartMenu(event) {
  // Evitamos que nos lleve a la página del producto al hacer clic en añadir
  event.preventDefault();
  event.stopPropagation();

  // Obtener datos del producto desde el botón
  const btn = event.currentTarget;
  const nombre = btn.getAttribute('data-nombre');
  const precio = parseFloat(btn.getAttribute('data-precio'));
  const imagen = btn.getAttribute('data-imagen');

  // Añadir al carrito en localStorage
  let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
  const existente = carrito.find((item) => item.nombre === nombre);

  if (existente) {
    existente.cantidad += 1;
  } else {
    carrito.push({
      nombre: nombre,
      precio: precio,
      cantidad: 1,
      imagen: imagen,
    });
  }

  localStorage.setItem('carrito', JSON.stringify(carrito));
  actualizarBadgeCarrito();

  // Mostrar el sidebar del carrito
  document.getElementById('cartSidebar').classList.add('active');
  document.getElementById('sidebarOverlay').classList.add('active');
}

function closeCartMenu() {
  document.getElementById('cartSidebar').classList.remove('active');
  document.getElementById('sidebarOverlay').classList.remove('active');
}
