const nombreInput = document.getElementById('nombre');
const apellidoInput = document.getElementById('apellido');
const emailInput = document.getElementById('email');
const telefonoInput = document.getElementById('telefono');
const passwordInput = document.getElementById('password');
const confirmPasswordInput = document.getElementById('confirmPassword');
const terminosCheckbox = document.getElementById('terminos');
const form = document.querySelector('form');

const reqLength = document.getElementById('req-length');
const reqUppercase = document.getElementById('req-uppercase');
const reqLowercase = document.getElementById('req-lowercase');
const reqSpecial = document.getElementById('req-special');

function validarNombre() {
  const nombre = nombreInput.value.trim();
  return nombre !== '';
}

function validarApellido() {
  const apellido = apellidoInput.value.trim();
  return apellido !== '';
}

function validarEmail() {
  const email = emailInput.value.trim();
  return email.includes('@') && email.includes('.');
}

function validarTelefono() {
  const telefono = telefonoInput.value.trim().replace(/\s/g, '');
  return telefono !== '' && /^\d{9}$/.test(telefono);
}

function validarPassword() {
  const password = passwordInput.value;
  return password.length >= 8 && /[A-Z]/.test(password) && /[a-z]/.test(password) && /[^a-zA-Z0-9]/.test(password);
}

function validarConfirmPassword() {
  return confirmPasswordInput.value === passwordInput.value && confirmPasswordInput.value !== '';
}

function validarTerminos() {
  return terminosCheckbox.checked;
}

function mostrarError(errorId) {
  document.getElementById(errorId).style.display = 'block';
}

function ocultarError(errorId) {
  document.getElementById(errorId).style.display = 'none';
}

nombreInput.addEventListener('blur', function () {
  if (!validarNombre()) {
    mostrarError('nombre-error');
  } else {
    ocultarError('nombre-error');
  }
});

apellidoInput.addEventListener('blur', function () {
  if (!validarApellido()) {
    mostrarError('apellido-error');
  } else {
    ocultarError('apellido-error');
  }
});

emailInput.addEventListener('blur', function () {
  if (!validarEmail()) {
    mostrarError('email-error');
  } else {
    ocultarError('email-error');
  }
});

telefonoInput.addEventListener('blur', function () {
  if (!validarTelefono()) {
    mostrarError('telefono-error');
  } else {
    ocultarError('telefono-error');
  }
});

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

passwordInput.addEventListener('input', function () {
  const password = passwordInput.value;
  updateRequirement(reqLength, password.length >= 8);
  updateRequirement(reqUppercase, /[A-Z]/.test(password));
  updateRequirement(reqLowercase, /[a-z]/.test(password));
  updateRequirement(reqSpecial, /[^a-zA-Z0-9]/.test(password));
});

confirmPasswordInput.addEventListener('input', function () {
  if (!validarConfirmPassword()) {
    mostrarError('confirmPassword-error');
  } else {
    ocultarError('confirmPassword-error');
  }
});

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

terminosCheckbox.addEventListener('change', function () {
  ocultarError('terminos-error');
});
