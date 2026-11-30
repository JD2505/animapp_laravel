@extends('layouts.app')

@section('title', 'Vacunación y Desparasitación - Animapp')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/vacunacion.css') }}">
@endpush

@section('content')
    <!-- BANNER DE ENCABEZADO -->
    <section class="servicio-hero">
        <div class="hero-overlay">
            <h1>Vacunación y Desparasitación</h1>
            <p>Protege la vida de tu mascota con biológicos certificados y un control inmunológico y antiparasitario preventivo.</p>
        </div>
    </section>

    <!-- DETALLE DEL SERVICIO -->
    <section class="servicio-seccion container">
        <div class="grid-2-col">
            <div class="texto-servicio">
                <span class="badge-subtitulo">Inmunización & Control Antiparasitario</span>
                <h2>Protección Preventiva para Caninos y Felinos</h2>
                <p>En <strong>Animapp</strong> mantenemos los más altos estándares en la conservación de la cadena de frío de nuestros biológicos y protocolos de desparasitación interna y externa. El esquema regular protege a tus animales contra enfermedades infectocontagiosas y parásitos.</p>
                
                <h3>Esquemas Disponibles:</h3>
                <ul class="lista-servicios">
                    <li><i class="fa-solid fa-syringe"></i> <strong>Caninos:</strong> Pentavalente/Hexavalente, Parvovirus, Traqueobronquitis y Rabia.</li>
                    <li><i class="fa-solid fa-syringe"></i> <strong>Felinos:</strong> Triple Felina, Leucemia Felina y Rabia.</li>
                    <li><i class="fa-solid fa-shield-virus"></i> <strong>Desparasitación Integral:</strong> Control periódico interno y externo adaptado al peso y edad.</li>
                    <li><i class="fa-solid fa-file-medical"></i> Expedición y actualización del carné digital de vacunación y desparasitación.</li>
                    <li><i class="fa-solid fa-stethoscope"></i> Valoración médica básica antes de cada aplicación.</li>
                </ul>

                <div class="aviso-registro">
                    @auth
                        <p><i class="fa-solid fa-circle-check"></i> Ya iniciaste sesión como <strong>{{ Auth::user()->nombre }}</strong>. Programa la vacunación y desparasitación de tu mascota ahora mismo.</p>
                        <a href="{{ route('citas') }}" class="btn-agendar-cita">Agendar Vacunación y Desparasitación</a>
                    @else
                        <p><i class="fa-solid fa-circle-info"></i> Para programar la vacunación y desparasitación de tu mascota y llevar el registro de su carné digital, crea tu cuenta en nuestra plataforma.</p>
                        <a href="{{ route('register') }}" class="btn-agendar-cita">Agendar Vacunación y Desparasitación</a>
                    @endauth
                </div>
            </div>

            <div class="imagen-servicio-box">
                <img src="{{ asset('img/imagenvacunacion.png') }}" alt="Vacunación y desparasitación veterinaria">
            </div>
        </div>
    </section>
@endsection