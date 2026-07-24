@extends('layouts.app')

@section('contenido')

<div class="hero">

    <div class="row align-items-center">

        <div class="col-lg-7">

            <small class="text-uppercase text-secondary fw-semibold">
                Sistema Institucional
            </small>

            <h1 class="mt-2">
                Bienvenido al Hospital Universitario
            </h1>

            <p class="mt-4">
                Este sitio institucional fue desarrollado utilizando Laravel
                como práctica del patrón MVC. Permite recorrer las diferentes
                secciones del sitio mediante rutas, controladores y vistas Blade,
                manteniendo una estructura organizada y fácil de mantener.
            </p>

            <div class="mt-4">

                <a href="/servicios" class="btn btn-primary me-2">
                    Ver servicios
                </a>

                <a href="/contacto" class="btn btn-outline-primary">
                    Contacto
                </a>

            </div>

        </div>

        <div class="col-lg-5 text-center">

            <span class="material-symbols-outlined"
                style="font-size:180px;color:#003764;opacity:.15;">
                local_hospital
            </span>

        </div>

    </div>

</div>


<div class="row mt-5 gy-4">

    <div class="col-md-4">

        <div class="card h-100">

            <div class="card-body text-center">

                <span class="material-symbols-outlined">
                    medical_services
                </span>

                <h5 class="mt-3">
                    Consultas Médicas
                </h5>

                <p>
                    Atención médica en diferentes especialidades con
                    profesionales altamente capacitados.
                </p>

            </div>

        </div>

    </div>


    <div class="col-md-4">

        <div class="card h-100">

            <div class="card-body text-center">

                <span class="material-symbols-outlined">
                    groups
                </span>

                <h5 class="mt-3">
                    Equipo Profesional
                </h5>

                <p>
                    Médicos, enfermeros y personal de salud comprometidos
                    con una atención integral y de calidad.
                </p>

            </div>

        </div>

    </div>


    <div class="col-md-4">

        <div class="card h-100">

            <div class="card-body text-center">

                <span class="material-symbols-outlined">
                    monitor_heart
                </span>

                <h5 class="mt-3">
                    Tecnología
                </h5>

                <p>
                    Equipamiento moderno que acompaña el diagnóstico,
                    tratamiento y seguimiento de los pacientes.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection