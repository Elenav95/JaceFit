function filtrar(categoria) {
    // Buscamos todas las tarjetas
    var tarjetas = document.getElementsByClassName("filtro-item");

    // Usamos un bucle simple para revisar cada tarjeta
    for (var i = 0; i < tarjetas.length; i++) {
        var tarjeta = tarjetas[i];

        // Si la categoría es "all" mostramos todas. 
        // Si no, comprobamos si la tarjeta tiene esa clase.
        if (categoria === "all" || tarjeta.classList.contains(categoria)) {
            tarjeta.style.display = "block"; 
        } else {
            tarjeta.style.display = "none";  
        }
    }
}
