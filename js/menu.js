loadMenu();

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

function actualizarIconoUsuario() {
  fetch('/php/check_sesion.php', {
    credentials: 'include',
  })
    .then((res) => res.json())
    .then((data) => {
      const loginBtn = document.getElementById('login');
      if (!loginBtn) return;
      if (data.logueado) {
        loginBtn.setAttribute('title', `Hola, ${data.nombre}`);
      }
    });
}

function loadMenu() {
  fetch('componentes/menu.html')
    .then((response) => {
      if (!response.ok) throw new Error('Error al cargar el menú');
      return response.text();
    })
    .then((html) => {
      const menuContainer = document.getElementById('menu');
      menuContainer.innerHTML = html;
      initMenu();
      highlightCurrentPage();
      actualizarIconoUsuario();
      actualizarBadgeCarrito();
    })
    .catch((error) => {
      console.error('Error al cargar el menú:', error);
    });
}

function initMenu() {
  const loginBtn = document.getElementById('login');
  if (loginBtn) {
    loginBtn.addEventListener('click', checkToken);
  }

  const navbarContent = document.getElementById('navbarContent');
  const menuIcon = document.getElementById('menuIcon');
  if (navbarContent && menuIcon) {
    navbarContent.addEventListener('shown.bs.collapse', () => {
      menuIcon.src = 'iconos/close-line.svg';
      menuIcon.alt = 'Cerrar menú';
    });
    navbarContent.addEventListener('hidden.bs.collapse', () => {
      menuIcon.src = 'iconos/menu-hamb.svg';
      menuIcon.alt = 'Abrir menú';
    });

    const navLinks = navbarContent.querySelectorAll('.nav-link');
    navLinks.forEach((link) => {
      link.addEventListener('click', () => {
        if (navbarContent.classList.contains('show')) {
          const collapse = bootstrap.Collapse.getInstance(navbarContent);
          if (collapse) collapse.hide();
        }
      });
    });
  }

  const toggler = document.getElementById('menuToggle');
  if (navbarContent && toggler) {
    document.addEventListener('click', (event) => {
      if (
        navbarContent.classList.contains('show') &&
        !navbarContent.contains(event.target) &&
        !toggler.contains(event.target)
      ) {
        const collapse = bootstrap.Collapse.getInstance(navbarContent);
        if (collapse) collapse.hide();
      }
    });
  }
}

function highlightCurrentPage() {
  const ruta = window.location.pathname;
  const pagina = ruta.split('/').pop() || 'index.html';

  const pageMap = {
    'index.html': 'inicio',
    'tienda.php': 'tienda',
    'producto.php': 'tienda',
    'clases.html': 'clases',
    'suscripcion.html': 'suscription',
    'blog.html': 'blog',
    'articulo.html': 'blog',
  };

  const menuItems = document.querySelectorAll('.custom-nav-menu .nav-link');
  menuItems.forEach(item => {
    item.classList.remove('cambio');
  });

  const targetId = pageMap[pagina];
  if (targetId) {
    const elemento = document.getElementById(targetId);
    if (elemento) {
      elemento.classList.add('cambio');
    }
  }
}
