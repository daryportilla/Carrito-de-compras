let carrito = [];
let total = 0;

//cargar productos desde la bdd
fetch("php/getProductos.php")
  .then(res => res.json())
  .then(data => {
    const contenedor = document.getElementById("productos");
    data.forEach(prod => {
      const div = document.createElement("div");
      div.classList.add("producto");
      div.innerHTML = `
        <p class="nombre-producto">${prod.nombre}</p>
        <p class="precio">$${prod.precio}</p>
        <button onclick="agregarProducto('${prod.nombre}', ${prod.precio})">Agregar</button>
      `;
      contenedor.appendChild(div);
    });
  });

function agregarProducto(nombre, precio) {
  carrito.push({ nombre, precio });
  total += precio;
  mostrarCarrito();
}

function mostrarCarrito() {
  const lista = document.getElementById("carrito");
  lista.innerHTML = "";
  carrito.forEach(item => {
    const li = document.createElement("li");
    li.textContent = `${item.nombre} - $${item.precio}`;
    lista.appendChild(li);
  });
  document.getElementById("total").textContent = total;
}
