// Cargar el menú al iniciar
loadMenu();

// Actualiza el badge del carrito con la cantidad total de productos
function actualizarBadgeCarrito() {
  const badge = document.getElementById('cart-badge');
  if (!badge) return;
  const carrito = JSON.parse(localStorage.getItem('carrito')) || [];
  const total = carrito.reduce((sum, item) => sum + item.cantidad, 0);
  if (total > 0) {
    badge.textContent = total > 99 ? '99+' : total;
    badge.classList.add('show');
  } else {
    badge.classList.remove('show');
  }
}

//  Verifica sesión PHP y redirige según corresponda
function checkToken() {
  fetch('/php/check_sesion.php', {
    credentials: 'include',
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.logueado) {
        window.location.href = 'perfil.html';
      } else {
        window.location.href = 'login.html';
      }
    });
}

//  Actualiza el tooltip del icono con el nombre si está logueado
function actualizarIconoUsuario() {
  fetch('/php/check_sesion.php', {
    credentials: 'include',
  })
    .then((res) => res.json())
    .then((data) => {
      const loginBtn = document.getElementById('login');
      if (!loginBtn) return;

      if (data.logueado) {
        // Añadimos el nombre como tooltip al icono
        loginBtn.setAttribute('title', `Hola, ${data.nombre}`);
      }
    });
}

// Carga el menú dinámicamente desde el archivo HTML
function loadMenu() {
  fetch('componentes/menu.html')
    .then((response) => {
      if (!response.ok) throw new Error('Error al cargar el menú');
      return response.text();
    })
    .then((html) => {
      const menuContainer = document.getElementById('menu');
      menuContainer.innerHTML = html;

      initMenuEvents();
      highlightCurrentPage();
      actualizarIconoUsuario();
      actualizarBadgeCarrito();
    })
    .catch((error) => {
      console.error('Error al cargar el menú:', error);
    });
}

//  Inicializa todos los eventos del menú
function initMenuEvents() {
  // Evento para el botón de login
  const loginBtn = document.getElementById('login');
  if (loginBtn) {
    loginBtn.addEventListener('click', checkToken);
  }

  // Evento para el menú hamburguesa
  const btnMenu = document.getElementById('btnmenu');
  if (btnMenu) {
    btnMenu.addEventListener('click', toggleMenu);
  }

  // Cerrar menú al hacer click en un enlace (móvil)
  const mobileLinks = document.querySelectorAll('.mobile-nav a');
  mobileLinks.forEach((link) => {
    link.addEventListener('click', () => {
      const menuNav = document.getElementById('menuNav');
      if (menuNav.classList.contains('show')) {
        toggleMenu();
      }
    });
  });
}

//  Resalta la página actual en el menú
function highlightCurrentPage() {
  const ruta = window.location.pathname;
  const pagina = ruta.split('/').pop() || 'index.html';

  console.log('Página actual:', pagina);

  // Mapa de páginas a IDs de elementos del menú
  const pageMap = {
    'index.html': 'inicio',
    'tienda.php': 'tienda',
    'producto.php': 'tienda',
    'clases.html': 'clases',
    'suscripcion.html': 'suscription',
    'blog.html': 'blog',
    'articulo.html': 'blog',
  };

  // Remover clase 'cambio' de todos los enlaces del menú principal
  const menuItems = document.querySelectorAll('.custom-nav-menu .nav-link');
  menuItems.forEach(item => {
    item.classList.remove('cambio');
  });

  // Aplicar clase 'cambio' al elemento correspondiente
  const targetId = pageMap[pagina];
  if (targetId) {
    const elemento = document.getElementById(targetId);
    if (elemento) {
      elemento.classList.add('cambio');
    }
  }
}

//  Alterna la visibilidad del menú hamburguesa
function toggleMenu() {
  const menuNav = document.getElementById('menuNav');
  const menuIcon = document.getElementById('menuIcon');

  if (!menuNav || !menuIcon) return;

  // Toggle de la clase 'show'
  menuNav.classList.toggle('show');

  // Cambiar el icono según el estado
  if (menuNav.classList.contains('show')) {
    menuIcon.src = 'imagenes/close_line.svg';
    menuIcon.alt = 'Cerrar menú';
  } else {
    menuIcon.src = 'imagenes/menu-Hamb.svg';
    menuIcon.alt = 'Abrir menú';
  }
}

//  Cerrar el menú móvil al hacer click fuera de él
document.addEventListener('click', (event) => {
  const menuNav = document.getElementById('menuNav');
  const btnMenu = document.getElementById('btnmenu');

  if (!menuNav || !btnMenu) return;

  // Si el menú está abierto y se hace click fuera de él
  if (menuNav.classList.contains('show') && !menuNav.contains(event.target) && !btnMenu.contains(event.target)) {
    toggleMenu();
  }
});
