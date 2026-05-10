//   Elimina un producto de favoritos al pulsar la X
//   Si no quedan favoritos muestra el mensaje de vacío

function eliminarFavorito(productoId) {
  fetch('/php/toggle-favorito.php', {
    method: 'POST',
    credentials: 'include',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ producto_id: productoId }),
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.success) {
        // Eliminamos la tarjeta del DOM
        const tarjeta = document.getElementById(`fav-${productoId}`);
        if (tarjeta) tarjeta.remove();

        // Si no quedan favoritos mostramos mensaje vacío
        const contenedor = document.getElementById('contenido-favoritos');
        if (!contenedor || contenedor.children.length === 0) {
          location.reload(); // recarga para mostrar mensaje vacío
        }
      }
    })
    .catch((err) => console.error('Error:', err));
}
