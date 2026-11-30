@extends('layouts.app')

@section('title', 'Adopción Responsable - Animapp')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/adopcion.css') }}">
@endpush

@section('content')
    <!-- BANNER HERO DE ADOPCIÓN -->
    <section class="adopcion-hero">
        <div class="container">
            <h1>¡Adopta al amor de tu vida hoy mismo!</h1>
            <p>El próximo capítulo de tu vida te está esperando. Conoce a nuestras mascotas en adopción responsable.</p>
        </div>
    </section>

    <!-- CONTENEDOR PRINCIPAL: TARJETAS DE MASCOTAS + GUÍA DE PASOS -->
    <main class="adopcion-layout container">
        
        <!-- SECCIÓN IZQUIERDA: CATÁLOGO DE MASCOTAS EN ADOPCIÓN -->
        <section class="mascotas-seccion">
            <div class="seccion-titulo">
                <h2>Mascotas Disponibles</h2>
                <p>Mascotas rescatadas en alianzas con fundaciones cercanas a Engativá y Bogotá D.C.</p>
            </div>

            <div class="grid-mascotas">
                @php $fallbackImg = asset('img/logo.jpeg?v=2'); @endphp

                @forelse($mascotas as $mascota)
                    @php
                        $imgUrl = $mascota->imagen ? asset($mascota->imagen) : $fallbackImg;
                        $descDetalle = $mascota->descripcion ?: 'Rescatado en excelente estado general, listo para integrarse a un hogar amoroso y responsable.';
                    @endphp
                    <div class="mascota-card">
                        <div class="img-box">
                            <img src="{{ $imgUrl }}"
                                 data-fallback="{{ $fallbackImg }}"
                                 onerror="this.onerror=null; this.src=this.dataset.fallback;"
                                 alt="{{ $mascota->nombre_mascota }}">
                            <span class="badge-especie"><i class="fa-solid fa-paw"></i> {{ $mascota->especie }}</span>
                        </div>
                        <div class="mascota-info">
                            <h3 class="mascota-nombre">{{ $mascota->nombre_mascota }}</h3>
                            <p class="fundacion-tag"><i class="fa-solid fa-location-dot"></i> Sede Animapp Engativá - Bogotá</p>
                            
                            <ul class="mascota-detalles">
                                <li><strong>Raza:</strong> {{ $mascota->raza ?? 'Mestizo' }}</li>
                                <li><strong>Edad:</strong> {{ $mascota->edad_aproximada ?? 'No especificada' }}</li>
                                <li><strong>Estado:</strong> {{ $mascota->estado_adopcion }}</li>
                                @if($mascota->descripcion)
                                    <li><strong>Salud/Nota:</strong> {{ \Illuminate\Support\Str::limit($mascota->descripcion, 65) }}</li>
                                @endif
                            </ul>

                            @if($mascota->estado_adopcion === 'Disponible')
                                <button type="button" class="btn-adoptar btn-ver-ficha-mascota"
                                    data-id="{{ $mascota->id }}"
                                    data-nombre="{{ $mascota->nombre_mascota }}"
                                    data-especie="{{ $mascota->especie }}"
                                    data-raza="{{ $mascota->raza ?? 'Mestizo' }}"
                                    data-edad="{{ $mascota->edad_aproximada ?? 'No especificada' }}"
                                    data-sede="Sede Animapp Engativá - Bogotá"
                                    data-imagen="{{ $imgUrl }}"
                                    data-descripcion="{{ $descDetalle }}">
                                    <i class="fa-solid fa-heart"></i> ¡Quiero Adoptar a {{ $mascota->nombre_mascota }}!
                                </button>
                            @else
                                <button type="button" class="btn-adoptar btn-adoptar-disabled" disabled>
                                    <i class="fa-solid fa-clock"></i> {{ $mascota->estado_adopcion }}
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="mascota-card">
                        <div class="img-box">
                            <img src="https://images.unsplash.com/photo-1543466835-00a7907e9de1?q=80&w=500&auto=format&fit=crop" alt="Perro Bruno">
                            <span class="badge-especie"><i class="fa-solid fa-dog"></i> Perro</span>
                        </div>
                        <div class="mascota-info">
                            <h3 class="mascota-nombre">Bruno</h3>
                            <p class="fundacion-tag"><i class="fa-solid fa-location-dot"></i> Fundación Huellitas Engativá</p>
                            <ul class="mascota-detalles">
                                <li><strong>Edad:</strong> 2 Años</li>
                                <li><strong>Tamaño:</strong> Mediano</li>
                                <li><strong>Sexo:</strong> Macho (Esterilizado)</li>
                                <li><strong>Salud:</strong> Vacunas al día y desparasitado</li>
                            </ul>
                            <button type="button" class="btn-adoptar btn-ver-ficha-mascota"
                                data-id=""
                                data-nombre="Bruno"
                                data-especie="Perro"
                                data-raza="Criollo Mediano"
                                data-edad="2 Años"
                                data-sede="Fundación Huellitas Engativá"
                                data-imagen="https://images.unsplash.com/photo-1543466835-00a7907e9de1?q=80&w=500&auto=format&fit=crop"
                                data-descripcion="Macho esterilizado de 2 años, muy noble, juguetón y sociable con personas. Tiene esquema completo de vacunas y desparasitación al día.">
                                <i class="fa-solid fa-heart"></i> ¡Quiero Adoptar a Bruno!
                            </button>
                        </div>
                    </div>

                    <div class="mascota-card">
                        <div class="img-box">
                            <img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?q=80&w=500&auto=format&fit=crop" alt="Gata Mia">
                            <span class="badge-especie"><i class="fa-solid fa-cat"></i> Gato</span>
                        </div>
                        <div class="mascota-info">
                            <h3 class="mascota-nombre">Mia</h3>
                            <p class="fundacion-tag"><i class="fa-solid fa-location-dot"></i> Fundación San Francisco Bogotá</p>
                            <ul class="mascota-detalles">
                                <li><strong>Edad:</strong> 8 Meses</li>
                                <li><strong>Tamaño:</strong> Pequeño</li>
                                <li><strong>Sexo:</strong> Hembra (Esterilizada)</li>
                                <li><strong>Salud:</strong> Triple felina al día</li>
                            </ul>
                            <button type="button" class="btn-adoptar btn-ver-ficha-mascota"
                                data-id=""
                                data-nombre="Mia"
                                data-especie="Gato"
                                data-raza="Doméstico Pelo Corto"
                                data-edad="8 Meses"
                                data-sede="Fundación San Francisco Bogotá"
                                data-imagen="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?q=80&w=500&auto=format&fit=crop"
                                data-descripcion="Gatita de 8 meses, esterilizada, tranquila y cariñosa. Ideal para apartamento con mallas de protección. Triple felina y desparasitación vigentes.">
                                <i class="fa-solid fa-heart"></i> ¡Quiero Adoptar a Mia!
                            </button>
                        </div>
                    </div>
                @endforelse

            </div>
        </section>

        <!-- SECCIÓN DERECHA: PASO A PASO + APADRINAMIENTO Y VOLUNTARIADO -->
        <aside class="pasos-sidebar">
            <div class="pasos-box">
                <div class="pasos-header">
                    <h3><i class="fa-solid fa-clipboard-check"></i> Proceso de Adopción Responsable</h3>
                    <p>Sigue estas 4 etapas para completar la adopción:</p>
                </div>

                <div class="timeline-pasos">
                    <div class="paso-item">
                        <div class="paso-numero">1</div>
                        <div class="paso-contenido">
                            <h4>Conoce a tu Mascota</h4>
                            <p>Revisa su ficha detallada, personalidad y requerimientos de cuidado.</p>
                        </div>
                    </div>

                    <div class="paso-item">
                        <div class="paso-numero">2</div>
                        <div class="paso-contenido">
                            <h4>Formulario de Hogar</h4>
                            <p>Cuéntanos sobre tu entorno, rutinas y experiencia para asegurar compatibilidad.</p>
                        </div>
                    </div>

                    <div class="paso-item">
                        <div class="paso-numero">3</div>
                        <div class="paso-contenido">
                            <h4>Entrevista y Visita</h4>
                            <p>Nuestro equipo coordinará contigo una visita de verificación y bienestar.</p>
                        </div>
                    </div>

                    <div class="paso-item">
                        <div class="paso-numero">4</div>
                        <div class="paso-contenido">
                            <h4>Aprobación y Entrega</h4>
                            <p>Una vez aprobada la solicitud, tu nueva mascota pasará a formar parte de tu familia.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pasos-box pasos-box-secundario">
                <div class="pasos-header">
                    <h3><i class="fa-solid fa-hand-holding-heart"></i> ¿Quieres ayudar sin adoptar?</h3>
                    <p>Existen otras formas valiosas de apoyar a nuestros peludos rescatados:</p>
                </div>

                <div class="apoyo-contenido">
                    <div class="apoyo-bloque">
                        <h4><i class="fa-solid fa-box-open"></i> Apadrinar o Donar</h4>
                        <p>Contribuye con su alimentación, vacunación o suministros físicos.</p>
                        
                        <label for="periodo-aporte" class="label-aporte">Selecciona tu tipo de aporte:</label>
                        <select id="periodo-aporte" name="periodo_aporte" class="select-aporte">
                            <optgroup label="Apadrinamiento monetario">
                                <option value="7">7 días ($30.000 COP)</option>
                                <option value="15">15 días ($60.000 COP)</option>
                                <option value="30">30 días ($110.000 COP)</option>
                            </optgroup>
                            <optgroup label="Donación en especie / Suministros">
                                <option value="alimento">Donación de Alimento (Concentrado/Latas)</option>
                                <option value="insumos">Insumos y Medicamentos Veterinarios</option>
                                <option value="accesorios">Accesorios (Cobijas, juguetes, camas)</option>
                                <option value="otro">Otro tipo de donación física</option>
                            </optgroup>
                        </select>
                        <button type="button" id="btn-apadrinar" class="btn-adoptar btn-apadrinar-full">
                            Continuar con el aporte
                        </button>
                    </div>

                    <hr class="separador-apoyo">

                    <div class="apoyo-bloque">
                        <h4><i class="fa-solid fa-users"></i> Ser Voluntario</h4>
                        <p>Apóyanos en jornadas de adopción, bienestar animal, eventos y logística en la sede.</p>
                        <button type="button" id="btn-voluntario" class="btn-adoptar btn-voluntario-full">
                            Quiero ser voluntario
                        </button>
                    </div>
                </div>
            </div>
        </aside>

    </main>

    <!-- MODAL 1: FICHA AMPLIADA DE LA MASCOTA ANTES DEL FORMULARIO (REQ. 13) -->
    <div id="modal-detalle-mascota" class="modal-adopcion-backdrop">
        <div class="modal-adopcion-card modal-ficha-ampliada">
            <div class="modal-adopcion-header">
                <h2><i class="fa-solid fa-paw"></i> Conoce a <span id="ficha-nombre-titulo">Mascota</span></h2>
                <button type="button" class="btn-cerrar-modal" id="btn-cerrar-ficha">Cerrar</button>
            </div>

            <div class="ficha-ampliada-grid">
                <div class="ficha-ampliada-foto">
                    <img id="ficha-imagen" src="{{ asset('img/logo.jpeg?v=2') }}" alt="Foto de mascota">
                    <span class="ficha-badge-estado"><i class="fa-solid fa-circle-check"></i> Disponible para Adopción</span>
                </div>
                <div class="ficha-ampliada-datos">
                    <h3 id="ficha-nombre">Mascota</h3>
                    <p class="ficha-sede"><i class="fa-solid fa-location-dot"></i> <span id="ficha-sede">Sede Animapp</span></p>

                    <div class="ficha-tags-grid">
                        <div class="ficha-tag-item">
                            <span>Especie</span>
                            <strong id="ficha-especie">-</strong>
                        </div>
                        <div class="ficha-tag-item">
                            <span>Raza</span>
                            <strong id="ficha-raza">-</strong>
                        </div>
                        <div class="ficha-tag-item">
                            <span>Edad Aproximada</span>
                            <strong id="ficha-edad">-</strong>
                        </div>
                    </div>

                    <div class="ficha-historia-box">
                        <h4><i class="fa-solid fa-heart-pulse"></i> Salud, Temperamento e Historia</h4>
                        <p id="ficha-descripcion"></p>
                    </div>

                    <div class="ficha-compromiso-nota">
                        <i class="fa-solid fa-shield-heart"></i>
                        <span>La adopción es un compromiso de amor y cuidado responsable para toda su vida.</span>
                    </div>

                    <div class="ficha-acciones">
                        <button type="button" class="btn-cerrar-modal" id="btn-volver-catalogo">Seguir viendo mascotas</button>
                        <button type="button" class="btn-adoptar btn-continuar-formulario" id="btn-abrir-formulario-adopcion">
                            <i class="fa-solid fa-file-signature"></i> Continuar al Formulario de Adopción
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: FORMULARIO DE ADOPCIÓN SIN PUNTAJES VISIBLES Y CON PREGUNTAS DINÁMICAS -->
    <div id="modal-evaluacion-adopcion"
        class="modal-adopcion-backdrop"
        data-logueado="{{ Auth::check() ? '1' : '0' }}"
        data-login-url="{{ route('login') }}">
        <div class="modal-adopcion-card">
            <div class="modal-adopcion-header">
                <h2><i class="fa-solid fa-clipboard-check"></i> Solicitud de Adopción: <span id="modal-nombre-mascota">Mascota</span></h2>
                <button type="button" class="btn-cerrar-modal" id="btn-cerrar-modal">Cerrar</button>
            </div>

            <form action="{{ route('adopcion.solicitar') }}" method="POST" id="form-evaluacion-30">
                @csrf
                <input type="hidden" name="mascota_id" id="input-mascota-id">
                <input type="hidden" name="nombre_mascota" id="input-nombre-mascota">

                <div class="eval-section-title">1. Datos Generales del Solicitante</div>
                <div class="eval-grid-2">
                    <div class="eval-field">
                        <label>Solicitante / Adoptante</label>
                        <input type="text" value="{{ Auth::check() ? Auth::user()->nombre : '' }}" readonly class="input-readonly">
                    </div>
                    <div class="eval-field">
                        <label>Documento de Identidad *</label>
                        <input type="text" name="documento_identidad" required placeholder="Ej: 1012345678">
                    </div>
                    <div class="eval-field">
                        <label>Teléfono de Contacto *</label>
                        <input type="text" name="telefono_contacto" required placeholder="Ej: 310 123 4567">
                    </div>
                </div>

                <div class="eval-section-title">2. Compromisos de Adopción Responsable</div>
                <div class="eval-grid-2">
                    <div class="eval-field">
                        <label>¿Cuenta con documento de identidad vigente? *</label>
                        <select name="req_documento" required>
                            <option value="Si">Sí, cuento con documento vigente</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="eval-field">
                        <label>¿Cuenta con comprobante de domicilio actual? *</label>
                        <select name="req_domicilio" required>
                            <option value="Si">Sí, cuento con comprobante</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="eval-field">
                        <label>¿Acepta entrevista y visita domiciliaria previa? *</label>
                        <select name="req_visita" required>
                            <option value="Si">Sí, estoy de acuerdo</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="eval-field">
                        <label>¿Está dispuesto/a a firmar contrato y seguimiento? *</label>
                        <select name="req_contrato" required>
                            <option value="Si">Sí, acepto el seguimiento</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>

                <div class="eval-section-title">3. Cuéntanos sobre tu Hogar y Rutina</div>

                <!-- Pregunta 1 + Condicional Vivienda -->
                <div class="eval-field">
                    <label>1. Entorno y Vivienda *</label>
                    <small>Describe el tipo de vivienda donde vivirá la mascota y sus condiciones de seguridad.</small>
                    <select name="c1_entorno" id="select-c1-entorno" required>
                        <option value="5">Casa propia con patio o cerramiento totalmente seguro y protegido</option>
                        <option value="4">Apartamento o vivienda con autorización escrita para tener mascotas</option>
                        <option value="3">Apartamento o vivienda en arriendo (requiere instalar mallas o cerramientos)</option>
                        <option value="2">Vivienda compartida sin autorización confirmada aún</option>
                        <option value="1">En el lugar donde vivo actualmente no permiten mascotas</option>
                    </select>

                    <div id="extra-c1-vivienda" class="pregunta-condicional" hidden>
                        <label for="detalle_vivienda"><i class="fa-solid fa-house-lock"></i> Seguridad en apartamento / arriendo:</label>
                        <input type="text" id="detalle_vivienda" name="detalle_vivienda" placeholder="Ej: Cuento con permiso del propietario y mallas en ventanas/balcón">
                    </div>
                </div>

                <!-- Pregunta 2 + Condicional Familia -->
                <div class="eval-field">
                    <label>2. Situación Familiar *</label>
                    <small>¿Todas las personas que habitan en el hogar están de acuerdo con la adopción?</small>
                    <select name="c2_familia" id="select-c2-familia" required>
                        <option value="5">Todos en casa están 100% de acuerdo y no hay alergias</option>
                        <option value="4">Acuerdo familiar completo; convivirá con niños bajo supervisión adulta</option>
                        <option value="3">La mayoría está de acuerdo, falta conversar con un miembro del hogar</option>
                        <option value="2">Alguien en casa presenta alergias leves pero controlables</option>
                        <option value="1">Hay desacuerdo en el hogar o alergias respiratorias severas</option>
                    </select>

                    <div id="extra-c2-familia" class="pregunta-condicional" hidden>
                        <label for="detalle_familia"><i class="fa-solid fa-people-roof"></i> Detalles de convivencia en el hogar:</label>
                        <input type="text" id="detalle_familia" name="detalle_familia" placeholder="Ej: Hay un niño de 7 años acostumbrado a convivir con animales">
                    </div>
                </div>

                <!-- Pregunta 3 + Condicional Tiempo -->
                <div class="eval-field">
                    <label>3. Estilo de Vida y Disponibilidad de Tiempo *</label>
                    <small>¿Cuánto tiempo pasará sola la mascota al día y cómo serán sus paseos y compañía?</small>
                    <select name="c3_tiempo" id="select-c3-tiempo" required>
                        <option value="5">Menos de 4 horas sola al día; tendrá paseos diarios y compañía constante</option>
                        <option value="4">Entre 4 y 6 horas sola al día con rutinas activas aseguradas</option>
                        <option value="3">Entre 6 y 8 horas sola por trabajo, compensado con paseos y juegos</option>
                        <option value="2">Más de 8 horas sola al día</option>
                        <option value="1">Viajo con frecuencia y aún no tengo definido quién la cuidaría</option>
                    </select>

                    <div id="extra-c3-tiempo" class="pregunta-condicional" hidden>
                        <label for="detalle_tiempo"><i class="fa-solid fa-clock"></i> Plan de cuidado durante tus ausencias o viajes:</label>
                        <input type="text" id="detalle_tiempo" name="detalle_tiempo" placeholder="Ej: Un familiar la acompaña en la tarde o contará con paseador/guardería">
                    </div>
                </div>

                <!-- Pregunta 4 -->
                <div class="eval-field">
                    <label>4. Estabilidad para su Cuidado y Salud *</label>
                    <small>¿Cuentas con disponibilidad económica para alimentación balanceada, vacunas, desparasitación y urgencias?</small>
                    <select name="c4_economica" required>
                        <option value="5">Sí, cuento con presupuesto estable y respaldo para emergencias veterinarias</option>
                        <option value="4">Sí, puedo cubrir sin dificultad su alimentación, vacunas y controles</option>
                        <option value="3">Puedo cubrir sus gastos básicos mensuales con presupuesto ajustado</option>
                        <option value="2">Mis ingresos son variables actualmente</option>
                        <option value="1">En este momento no cuento con presupuesto fijo para su manutención</option>
                    </select>
                </div>

                <!-- Pregunta 5 + Condicional Primerizo -->
                <div class="eval-field">
                    <label>5. Experiencia con Mascotas *</label>
                    <small>Cuéntanos cuál ha sido tu experiencia previa cuidando animales de compañía.</small>
                    <select name="c5_experiencia" id="select-c5-experiencia" required>
                        <option value="5">He tenido mascotas anteriormente y conozco sus cuidados veterinarios</option>
                        <option value="4">Es mi primera mascota (Primerizo/a) y me he informado sobre su cuidado</option>
                        <option value="3">He cuidado mascotas de familiares ocasionalmente</option>
                        <option value="2">Tengo poca experiencia pero quiero aprender</option>
                        <option value="1">No he tenido experiencia ni tiempo para procesos de adaptación</option>
                    </select>

                    <div id="extra-c5-primerizo" class="pregunta-condicional" hidden>
                        <label for="detalle_primerizo"><i class="fa-solid fa-graduation-cap"></i> Como es tu primera mascota, ¿te gustaría recibir asesoría de adaptación con nuestro equipo?</label>
                        <select id="detalle_primerizo" name="detalle_primerizo">
                            <option value="Sí, me encantaría recibir guía de adaptación y cuidados">Sí, me encantaría recibir guía de adaptación y cuidados</option>
                            <option value="Ya me asesoré con un veterinario, pero acepto recomendaciones">Ya me asesoré con un veterinario, pero acepto recomendaciones</option>
                            <option value="Prefiero manejarlo por mi cuenta">Prefiero manejarlo por mi cuenta</option>
                        </select>
                    </div>
                </div>

                <!-- Pregunta 6 + Condicional Otras Mascotas -->
                <div class="eval-field">
                    <label>6. Otras Mascotas en Casa *</label>
                    <small>Indícanos si actualmente convives con otros animales en tu hogar.</small>
                    <select name="c6_otras_mascotas" id="select-c6-mascotas" required>
                        <option value="5">No tengo otras mascotas actualmente; el hogar está 100% preparado para recibirla</option>
                        <option value="4">Sí, tengo mascotas sociables, esterilizadas y con vacunas al día</option>
                        <option value="3">Sí, tengo otra mascota y haremos adaptación gradual supervisada</option>
                        <option value="2">Sí, tengo otra mascota pero tiene pendientes vacunas o esterilización</option>
                        <option value="1">Tengo mascotas con antecedentes de territorialidad o agresividad</option>
                    </select>

                    <div id="extra-c6-mascotas" class="pregunta-condicional" hidden>
                        <label for="detalle_otras_mascotas"><i class="fa-solid fa-paw"></i> ¿Qué mascotas tienes actualmente (especie, edad y si están esterilizadas)?</label>
                        <input type="text" id="detalle_otras_mascotas" name="detalle_otras_mascotas" placeholder="Ej: Una perrita criolla de 3 años esterilizada y muy juguetona">
                    </div>
                </div>

                <div class="puntaje-live-box">
                    <div>
                        <strong><i class="fa-solid fa-shield-heart"></i> Revisión por nuestro equipo de bienestar animal</strong><br>
                        <small>Evaluaremos tus respuestas con cariño para asegurarnos de que sea el hogar ideal.</small>
                    </div>
                    <button type="submit" class="btn-adoptar btn-enviar-solicitud">
                        <i class="fa-solid fa-paper-plane"></i> Enviar Solicitud de Adopción
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modalFicha = document.getElementById('modal-detalle-mascota');
        const modalForm = document.getElementById('modal-evaluacion-adopcion');
        const estaLogueado = modalForm.dataset.logueado === '1';
        const urlLogin = modalForm.dataset.loginUrl;

        let mascotaSeleccionada = { id: '', nombre: '' };

        // 1. Abrir Ficha Ampliada de la Mascota
        document.querySelectorAll('.btn-ver-ficha-mascota').forEach(btn => {
            btn.addEventListener('click', () => {
                mascotaSeleccionada = {
                    id: btn.dataset.id || '',
                    nombre: btn.dataset.nombre || 'Mascota'
                };

                document.getElementById('ficha-nombre-titulo').textContent = mascotaSeleccionada.nombre;
                document.getElementById('ficha-nombre').textContent = mascotaSeleccionada.nombre;
                document.getElementById('ficha-sede').textContent = btn.dataset.sede || 'Sede Animapp';
                document.getElementById('ficha-especie').textContent = btn.dataset.especie || '-';
                document.getElementById('ficha-raza').textContent = btn.dataset.raza || 'Mestizo';
                document.getElementById('ficha-edad').textContent = btn.dataset.edad || 'No especificada';
                document.getElementById('ficha-imagen').src = btn.dataset.imagen;
                document.getElementById('ficha-descripcion').textContent = btn.dataset.descripcion || '';

                modalFicha.style.display = 'block';
            });
        });

        document.getElementById('btn-cerrar-ficha').addEventListener('click', () => modalFicha.style.display = 'none');
        document.getElementById('btn-volver-catalogo').addEventListener('click', () => modalFicha.style.display = 'none');

        // 2. Pasar de la Ficha Ampliada al Formulario de Solicitud
        document.getElementById('btn-abrir-formulario-adopcion').addEventListener('click', () => {
            modalFicha.style.display = 'none';

            if (!estaLogueado) {
                Swal.fire({
                    title: "Inicia sesión para adoptar",
                    text: "Debes tener una cuenta activa en Animapp para enviar tu solicitud de adopción.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#005f73",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Iniciar sesión",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = urlLogin;
                    }
                });
                return;
            }

            document.getElementById('modal-nombre-mascota').textContent = mascotaSeleccionada.nombre;
            document.getElementById('input-mascota-id').value = mascotaSeleccionada.id;
            document.getElementById('input-nombre-mascota').value = mascotaSeleccionada.nombre;
            actualizarPreguntasCondicionales();
            modalForm.style.display = 'block';
        });

        document.getElementById('btn-cerrar-modal').addEventListener('click', () => modalForm.style.display = 'none');

        window.addEventListener('click', (e) => {
            if (e.target === modalFicha) modalFicha.style.display = 'none';
            if (e.target === modalForm) modalForm.style.display = 'none';
        });

        // 3. Preguntas Condicionales Dinámicas según lo que elija el usuario
        function actualizarPreguntasCondicionales() {
            const v1 = document.getElementById('select-c1-entorno').value;
            document.getElementById('extra-c1-vivienda').hidden = !['4', '3', '2'].includes(v1);

            const v2 = document.getElementById('select-c2-familia').value;
            document.getElementById('extra-c2-familia').hidden = !['4', '3', '2'].includes(v2);

            const v3 = document.getElementById('select-c3-tiempo').value;
            document.getElementById('extra-c3-tiempo').hidden = !['3', '2', '1'].includes(v3);

            const v5 = document.getElementById('select-c5-experiencia').value;
            document.getElementById('extra-c5-primerizo').hidden = !['4', '3', '2'].includes(v5);

            const v6 = document.getElementById('select-c6-mascotas').value;
            document.getElementById('extra-c6-mascotas').hidden = !['4', '3', '2', '1'].includes(v6);
        }

        ['select-c1-entorno', 'select-c2-familia', 'select-c3-tiempo', 'select-c5-experiencia', 'select-c6-mascotas'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('change', actualizarPreguntasCondicionales);
        });

        // 4. Apadrinamiento y Voluntariado
        const btnApadrinar = document.getElementById('btn-apadrinar');
        if (btnApadrinar) {
            btnApadrinar.addEventListener('click', () => {
                const selectDias = document.getElementById("periodo-aporte");
                const valorSeleccionado = selectDias.value;
                const textoSeleccionado = selectDias.options[selectDias.selectedIndex].text;

                if (isNaN(valorSeleccionado)) {
                    Swal.fire({
                        title: "¡Gracias por tu generosidad!",
                        text: "Has seleccionado: " + textoSeleccionado + ". Nos pondremos en contacto contigo para coordinar la entrega en nuestra sede de Animapp.",
                        icon: "success",
                        confirmButtonColor: "#005f73",
                        confirmButtonText: "Coordinar entrega"
                    });
                } else {
                    Swal.fire({
                        title: "¡Gracias por tu generosidad!",
                        text: "Has seleccionado apadrinar por un período de: " + textoSeleccionado + ". Te guiaremos al sistema de pago seguro.",
                        icon: "success",
                        confirmButtonColor: "#005f73",
                        confirmButtonText: "Continuar con el pago"
                    });
                }
            });
        }

        const btnVoluntario = document.getElementById('btn-voluntario');
        if (btnVoluntario) {
            btnVoluntario.addEventListener('click', () => {
                Swal.fire({
                    title: "¡Únete a nuestro equipo!",
                    text: "Nos alegra mucho tu interés en ser voluntario en Animapp. Te redirigiremos al registro de voluntarios.",
                    icon: "info",
                    confirmButtonColor: "#2a9d8f",
                    confirmButtonText: "Inscribirme"
                });
            });
        }
    });
</script>
@endpush