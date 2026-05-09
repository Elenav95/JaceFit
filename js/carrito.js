const cartBody = document.getElementById('cart-items-body');
const subtotalElement = document.getElementById('subtotal');
const totalElement = document.getElementById('total-final');
const cartContent = document.getElementById('cart-content');
const emptyMsg = document.getElementById('empty-cart');
const btnFinalizar = document.getElementById('btn-finalizar');

//  metodo para cargar los productos del carrito desde localStorage y mostrarlos
// lee el array guardado y crea una fila por cada producto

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

// metodo para recalcilar y actualizar los totales del carrito
// si no hay productos muestra el mensaje de carrito vacío

function updateTotals() {
  let total = 0;
  const items = document.querySelectorAll('.cart-item');

  // si no hay productos se muestra mensaje de carrito vacío
  if (items.length === 0) {
    cartContent.style.display = 'none';
    emptyMsg.style.display = 'block';
    return;
  }

  // se suma el precio x cantidad de cada producto
  items.forEach((item) => {
    const price = parseFloat(item.getAttribute('data-price'));
    const qty = parseInt(item.querySelector('.qty-value').textContent);
    const itemTotal = price * qty;

    // actualiza el total de esa fila
    item.querySelector('.item-total').textContent = itemTotal.toFixed(2);
    total += itemTotal;
  });

  // actualoza subtotal y total final
  subtotalElement.textContent = total.toFixed(2);
  totalElement.textContent = total.toFixed(2);
}

// guarda el estado actual del carrito en localStorage
// Lee las filas del documento y construye el array actualizado

function guardarCarritoEnStorage() {
  const items = [];

  document.querySelectorAll('.cart-item').forEach((row) => {
    items.push({
      nombre: row.dataset.nombre,
      precio: parseFloat(row.getAttribute('data-price')),
      cantidad: parseInt(row.querySelector('.qty-value').textContent),
      imagen: row.querySelector('.producto-img').src,
    });
  });

  localStorage.setItem('carrito', JSON.stringify(items));
}

// gestiona los clicks en el carrito:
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
    // eliminamos la fila del producto
    row.remove();
  }

  // se guarda y recalcula tras cualquier cambio
  guardarCarritoEnStorage();
  actualizarBadgeCarrito();
  updateTotals();
});

//  al pulsar "Finalizar compra" redirige a la página de datos de pago
//  solo redirige si hay productos en el carrito

btnFinalizar.addEventListener('click', () => {
  const items = cartBody.querySelectorAll('.cart-item');
  if (items.length === 0) return;
  window.location.href = 'datos-pago.html';
});

// se inicializa el carrito al cargar la página
loadCartFromStorage();
updateTotals();
