@extends('layouts.app')

@section('contenido')

<div class="mb-5">

    <small class="text-uppercase text-secondary fw-semibold">
        Contacto
    </small>

    <h1 class="mt-2">
        ¿Cómo podemos ayudarte?
    </h1>

    <p class="text-muted">
        Si tenés alguna consulta o necesitás más información sobre nuestros
        servicios, podés comunicarte con nosotros a través de los siguientes
        medios o completar el formulario.
    </p>

</div>


<div class="row g-4">

    <!-- Formulario -->

    <div class="col-lg-7">

        <div class="card">

            <div class="card-body p-4">

                <h4 class="mb-4">

                    <span class="material-symbols-outlined me-2">
                        contact_mail
                    </span>

                    Formulario de contacto

                </h4>

                <form>

                    <div class="mb-3">

                        <label class="form-label">
                            Nombre completo
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Ingrese su nombre">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            placeholder="ejemplo@correo.com">

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Mensaje
                        </label>

                        <textarea
                            class="form-control"
                            rows="5"
                            placeholder="Escriba su consulta..."></textarea>

                    </div>

                    <button class="btn btn-primary" type="button">

                        Enviar consulta

                    </button>

                </form>

            </div>

        </div>

    </div>


    <!-- Información -->

    <div class="col-lg-5">

        <div class="card mb-4">

            <div class="card-body">

                <h4 class="mb-4">

                    Información

                </h4>

                <p>

                    <span class="material-symbols-outlined me-2">
                        location_on
                    </span>

                    Paso de los Andes 3051, Mendoza

                </p>

                <p>

                    <span class="material-symbols-outlined me-2">
                        call
                    </span>

                    (0261) 449-4000

                </p>

                <p>

                    <span class="material-symbols-outlined me-2">
                        mail
                    </span>

                    contacto@hospitaluniversitario.edu.ar

                </p>

                <p class="mb-0">

                    <span class="material-symbols-outlined me-2">
                        schedule
                    </span>

                    Lunes a Viernes de 8:00 a 20:00 hs.

                </p>

            </div>

        </div>

        <div class="card">

            <div class="card-body text-center">

                <span class="material-symbols-outlined"
                      style="font-size:55px;color:var(--secondary);">

                    support_agent

                </span>

                <h5 class="mt-3">

                    Atención personalizada

                </h5>

                <p class="mb-0">

                    Nuestro equipo está disponible para responder consultas y brindar orientación sobre los servicios del hospital.

                </p>

            </div>

        </div>

    </div>

</div>

@endsection