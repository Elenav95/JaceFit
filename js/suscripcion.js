// gestiona la contratación de planes de suscripción
// guarda el plan en la bd y lo añade al carrito en localStorage

// selecciona todos los botones de suscripción de la página
const btns = document.querySelectorAll('.btn-suscripcion');

// mapea el nombre del plan con su id en la bd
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

    // envía el plan seleccionado al servidor para guardarlo en la bd
    fetch('php/guardar-suscripcion.php', {
      method: 'POST',
      credentials: 'include',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ plan_id }),
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.success) {
          // obtiene el carrito actual o crea uno vacío
          let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

          // elimina cualquier suscripción anterior para evitar duplicados
          carrito = carrito.filter((item) => !item.nombre.startsWith('Suscripción'));

          // añade la nueva suscripción al carrito
          carrito.push({
            nombre: `Suscripción ${plan}`,
            precio: precio,
            cantidad: 1,
            imagen: 'imagenes/suscripcion.webp',
          });

          localStorage.setItem('carrito', JSON.stringify(carrito));

          // muestra toast de confirmación al usuario
          document.getElementById('toast-message').textContent = data.message;
          const toast = new bootstrap.Toast(document.getElementById('liveToast'));
          toast.show();
        } else if (data.error === 'no_sesion') {
          // muestra modal avisando que hay que iniciar sesión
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
