@extends('layouts.app')

@section('title', 'Animapp - Carrito de Compras')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tienda.css') }}">
    <link rel="stylesheet" href="{{ asset('css/carrito.css') }}">
@endpush

@section('content')
    <div class="container my-5" id="carrito-app"
        data-logueado="{{ Auth::check() ? '1' : '0' }}"
        data-login-url="{{ route('login') }}"
        data-pagar-url="{{ route('carrito.pagar') }}"
        data-tienda-url="{{ route('tienda') }}"
        data-csrf="{{ csrf_token() }}">

        <h2 class="mb-4"><i class="fa-solid fa-cart-shopping"></i> Tu Carrito de Compras</h2>

        <div class="row" id="vista-carrito-activo">
            <!-- Listado de productos -->
            <div class="col-lg-8">
                <div id="contenedor-carrito" class="list-group mb-3"></div>
                <div class="d-flex gap-2">
                    <a href="{{ route('tienda') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-arrow-left"></i> Seguir Comprando
                    </a>
                    <button type="button" id="btn-vaciar" class="btn btn-outline-danger btn-sm">
                        <i class="fa-solid fa-trash"></i> Vaciar Carrito
                    </button>
                </div>
            </div>

            <!-- Resumen de compra y pasarela -->
            <div class="col-lg-4">
                <div class="card p-4 shadow-sm">
                    <h4 class="mb-3">Resumen del Pedido</h4>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal (Base):</span>
                        <span id="subtotal-carrito">$ 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>IVA incluido (19%):</span>
                        <span id="iva-carrito">$ 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total a pagar:</strong>
                        <strong id="total-carrito" class="fs-5 text-success">$ 0</strong>
                    </div>

                    <div id="bloque-metodo-pago">
                        <label class="form-label fw-bold">Método de Pago *</label>
                        <select id="select-metodo-pago" class="form-select mb-3">
                            <option value="Tarjeta de Crédito / Débito">Tarjeta de Crédito / Débito</option>
                            <option value="Transferencia Bancaria / Nequi / Daviplata">Transferencia Bancaria / Nequi / Daviplata</option>
                        </select>

                        <!-- Campos dinámicos según método -->
                        <div id="campos-tarjeta" class="mb-3">
                            <input type="text" id="input-titular" class="form-control form-control-sm mb-2" placeholder="Nombre del titular de la tarjeta">
                            <input type="text" id="input-numero-tarjeta" class="form-control form-control-sm mb-2" maxlength="19" placeholder="Número de tarjeta (Ej: 4532 •••• •••• 1234)">
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="text" id="input-exp" class="form-control form-control-sm" maxlength="5" placeholder="MM/AA">
                                </div>
                                <div class="col-6">
                                    <input type="password" id="input-cvv" class="form-control form-control-sm" maxlength="4" placeholder="CVV">
                                </div>
                            </div>
                        </div>

                        <div id="campos-transferencia" class="mb-3" hidden>
                            <div class="alert alert-light border small mb-2">
                                <strong>Cuenta Corriente Bancolombia:</strong> 123-456789-00<br>
                                <strong>Nequi / Daviplata Animapp:</strong> 300 123 4567
                            </div>
                            <input type="text" id="input-referencia-transf" class="form-control form-control-sm" placeholder="Número de comprobante o referencia (Ej: TRF-98765)">
                        </div>

                        <button type="button" id="btn-finalizar" class="btn btn-primary w-100">
                            <i class="fa-solid fa-lock"></i> Proceder al Pago
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- COMPROBANTE DIGITAL DE PAGO EXITOSO (REQ. 18 Y 51) -->
        <div id="vista-comprobante-pago" class="card shadow-sm p-4 mt-3" hidden>
            <div class="alert alert-success d-flex align-items-center gap-3">
                <i class="fa-solid fa-circle-check fa-2x"></i>
                <div>
                    <h4 class="mb-1">¡Pago Exitoso!</h4>
                    <p class="mb-0" id="mensaje-retiro-tienda">Tu pago ha sido aprobado. Puedes pasar a recoger tu pedido en nuestra sede Animapp Engativá, Bogotá D.C.</p>
                </div>
            </div>

            <div id="area-impresion-factura" class="border rounded p-4 bg-white">
                <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
                    <div>
                        <h3 class="mb-1 text-primary">Animapp Veterinaria</h3>
                        <p class="mb-0 small text-muted">Localidad de Engativá, Bogotá D.C. · Tel: 300 123 4567</p>
                        <p class="mb-0 small text-muted">Comprobante Electrónico de Venta</p>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-success mb-1">PAGADO</span>
                        <h5 class="mb-0" id="fac-codigo">FAC-000</h5>
                        <small class="text-muted" id="fac-fecha">-</small>
                    </div>
                </div>

                <div class="row mb-3 small">
                    <div class="col-md-6">
                        <strong>Cliente:</strong> <span id="fac-cliente">-</span><br>
                        <strong>Correo:</strong> <span id="fac-correo">-</span>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <strong>Método de Pago:</strong> <span id="fac-metodo">-</span><br>
                        <strong>Referencia:</strong> <span id="fac-referencia">-</span><br>
                        <strong>Entrega:</strong> <span id="fac-entrega" class="text-success fw-bold">-</span>
                    </div>
                </div>

                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Producto</th>
                            <th class="text-center">Cant.</th>
                            <th class="text-end">Valor Unitario</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="fac-items-body"></tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Subtotal Base:</th>
                            <td class="text-end" id="fac-subtotal">$ 0</td>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end">IVA (19%):</th>
                            <td class="text-end" id="fac-impuestos">$ 0</td>
                        </tr>
                        <tr class="table-success">
                            <th colspan="3" class="text-end">TOTAL PAGADO:</th>
                            <th class="text-end" id="fac-total">$ 0</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-3 flex-wrap gap-2">
                <a href="{{ route('tienda') }}" class="btn btn-outline-primary">
                    <i class="fa-solid fa-store"></i> Volver a la Tienda
                </a>
                <button type="button" class="btn btn-success" onclick="window.print()">
                    <i class="fa-solid fa-print"></i> Imprimir / Guardar Comprobante PDF
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const app = document.getElementById('carrito-app');
        const selectMetodo = document.getElementById('select-metodo-pago');
        const camposTarjeta = document.getElementById('campos-tarjeta');
        const camposTransferencia = document.getElementById('campos-transferencia');
        const btnVaciar = document.getElementById('btn-vaciar');
        const btnFinalizar = document.getElementById('btn-finalizar');

        selectMetodo.addEventListener('change', () => {
            const esTarjeta = selectMetodo.value.includes('Tarjeta');
            camposTarjeta.hidden = !esTarjeta;
            camposTransferencia.hidden = esTarjeta;
        });

        renderizarCarrito();

        btnVaciar.addEventListener('click', () => {
            Swal.fire({
                title: '¿Vaciar carrito?',
                text: 'Se eliminarán todos los productos agregados.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sí, vaciar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    localStorage.removeItem('animapp_carrito');
                    renderizarCarrito();
                }
            });
        });

        btnFinalizar.addEventListener('click', async () => {
            if (app.dataset.logueado !== '1') {
                Swal.fire({
                    title: 'Inicia sesión para finalizar tu compra',
                    text: 'Debes acceder a tu cuenta de Animapp para generar tu comprobante de pago.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#005f73',
                    confirmButtonText: 'Iniciar sesión',
                    cancelButtonText: 'Cancelar'
                }).then((res) => {
                    if (res.isConfirmed) window.location.href = app.dataset.loginUrl;
                });
                return;
            }

            const carrito = JSON.parse(localStorage.getItem('animapp_carrito')) || [];
            if (carrito.length === 0) return;

            const metodo = selectMetodo.value;
            let referencia = '';

            if (metodo.includes('Tarjeta')) {
                const titular = document.getElementById('input-titular').value.trim();
                const numTarjeta = document.getElementById('input-numero-tarjeta').value.trim();
                if (!titular || numTarjeta.length < 8) {
                    Swal.fire('Datos incompletos', 'Ingresa el nombre del titular y el número de tarjeta.', 'warning');
                    return;
                }
                referencia = 'TARJ-****' + numTarjeta.slice(-4);
            } else {
                referencia = document.getElementById('input-referencia-transf').value.trim() || ('TRF-' + Math.floor(100000 + Math.random() * 900000));
            }

            btnFinalizar.disabled = true;
            btnFinalizar.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Procesando pago...';

            const itemsPayload = carrito.map(it => {
                const precioNum = it.precio_num || parseFloat((it.precio || '0').toString().replace(/[^0-9]/g, '')) || 0;
                return {
                    id: it.id || null,
                    titulo: it.titulo,
                    cantidad: parseInt(it.cantidad, 10) || 1,
                    precio_num: precioNum
                };
            });

            try {
                const response = await fetch(app.dataset.pagarUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': app.dataset.csrf
                    },
                    body: JSON.stringify({
                        metodo_pago: metodo,
                        referencia_pago: referencia,
                        items: itemsPayload
                    })
                });

                const data = await response.json();

                if (!response.ok || !data.ok) {
                    Swal.fire('No se pudo procesar el pago', data.mensaje || 'Verifica la disponibilidad de stock.', 'error');
                    btnFinalizar.disabled = false;
                    btnFinalizar.innerHTML = '<i class="fa-solid fa-lock"></i> Proceder al Pago';
                    return;
                }

                localStorage.removeItem('animapp_carrito');
                const badge = document.querySelector('.cart-count');
                if (badge) badge.innerText = '(0)';

                mostrarComprobante(data.factura, data.mensaje);
            } catch (err) {
                Swal.fire('Error de conexión', 'No fue posible conectar con el servidor.', 'error');
                btnFinalizar.disabled = false;
                btnFinalizar.innerHTML = '<i class="fa-solid fa-lock"></i> Proceder al Pago';
            }
        });
    });

    function renderizarCarrito() {
        const carrito = JSON.parse(localStorage.getItem('animapp_carrito')) || [];
        const contenedor = document.getElementById('contenedor-carrito');
        const bloquePago = document.getElementById('bloque-metodo-pago');
        const btnVaciar = document.getElementById('btn-vaciar');

        contenedor.innerHTML = '';

        if (carrito.length === 0) {
            contenedor.innerHTML = '<div class="alert alert-info text-center">Tu carrito está vacío. ¡Agrega productos desde la tienda!</div>';
            document.getElementById('subtotal-carrito').textContent = '$ 0';
            document.getElementById('iva-carrito').textContent = '$ 0';
            document.getElementById('total-carrito').textContent = '$ 0';
            bloquePago.hidden = true;
            btnVaciar.hidden = true;
            return;
        }

        bloquePago.hidden = false;
        btnVaciar.hidden = false;

        let totalGeneral = 0;

        carrito.forEach((item, index) => {
            const precioNum = item.precio_num || parseFloat((item.precio || '0').toString().replace(/[^0-9]/g, '')) || 0;
            const cantidad = parseInt(item.cantidad, 10) || 1;
            const subtotal = precioNum * cantidad;
            totalGeneral += subtotal;

            const itemDiv = document.createElement('div');
            itemDiv.className = 'list-group-item d-flex justify-content-between align-items-center py-3';
            itemDiv.innerHTML = `
                <div>
                    <h5 class="mb-1">${item.titulo}</h5>
                    <p class="mb-1 text-muted">Valor unitario: $ ${precioNum.toLocaleString('es-CO')}</p>
                    <span class="badge bg-secondary">Cantidad: ${cantidad}</span>
                </div>
                <div class="text-end">
                    <span class="fw-bold d-block mb-2">$ ${subtotal.toLocaleString('es-CO')}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarItemCarrito(${index})">Eliminar</button>
                </div>
            `;
            contenedor.appendChild(itemDiv);
        });

        const base = Math.round(totalGeneral / 1.19);
        const iva = totalGeneral - base;

        document.getElementById('subtotal-carrito').textContent = '$ ' + base.toLocaleString('es-CO');
        document.getElementById('iva-carrito').textContent = '$ ' + iva.toLocaleString('es-CO');
        document.getElementById('total-carrito').textContent = '$ ' + totalGeneral.toLocaleString('es-CO');
    }

    function eliminarItemCarrito(index) {
        const carrito = JSON.parse(localStorage.getItem('animapp_carrito')) || [];
        carrito.splice(index, 1);
        localStorage.setItem('animapp_carrito', JSON.stringify(carrito));
        const badge = document.querySelector('.cart-count');
        if (badge) {
            const total = carrito.reduce((s, i) => s + (parseInt(i.cantidad, 10) || 0), 0);
            badge.innerText = `(${total})`;
        }
        renderizarCarrito();
    }

    function mostrarComprobante(factura, mensaje) {
        document.getElementById('vista-carrito-activo').hidden = true;
        document.getElementById('vista-comprobante-pago').hidden = false;
        document.getElementById('mensaje-retiro-tienda').textContent = mensaje;

        document.getElementById('fac-codigo').textContent = factura.codigo;
        document.getElementById('fac-fecha').textContent = factura.fecha;
        document.getElementById('fac-cliente').textContent = factura.cliente;
        document.getElementById('fac-correo').textContent = factura.correo;
        document.getElementById('fac-metodo').textContent = factura.metodo_pago;
        document.getElementById('fac-referencia').textContent = factura.referencia;
        document.getElementById('fac-entrega').textContent = factura.estado_entrega;

        const tbody = document.getElementById('fac-items-body');
        tbody.innerHTML = '';
        factura.items.forEach(it => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${it.nombre}</td>
                <td class="text-center">${it.cantidad}</td>
                <td class="text-end">$ ${Number(it.precio_unitario).toLocaleString('es-CO')}</td>
                <td class="text-end">$ ${Number(it.subtotal).toLocaleString('es-CO')}</td>
            `;
            tbody.appendChild(tr);
        });

        document.getElementById('fac-subtotal').textContent = '$ ' + Number(factura.subtotal).toLocaleString('es-CO');
        document.getElementById('fac-impuestos').textContent = '$ ' + Number(factura.impuestos).toLocaleString('es-CO');
        document.getElementById('fac-total').textContent = '$ ' + Number(factura.total).toLocaleString('es-CO');
    }
</script>
@endpush