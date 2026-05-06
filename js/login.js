const params = new URLSearchParams(window.location.search);

// se rellena el campo email si viene de la url (registro.php)
const emailParam = params.get('email');
if (emailParam) {
  document.getElementById('email').value = emailParam;
}

// mensaje de registro exitoso
if (params.get('registro') === 'ok') {
  const aviso = document.createElement('div');
  aviso.className = 'alert alert-success text-center mb-3';
  aviso.textContent = '¡Cuenta creada correctamente! Ya puedes iniciar sesión.';
  document.querySelector('form').before(aviso);
}

// mensaje de error de credenciales
if (params.get('error') === 'credenciales') {
  const aviso = document.createElement('div');
  aviso.className = 'alert alert-danger text-center mb-3';
  aviso.textContent = 'Email o contraseña incorrectos.';
  document.querySelector('form').before(aviso);
}

// mensaje de campos vacíos
if (params.get('error') === 'campos') {
  const aviso = document.createElement('div');
  aviso.className = 'alert alert-warning text-center mb-3';
  aviso.textContent = 'Por favor rellena todos los campos.';
  document.querySelector('form').before(aviso);
}

// toggle password visibilidad
document.querySelectorAll('.toggle-password').forEach(function (button) {
  button.addEventListener('click', function () {
    const input = this.parentElement.querySelector('input');
    const icon = this.querySelector('i');
    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      input.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  });
});
