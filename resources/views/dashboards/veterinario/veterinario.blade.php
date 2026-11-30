<!DOCTYPE html>
<html lang="es" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Veterinario - Animapp</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo.jpeg') }}">
    <link rel="stylesheet" href="{{ asset('css/encabezado.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pie.css') }}">
    <link rel="stylesheet" href="{{ asset('css/veterinario.css') }}">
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
                <li><a href="#resumen" class="active"><i class="fa-solid fa-house-medical"></i> Inicio Veterinario</a></li>
                <li><a href="#agenda-citas"><i class="fa-solid fa-calendar-check"></i> Agenda Clínica ({{ $citas->count() }})</a></li>
                <li><a href="#modulo-vacunacion"><i class="fa-solid fa-syringe"></i> Vacunación y Desparasitación</a></li>
                <li><a href="#modulo-reportes"><i class="fa-solid fa-file-medical"></i> Reportes Clínicos</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="dashboard-header" id="resumen">
                <div class="vet-info">
                    <h1>Dr./Dra. {{ Auth::user()->nombre }}</h1>
                    <p>Gestión clínica veterinaria, vacunación y reportes médicos de pacientes</p>
                </div>
                <div>
                    <span class="badge-status active"><i class="fa-solid fa-user-doctor"></i> Rol: Veterinario</span>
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
                <div class="metric-card accent metric-clickable" onclick="activarTabDashboard('#agenda-citas')">
                    <i class="fa-solid fa-calendar-check metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $citas->count() }}</h3>
                        <p>Citas Agendadas</p>
                    </div>
                </div>
                <div class="metric-card metric-clickable" onclick="activarTabDashboard('#modulo-vacunacion')">
                    <i class="fa-solid fa-syringe metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $vacunaciones->count() }}</h3>
                        <p>Vacunas y Desparasitaciones</p>
                    </div>
                </div>
                <div class="metric-card accent metric-clickable" onclick="activarTabDashboard('#modulo-reportes')">
                    <i class="fa-solid fa-file-medical metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $reportes->count() }}</h3>
                        <p>Reportes Clínicos</p>
                    </div>
                </div>
                <div class="metric-card metric-clickable" onclick="activarTabDashboard('#modulo-vacunacion')">
                    <i class="fa-solid fa-paw metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $mascotasClientes->count() }}</h3>
                        <p>Pacientes Registrados</p>
                    </div>
                </div>
            </div>

            <!-- AGENDA CLÍNICA DE CITAS -->
            <section class="panel-section" id="agenda-citas">
                <div class="panel-header-actions">
                    <h2><i class="fa-solid fa-calendar-check"></i> Agenda Clínica de Pacientes</h2>
                    <span class="badge-status active">{{ $citas->count() }} citas</span>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>Propietario</th>
                            <th>Servicio</th>
                            <th>Fecha y Hora</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($citas as $c)
                            <tr>
                                <td><strong>{{ $c->mascotaCliente->nombre_mascota ?? 'Paciente' }}</strong> ({{ $c->mascotaCliente->especie ?? 'Mascota' }})</td>
                                <td>{{ $c->cliente->nombre ?? 'Cliente #' . $c->cliente_id }}</td>
                                <td>{{ $c->tipo_servicio }}</td>
                                <td>{{ \Carbon\Carbon::parse($c->fecha_cita)->format('d/m/Y h:i A') }}</td>
                                <td>
                                    <span class="badge-status {{ $c->estado === 'Confirmada' || $c->estado === 'Completada' ? 'active' : ($c->estado === 'Cancelada' ? 'low' : 'pending') }}">
                                        {{ $c->estado }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="texto-centrado-gris">No hay citas clínicas agendadas en este momento.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <!-- MÓDULOS CLÍNICOS (VACUNACIÓN Y REPORTES) -->
            @include('dashboards.partials.modulos_operativos')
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