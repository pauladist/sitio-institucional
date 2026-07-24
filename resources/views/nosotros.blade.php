@extends('layouts.app')

@section('contenido')

<div class="mb-5">

    <small class="text-uppercase text-secondary fw-semibold">
        Institución
    </small>

    <h1 class="mt-2">
        Sobre Nosotros
    </h1>

    <p class="text-muted">
        El Hospital Universitario se caracteriza por brindar una atención
        centrada en las personas, promoviendo la calidad, la innovación y el
        compromiso con la comunidad.
    </p>

</div>


<div class="row g-4">

    <div class="col-lg-6">

        <div class="card h-100">

            <div class="card-body">

                <span class="material-symbols-outlined">
                    flag
                </span>

                <h4 class="mt-3">
                    Nuestra Misión
                </h4>

                <p>
                    Brindar servicios de salud de calidad, promoviendo la
                    prevención, el diagnóstico y el tratamiento integral de los
                    pacientes mediante un equipo interdisciplinario.
                </p>

            </div>

        </div>

    </div>


    <div class="col-lg-6">

        <div class="card h-100">

            <div class="card-body">

                <span class="material-symbols-outlined">
                    visibility
                </span>

                <h4 class="mt-3">
                    Nuestra Visión
                </h4>

                <p>
                    Ser una institución referente en atención médica,
                    formación profesional e innovación tecnológica,
                    comprometida con la mejora continua.
                </p>

            </div>

        </div>

    </div>

</div>


<div class="card mt-4">

    <div class="card-body">

        <h4 class="mb-4">

            <span class="material-symbols-outlined me-2">
                workspace_premium
            </span>

            Nuestros Valores

        </h4>

        <div class="row">

            <div class="col-md-4">

                <p>
                    <strong>Compromiso</strong><br>
                    Trabajamos con responsabilidad y dedicación hacia nuestros pacientes.
                </p>

            </div>

            <div class="col-md-4">

                <p>
                    <strong>Respeto</strong><br>
                    Promovemos un trato humano, inclusivo y ético en cada atención.
                </p>

            </div>

            <div class="col-md-4">

                <p>
                    <strong>Innovación</strong><br>
                    Incorporamos nuevas tecnologías para mejorar nuestros servicios.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection