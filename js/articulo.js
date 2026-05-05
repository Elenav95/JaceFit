document.addEventListener('DOMContentLoaded', () => {
  const params = new URLSearchParams(window.location.search);
  const idArticulo = parseInt(params.get('id'));
  const articulo = articulos.find((a) => a.id === idArticulo);

  if (articulo) {
    document.title = `JACEFIT - ${articulo.titulo}`;
    document.getElementById('breadcrumb-titulo').innerText = articulo.titulo;
    document.getElementById('art-titulo').innerText = articulo.titulo;
    document.getElementById('art-img').src = articulo.imagen;
    document.getElementById('art-fecha').innerText = articulo.fecha;
    document.getElementById('art-autor').innerText = articulo.autor;
    document.getElementById('art-contenido').innerHTML = articulo.contenido;
  } else {
    document.getElementById('art-contenido').innerHTML =
      "<h2>Artículo no encontrado</h2><a href='blog.html'>Volver al blog</a>";
  }
});
