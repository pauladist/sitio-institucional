@extends('layouts.app')

@section('contenido')

<div class="mb-5">

    <small class="text-uppercase text-secondary fw-semibold">
        Servicios
    </small>

    <h1 class="mt-2">
        Nuestros Servicios
    </h1>

    <p class="text-muted">
        El Hospital Universitario brinda atención integral a la comunidad,
        ofreciendo diferentes servicios médicos y de apoyo con el objetivo de
        garantizar una atención segura y de calidad.
    </p>

</div>


<div class="row g-4">

    <div class="col-md-6">

        <div class="card h-100">

            <div class="card-body">

                <span class="material-symbols-outlined">
                    medical_services
                </span>

                <h4 class="mt-3">
                    Consultas Médicas
                </h4>

                <p>
                    Atención en diversas especialidades con profesionales
                    capacitados y turnos programados.
                </p>

            </div>

        </div>

    </div>


    <div class="col-md-6">

        <div class="card h-100">

            <div class="card-body">

                <span class="material-symbols-outlined">
                    biotech
                </span>

                <h4 class="mt-3">
                    Laboratorio
                </h4>

                <p>
                    Estudios clínicos y análisis realizados con equipamiento
                    moderno y personal especializado.
                </p>

            </div>

        </div>

    </div>


    <div class="col-md-6">

        <div class="card h-100">

            <div class="card-body">

                <span class="material-symbols-outlined">
                    monitor_heart
                </span>

                <h4 class="mt-3">
                    Diagnóstico por Imágenes
                </h4>

                <p>
                    Radiografías, ecografías y otros estudios para acompañar el
                    diagnóstico y tratamiento de los pacientes.
                </p>

            </div>

        </div>

    </div>


    <div class="col-md-6">

        <div class="card h-100">

            <div class="card-body">

                <span class="material-symbols-outlined">
                    emergency
                </span>

                <h4 class="mt-3">
                    Guardia
                </h4>

                <p>
                    Servicio de atención de urgencias disponible las 24 horas,
                    todos los días del año.
                </p>

            </div>

        </div>

    </div>

</div>


<div class="mt-5 p-4 bg-white rounded-4 shadow-sm">

    <div class="row align-items-center">

        <div class="col-md-9">

            <h3 class="mb-2">
                Comprometidos con la salud de la comunidad
            </h3>

            <p class="mb-0 text-muted">
                Nuestro compromiso es brindar una atención accesible, humana y
                de calidad, acompañando a cada paciente durante todo su proceso
                de atención.
            </p>

        </div>

        <div class="col-md-3 text-md-end mt-3 mt-md-0">

            <a href="/contacto" class="btn btn-primary">
                Contactar
            </a>

        </div>

    </div>

</div>

@endsection