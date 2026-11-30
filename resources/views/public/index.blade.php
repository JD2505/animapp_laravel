@extends('layouts.app')

@section('title', 'Inicio - Animapp')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/carrusel.css') }}">
    <link rel="stylesheet" href="{{ asset('css/informacion.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nosotrosIndex.css') }}">
@endpush

@section('content')
    <!-- BANNER / SECCIÓN "SOBRE NOSOTROS" -->
    <section class="container my-4">
        <div class="p-5 text-white rounded position-relative overflow-hidden shadow-sm hero-nosotros d-flex align-items-center">
            <div class="col-md-7 px-0">
                <h1 class="display-5 fw-bold text-white">Sobre Nosotros</h1>
                <p class="lead my-3 text-light">Conoce a nuestro equipo de especialistas y el compromiso que tenemos con el cuidado de tu mascota.</p>
                <div>
                    <a href="{{ route('nosotros') }}" class="btn btn-primary px-4 py-2 fw-bold">Conocer más</a>
                </div>
            </div>
        </div>
    </section>

    <!-- SECCIÓN DE NUESTROS SERVICIOS PRINCIPALES -->
    <section class="container my-5">
        <div class="row">
            <div class="col-12 mb-4 text-center">
                <span class="badge bg-light text-primary border mb-2 px-3 py-1">Lo que ofrecemos</span>
                <h2 class="fw-bold text-dark">Nuestros Servicios Principales</h2>
                <div class="linea-titulo mx-auto mt-2"></div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Tarjeta 1: Jornada de Vacunación y Desparasitación -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <img src="{{ asset('img/despara.jpeg') }}" class="card-img-top img-servicio-inicio" alt="Jornada de Vacunación y Desparasitación">
                    <div class="card-body p-4 d-flex flex-column">
                        <h4 class="card-title fw-bold text-dark">Jornada de Vacunación y Desparasitación</h4>
                        <p class="card-text text-muted flex-grow-1">
                            Mantén su esquema al día y protégelo contra parásitos internos y externos con productos certificados y control médico especializado.
                        </p>
                        <div class="mt-3">
                            <a href="{{ route('vacunacion') }}" class="btn btn-primary px-4">Conocer más</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 2: Servicio de Guardería -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <img src="{{ asset('img/guarderia.jpg') }}" class="card-img-top img-servicio-inicio" alt="Servicio de Guardería">
                    <div class="card-body p-4 d-flex flex-column">
                        <h4 class="card-title fw-bold text-dark">Servicio de Guardería</h4>
                        <p class="card-text text-muted flex-grow-1">
                            Espacios seguros, recreación supervisada y cuidado continuo para que tu mascota esté tranquila y acompañada mientras no estás en casa.
                        </p>
                        <div class="mt-3">
                            <a href="{{ route('guarderia') }}" class="btn btn-primary px-4">Conocer más</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection