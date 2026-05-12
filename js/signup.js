// valida el formulario de registro en tiempo real campo a campo
// y comprueba todos los requisitos antes de enviar al servidor

// referencias a los campos del formulario
const nombreInput = document.getElementById('nombre');
const apellidoInput = document.getElementById('apellido');
const emailInput = document.getElementById('email');
const telefonoInput = document.getElementById('telefono');
const passwordInput = document.getElementById('password');
const confirmPasswordInput = document.getElementById('confirmPassword');
const terminosCheckbox = document.getElementById('terminos');
const form = document.querySelector('form');

// referencias a los indicadores de requisitos de la contraseña
const reqLength = document.getElementById('req-length');
const reqUppercase = document.getElementById('req-uppercase');
const reqLowercase = document.getElementById('req-lowercase');
const reqSpecial = document.getElementById('req-special');

// verifica que el nombre no está vacío
function validarNombre() {
  return nombreInput.value.trim() !== '';
}

// verifica que el apellido no está vacío
function validarApellido() {
  return apellidoInput.value.trim() !== '';
}

// verifica que el email tiene formato válido
function validarEmail() {
  const email = emailInput.value.trim();
  return email.includes('@') && email.includes('.');
}

// verifica que el teléfono tiene exactamente 9 dígitos sin espacios
function validarTelefono() {
  const telefono = telefonoInput.value.trim().replace(/\s/g, '');
  return telefono !== '' && /^\d{9}$/.test(telefono);
}

// verifica que la contraseña cumple todos los requisitos de seguridad
function validarPassword() {
  const password = passwordInput.value;
  return password.length >= 8 && /[A-Z]/.test(password) && /[a-z]/.test(password) && /[^a-zA-Z0-9]/.test(password);
}

// verifica que la confirmación coincide con la contraseña
function validarConfirmPassword() {
  return confirmPasswordInput.value === passwordInput.value && confirmPasswordInput.value !== '';
}

// verifica que el checkbox de términos está marcado
function validarTerminos() {
  return terminosCheckbox.checked;
}

// muestra el mensaje de error de un campo
function mostrarError(errorId) {
  document.getElementById(errorId).style.display = 'block';
}

// oculta el mensaje de error de un campo
function ocultarError(errorId) {
  document.getElementById(errorId).style.display = 'none';
}

// se valida el nombre al salir del campo
nombreInput.addEventListener('blur', function () {
  if (!validarNombre()) {
    mostrarError('nombre-error');
  } else {
    ocultarError('nombre-error');
  }
});

// se valida el apellido al salir del campo
apellidoInput.addEventListener('blur', function () {
  if (!validarApellido()) {
    mostrarError('apellido-error');
  } else {
    ocultarError('apellido-error');
  }
});

// se valida el email al salir del campo
emailInput.addEventListener('blur', function () {
  if (!validarEmail()) {
    mostrarError('email-error');
  } else {
    ocultarError('email-error');
  }
});

// se valida el teléfono al salir del campo
telefonoInput.addEventListener('blur', function () {
  if (!validarTelefono()) {
    mostrarError('telefono-error');
  } else {
    ocultarError('telefono-error');
  }
});

// actualiza el indicador visual de cada requisito de la contraseña
function updateRequirement(element, met) {
  const icon = element.querySelector('i');
  if (met) {
    element.classList.remove('text-muted');
    element.classList.add('text-success');
    icon.classList.remove('fa-circle');
    icon.classList.add('fa-circle-check');
  } else {
    element.classList.remove('text-success');
    element.classList.add('text-muted');
    icon.classList.remove('fa-circle-check');
    icon.classList.add('fa-circle');
  }
}

// se actualizan los indicadores de requisitos mientras se escribe la contraseña
passwordInput.addEventListener('input', function () {
  const password = passwordInput.value;
  updateRequirement(reqLength, password.length >= 8);
  updateRequirement(reqUppercase, /[A-Z]/.test(password));
  updateRequirement(reqLowercase, /[a-z]/.test(password));
  updateRequirement(reqSpecial, /[^a-zA-Z0-9]/.test(password));
});

// muestra error si las contraseñas no coinciden mientras se escribe
confirmPasswordInput.addEventListener('input', function () {
  if (!validarConfirmPassword()) {
    mostrarError('confirmPassword-error');
  } else {
    ocultarError('confirmPassword-error');
  }
});

// alterna la visibilidad de la contraseña al pulsar el icono del ojo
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

// verifica todos los campos al enviar el formulario
// si hay errores los muestra y cancela el envío
form.addEventListener('submit', function (event) {
  let errores = [];

  if (!validarNombre()) errores.push('El nombre es obligatorio');
  if (!validarApellido()) errores.push('El apellido es obligatorio');
  if (!validarEmail()) errores.push('El email debe contener @ y un punto (.)');
  if (!validarTelefono()) errores.push('El teléfono es obligatorio y debe tener 9 dígitos');
  if (!validarPassword()) errores.push('La contraseña no cumple los requisitos');
  if (!validarConfirmPassword()) errores.push('Las contraseñas no coinciden');
  if (!validarTerminos()) {
    errores.push('Debes aceptar los términos y condiciones');
    mostrarError('terminos-error');
  }

  if (errores.length > 0) {
    event.preventDefault();
    alert(errores.join('\n'));
  }
});

// se oculta el error de términos cuando el usuario marca el checkbox
terminosCheckbox.addEventListener('change', function () {
  ocultarError('terminos-error');
});
