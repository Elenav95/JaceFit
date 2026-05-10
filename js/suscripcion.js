const btns = document.querySelectorAll('.btn-suscripcion');

// se mapea el nombre del plan con su id en la BD
const planesMap = {
  Mensual: 1,
  Trimestral: 2,
  Anual: 3,
};

btns.forEach((btn) => {
  btn.addEventListener('click', () => {
    const plan = btn.getAttribute('data-plan');
    const precio = parseFloat(btn.getAttribute('data-precio'));
    const plan_id = planesMap[plan];

    // envío al PHP para guardar en BD
    fetch('php/guardar-suscripcion.php', {
      method: 'POST',
      credentials: 'include',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ plan_id }),
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.success) {
          // añadimos la suscripción al carrito en localStorage
          let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

          // eliminamos cualquier suscripción anterior del carrito
          carrito = carrito.filter((item) => !item.nombre.startsWith('Suscripción'));

          // añadimos la nueva suscripción
          carrito.push({
            nombre: `Suscripción ${plan}`,
            precio: precio,
            cantidad: 1,
            imagen: 'imagenes/suscripcion.webp',
          });

          localStorage.setItem('carrito', JSON.stringify(carrito));

          // mostramos toast de éxito
          document.getElementById('toast-message').textContent = data.message;
          const toast = new bootstrap.Toast(document.getElementById('liveToast'));
          toast.show();
        } else if (data.error === 'no_sesion') {
          const modal = new bootstrap.Modal(document.getElementById('modal-no-sesion'));
          modal.show();
        } else {
          alert(data.message || 'Error al procesar la suscripción');
        }
      })
      .catch((err) => {
        console.error('Error:', err);
        alert('Error al conectar con el servidor');
      });
  });
});
