document.addEventListener('DOMContentLoaded', () => {
    const productCards = document.querySelectorAll('.producto-card');

    productCards.forEach(card => {
        const btnMinus = card.querySelector('.contador-cantidad .btn-cant:first-child');
        const btnPlus = card.querySelector('.contador-cantidad .btn-cant:last-child');
        const inputCantidad = card.querySelector('.contador-cantidad input[type="number"]');
        const btnAgregar = card.querySelector('.btn-agregar-carrito');

        if (btnMinus && btnPlus && inputCantidad) {
            btnMinus.addEventListener('click', () => {
                const valorActual = parseInt(inputCantidad.value, 10);
                if (valorActual > 1) {
                    inputCantidad.value = valorActual - 1;
                }
            });

            btnPlus.addEventListener('click', () => {
                const valorActual = parseInt(inputCantidad.value, 10);
                const valorMax = parseInt(inputCantidad.getAttribute('max'), 10) || 10;
                if (valorActual < valorMax) {
                    inputCantidad.value = valorActual + 1;
                }
            });
        }

        if (btnAgregar) {
            btnAgregar.addEventListener('click', () => {
                const id = btnAgregar.dataset.id ? parseInt(btnAgregar.dataset.id, 10) : null;
                const titulo = btnAgregar.dataset.nombre || card.querySelector('.producto-titulo').textContent.trim();
                const precioTexto = card.querySelector('.precio-actual').textContent.trim();
                const precioNum = parseFloat(btnAgregar.dataset.precio) || parseFloat(precioTexto.replace(/[^0-9]/g, '')) || 0;
                const stockMax = parseInt(btnAgregar.dataset.stock, 10) || 99;
                const cantidad = parseInt(inputCantidad.value, 10) || 1;

                const carrito = JSON.parse(localStorage.getItem('animapp_carrito')) || [];
                const index = carrito.findIndex(item => (id && item.id === id) || item.titulo === titulo);

                if (index > -1) {
                    const nuevaCantidad = Math.min(carrito[index].cantidad + cantidad, stockMax);
                    carrito[index].cantidad = nuevaCantidad;
                } else {
                    carrito.push({
                        id,
                        titulo,
                        precio: precioTexto,
                        precio_num: precioNum,
                        stock: stockMax,
                        cantidad: Math.min(cantidad, stockMax)
                    });
                }

                localStorage.setItem('animapp_carrito', JSON.stringify(carrito));
                actualizarContadorCarrito();

                Swal.fire({
                    icon: 'success',
                    title: '¡Producto agregado!',
                    text: `Has agregado ${cantidad} unidad(es) de "${titulo}" al carrito.`,
                    timer: 1800,
                    showConfirmButton: false,
                    position: 'top-end',
                    toast: true
                });
            });
        }
    });

    actualizarContadorCarrito();
});

function actualizarContadorCarrito() {
    const carrito = JSON.parse(localStorage.getItem('animapp_carrito')) || [];
    const totalUnidades = carrito.reduce((sum, item) => sum + (parseInt(item.cantidad, 10) || 0), 0);
    const badge = document.querySelector('.cart-count');
    if (badge) {
        badge.innerText = `(${totalUnidades})`;
    }
}