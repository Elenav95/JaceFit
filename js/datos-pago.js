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

// rellena automáticamente los campos de envío con los datos del perfil del usuario
fetch('/php/obtener_datos_usuario.php', {
  credentials: 'include',
})
  .then((res) => res.json())
  .then((data) => {
    if (data.success && data.usuario) {
      const u = data.usuario;

      // rellenamos cada campo si tiene valor en el perfil
      if (u.direccion) document.getElementById('direccion').value = u.direccion;
      if (u.codigo_postal) document.getElementById('cp').value = u.codigo_postal;
      if (u.ciudad) document.getElementById('ciudad').value = u.ciudad;
      if (u.provincia) document.getElementById('provincia').value = u.provincia;
      if (u.telefono) document.getElementById('telefono').value = u.telefono;
    }
  })
  .catch((err) => console.error('Error al cargar datos del perfil:', err));

//  función para cargar los productos del carrito desde localStorage
// y los muestra en el resumen de la página de pago
// si el carrito está vacío muestra un mensaje y desactiva el botón de pagar

function cargarResumen() {
  const cart = JSON.parse(localStorage.getItem('carrito')) || [];

  // si el carrito está vacío se muestra mensaje y se desactiva el botón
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

  // se construye el html para cada producto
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

// función que muestra u oculta los campos según el método de pago seleccionado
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

// guarda el pedido en la base de datos antes de confirmar el pago
// recoge el total del carrito y la dirección del formulario
// si el usuario no está logueado no guarda el pedido pero completa el flujo igualmente

function guardarPedido(total, direccion) {
  return fetch('/php/guardar-pedido.php', {
    method: 'POST',
    credentials: 'include',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ total, direccion }),
  })
    .then((res) => res.json())
    .catch((err) => {
      console.error('Error al guardar el pedido:', err);
      return { success: false };
    });
}

// valida que todos los campos requeridos estén rellenos
// marca en rojo los que estén vacíos
// si todo es válido guarda el pedido en BD y simula el proceso de pago

function procesarPago() {
  const form = document.getElementById('shipping-form');
  const inputs = form.querySelectorAll('input[required]');
  let valid = true;

  // verifica los campos de dirección obligatorios
  inputs.forEach((input) => {
    if (!input.value.trim()) {
      input.classList.add('is-invalid');
      valid = false;
    } else {
      input.classList.remove('is-invalid');
    }
  });

  // verifica los campos de tarjeta si está seleccionado ese método de pago
  if (radioTarjeta.checked) {
    const cardNumber = document.getElementById('card-number');
    const cardMonth = document.getElementById('card-month');
    const cardYear = document.getElementById('card-year');
    const cardCvv = document.getElementById('card-cvv');

    if (!cardNumber.value.trim()) {
      cardNumber.classList.add('is-invalid');
      valid = false;
    } else cardNumber.classList.remove('is-invalid');

    if (!cardMonth.value.trim()) {
      cardMonth.classList.add('is-invalid');
      valid = false;
    } else cardMonth.classList.remove('is-invalid');

    if (!cardYear.value.trim()) {
      cardYear.classList.add('is-invalid');
      valid = false;
    } else cardYear.classList.remove('is-invalid');

    if (!cardCvv.value.trim()) {
      cardCvv.classList.add('is-invalid');
      valid = false;
    } else cardCvv.classList.remove('is-invalid');
  }

  // si hay campos vacíos se muestra error y se para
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

  // recoge el total eliminando el símbolo € para convertirlo a número
  const total = parseFloat(resumenTotal.textContent.replace('€', '').replace(',', '.')) || 0;

  // recoge la dirección del formulario
  const direccion = document.getElementById('direccion')?.value || '';

  // guarda el pedido en la bd antes de simular el pago
  guardarPedido(total, direccion).then(() => {
    setTimeout(() => {
      btnPagarLoader.classList.add('d-none');
      btnPagarText.textContent = '¡PAGO COMPLETADO!';
      btnPagar.classList.replace('btn-azul', 'btn-success');
      pagoSuccess.classList.remove('d-none');

      // vacía el carrito de localStorage
      localStorage.removeItem('carrito');

      // redirige al inicio tras 4 segundos
      setTimeout(() => {
        window.location.href = 'index.html';
      }, 4000);
    }, 2000);
  });
}

// eventos para cambiar método de pago
radioTarjeta.addEventListener('change', togglePaymentMethod);
radioReembolso.addEventListener('change', togglePaymentMethod);

// botón pagar
btnPagar.addEventListener('click', procesarPago);

// métodos que se inicializan al cargar la página
cargarResumen();
togglePaymentMethod();
