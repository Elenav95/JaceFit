loadFooter();

/**
 * Carga el footerdinámicamente desde el archivo HTML
 */
function loadFooter() {
  fetch('componentes/footer.html')
    .then((response) => {
      if (!response.ok) {
        throw new Error('Error al cargar el footer');
      }
      return response.text();
    })
    .then((html) => {
      // Insertar el HTML del footer
      const footerContainer = document.getElementById('footer');
      footerContainer.innerHTML = html;
    })
    .catch((error) => {
      console.error('Error al cargar el footer:', error);
    });
}
