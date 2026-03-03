// Cargar el menú al iniciar
loadMenu();

/**
 * verifica si hay un token válido y redirige según corresponda
 */
function checkToken() {
  if (isTokenValid()) {
    window.location.href = 'userpage.html';
  } else {
    window.location.href = 'login.html';
  }
}

/**
 * Carga el menú dinámicamente desde el archivo HTML
 */
function loadMenu() {
  fetch('componentes/menu.html')
    .then((response) => {
      if (!response.ok) {
        throw new Error('Error al cargar el menú');
      }
      return response.text();
    })
    .then((html) => {
      // Insertar el HTML del menú
      const menuContainer = document.getElementById('menu');
      menuContainer.innerHTML = html;

      // Inicializar eventos después de cargar el menú
      initMenuEvents();

      // Resaltar la página actual
      highlightCurrentPage();
    })
    .catch((error) => {
      console.error('Error al cargar el menú:', error);
    });
}

/**
 * Inicializa todos los eventos del menú
 */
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

/**
 * Resalta la página actual en el menú
 */
function highlightCurrentPage() {
  // Obtener la ruta actual
  const ruta = window.location.pathname;
  const pagina = ruta.split('/').pop() || 'inicio.html';

  console.log('Página actual:', pagina);

  // Objeto de mapeo de páginas a IDs de menú
  const pageMap = {
    'inicio.html': ['inicio', 'inicio-mobile'],
    'blog.html': ['blog', 'blog-mobile'],
  };

  // Aplicar clase 'cambio' al elemento correspondiente
  if (pageMap[pagina]) {
    pageMap[pagina].forEach((id) => {
      const elemento = document.getElementById(id);
      if (elemento) {
        elemento.classList.add('cambio');
      }
    });
  }
}

/**
 * Alterna la visibilidad del menú hamburguesa
 */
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

/**
 * Cerrar el menú móvil al hacer click fuera de él
 */
document.addEventListener('click', (event) => {
  const menuNav = document.getElementById('menuNav');
  const btnMenu = document.getElementById('btnmenu');

  if (!menuNav || !btnMenu) return;

  // Si el menú está abierto y se hace click fuera de él
  if (menuNav.classList.contains('show') && !menuNav.contains(event.target) && !btnMenu.contains(event.target)) {
    toggleMenu();
  }
});
