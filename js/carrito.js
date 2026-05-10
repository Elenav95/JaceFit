const cartBody = document.getElementById('cart-items-body');
const subtotalElement = document.getElementById('subtotal');
const totalElement = document.getElementById('total-final');
const cartContent = document.getElementById('cart-content');
const emptyMsg = document.getElementById('empty-cart');
const btnFinalizar = document.getElementById('btn-finalizar');

// carga los productos del carrito desde localStorage y los muestra en la tabla
//  lee el array guardado y crea una fila por cada producto

function loadCartFromStorage() {
  const storedCart = localStorage.getItem('carrito');
  if (!storedCart) return;

  const items = JSON.parse(storedCart);
  cartBody.innerHTML = '';

  items.forEach((item) => {
    const row = document.createElement('tr');
    row.className = 'cart-item';
    row.setAttribute('data-price', item.precio);
    row.dataset.nombre = item.nombre;

    row.innerHTML = `
      <td>
        <div class="d-flex align-items-center gap-3">
          <img src="${item.imagen}" class="producto-img" onerror="this.src='imagenes/entrada1.webp'">
          <div>
            <p class="mb-0 fw-bold">${item.nombre}</p>
            <small class="text-muted">${item.precio.toFixed(2)}€ / unidad</small>
          </div>
        </div>
      </td>
      <td>
        <div class="cantidad-control">
          <button class="btn-qty minus">-</button>
          <span class="qty-value">${item.cantidad}</span>
          <button class="btn-qty plus">+</button>
        </div>
      </td>
      <td><span class="item-total">${(item.precio * item.cantidad).toFixed(2)}</span>€</td>
      <td><i class="fas fa-trash-alt remove-item"></i></td>
    `;

    cartBody.appendChild(row);
  });
}

// función que recalcula y actualiza los totales del carrito
// si no hay productos muestra el mensaje de carrito vacío y resetea valores

function updateTotals() {
  let total = 0;
  const items = document.querySelectorAll('.cart-item');

  // si no hay productos mostramos mensaje y reseteamos valores
  if (items.length === 0) {
    cartContent.style.display = 'none';
    emptyMsg.style.display = 'block';
    subtotalElement.textContent = '0.00';
    totalElement.textContent = '0.00';
    return;
  }

  // para que contenido sea visible
  cartContent.style.display = '';
  emptyMsg.style.display = 'none';

  //se suma precio x cantidad de cada producto
  items.forEach((item) => {
    const price = parseFloat(item.getAttribute('data-price'));
    const qty = parseInt(item.querySelector('.qty-value').textContent);
    const itemTotal = price * qty;

    // se actualiza el total de la fila
    item.querySelector('.item-total').textContent = itemTotal.toFixed(2);
    total += itemTotal;
  });

  // se actualiza subtotal y total final
  subtotalElement.textContent = total.toFixed(2);
  totalElement.textContent = total.toFixed(2);
}

// guarda el estado actual del carrito en localStorage
// si el carrito está vacío elimina la clave para evitar productos fantasma

function guardarCarritoEnStorage() {
  const items = [];
  const rows = document.querySelectorAll('.cart-item');

  rows.forEach((row) => {
    items.push({
      nombre: row.dataset.nombre,
      precio: parseFloat(row.getAttribute('data-price')),
      cantidad: parseInt(row.querySelector('.qty-value').textContent),
      imagen: row.querySelector('.producto-img').src,
    });
  });

  // si hay items se guardan, si no se borra la clave
  if (items.length > 0) {
    localStorage.setItem('carrito', JSON.stringify(items));
  } else {
    localStorage.removeItem('carrito'); // limpieza total de fantasmas
  }
}

//  gestiona los clicks en el carrito:

cartBody.addEventListener('click', (evento) => {
  const row = evento.target.closest('.cart-item');
  if (!row) return;

  const qtySpan = row.querySelector('.qty-value');
  let currentQty = parseInt(qtySpan.textContent);

  if (evento.target.classList.contains('plus')) {
    // aumenta cantidad
    currentQty++;
    qtySpan.textContent = currentQty;
  } else if (evento.target.classList.contains('minus')) {
    // reduce cantidad solo si es mayor que 1
    if (currentQty > 1) {
      currentQty--;
      qtySpan.textContent = currentQty;
    }
  } else if (evento.target.classList.contains('remove-item')) {
    // elimina la fila del producto
    row.remove();
    // guarda y recalcula inmediatamente tras eliminar
    guardarCarritoEnStorage();
    actualizarBadgeCarrito();
    updateTotals();
    return;
  }

  // guardar y recalcular
  guardarCarritoEnStorage();
  actualizarBadgeCarrito();
  updateTotals();
});

//  vacía el carrito completo al pulsar el botón vaciar

document.getElementById('btn-vaciar')?.addEventListener('click', () => {
  if (confirm('¿Seguro que quieres vaciar el carrito?')) {
    localStorage.removeItem('carrito');
    cartBody.innerHTML = '';
    actualizarBadgeCarrito();
    updateTotals();
  }
});

//  al pulsar "Finalizar compra" redirige a la página de datos de pago
//  solo redirige si hay productos en el carrito

btnFinalizar.addEventListener('click', () => {
  const items = cartBody.querySelectorAll('.cart-item');
  if (items.length === 0) return;
  window.location.href = 'datos-pago.html';
});

// inicializa el carrito al cargar la página
loadCartFromStorage();
updateTotals();
