const btns = document.querySelectorAll('.btn-suscripcion');

btns.forEach((btn) => {
  btn.addEventListener('click', () => {
    const plan = btn.getAttribute('data-plan');
    const precio = parseFloat(btn.getAttribute('data-precio'));

    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

    const existente = carrito.find((item) => item.nombre === `Suscripción ${plan}`);
    if (existente) {
      existente.cantidad += 1;
    } else {
      carrito.push({
        nombre: `Suscripción ${plan}`,
        precio: precio,
        cantidad: 1,
        imagen: 'imagenes/suscripcion.webp',
      });
    }

    localStorage.setItem('carrito', JSON.stringify(carrito));
    actualizarBadgeCarrito();

    document.getElementById('toast-message').textContent = `¡Suscripción ${plan} añadida al carrito!`;
    const toast = new bootstrap.Toast(document.getElementById('liveToast'));
    toast.show();
  });
});
