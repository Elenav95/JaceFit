// Seleccionamos el contenedor del HTML donde se van a insertar los artículos
const contenedor = document.getElementById('contenedor-articulos');

// Función que recibe una lista de artículos y los dibuja en el navegador
function mostrarArticulos(lista) {
    // Si el contenedor no existe en el HTML, salimos de la función para evitar errores
    if (!contenedor) return;
    
    // Limpiamos el contenido actual del contenedor para que no se dupliquen los artículos
    contenedor.innerHTML = ""; 

    // Recorremos cada uno de los artículos de la lista
    lista.forEach(post => {
        // Definir color del badge (etiqueta) según la categoría del artículo
        let colorBadge = "bg-primary"; 
        if (post.categoria === "nutricion") colorBadge = "bg-success"; 
        if (post.categoria === "salud") colorBadge = "bg-danger";      

        // Creamos la estructura HTML de la tarjeta con los datos dinámicos del artículo
        const tarjeta = `
            <div class="col-md-4 mb-4 filtro-item">
                <div class="card bg-dark text-white border-0">
                    <img src="${post.imagen}" class="card-img" alt="${post.titulo}">
                    <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                        <span class="badge ${colorBadge} mb-2 align-self-start text-uppercase">
                            ${post.categoria}
                        </span>
                        <h4 class="card-title fw-bold">${post.titulo}</h4>
                        <p class="card-text">${post.resumen}</p>
                        <a href="articulo.html?id=${post.id}" class="btn btn-sm btn-outline-light align-self-start mt-2">Leer más</a>
                    </div>
                </div>
            </div>
        `;
        // Insertamos la tarjeta generada dentro del contenedor
        contenedor.innerHTML += tarjeta;
    });
}

// ESTA ES LA FUNCIÓN QUE HACER FUNCIONAR LOS BOTONES DE FILTRADO
function filtrar(categoriaSeleccionada) {
    // Si la categoría seleccionada es 'all' (todos), mostramos el array completo
    if (categoriaSeleccionada === 'all') {
        mostrarArticulos(articulos); // Muestra todos los del array original
    } else {
        // Filtramos el array original buscando solo los que coinciden con la categoría pulsada
        const filtrados = articulos.filter(art => art.categoria === categoriaSeleccionada);
        // Dibujamos en pantalla solo los artículos que pasaron el filtro
        mostrarArticulos(filtrados); 
    }
}

// Carga inicial: se ejecuta automáticamente cuando se termina de cargar el HTML de la página
document.addEventListener('DOMContentLoaded', () => {
    // Muestra todos los artículos al entrar por primera vez
    mostrarArticulos(articulos);
});