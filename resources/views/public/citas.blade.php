@extends('layouts.app')

@section('title', 'Agendar Cita - Animapp')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/citas.css') }}">
@endpush

@section('content')
    <section class="servicio-hero">
        <div class="hero-overlay">
            <h1>Agenda la cita para tu mascota</h1>
            <p>Reserva tu turno de atención médica, estética o vacunación de forma rápida y sencilla.</p>
        </div>
    </section>

    <section class="servicio-seccion container">
        <div class="grid-2-col">
            <div class="form-reserva-box">
                <span class="badge-subtitulo">Reserva en Línea</span>
                <h2>Solicita tu Cita</h2>
                <p>Selecciona el servicio, elige tu mascota registrada y define el horario de atención.</p>

                @if($errors->any())
                    <div class="alerta-error-cita">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form class="form-citas" id="form-agendar-cita" action="{{ route('citas.agendar') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="servicio"><i class="fa-solid fa-list-check"></i> Servicio Requerido:</label>
                        <select id="servicio" name="servicio" required>
                            <option value="" disabled {{ old('servicio') ? '' : 'selected' }}>-- Selecciona un servicio --</option>
                            <option value="Estética y Spa" {{ old('servicio') == 'Estética y Spa' ? 'selected' : '' }}>Estética y Spa Canino/Felino</option>
                            <option value="Consulta Médica" {{ old('servicio') == 'Consulta Médica' ? 'selected' : '' }}>Consulta Médica General</option>
                            <option value="Vacunación y Desparasitación" {{ old('servicio') == 'Vacunación y Desparasitación' ? 'selected' : '' }}>Vacunación y Desparasitación</option>
                            <option value="Guardería" {{ old('servicio') == 'Guardería' ? 'selected' : '' }}>Guardería Veterinaria</option>
                        </select>
                    </div>

                    <div id="bloque-detalle-consulta" @if(old('servicio') !== 'Consulta Médica') hidden @endif>
                        <div class="form-group">
                            <label for="tipo_consulta"><i class="fa-solid fa-stethoscope"></i> ¿Qué examen o atención necesita?:</label>
                            <select id="tipo_consulta" name="tipo_consulta">
                                <option value="Valoración Médica General" {{ old('tipo_consulta') == 'Valoración Médica General' ? 'selected' : '' }}>Valoración Médica General</option>
                                <option value="Radiografía (Rayos X)" {{ old('tipo_consulta') == 'Radiografía (Rayos X)' ? 'selected' : '' }}>Radiografía (Rayos X)</option>
                                <option value="Ecografía / Ultrasonido" {{ old('tipo_consulta') == 'Ecografía / Ultrasonido' ? 'selected' : '' }}>Ecografía / Ultrasonido</option>
                                <option value="Exámenes de Laboratorio (Sangre / Orina)" {{ old('tipo_consulta') == 'Exámenes de Laboratorio (Sangre / Orina)' ? 'selected' : '' }}>Exámenes de Laboratorio (Sangre / Orina)</option>
                                <option value="Profilaxis / Odontología Veterinaria" {{ old('tipo_consulta') == 'Profilaxis / Odontología Veterinaria' ? 'selected' : '' }}>Profilaxis / Odontología Veterinaria</option>
                                <option value="Control Post-Operatorio / Curaciones" {{ old('tipo_consulta') == 'Control Post-Operatorio / Curaciones' ? 'selected' : '' }}>Control Post-Operatorio / Curaciones</option>
                                <option value="Urgencia o Malestar Específico" {{ old('tipo_consulta') == 'Urgencia o Malestar Específico' ? 'selected' : '' }}>Urgencia o Malestar Específico</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="descripcion_consulta"><i class="fa-solid fa-notes-medical"></i> Descripción o síntomas (opcional):</label>
                            <textarea id="descripcion_consulta" name="descripcion_consulta" rows="2" placeholder="Ej: Cojera en la pata derecha, revisión de oído, control de peso...">{{ old('descripcion_consulta') }}</textarea>
                        </div>
                    </div>

                    @auth
                        @if($misMascotas->isNotEmpty())
                            <div class="form-group">
                                <label for="mascota_cliente_id"><i class="fa-solid fa-paw"></i> Selecciona tu Mascota:</label>
                                <select id="mascota_cliente_id" name="mascota_cliente_id" required>
                                    <option value="" disabled {{ old('mascota_cliente_id') ? '' : 'selected' }}>-- Elige una de tus mascotas --</option>
                                    @foreach($misMascotas as $m)
                                        <option value="{{ $m->id }}" {{ old('mascota_cliente_id') == $m->id ? 'selected' : '' }}>
                                            {{ $m->nombre_mascota }} ({{ $m->especie }}{{ $m->raza ? ' - ' . $m->raza : '' }} · {{ $m->origen }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="texto-horario-cita">
                                    ¿Tienes otra mascota? <a href="{{ route('dashboard.cliente') }}#mis-mascotas" onclick="sessionStorage.setItem('animapp_tab_activo', '#mis-mascotas');">Regístrala primero en tu panel</a>.
                                </small>
                            </div>

                            <div class="form-group-double">
                                <div class="form-group">
                                    <label for="fecha"><i class="fa-regular fa-calendar-days"></i> Fecha Deseada:</label>
                                    <input type="date" id="fecha" name="fecha" min="{{ date('Y-m-d') }}" value="{{ old('fecha') }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="hora"><i class="fa-regular fa-clock"></i> Hora Preferida:</label>
                                    <input type="time" id="hora" name="hora" min="08:00" max="18:00" value="{{ old('hora') }}" required>
                                    <small class="texto-horario-cita">Atención: 8:00 a.m. a 6:00 p.m.</small>
                                </div>
                            </div>

                            <div class="aviso-registro">
                                <p><i class="fa-solid fa-circle-check"></i> Sesión activa como <strong>{{ Auth::user()->nombre }}</strong>. Tu cita quedará vinculada automáticamente a tu mascota.</p>
                                <button type="submit" class="btn-agendar-cita">Confirmar Cita</button>
                            </div>
                        @else
                            <div class="aviso-sin-mascotas">
                                <i class="fa-solid fa-paw"></i>
                                <h4>Aún no tienes ninguna mascota registrada</h4>
                                <p>Para agendar una cita sin errores, primero registra los datos de tu mascota en tu panel de cliente (si adoptaste en Alfort, aparecerá allí automáticamente al aprobarse).</p>
                                <a href="{{ route('dashboard.cliente') }}#mis-mascotas"
                                   onclick="sessionStorage.setItem('animapp_tab_activo', '#mis-mascotas');"
                                   class="btn-agendar-cita btn-ir-registrar-mascota">
                                    <i class="fa-solid fa-plus"></i> Registrar una Mascota en mi Panel
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="aviso-registro">
                            <p><i class="fa-solid fa-circle-info"></i> Inicia sesión o regístrate para seleccionar una de tus mascotas y confirmar tu cita.</p>
                            <a href="{{ route('login') }}" class="btn-agendar-cita btn-ir-registrar-mascota">Iniciar Sesión para Agendar</a>
                        </div>
                    @endauth
                </form>
            </div>

            <div class="info-pasos-box">
                <h3>¿Cómo funciona nuestro sistema de citas?</h3>
                <div class="paso-card">
                    <div class="paso-numero">1</div>
                    <div>
                        <h4>Elige el Servicio</h4>
                        <p>Selecciona entre estética, consulta médica (con examen específico), vacunas o guardería.</p>
                    </div>
                </div>
                <div class="paso-card">
                    <div class="paso-numero">2</div>
                    <div>
                        <h4>Selecciona tu Mascota</h4>
                        <p>Elige directamente una de tus mascotas registradas o adoptadas desde tu panel de cliente.</p>
                    </div>
                </div>
                <div class="paso-card">
                    <div class="paso-numero">3</div>
                    <div>
                        <h4>¡Cita Confirmada!</h4>
                        <p>Recibirás la confirmación de tu turno en tu panel de usuario y recordatorios de tu visita.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const inputFecha = document.getElementById('fecha');
        if (inputFecha) {
            inputFecha.setAttribute('min', new Date().toISOString().split('T')[0]);
        }

        const selectServicio = document.getElementById('servicio');
        const bloqueConsulta = document.getElementById('bloque-detalle-consulta');
        if (selectServicio && bloqueConsulta) {
            const toggleConsulta = () => {
                bloqueConsulta.hidden = selectServicio.value !== 'Consulta Médica';
            };
            selectServicio.addEventListener('change', toggleConsulta);
            toggleConsulta();
        }

        const formCita = document.getElementById('form-agendar-cita');
        const inputHora = document.getElementById('hora');
        if (formCita && inputHora) {
            formCita.addEventListener('submit', (e) => {
                const hora = inputHora.value;
                if (hora && (hora < '08:00' || hora > '18:00')) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Fuera de horario',
                        text: 'Nuestro horario de atención veterinaria y estética es de 8:00 a.m. a 6:00 p.m.',
                        confirmButtonColor: '#005f73'
                    });
                }
            });
        }
    });
</script>
@endpush