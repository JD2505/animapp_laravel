<!DOCTYPE html>
<html lang="es" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador - Animapp</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo.jpeg') }}">
    <link rel="stylesheet" href="{{ asset('css/encabezado.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pie.css') }}">
    <link rel="stylesheet" href="{{ asset('css/administrador.css') }}">
    <link rel="stylesheet" href="{{ asset('css/modulos_operativos.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <header class="top-header">
        <div class="logo-container">
            <a href="{{ route('inicio') }}" class="brand-link-header">
                <img src="{{ asset('img/logo.jpeg') }}" alt="Logo Animapp" class="logo-img">
                <span class="logo-text">Animapp</span>
            </a>
        </div>

        <div class="user-actions header-actions-flex">
            <a href="{{ route('inicio') }}" class="btn-login btn-header-site">
                <i class="fa-solid fa-house"></i> Volver al Sitio
            </a>
            <form action="{{ route('logout') }}" method="POST" class="form-inline-header">
                @csrf
                <button type="submit" class="btn-login btn-header-logout">
                    <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                </button>
            </form>
        </div>
    </header>

    <div class="dashboard-container">
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="#resumen" class="active"><i class="fa-solid fa-chart-line"></i> Inicio Admin</a></li>
                <li><a href="#aprobaciones"><i class="fa-solid fa-user-check"></i> Cuentas Pendientes ({{ $pendientesAprobacion }})</a></li>
                <li><a href="#solicitudes-adopcion"><i class="fa-solid fa-heart"></i> Solicitudes Adopción ({{ $solicitudesAdopcion->where('estado_adopcion', 'Pendiente')->count() }})</a></li>
                <li><a href="#modulo-vacunacion"><i class="fa-solid fa-syringe"></i> Vacunación y Desparasitación</a></li>
                <li><a href="#modulo-reportes"><i class="fa-solid fa-file-lines"></i> Reportes</a></li>
                <li><a href="#modulo-mascotas"><i class="fa-solid fa-paw"></i> Mascotas Adopción</a></li>
                <li><a href="#modulo-productos"><i class="fa-solid fa-store"></i> Productos Tienda</a></li>
                <li><a href="#usuarios"><i class="fa-solid fa-users"></i> Directorio Usuarios</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="dashboard-header" id="resumen">
                <div class="admin-info">
                    <h1>Bienvenido, {{ Auth::user()->nombre }}</h1>
                    <p>Control general de cuentas, adopciones, inventario, vacunación y reportes en Animapp</p>
                </div>
                <div>
                    <span class="badge-status active"><i class="fa-solid fa-shield-halved"></i> Rol: Administrador</span>
                </div>
            </div>

            @if($errors->any())
                <div class="alerta-validacion-dashboard">
                    <strong>Revisa los siguientes campos:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="metrics-grid">
                <div class="metric-card metric-clickable" onclick="activarTabDashboard('#usuarios')">
                    <i class="fa-solid fa-users metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $totalUsuarios }}</h3>
                        <p>Usuarios Registrados</p>
                    </div>
                </div>
                <div class="metric-card accent metric-clickable" onclick="activarTabDashboard('#aprobaciones')">
                    <i class="fa-solid fa-user-clock metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $pendientesAprobacion }}</h3>
                        <p>Cuentas por Aprobar</p>
                    </div>
                </div>
                <div class="metric-card metric-clickable" onclick="activarTabDashboard('#modulo-mascotas')">
                    <i class="fa-solid fa-paw metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $mascotasAdopcion }}</h3>
                        <p>Mascotas Disponibles</p>
                    </div>
                </div>
                <div class="metric-card accent metric-clickable" onclick="activarTabDashboard('#modulo-productos')">
                    <i class="fa-solid fa-box-open metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $totalProductos }}</h3>
                        <p>Productos Tienda ({{ $faltantesInventario }} bajos)</p>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 1: APROBACIÓN DE CUENTAS PROFESIONALES -->
            <section class="panel-section" id="aprobaciones">
                <div class="panel-header-actions">
                    <h2><i class="fa-solid fa-user-check"></i> Solicitudes de Cuentas (Veterinarios / Auxiliares)</h2>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol Solicitado</th>
                            <th>Documento Soporte</th>
                            <th class="texto-centrado">Decisión</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usuariosPendientes as $u)
                            <tr>
                                <td><strong>{{ $u->nombre }}</strong></td>
                                <td>{{ $u->correo }}</td>
                                <td>{{ ucfirst($u->rol) }}</td>
                                <td>
                                    @if($u->archivo_soporte)
                                        <a href="{{ asset($u->archivo_soporte) }}" target="_blank" class="btn-action">
                                            <i class="fa-solid fa-file-pdf"></i> Ver Soporte
                                        </a>
                                    @else
                                        <span class="texto-gris">Sin archivo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="acciones-celda">
                                        <form action="{{ route('admin.usuario.estado', $u->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="estado" value="activo">
                                            <button type="submit" class="btn-op-guardar"><i class="fa-solid fa-check"></i> Aprobar</button>
                                        </form>
                                        <form action="{{ route('admin.usuario.estado', $u->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="estado" value="rechazado">
                                            <button type="submit" class="btn-accion-del"><i class="fa-solid fa-xmark"></i> Rechazar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="texto-centrado-gris">No hay cuentas pendientes por aprobar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <!-- SECCIÓN 2: SOLICITUDES DE ADOPCIÓN -->
            <section class="panel-section" id="solicitudes-adopcion">
                <div class="panel-header-actions">
                    <h2><i class="fa-solid fa-heart"></i> Evaluación y Visitas de Adopción</h2>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Solicitante</th>
                            <th>Mascota</th>
                            <th>Puntaje / Dictamen</th>
                            <th>Estado</th>
                            <th>Programar Visita / Resolver</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($solicitudesAdopcion as $s)
                            <tr>
                                <td>
                                    <strong>{{ $s->cliente->nombre ?? 'Cliente #' . $s->cliente_id }}</strong>
                                    <br><small class="texto-gris">{{ $s->respuestas_detalle }}</small>
                                </td>
                                <td><strong>{{ $s->mascota->nombre_mascota ?? 'Mascota #' . $s->mascota_id }}</strong></td>
                                <td>
                                    <strong>{{ $s->puntaje }} / 30 pts</strong>
                                    <br><span class="badge-status {{ $s->resultado_evaluacion === 'APROBADO' ? 'active' : ($s->resultado_evaluacion === 'NO APROBADO' ? 'low' : 'pending') }}">{{ $s->resultado_evaluacion }}</span>
                                </td>
                                <td>
                                    <span class="badge-status {{ $s->estado_adopcion === 'Aprobada' ? 'active' : ($s->estado_adopcion === 'Rechazada' ? 'low' : 'pending') }}">
                                        {{ $s->estado_adopcion }}
                                    </span>
                                    @if($s->fecha_visita)
                                        <br><small>Visita: {{ $s->fecha_visita }}</small>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.adopcion.resolver', $s->id) }}" method="POST" class="form-resolver-adopcion">
                                        @csrf
                                        <input type="date" name="fecha_visita" value="{{ $s->fecha_visita }}" title="Fecha de visita">
                                        <input type="text" name="observaciones_visita" value="{{ $s->observaciones_visita }}" placeholder="Nota de visita...">
                                        <select name="decision" required>
                                            <option value="Aprobada" {{ $s->estado_adopcion === 'Aprobada' ? 'selected' : '' }}>Aprobar Adopción</option>
                                            <option value="Rechazada" {{ $s->estado_adopcion === 'Rechazada' ? 'selected' : '' }}>Rechazar</option>
                                        </select>
                                        <button type="submit" class="btn-op-guardar">Guardar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="texto-centrado-gris">No hay solicitudes de adopción registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <!-- SECCIÓN 3: MÓDULOS OPERATIVOS COMPARTIDOS -->
            @include('dashboards.partials.modulos_operativos')

            <!-- SECCIÓN 4: DIRECTORIO DE USUARIOS -->
            <section class="panel-section" id="usuarios">
                <div class="panel-header-actions">
                    <h2><i class="fa-solid fa-users"></i> Últimos Usuarios Registrados</h2>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($listaUsuarios as $usr)
                            <tr>
                                <td>#{{ $usr->id }}</td>
                                <td><strong>{{ $usr->nombre }}</strong></td>
                                <td>{{ $usr->correo }}</td>
                                <td>{{ ucfirst($usr->rol) }}</td>
                                <td>
                                    <span class="badge-status {{ $usr->estado_cuenta === 'activo' ? 'active' : ($usr->estado_cuenta === 'rechazado' ? 'low' : 'pending') }}">
                                        {{ ucfirst($usr->estado_cuenta) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <footer class="pie-completo">
        <div class="pie-container">
            <div class="pie-columna">
                <h3>Nosotros</h3>
                <ul>
                    <li><a href="{{ route('nosotros') }}">¿Quiénes somos?</a></li>
                    <li><a href="{{ route('adopcion') }}">Nuestros aliados</a></li>
                </ul>
            </div>
            <div class="pie-columna">
                <h3>Información</h3>
                <ul>
                    <li><a href="#">Términos y Condiciones del Sitio</a></li>
                    <li><a href="#">Política de privacidad y datos</a></li>
                </ul>
            </div>
            <div class="pie-columna">
                <h3>Contáctanos</h3>
                <div class="contacto-info">
                    <p>Localidad de Engativá, Bogotá D.C.</p>
                    <p>Email: info@alfortanimalcare.com</p>
                </div>
            </div>
        </div>
        <div class="pie-creditos">
            <p>&copy; 2026 Alfort Animal Care - Todos los derechos reservados.</p>
        </div>
    </footer>

    @include('dashboards.partials.tabs_script')

    @if(session('success'))
        <script>Swal.fire({ icon: 'success', title: '¡Listo!', text: "{{ session('success') }}" });</script>
    @endif

</body>
</html>