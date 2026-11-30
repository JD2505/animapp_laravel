@php
    $esVeterinario = Auth::user()->rol === 'veterinario';
    $fallbackImg = asset('img/logo.jpeg?v=2');
@endphp

<!-- 1. MÓDULO VACUNACIÓN Y DESPARASITACIÓN -->
<section class="panel-section" id="modulo-vacunacion">
    <div class="panel-header-actions">
        <h2><i class="fa-solid fa-syringe"></i> Vacunación y Desparasitación</h2>
        <span class="badge-status active">{{ $vacunaciones->count() }} registros</span>
    </div>

    <form action="{{ route('gestion.vacunacion.store') }}" method="POST" class="grid-form-operativo">
        @csrf
        <div class="campo-op">
            <label>Cliente Dueño *</label>
            <select name="cliente_id" id="vac-cliente-select" required onchange="filtrarMascotasClienteVacuna()">
                <option value="">Selecciona un cliente...</option>
                @foreach($clientes as $cli)
                    <option value="{{ $cli->id }}" data-mascotas="{{ json_encode($cli->mascotas) }}">
                        {{ $cli->nombre }} ({{ $cli->correo }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="campo-op">
            <label>Mascota del Cliente *</label>
            <select id="vac-mascota-select" onchange="seleccionarMascotaVacuna()">
                <option value="">Primero elige un cliente...</option>
            </select>
            <input type="text" name="nombre_mascota" id="vac-nombre-mascota" required placeholder="O escribe el nombre de la mascota" style="margin-top: 6px;">
        </div>
        <div class="campo-op">
            <label>Vacuna / Desparasitante *</label>
            <input type="text" name="vacuna_aplicada" required placeholder="Ej: Rabia + Pentavalente / Drontal">
        </div>
        <div class="campo-op">
            <label>Fecha Aplicación *</label>
            <input type="date" name="fecha_aplicacion" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="campo-op">
            <label>Próxima Dosis / Refuerzo</label>
            <input type="date" name="proxima_vacuna">
        </div>
        <div class="campo-op">
            <label>Observaciones Clínicas</label>
            <input type="text" name="observaciones" placeholder="Lote, peso o reacciones">
        </div>
        <div>
            <button type="submit" class="btn-op-guardar"><i class="fa-solid fa-plus"></i> Guardar Registro</button>
        </div>
    </form>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Mascota</th>
                <th>Vacuna / Desparasitante</th>
                <th>Aplicación</th>
                <th>Próxima Dosis</th>
                <th style="text-align: center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vacunaciones as $v)
                <tr>
                    <td>{{ $v->cliente->nombre ?? 'Cliente #' . $v->cliente_id }}</td>
                    <td><strong>{{ $v->nombre_mascota }}</strong></td>
                    <td>{{ $v->vacuna_aplicada }}</td>
                    <td>{{ $v->fecha_aplicacion }}</td>
                    <td>
                        @if($v->proxima_vacuna)
                            <span class="badge-status pending">{{ $v->proxima_vacuna }}</span>
                        @else
                            <span style="color: #777;">Sin refuerzo</span>
                        @endif
                    </td>
                    <td>
                        <div class="acciones-celda">
                            <button type="button" class="btn-accion-edit"
                                data-vac="{{ json_encode($v) }}"
                                onclick="abrirModalEditarVacuna(this)">
                                <i class="fa-solid fa-pen"></i> Editar
                            </button>
                            <form action="{{ route('gestion.vacunacion.destroy', $v->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este registro de vacunación?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-accion-del"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center; color: #666;">Aún no hay vacunaciones registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>

<!-- 2. MÓDULO REPORTES -->
<section class="panel-section" id="modulo-reportes">
    <div class="panel-header-actions">
        <h2><i class="fa-solid fa-file-lines"></i> Reportes Clínicos y Operativos</h2>
        <span class="badge-status active">{{ $reportes->count() }} reportes</span>
    </div>

    <form action="{{ route('gestion.reportes.store') }}" method="POST" class="grid-form-operativo">
        @csrf
        <div class="campo-op">
            <label>Cliente Destinatario (Opcional)</label>
            <select name="cliente_id">
                <option value="">-- Reporte General Interno --</option>
                @foreach($clientes as $cli)
                    <option value="{{ $cli->id }}">{{ $cli->nombre }} ({{ $cli->correo }})</option>
                @endforeach
            </select>
        </div>
        <div class="campo-op">
            <label>Tipo de Reporte *</label>
            <select name="tipo_reporte" required>
                <option value="Historia Clínica">Historia Clínica / Diagnóstico</option>
                <option value="Control Vacunación">Control de Vacunación</option>
                <option value="Seguimiento Post-Consulta">Seguimiento Post-Consulta</option>
                @unless($esVeterinario)
                    <option value="Seguimiento Adopción">Seguimiento de Adopción</option>
                    <option value="Inventario / Operativo">Inventario / Operativo</option>
                @endunless
            </select>
        </div>
        <div class="campo-op">
            <label>Título del Reporte *</label>
            <input type="text" name="titulo" required placeholder="Ej: Evolución post-operatoria de Max">
        </div>
        <div class="campo-op" style="grid-column: span 2;">
            <label>Detalle / Indicaciones *</label>
            <textarea name="descripcion" rows="2" required placeholder="Escribe el diagnóstico, tratamiento o novedades..."></textarea>
        </div>
        <div>
            <button type="submit" class="btn-op-guardar"><i class="fa-solid fa-paper-plane"></i> Crear Reporte</button>
        </div>
    </form>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Título</th>
                <th>Cliente</th>
                <th>Autor</th>
                <th style="text-align: center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reportes as $r)
                <tr>
                    <td>{{ $r->created_at ? $r->created_at->format('d/m/Y') : date('d/m/Y') }}</td>
                    <td><span class="badge-status active">{{ $r->tipo_reporte }}</span></td>
                    <td>
                        <strong>{{ $r->titulo }}</strong>
                        <br><small style="color: #666;">{{ \Illuminate\Support\Str::limit($r->descripcion, 70) }}</small>
                    </td>
                    <td>{{ $r->cliente->nombre ?? 'Interno General' }}</td>
                    <td>{{ $r->autor->nombre ?? 'Personal' }}</td>
                    <td>
                        <div class="acciones-celda">
                            <button type="button" class="btn-accion-edit"
                                data-rep="{{ json_encode($r) }}"
                                onclick="abrirModalEditarReporte(this)">
                                <i class="fa-solid fa-pen"></i> Editar
                            </button>
                            <form action="{{ route('gestion.reportes.destroy', $r->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este reporte?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-accion-del"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center; color: #666;">No hay reportes registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>

@unless($esVeterinario)
<!-- 3. MÓDULO MASCOTAS EN ADOPCIÓN (ADMIN Y AUXILIAR) -->
<section class="panel-section" id="modulo-mascotas">
    <div class="panel-header-actions">
        <h2><i class="fa-solid fa-paw"></i> Catálogo de Mascotas en Adopción</h2>
        <span class="badge-status active">{{ $mascotas->count() }} mascotas en refugio</span>
    </div>

    <form action="{{ route('gestion.mascotas.store') }}" method="POST" enctype="multipart/form-data" class="grid-form-operativo">
        @csrf
        <div class="campo-op">
            <label>Nombre de la Mascota *</label>
            <input type="text" name="nombre_mascota" required placeholder="Ej: Bruno">
        </div>
        <div class="campo-op">
            <label>Especie *</label>
            <select name="especie" required>
                <option value="Perro">Perro</option>
                <option value="Gato">Gato</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
        <div class="campo-op">
            <label>Raza *</label>
            <input type="text" name="raza" required placeholder="Ej: Criollo / Mestizo">
        </div>
        <div class="campo-op">
            <label>Edad Aproximada *</label>
            <input type="text" name="edad_aproximada" required placeholder="Ej: 1 año y 6 meses">
        </div>
        <div class="campo-op">
            <label>Fotografía</label>
            <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp">
        </div>
        <div class="campo-op">
            <label>Descripción / Temperamento</label>
            <input type="text" name="descripcion" placeholder="Vacunado, juguetón, ideal para niños...">
        </div>
        <div>
            <button type="submit" class="btn-op-guardar"><i class="fa-solid fa-plus"></i> Agregar Mascota</button>
        </div>
    </form>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Especie / Raza</th>
                <th>Edad</th>
                <th>Estado</th>
                <th style="text-align: center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mascotas as $m)
                <tr>
                    <td>
                        <img src="{{ $m->imagen ? asset($m->imagen) : $fallbackImg }}"
                             data-fallback="{{ $fallbackImg }}"
                             onerror="this.onerror=null; this.src=this.dataset.fallback;"
                             alt="{{ $m->nombre_mascota }}" class="thumb-admin">
                    </td>
                    <td><strong>{{ $m->nombre_mascota }}</strong></td>
                    <td>{{ $m->especie }} — {{ $m->raza }}</td>
                    <td>{{ $m->edad_aproximada }}</td>
                    <td>
                        <span class="badge-status {{ $m->estado_adopcion === 'Disponible' ? 'active' : ($m->estado_adopcion === 'Adoptado' ? 'low' : 'pending') }}">
                            {{ $m->estado_adopcion }}
                        </span>
                    </td>
                    <td>
                        <div class="acciones-celda">
                            <button type="button" class="btn-accion-edit"
                                data-masc="{{ json_encode($m) }}"
                                onclick="abrirModalEditarMascota(this)">
                                <i class="fa-solid fa-pen"></i> Editar
                            </button>
                            <form action="{{ route('gestion.mascotas.destroy', $m->id) }}" method="POST" onsubmit="return confirm('¿Eliminar esta mascota del catálogo?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-accion-del"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center; color: #666;">No hay mascotas registradas en adopción.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>

<!-- 4. MÓDULO PRODUCTOS DE TIENDA (ADMIN Y AUXILIAR) -->
<section class="panel-section" id="modulo-productos">
    <div class="panel-header-actions">
        <h2><i class="fa-solid fa-store"></i> Gestión de Productos de Tienda</h2>
        <span class="badge-status active">{{ $productos->count() }} productos</span>
    </div>

    <form action="{{ route('gestion.productos.store') }}" method="POST" enctype="multipart/form-data" class="grid-form-operativo">
        @csrf
        <div class="campo-op">
            <label>Nombre del Producto *</label>
            <input type="text" name="nombre" required placeholder="Ej: Concentrado Adulto 10kg">
        </div>
        <div class="campo-op">
            <label>Categoría *</label>
            <select name="categoria" required>
                <option value="Alimentos">Alimentos</option>
                <option value="Juguetes">Juguetes</option>
                <option value="Accesorios">Accesorios</option>
                <option value="Medicamentos y Salud">Medicamentos y Salud</option>
                <option value="Higiene">Higiene y Estética</option>
            </select>
        </div>
        <div class="campo-op">
            <label>Precio (COP) *</label>
            <input type="number" name="precio" step="100" min="0" required placeholder="Ej: 85000">
        </div>
        <div class="campo-op">
            <label>Stock Actual *</label>
            <input type="number" name="stock_actual" min="0" required placeholder="Ej: 15">
        </div>
        <div class="campo-op">
            <label>Stock Mínimo Alerta *</label>
            <input type="number" name="stock_minimo" min="1" value="5" required>
        </div>
        <div class="campo-op">
            <label>Imagen del Producto</label>
            <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp">
        </div>
        <div class="campo-op" style="grid-column: span 2;">
            <label>Descripción</label>
            <input type="text" name="descripcion" placeholder="Detalles nutricionales, talla o presentación...">
        </div>
        <div>
            <button type="submit" class="btn-op-guardar"><i class="fa-solid fa-plus"></i> Agregar Producto</button>
        </div>
    </form>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th style="text-align: center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $p)
                <tr>
                    <td>
                        <img src="{{ $p->imagen ? asset($p->imagen) : $fallbackImg }}"
                             data-fallback="{{ $fallbackImg }}"
                             onerror="this.onerror=null; this.src=this.dataset.fallback;"
                             alt="{{ $p->nombre }}" class="thumb-admin">
                    </td>
                    <td><strong>{{ $p->nombre }}</strong></td>
                    <td>{{ $p->categoria }}</td>
                    <td>${{ number_format($p->precio, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge-status {{ $p->stock_actual <= $p->stock_minimo ? 'low' : 'active' }}">
                            {{ $p->stock_actual }} uds (mín: {{ $p->stock_minimo }})
                        </span>
                    </td>
                    <td>
                        <div class="acciones-celda">
                            <button type="button" class="btn-accion-edit"
                                data-prod="{{ json_encode($p) }}"
                                onclick="abrirModalEditarProducto(this)">
                                <i class="fa-solid fa-pen"></i> Editar
                            </button>
                            <form action="{{ route('gestion.productos.destroy', $p->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este producto de la tienda?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-accion-del"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center; color: #666;">No hay productos registrados en la tienda.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
@endunless

<!-- MODALES DE EDICIÓN -->
<!-- Modal Vacunación -->
<div id="modal-editar-vacuna" class="modal-op-backdrop">
    <div class="modal-op-card">
        <h3 style="color: #005f73; margin-top: 0;"><i class="fa-solid fa-syringe"></i> Editar Vacunación</h3>
        <form id="form-editar-vacuna" method="POST">
            @csrf
            @method('PUT')
            <div class="campo-op" style="margin-bottom: 10px;">
                <label>Vacuna / Desparasitante *</label>
                <input type="text" name="vacuna_aplicada" id="edit-vac-nombre" required>
            </div>
            <div class="campo-op" style="margin-bottom: 10px;">
                <label>Fecha Aplicación *</label>
                <input type="date" name="fecha_aplicacion" id="edit-vac-fecha" required>
            </div>
            <div class="campo-op" style="margin-bottom: 10px;">
                <label>Próxima Dosis</label>
                <input type="date" name="proxima_vacuna" id="edit-vac-proxima">
            </div>
            <div class="campo-op" style="margin-bottom: 14px;">
                <label>Observaciones</label>
                <input type="text" name="observaciones" id="edit-vac-obs">
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="document.getElementById('modal-editar-vacuna').style.display='none'" style="padding: 8px 14px; border: 1px solid #ccc; border-radius: 6px; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn-op-guardar">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reporte -->
<div id="modal-editar-reporte" class="modal-op-backdrop">
    <div class="modal-op-card">
        <h3 style="color: #005f73; margin-top: 0;"><i class="fa-solid fa-file-lines"></i> Editar Reporte</h3>
        <form id="form-editar-reporte" method="POST">
            @csrf
            @method('PUT')
            <div class="campo-op" style="margin-bottom: 10px;">
                <label>Tipo de Reporte *</label>
                <select name="tipo_reporte" id="edit-rep-tipo" required>
                    <option value="Historia Clínica">Historia Clínica / Diagnóstico</option>
                    <option value="Control Vacunación">Control de Vacunación</option>
                    <option value="Seguimiento Post-Consulta">Seguimiento Post-Consulta</option>
                    <option value="Seguimiento Adopción">Seguimiento de Adopción</option>
                    <option value="Inventario / Operativo">Inventario / Operativo</option>
                </select>
            </div>
            <div class="campo-op" style="margin-bottom: 10px;">
                <label>Título *</label>
                <input type="text" name="titulo" id="edit-rep-titulo" required>
            </div>
            <div class="campo-op" style="margin-bottom: 14px;">
                <label>Detalle *</label>
                <textarea name="descripcion" id="edit-rep-desc" rows="3" required></textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="document.getElementById('modal-editar-reporte').style.display='none'" style="padding: 8px 14px; border: 1px solid #ccc; border-radius: 6px; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn-op-guardar">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

@unless($esVeterinario)
<!-- Modal Mascota en Adopción -->
<div id="modal-editar-mascota" class="modal-op-backdrop">
    <div class="modal-op-card">
        <h3 style="color: #005f73; margin-top: 0;"><i class="fa-solid fa-paw"></i> Editar Mascota en Adopción</h3>
        <form id="form-editar-mascota" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid-form-operativo" style="grid-template-columns: 1fr 1fr;">
                <div class="campo-op">
                    <label>Nombre *</label>
                    <input type="text" name="nombre_mascota" id="edit-masc-nombre" required>
                </div>
                <div class="campo-op">
                    <label>Especie *</label>
                    <select name="especie" id="edit-masc-especie" required>
                        <option value="Perro">Perro</option>
                        <option value="Gato">Gato</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
                <div class="campo-op">
                    <label>Raza *</label>
                    <input type="text" name="raza" id="edit-masc-raza" required>
                </div>
                <div class="campo-op">
                    <label>Edad *</label>
                    <input type="text" name="edad_aproximada" id="edit-masc-edad" required>
                </div>
                <div class="campo-op">
                    <label>Estado Adopción *</label>
                    <select name="estado_adopcion" id="edit-masc-estado" required>
                        <option value="Disponible">Disponible</option>
                        <option value="En Proceso">En Proceso</option>
                        <option value="Adoptado">Adoptado</option>
                    </select>
                </div>
                <div class="campo-op">
                    <label>Nueva Foto (opcional)</label>
                    <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp">
                </div>
            </div>
            <div class="campo-op" style="margin-bottom: 14px;">
                <label>Descripción</label>
                <input type="text" name="descripcion" id="edit-masc-desc">
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="document.getElementById('modal-editar-mascota').style.display='none'" style="padding: 8px 14px; border: 1px solid #ccc; border-radius: 6px; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn-op-guardar">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Producto -->
<div id="modal-editar-producto" class="modal-op-backdrop">
    <div class="modal-op-card">
        <h3 style="color: #005f73; margin-top: 0;"><i class="fa-solid fa-store"></i> Editar Producto</h3>
        <form id="form-editar-producto" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid-form-operativo" style="grid-template-columns: 1fr 1fr;">
                <div class="campo-op">
                    <label>Nombre *</label>
                    <input type="text" name="nombre" id="edit-prod-nombre" required>
                </div>
                <div class="campo-op">
                    <label>Categoría *</label>
                    <select name="categoria" id="edit-prod-categoria" required>
                        <option value="Alimentos">Alimentos</option>
                        <option value="Juguetes">Juguetes</option>
                        <option value="Accesorios">Accesorios</option>
                        <option value="Medicamentos y Salud">Medicamentos y Salud</option>
                        <option value="Higiene">Higiene y Estética</option>
                    </select>
                </div>
                <div class="campo-op">
                    <label>Precio (COP) *</label>
                    <input type="number" name="precio" id="edit-prod-precio" step="100" min="0" required>
                </div>
                <div class="campo-op">
                    <label>Stock Actual *</label>
                    <input type="number" name="stock_actual" id="edit-prod-stock" min="0" required>
                </div>
                <div class="campo-op">
                    <label>Stock Mínimo *</label>
                    <input type="number" name="stock_minimo" id="edit-prod-min" min="1" required>
                </div>
                <div class="campo-op">
                    <label>Nueva Imagen (opcional)</label>
                    <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp">
                </div>
            </div>
            <div class="campo-op" style="margin-bottom: 14px;">
                <label>Descripción</label>
                <input type="text" name="descripcion" id="edit-prod-desc">
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="document.getElementById('modal-editar-producto').style.display='none'" style="padding: 8px 14px; border: 1px solid #ccc; border-radius: 6px; cursor: pointer;">Cancelar</button>
                <button type="submit" class="btn-op-guardar">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>
@endunless

<script>
    function filtrarMascotasClienteVacuna() {
        const selectCliente = document.getElementById('vac-cliente-select');
        const selectMascota = document.getElementById('vac-mascota-select');
        const inputMascota = document.getElementById('vac-nombre-mascota');
        const opcion = selectCliente.options[selectCliente.selectedIndex];

        selectMascota.innerHTML = '';
        if (!opcion || !opcion.value) {
            selectMascota.innerHTML = '<option value="">Primero elige un cliente...</option>';
            return;
        }

        const mascotas = JSON.parse(opcion.getAttribute('data-mascotas') || '[]');
        if (mascotas.length === 0) {
            selectMascota.innerHTML = '<option value="">Sin mascotas registradas (escribe abajo)</option>';
        } else {
            selectMascota.innerHTML = '<option value="">-- Selecciona mascota registrada --</option>';
            mascotas.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.nombre_mascota;
                opt.textContent = m.nombre_mascota + ' (' + m.especie + ')';
                selectMascota.appendChild(opt);
            });
            selectMascota.selectedIndex = 1;
            inputMascota.value = mascotas[0].nombre_mascota;
        }
    }

    function seleccionarMascotaVacuna() {
        const selectMascota = document.getElementById('vac-mascota-select');
        const inputMascota = document.getElementById('vac-nombre-mascota');
        if (selectMascota.value) {
            inputMascota.value = selectMascota.value;
        }
    }

    function abrirModalEditarVacuna(boton) {
        const v = JSON.parse(boton.getAttribute('data-vac'));
        const form = document.getElementById('form-editar-vacuna');
        form.action = "{{ url('/gestion/vacunacion') }}/" + v.id;
        document.getElementById('edit-vac-nombre').value = v.vacuna_aplicada || '';
        document.getElementById('edit-vac-fecha').value = v.fecha_aplicacion || '';
        document.getElementById('edit-vac-proxima').value = v.proxima_vacuna || '';
        document.getElementById('edit-vac-obs').value = v.observaciones || '';
        document.getElementById('modal-editar-vacuna').style.display = 'block';
    }

    function abrirModalEditarReporte(boton) {
        const r = JSON.parse(boton.getAttribute('data-rep'));
        const form = document.getElementById('form-editar-reporte');
        form.action = "{{ url('/gestion/reportes') }}/" + r.id;
        document.getElementById('edit-rep-tipo').value = r.tipo_reporte || 'Historia Clínica';
        document.getElementById('edit-rep-titulo').value = r.titulo || '';
        document.getElementById('edit-rep-desc').value = r.descripcion || '';
        document.getElementById('modal-editar-reporte').style.display = 'block';
    }

    function abrirModalEditarMascota(boton) {
        const m = JSON.parse(boton.getAttribute('data-masc'));
        const form = document.getElementById('form-editar-mascota');
        form.action = "{{ url('/gestion/mascotas') }}/" + m.id;
        document.getElementById('edit-masc-nombre').value = m.nombre_mascota || '';
        document.getElementById('edit-masc-especie').value = m.especie || 'Perro';
        document.getElementById('edit-masc-raza').value = m.raza || '';
        document.getElementById('edit-masc-edad').value = m.edad_aproximada || '';
        document.getElementById('edit-masc-estado').value = m.estado_adopcion || 'Disponible';
        document.getElementById('edit-masc-desc').value = m.descripcion || '';
        document.getElementById('modal-editar-mascota').style.display = 'block';
    }

    function abrirModalEditarProducto(boton) {
        const p = JSON.parse(boton.getAttribute('data-prod'));
        const form = document.getElementById('form-editar-producto');
        form.action = "{{ url('/gestion/productos') }}/" + p.id;
        document.getElementById('edit-prod-nombre').value = p.nombre || '';
        document.getElementById('edit-prod-categoria').value = p.categoria || 'Alimentos';
        document.getElementById('edit-prod-precio').value = p.precio || 0;
        document.getElementById('edit-prod-stock').value = p.stock_actual || 0;
        document.getElementById('edit-prod-min').value = p.stock_minimo || 5;
        document.getElementById('edit-prod-desc').value = p.descripcion || '';
        document.getElementById('modal-editar-producto').style.display = 'block';
    }
</script>