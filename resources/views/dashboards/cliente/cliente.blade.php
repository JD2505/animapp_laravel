<!DOCTYPE html>
<html lang="es" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Cliente - Animapp</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo.jpeg') }}">
    <link rel="stylesheet" href="{{ asset('css/encabezado.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pie.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cliente.css') }}">
    <link rel="stylesheet" href="{{ asset('css/modulos_operativos.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <header class="top-header">
        <div class="logo-container">
            <a href="{{ route('inicio') }}" style="display: flex; align-items: center; text-decoration: none; color: inherit;">
                <img src="{{ asset('img/logo.jpeg') }}" alt="Logo Animapp" class="logo-img">
                <span class="logo-text">Animapp</span>
            </a>
        </div>

        <div class="user-actions" style="display: flex; gap: 10px; align-items: center;">
            <a href="{{ route('inicio') }}" class="btn-login" style="background-color: #0d6efd;">
                <i class="fa-solid fa-house"></i> Volver al Sitio
            </a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-login" style="background-color: #d33; border: none; cursor: pointer;">
                    <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                </button>
            </form>
        </div>
    </header>

    <div class="dashboard-container">
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="#resumen" class="active"><i class="fa-solid fa-house"></i> Inicio Cliente</a></li>
                <li><a href="#mis-mascotas"><i class="fa-solid fa-paw"></i> Mis Mascotas ({{ $misMascotas->where('estado', '!=', 'Inactiva')->count() }})</a></li>
                <li><a href="#mis-citas"><i class="fa-solid fa-calendar-check"></i> Mis Citas ({{ $citas->count() }})</a></li>
                <li><a href="#proximas-vacunas"><i class="fa-solid fa-syringe"></i> Vacunación y Desparasitación</a></li>
                <li><a href="#guarderia-cliente"><i class="fa-solid fa-hotel"></i> Guardería</a></li>
                <li><a href="#adopciones"><i class="fa-solid fa-heart"></i> Visitas de Adopción</a></li>
                <li><a href="#reportes"><i class="fa-solid fa-file-lines"></i> Mis Reportes</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="dashboard-header" id="resumen">
                <div class="client-info">
                    <h1>Bienvenido/a, {{ Auth::user()->nombre }}</h1>
                    <p>Gestiona tus mascotas, citas médicas, vacunación, guardería y solicitudes de adopción</p>
                </div>
                <div>
                    <span class="badge-status active"><i class="fa-solid fa-user"></i> Rol: Cliente</span>
                </div>
            </div>

            @if($errors->any())
                <div style="background: #f8d7da; color: #842029; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; border: 1px solid #f5c2c7;">
                    <strong>Revisa los siguientes campos:</strong>
                    <ul style="margin: 6px 0 0 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="metrics-grid">
                <div class="metric-card" onclick="activarTabDashboard('#mis-mascotas')" style="cursor: pointer;">
                    <i class="fa-solid fa-paw metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $misMascotas->where('estado', '!=', 'Inactiva')->count() }}</h3>
                        <p>Mascotas Activas</p>
                    </div>
                </div>
                <div class="metric-card accent" onclick="activarTabDashboard('#mis-citas')" style="cursor: pointer;">
                    <i class="fa-solid fa-calendar-check metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $citas->count() }}</h3>
                        <p>Citas Agendadas</p>
                    </div>
                </div>
                <div class="metric-card" onclick="activarTabDashboard('#proximas-vacunas')" style="cursor: pointer;">
                    <i class="fa-solid fa-syringe metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $vacunas->whereNotNull('proxima_vacuna')->count() }}</h3>
                        <p>Próximas Dosis / Refuerzos</p>
                    </div>
                </div>
                <div class="metric-card accent" onclick="activarTabDashboard('#adopciones')" style="cursor: pointer;">
                    <i class="fa-solid fa-hand-holding-heart metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $solicitudes->count() }}</h3>
                        <p>Solicitudes Adopción</p>
                    </div>
                </div>
                <div class="metric-card" onclick="activarTabDashboard('#reportes')" style="cursor: pointer;">
                    <i class="fa-solid fa-file-medical metric-icon"></i>
                    <div class="metric-details">
                        <h3>{{ $reportes->count() }}</h3>
                        <p>Reportes Recibidos</p>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 0: MIS MASCOTAS (PROPIAS Y ADOPTADAS) -->
            <section class="panel-section" id="mis-mascotas">
                <div class="panel-header-actions">
                    <h2><i class="fa-solid fa-paw"></i> Mis Mascotas Registradas</h2>
                    <a href="{{ route('citas') }}" class="btn-action"><i class="fa-solid fa-calendar-plus"></i> Agendar Cita</a>
                </div>

                <form action="{{ route('cliente.mascotas.store') }}" method="POST" enctype="multipart/form-data" class="grid-form-operativo">
                    @csrf
                    <div class="campo-op">
                        <label>Nombre de tu Mascota *</label>
                        <input type="text" name="nombre_mascota" required placeholder="Ej: Toby">
                    </div>
                    <div class="campo-op">
                        <label>Especie *</label>
                        <select name="especie" required>
                            <option value="Perro">Perro</option>
                            <option value="Gato">Gato</option>
                            <option value="Conejo">Conejo</option>
                            <option value="Ave">Ave</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="campo-op">
                        <label>Raza</label>
                        <input type="text" name="raza" placeholder="Ej: Criollo, Labrador, Persa">
                    </div>
                    <div class="campo-op">
                        <label>Edad Aproximada</label>
                        <input type="text" name="edad_aproximada" placeholder="Ej: 2 años">
                    </div>
                    <div class="campo-op">
                        <label>Sexo</label>
                        <select name="sexo">
                            <option value="">Selecciona...</option>
                            <option value="Macho">Macho</option>
                            <option value="Hembra">Hembra</option>
                        </select>
                    </div>
                    <div class="campo-op">
                        <label>Peso (kg)</label>
                        <input type="number" name="peso_kg" step="0.1" min="0" max="200" placeholder="Ej: 12.5">
                    </div>
                    <div class="campo-op">
                        <label>Foto de tu Mascota (opcional)</label>
                        <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="campo-op">
                        <label>Alergias o Observaciones</label>
                        <input type="text" name="observaciones" placeholder="Ej: Esterilizado, alergia al pollo">
                    </div>
                    <div>
                        <button type="submit" class="btn-op-guardar"><i class="fa-solid fa-plus"></i> Registrar Mi Mascota</button>
                    </div>
                </form>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Mascota</th>
                            <th>Especie / Raza</th>
                            <th>Edad / Sexo / Peso</th>
                            <th>Origen y Estado</th>
                            <th style="text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $fallbackImg = asset('img/logo.jpeg'); @endphp
                        @forelse($misMascotas as $m)
                            @php $esInactiva = ($m->estado === 'Inactiva'); @endphp
                            <tr class="{{ $esInactiva ? 'fila-mascota-inactiva' : '' }}">
                                <td>
                                    <img src="{{ $m->imagen ? asset($m->imagen) : $fallbackImg }}"
                                        data-fallback="{{ $fallbackImg }}"
                                        onerror="this.onerror=null; this.src=this.dataset.fallback;"
                                        alt="{{ $m->nombre_mascota }}" class="thumb-admin">
                                </td>
                                <td>
                                    <strong>{{ $m->nombre_mascota }}</strong>
                                    @if($m->observaciones)
                                        <br><small style="color: #666;">{{ $m->observaciones }}</small>
                                    @endif
                                    @if($esInactiva && $m->motivo_inactivacion)
                                        <br><small style="color: #dc3545;"><strong>Inactiva:</strong> {{ $m->motivo_inactivacion }}</small>
                                    @endif
                                </td>
                                <td>{{ $m->especie }} — {{ $m->raza ?? 'Mestizo' }}</td>
                                <td>
                                    {{ $m->edad_aproximada ?? 'N/D' }}
                                    @if($m->sexo) · {{ $m->sexo }} @endif
                                    @if($m->peso_kg) · {{ $m->peso_kg }} kg @endif
                                </td>
                                <td>
                                    <span class="badge-status {{ $m->origen === 'Adoptada en Alfort' ? 'active' : 'pending' }}">
                                        {{ $m->origen }}
                                    </span>
                                    <br>
                                    <span class="badge-status {{ $esInactiva ? 'low' : 'active' }}" style="margin-top: 4px; display: inline-block;">
                                        {{ $m->estado ?? 'Activa' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="acciones-celda">
                                        @if(!$esInactiva)
                                            <button type="button" class="btn-accion-edit"
                                                data-mascota="{{ json_encode($m) }}"
                                                onclick="abrirModalEditarMiMascota(this)">
                                                <i class="fa-solid fa-pen"></i> Editar
                                            </button>
                                            <button type="button" class="btn-accion-del"
                                                data-id="{{ $m->id }}"
                                                data-nombre="{{ $m->nombre_mascota }}"
                                                onclick="abrirModalDesactivarMascota(this)"
                                                title="Desactivar mascota (transferencia, fallecimiento, etc.)">
                                                <i class="fa-solid fa-ban"></i> Desactivar
                                            </button>
                                        @else
                                            <small style="color: #666;">Historial conservado</small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align: center; color: #666;">Aún no has registrado mascotas propias. Usa el formulario superior para agregarlas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <!-- SECCIÓN 1: MIS CITAS AGENDADAS (REPROGRAMAR / CANCELAR 12H + OBSERVACIONES VETERINARIO) -->
            <section class="panel-section" id="mis-citas">
                <div class="panel-header-actions">
                    <h2><i class="fa-solid fa-calendar-check"></i> Mis Citas Agendadas e Historial</h2>
                    <a href="{{ route('citas') }}" class="btn-action"><i class="fa-solid fa-plus"></i> Nueva Cita</a>
                </div>
                <p style="font-size: 0.88rem; color: #555; margin-bottom: 12px;">
                    <i class="fa-solid fa-circle-info"></i> Puedes reprogramar o cancelar una cita pendiente hasta <strong>12 horas antes</strong> de la hora programada.
                </p>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Mascota</th>
                            <th>Servicio</th>
                            <th>Fecha y Hora</th>
                            <th>Estado</th>
                            <th>Observaciones del Veterinario</th>
                            <th style="text-align: center;">Gestión</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($citas as $c)
                            @php
                                $fechaCarbon = \Carbon\Carbon::parse($c->fecha_cita);
                                $horasRestantes = now()->diffInHours($fechaCarbon, false);
                                $esModificable = !in_array($c->estado, ['Cancelada', 'Completada', 'Finalizada']);
                                $cumple12Horas = $esModificable && ($horasRestantes >= 12);
                            @endphp
                            <tr>
                                <td><strong>{{ $c->mascotaCliente->nombre_mascota ?? 'Mascota registrada' }}</strong></td>
                                <td>{{ $c->tipo_servicio }}</td>
                                <td>{{ $fechaCarbon->format('d/m/Y h:i A') }}</td>
                                <td>
                                    <span class="badge-status {{ $c->estado === 'Confirmada' || $c->estado === 'Completada' || $c->estado === 'Finalizada' ? 'active' : ($c->estado === 'Cancelada' ? 'low' : 'pending') }}">
                                        {{ $c->estado }}
                                    </span>
                                </td>
                                <td>
                                    @if($c->observaciones_clinicas)
                                        <span style="color: #005f73; font-size: 0.9rem;">{{ $c->observaciones_clinicas }}</span>
                                    @elseif($c->motivo_cancelacion)
                                        <small style="color: #dc3545;">Motivo: {{ $c->motivo_cancelacion }}</small>
                                    @else
                                        <small style="color: #777;">Sin observaciones registradas aún</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="acciones-celda">
                                        @if($cumple12Horas)
                                            <button type="button" class="btn-accion-edit"
                                                data-id="{{ $c->id }}"
                                                data-mascota="{{ $c->mascotaCliente->nombre_mascota ?? 'Mascota' }}"
                                                data-fecha="{{ $fechaCarbon->format('Y-m-d') }}"
                                                data-hora="{{ $fechaCarbon->format('H:i') }}"
                                                onclick="abrirModalReprogramarCita(this)">
                                                <i class="fa-solid fa-calendar-day"></i> Editar Fecha
                                            </button>
                                            <form action="{{ route('cliente.citas.cancelar', $c->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas cancelar esta cita?');">
                                                @csrf
                                                <button type="submit" class="btn-accion-del">
                                                    <i class="fa-solid fa-xmark"></i> Cancelar
                                                </button>
                                            </form>
                                        @elseif($esModificable)
                                            <small style="color: #b45309; font-weight: 600;">Menos de 12h (Bloqueado)</small>
                                        @else
                                            <small style="color: #777;">Cerrada</small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align: center; color: #666;">No tienes citas agendadas todavía.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <!-- SECCIÓN 2: RECORDATORIOS DE VACUNACIÓN Y DESPARASITACIÓN -->
            <section class="panel-section" id="proximas-vacunas">
                <div class="panel-header-actions">
                    <h2><i class="fa-solid fa-syringe"></i> Esquema de Vacunación y Desparasitación</h2>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Mascota</th>
                            <th>Vacuna / Desparasitante Aplicado</th>
                            <th>Fecha Aplicación</th>
                            <th>Próxima Dosis / Refuerzo</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vacunas as $v)
                            <tr>
                                <td><strong>{{ $v->nombre_mascota }}</strong></td>
                                <td>{{ $v->vacuna_aplicada }}</td>
                                <td>{{ $v->fecha_aplicacion }}</td>
                                <td>
                                    @if($v->proxima_vacuna)
                                        <span class="badge-status pending"><i class="fa-solid fa-calendar-check"></i> {{ $v->proxima_vacuna }}</span>
                                    @else
                                        <span>Esquema al día</span>
                                    @endif
                                </td>
                                <td>{{ $v->observaciones ?? 'Sin observaciones' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align: center; color: #666;">Aún no tienes recordatorios de vacunación o desparasitación registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <!-- SECCIÓN GUARDERÍA EN PERFIL DEL CLIENTE -->
            <section class="panel-section" id="guarderia-cliente">
                <div class="panel-header-actions">
                    <h2><i class="fa-solid fa-hotel"></i> Servicio de Guardería Veterinaria</h2>
                    <a href="{{ route('guarderia') }}" class="btn-action"><i class="fa-solid fa-calendar-plus"></i> Reservar Guardería</a>
                </div>
                <p style="color: #555; margin-bottom: 12px;">
                    Consulta los planes de estadía diurna o por noche para tus mascotas con monitoreo veterinario, alimentación programada y áreas recreativas seguras.
                </p>
                @php
                    $citasGuarderia = $citas->filter(fn($item) => stripos($item->tipo_servicio, 'Guarder') !== false);
                @endphp
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Mascota</th>
                            <th>Plan / Servicio</th>
                            <th>Fecha Programada</th>
                            <th>Estado</th>
                            <th>Novedades / Cuidados</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($citasGuarderia as $cg)
                            <tr>
                                <td><strong>{{ $cg->mascotaCliente->nombre_mascota ?? 'Mascota registrada' }}</strong></td>
                                <td>{{ $cg->tipo_servicio }}</td>
                                <td>{{ \Carbon\Carbon::parse($cg->fecha_cita)->format('d/m/Y h:i A') }}</td>
                                <td><span class="badge-status active">{{ $cg->estado }}</span></td>
                                <td>{{ $cg->observaciones_clinicas ?? 'Sin novedades reportadas' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align: center; color: #666;">No tienes reservas de guardería activas. Puedes reservar desde la sección <a href="{{ route('guarderia') }}">Guardería</a> o <a href="{{ route('citas') }}">Citas</a>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <!-- SECCIÓN 3: ESTADO Y PRÓXIMA VISITA DE ADOPCIÓN (SIN PUNTAJES VISIBLES) -->
            <section class="panel-section" id="adopciones">
                <div class="panel-header-actions">
                    <h2><i class="fa-solid fa-heart"></i> Estado de Solicitudes y Próxima Visita de Adopción</h2>
                    <a href="{{ route('adopcion') }}" class="btn-action"><i class="fa-solid fa-magnifying-glass"></i> Ver Mascotas en Adopción</a>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Mascota</th>
                            <th>Fecha de Solicitud</th>
                            <th>Próxima Visita / Entrevista</th>
                            <th>Estado de la Solicitud</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($solicitudes as $s)
                            <tr>
                                <td><strong>{{ $s->mascota->nombre_mascota ?? 'Mascota #' . $s->mascota_id }}</strong></td>
                                <td>{{ $s->created_at ? $s->created_at->format('d/m/Y') : date('d/m/Y') }}</td>
                                <td>
                                    @if($s->fecha_visita)
                                        <span class="badge-status active"><i class="fa-solid fa-calendar-day"></i> {{ $s->fecha_visita }}</span>
                                        @if($s->observaciones_visita)
                                            <br><small>{{ $s->observaciones_visita }}</small>
                                        @endif
                                    @else
                                        <span style="color: #777;">En revisión por nuestro equipo</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-status {{ $s->estado_adopcion === 'Aprobada' ? 'active' : ($s->estado_adopcion === 'Rechazada' ? 'low' : 'pending') }}">
                                        {{ $s->estado_adopcion }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align: center; color: #666;">No has enviado solicitudes de adopción todavía.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <!-- SECCIÓN 4: REPORTES Y NOTIFICACIONES -->
            <section class="panel-section" id="reportes">
                <div class="panel-header-actions">
                    <h2><i class="fa-solid fa-file-lines"></i> Reportes y Notificaciones Recibidas</h2>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Título</th>
                            <th>Detalle / Indicaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportes as $r)
                            <tr>
                                <td>{{ $r->created_at ? $r->created_at->format('d/m/Y') : date('d/m/Y') }}</td>
                                <td><span class="badge-status active">{{ $r->tipo_reporte }}</span></td>
                                <td><strong>{{ $r->titulo }}</strong></td>
                                <td>{{ $r->descripcion }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align: center; color: #666;">No tienes reportes pendientes por revisar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <!-- MODAL EDITAR MI MASCOTA -->
    <div id="modal-editar-mi-mascota" class="modal-op-backdrop">
        <div class="modal-op-card">
            <h3 style="color: #005f73; margin-top: 0;"><i class="fa-solid fa-paw"></i> Editar Mi Mascota</h3>
            <form id="form-editar-mi-mascota" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid-form-operativo" style="grid-template-columns: 1fr 1fr;">
                    <div class="campo-op">
                        <label>Nombre *</label>
                        <input type="text" name="nombre_mascota" id="edit-mimasc-nombre" required>
                    </div>
                    <div class="campo-op">
                        <label>Especie *</label>
                        <select name="especie" id="edit-mimasc-especie" required>
                            <option value="Perro">Perro</option>
                            <option value="Gato">Gato</option>
                            <option value="Conejo">Conejo</option>
                            <option value="Ave">Ave</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="campo-op">
                        <label>Raza</label>
                        <input type="text" name="raza" id="edit-mimasc-raza">
                    </div>
                    <div class="campo-op">
                        <label>Edad Aproximada</label>
                        <input type="text" name="edad_aproximada" id="edit-mimasc-edad">
                    </div>
                    <div class="campo-op">
                        <label>Sexo</label>
                        <select name="sexo" id="edit-mimasc-sexo">
                            <option value="">Selecciona...</option>
                            <option value="Macho">Macho</option>
                            <option value="Hembra">Hembra</option>
                        </select>
                    </div>
                    <div class="campo-op">
                        <label>Peso (kg)</label>
                        <input type="number" name="peso_kg" id="edit-mimasc-peso" step="0.1" min="0" max="200">
                    </div>
                    <div class="campo-op">
                        <label>Cambiar Foto (opcional)</label>
                        <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="campo-op">
                        <label>Observaciones</label>
                        <input type="text" name="observaciones" id="edit-mimasc-obs">
                    </div>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="document.getElementById('modal-editar-mi-mascota').style.display='none'" style="padding: 8px 14px; border: 1px solid #ccc; border-radius: 6px; cursor: pointer;">Cancelar</button>
                    <button type="submit" class="btn-op-guardar">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL DESACTIVAR MASCOTA (REQ. 4) -->
    <div id="modal-desactivar-mascota" class="modal-op-backdrop">
        <div class="modal-op-card" style="max-width: 480px;">
            <h3 style="color: #dc3545; margin-top: 0;"><i class="fa-solid fa-ban"></i> Desactivar Mascota: <span id="desact-mascota-nombre"></span></h3>
            <p style="font-size: 0.9rem; color: #555;">Su historial clínico y vacunas se conservarán, pero ya no aparecerá activa para nuevas citas.</p>
            <form id="form-desactivar-mascota" method="POST">
                @csrf
                <div class="campo-op" style="margin-bottom: 14px;">
                    <label>Motivo de desactivación *</label>
                    <select name="motivo_inactivacion" required>
                        <option value="Transferida a otro propietario">Transferida a otro propietario</option>
                        <option value="Fallecimiento de la mascota">Fallecimiento de la mascota</option>
                        <option value="Ya no está bajo mi responsabilidad">Ya no está bajo mi responsabilidad</option>
                    </select>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="document.getElementById('modal-desactivar-mascota').style.display='none'" style="padding: 8px 14px; border: 1px solid #ccc; border-radius: 6px; cursor: pointer;">Cancelar</button>
                    <button type="submit" class="btn-accion-del" style="padding: 8px 14px;">Confirmar Desactivación</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL REPROGRAMAR FECHA DE CITA (REQ. 11) -->
    <div id="modal-reprogramar-cita" class="modal-op-backdrop">
        <div class="modal-op-card" style="max-width: 480px;">
            <h3 style="color: #005f73; margin-top: 0;"><i class="fa-solid fa-calendar-day"></i> Reprogramar Cita: <span id="reprog-mascota-nombre"></span></h3>
            <form id="form-reprogramar-cita" method="POST">
                @csrf
                @method('PUT')
                <div class="grid-form-operativo" style="grid-template-columns: 1fr 1fr;">
                    <div class="campo-op">
                        <label>Nueva Fecha *</label>
                        <input type="date" name="nueva_fecha" id="reprog-nueva-fecha" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="campo-op">
                        <label>Nueva Hora (8:00 a.m. - 6:00 p.m.) *</label>
                        <input type="time" name="nueva_hora" id="reprog-nueva-hora" min="08:00" max="18:00" required>
                    </div>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 12px;">
                    <button type="button" onclick="document.getElementById('modal-reprogramar-cita').style.display='none'" style="padding: 8px 14px; border: 1px solid #ccc; border-radius: 6px; cursor: pointer;">Cancelar</button>
                    <button type="submit" class="btn-op-guardar">Guardar Nueva Fecha</button>
                </div>
            </form>
        </div>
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
                    <p>Email: info@animapp.com</p>
                </div>
            </div>
        </div>
        <div class="pie-creditos">
            <p>&copy; 2026 Animapp - Todos los derechos reservados.</p>
        </div>
    </footer>

    <script>
        function abrirModalEditarMiMascota(boton) {
            const m = JSON.parse(boton.getAttribute('data-mascota'));
            const form = document.getElementById('form-editar-mi-mascota');
            form.action = "{{ url('/cliente/mis-mascotas') }}/" + m.id;
            document.getElementById('edit-mimasc-nombre').value = m.nombre_mascota || '';
            document.getElementById('edit-mimasc-especie').value = m.especie || 'Perro';
            document.getElementById('edit-mimasc-raza').value = m.raza || '';
            document.getElementById('edit-mimasc-edad').value = m.edad_aproximada || '';
            document.getElementById('edit-mimasc-sexo').value = m.sexo || '';
            document.getElementById('edit-mimasc-peso').value = m.peso_kg || '';
            document.getElementById('edit-mimasc-obs').value = m.observaciones || '';
            document.getElementById('modal-editar-mi-mascota').style.display = 'block';
        }

        function abrirModalDesactivarMascota(boton) {
            const id = boton.getAttribute('data-id');
            const nombre = boton.getAttribute('data-nombre');
            document.getElementById('desact-mascota-nombre').textContent = nombre;
            document.getElementById('form-desactivar-mascota').action = "{{ url('/cliente/mis-mascotas') }}/" + id + "/desactivar";
            document.getElementById('modal-desactivar-mascota').style.display = 'block';
        }

        function abrirModalReprogramarCita(boton) {
            const id = boton.getAttribute('data-id');
            document.getElementById('reprog-mascota-nombre').textContent = boton.getAttribute('data-mascota');
            document.getElementById('reprog-nueva-fecha').value = boton.getAttribute('data-fecha');
            document.getElementById('reprog-nueva-hora').value = boton.getAttribute('data-hora');
            document.getElementById('form-reprogramar-cita').action = "{{ url('/cliente/citas') }}/" + id + "/reprogramar";
            document.getElementById('modal-reprogramar-cita').style.display = 'block';
        }
    </script>

    @include('dashboards.partials.tabs_script')

    @if(session('success'))
        <script>Swal.fire({ icon: 'success', title: '¡Listo!', text: "{{ session('success') }}" });</script>
    @endif
    @if(session('error'))
        <script>Swal.fire({ icon: 'error', title: 'Atención', text: "{{ session('error') }}" });</script>
    @endif

</body>
</html>