const resumenItems = document.getElementById('resumen-items');
const resumenSubtotal = document.getElementById('resumen-subtotal');
const resumenTotal = document.getElementById('resumen-total');
const btnPagar = document.getElementById('btn-pagar');
const btnPagarText = document.getElementById('btn-pagar-text');
const btnPagarLoader = document.getElementById('btn-pagar-loader');
const pagoSuccess = document.getElementById('pago-success');
const pagoError = document.getElementById('pago-error');
const radioTarjeta = document.getElementById('radio-tarjeta');
const radioReembolso = document.getElementById('radio-reembolso');
const tarjetaFields = document.getElementById('tarjeta-fields');
const reembolsoMsg = document.getElementById('reembolso-msg');
const checkTarjeta = document.getElementById('check-tarjeta');
const checkReembolso = document.getElementById('check-reembolso');

//  función para cargar los productos del carrito desde localStorage
// y los muestra en el resumen de la página de pago
// si el carrito está vacío muestra un mensaje y desactiva el botón de pagar

function cargarResumen() {
  const cart = JSON.parse(localStorage.getItem('carrito')) || [];

  // si el carrito está vacío se muestra mensjae y se desactiva el boton
  if (cart.length === 0) {
    resumenItems.innerHTML = `
      <div class="text-center py-4">
        <i class="fas fa-shopping-basket fa-3x text-muted mb-3"></i>
        <p class="text-muted">Tu carrito está vacío</p>
        <a href="tienda.php" class="btn btn-azul btn-sm">Ir a la tienda</a>
      </div>
    `;
    btnPagar.disabled = true;
    resumenSubtotal.textContent = '0.00€';
    resumenTotal.textContent = '0.00€';
    return;
  }

  let html = '';
  let subtotal = 0;

  // se contruye el html para cada producto
  cart.forEach((item) => {
    const precio = parseFloat(item.precio) || 0;
    const cantidad = parseInt(item.cantidad) || 1;
    const totalItem = precio * cantidad;
    subtotal += totalItem;

    html += `
      <div class="resumen-item">
        <div>
          <small class="fw-medium">${item.nombre}</small>
          <br />
          <small class="text-muted">${cantidad} x ${precio.toFixed(2)}€</small>
        </div>
        <span class="fw-bold">${totalItem.toFixed(2)}€</span>
      </div>
    `;
  });

  // se actualiza el documento
  resumenItems.innerHTML = html;
  resumenSubtotal.textContent = subtotal.toFixed(2) + '€';
  resumenTotal.textContent = subtotal.toFixed(2) + '€';
  btnPagar.disabled = false;
}

// función que  muestra u oculta los campos según el método de pago seleccionado
// tarjeta: muestra los campos de tarjeta
// reembolso: muestra el mensaje de reembolso

function togglePaymentMethod() {
  if (radioTarjeta.checked) {
    tarjetaFields.classList.remove('d-none');
    reembolsoMsg.classList.add('d-none');
    checkTarjeta.classList.add('has-radio-checked');
    checkReembolso.classList.remove('has-radio-checked');
  } else {
    tarjetaFields.classList.add('d-none');
    reembolsoMsg.classList.remove('d-none');
    checkTarjeta.classList.remove('has-radio-checked');
    checkReembolso.classList.add('has-radio-checked');
  }
}

// valida que todos los campos requeridos estén rellenos
// marca en rojo los que estén vacíos
// si todo es válido simula el proceso de pago

function procesarPago() {
  const form = document.getElementById('shipping-form');
  const inputs = form.querySelectorAll('input[required]');
  let valid = true;

  // comprobaciones de los campos
  inputs.forEach((input) => {
    if (!input.value.trim()) {
      input.classList.add('is-invalid'); // se añade rojo
      valid = false;
    } else {
      input.classList.remove('is-invalid'); // qse quita el rojo
    }
  });

  // si hay campos vacíos se muestra error y y se para
  if (!valid) {
    pagoError.classList.remove('d-none');
    pagoSuccess.classList.add('d-none');
    return;
  }

  // ocultar error
  pagoError.classList.add('d-none');
  btnPagar.disabled = true;
  btnPagarText.textContent = 'PROCESANDO PAGO...';
  btnPagarLoader.classList.remove('d-none');

  // simulación del proceso de carga con el temporizador
  setTimeout(() => {
    btnPagarLoader.classList.add('d-none');
    btnPagarText.textContent = '¡PAGO COMPLETADO!';
    btnPagar.classList.replace('btn-azul', 'btn-success');
    pagoSuccess.classList.remove('d-none');

    // se vacia el carrito de localStorage
    localStorage.removeItem('carrito');

    // Y se redirige al incio tras 4 segundos
    setTimeout(() => {
      window.location.href = 'index.html';
    }, 4000);
  }, 2000);
}

// eventos para cambiar método de pago
radioTarjeta.addEventListener('change', togglePaymentMethod);
radioReembolso.addEventListener('change', togglePaymentMethod);

// boton pagar
btnPagar.addEventListener('click', procesarPago);

// métodos que se inicializan al cargar la página
cargarResumen();
togglePaymentMethod();
