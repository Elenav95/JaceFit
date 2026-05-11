/**
 * Abre el modal de edición con los datos actuales del producto
 */
function abrirEditar(id, precio, stock) {
  document.getElementById('edit-id').value = id;
  document.getElementById('edit-precio').value = precio;
  document.getElementById('edit-stock').value = stock;

  const modal = new bootstrap.Modal(document.getElementById('modalEditar'));
  modal.show();
}

/**
 * Envía los cambios de precio y stock al PHP
 * Actualiza la fila de la tabla sin recargar la página
 */
function guardarCambios() {
  const id = document.getElementById('edit-id').value;
  const precio = document.getElementById('edit-precio').value;
  const stock = document.getElementById('edit-stock').value;

  fetch('/php/admin-actualizar-producto.php', {
    method: 'POST',
    credentials: 'include',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id, precio, stock }),
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.success) {
        // Actualizamos los valores en la tabla sin recargar
        document.getElementById(`precio-${id}`).textContent = parseFloat(precio).toFixed(2).replace('.', ',') + '€';
        document.getElementById(`stock-${id}`).textContent = stock;

        // Cerramos el modal
        bootstrap.Modal.getInstance(document.getElementById('modalEditar')).hide();

        // Mostramos mensaje de éxito
        mostrarAlerta('Producto actualizado correctamente', 'success');
      } else {
        mostrarAlerta(data.message || 'Error al actualizar', 'danger');
      }
    })
    .catch((err) => {
      console.error('Error:', err);
      mostrarAlerta('Error al conectar con el servidor', 'danger');
    });
}

/**
 * Muestra una alerta temporal en la parte superior de la página
 */
function mostrarAlerta(mensaje, tipo) {
  const alerta = document.createElement('div');
  alerta.className = `alert alert-${tipo} position-fixed top-0 start-50 translate-middle-x mt-3`;
  alerta.style.zIndex = '9999';
  alerta.textContent = mensaje;
  document.body.appendChild(alerta);

  // Se elimina automáticamente tras 3 segundos
  setTimeout(() => alerta.remove(), 3000);
}
