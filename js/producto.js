function toggleFavoritoProducto(productoId) {
  const btn = document.querySelector('.btn-favorito');
  const heart = btn.querySelector('i');
  const text = btn.querySelector('span');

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
          text.textContent = 'Quitar de favoritos';
          btn.classList.add('favorito-activo');
        } else {
          heart.className = 'far fa-heart';
          heart.style.color = '';
          text.textContent = 'Añadir a favoritos';
          btn.classList.remove('favorito-activo');
        }
      } else if (data.error === 'no_sesion') {
        const modal = new bootstrap.Modal(document.getElementById('modal-no-sesion'));
        modal.show();
      }
    })
    .catch(err => console.error('Error:', err));
}

// SELECTORES
// selecciona los elementos del selector de cantidad
const decreaseBtn = document.getElementById('decrease');
const increaseBtn = document.getElementById('increase');
const quantityInput = document.getElementById('cantidad');

// verifica que los elementos existan antes de agregar eventos
if (decreaseBtn && increaseBtn && quantityInput) {
  // Evento:  decrementar cantidad
  decreaseBtn.addEventListener('click', function () {
    let currentValue = parseInt(quantityInput.value);
    // Solo decrementa si el valor es mayor a 1
    if (currentValue > 1) {
      quantityInput.value = currentValue - 1;
    }
  });

  // Evento:incrementar cantidad
  increaseBtn.addEventListener('click', function () {
    let currentValue = parseInt(quantityInput.value);
    // Solo incrementa si el valor es menor a 99
    if (currentValue < 99) {
      quantityInput.value = currentValue + 1;
    }
  });

  // Evento: Validar cantidad al cambiar
  quantityInput.addEventListener('change', function () {
    let value = parseInt(quantityInput.value);
    // Validar que sea número válido y esté en rango 1-99
    if (isNaN(value) || value < 1) {
      quantityInput.value = 1;
    } else if (value > 99) {
      quantityInput.value = 99;
    }
  });
}

// ACORDEONES DESPLEGABLES

// Selecciona todos los headers de acordeones
const accordionHeaders = document.querySelectorAll('.accordion-header');

// Recorre cada header para agregar la funcionalidad de expandir/contraer
accordionHeaders.forEach((header) => {
  header.addEventListener('click', function () {
    // Obtiene el elemento padre
    const accordionItem = this.closest('.accordion-item');
    // Verifica si ya está activo/desplegado
    const isActive = accordionItem.classList.contains('active');

    // Obtiene el contenido del acordeón
    const content = accordionItem.querySelector('.accordion-content');

    // Alterna la clase 'active' para expandir o cerrar
    accordionItem.classList.toggle('active');

    // Si no estaba activo: expandir
    if (!isActive) {
      content.style.maxHeight = content.scrollHeight + 'px';
    } else {
      // Si estaba activo:cerrar (altura 0)
      content.style.maxHeight = null;
    }

    // Actualiza el atributo aria-expanded para accesibilidad
    this.setAttribute('aria-expanded', !isActive);
  });
});

// BOTÓN AÑADIR AL CARRITO

// Selecciona el botón de añadir al carrito
const addBtn = document.querySelector('.btn-anadir');

if (addBtn) {
  addBtn.addEventListener('click', function () {
    // Obtener datos del producto desde los atributos data del botón
    const nombre = this.getAttribute('data-nombre');
    const precio = parseFloat(this.getAttribute('data-precio'));
    const imagen = this.getAttribute('data-imagen');
    const cantidad = parseInt(document.getElementById('cantidad').value);

    // Añadir al carrito en localStorage
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    const existente = carrito.find((item) => item.nombre === nombre);

    if (existente) {
      existente.cantidad += cantidad;
    } else {
      carrito.push({
        nombre: nombre,
        precio: precio,
        cantidad: cantidad,
        imagen: imagen,
      });
    }

    localStorage.setItem('carrito', JSON.stringify(carrito));
    actualizarBadgeCarrito();

    // Cambia el texto del botón para mostrar feedback
    this.innerHTML = '<i class="fas fa-check me-2"></i>¡Añadido!';

    // Restaura el texto original después de 2 segundos
    setTimeout(() => {
      this.innerHTML = '<i class="fas fa-shopping-cart me-2"></i>Añadir al carrito';
    }, 2000);

    // Mostrar el sidebar del carrito si existe en la página
    const cartSidebar = document.getElementById('cartSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    if (cartSidebar && sidebarOverlay) {
      cartSidebar.classList.add('active');
      sidebarOverlay.classList.add('active');
    }
  });
}
