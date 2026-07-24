<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hospital Universitario</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #003764;
            --secondary: #C7A36E;
            --light: #F5F7FA;
            --text: #4b4b4b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {

            font-family: 'Montserrat', sans-serif;

            background: var(--light);

            color: var(--text);

        }

        .material-symbols-outlined {

            font-size: 24px;

            vertical-align: middle;

            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24;

        }

        /*================ NAVBAR ================*/

        .navbar {

            background: #fff;

            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);

            padding: 14px 0;

        }

        .navbar-brand {

            font-weight: 700;

            color: var(--primary) !important;

            font-size: 1.35rem;

        }

        .navbar-brand i {

            color: var(--secondary);

            margin-right: 6px;

        }

        .nav-link {

            color: #555 !important;

            font-weight: 500;

            margin-left: 15px;

            position: relative;

            transition: .3s;

        }

        .nav-link:hover {

            color: var(--primary) !important;

        }

        .nav-link::after {

            content: "";

            position: absolute;

            width: 0;

            left: 0;

            bottom: -5px;

            height: 2px;

            background: var(--secondary);

            transition: .3s;

        }

        .nav-link:hover::after {

            width: 100%;

        }

        /*================ CONTENIDO ================*/

        main {

            min-height: 75vh;

            padding: 45px 0;

        }

        h1 {

            color: var(--primary);

            font-weight: 700;

            margin-bottom: 20px;

        }

        h2 {

            color: var(--primary);

            font-weight: 600;

        }

        p {

            line-height: 1.8;

        }

        /*================ CARDS ================*/

        .card {

            border: none;

            border-radius: 16px;

            overflow: hidden;

            position: relative;

            box-shadow: 0 4px 12px rgba(0, 0, 0, .06);

            transition: .3s;

        }

        .card::before {

            content: "";

            position: absolute;

            top: 0;

            left: 0;

            width: 100%;

            height: 4px;

            background: var(--secondary);

        }

        .card:hover {

            transform: translateY(-5px);

            box-shadow: 0 12px 25px rgba(0, 0, 0, .12);

        }

        .card .material-symbols-outlined {

            font-size: 42px;

            color: var(--secondary);

            margin-bottom: 15px;

        }

        /*================ BOTONES ================*/

        .btn-primary {

            background: var(--primary);

            border: none;

            border-radius: 10px;

            padding: 10px 24px;

        }

        .btn-primary:hover {

            background: #002b4f;

        }

        .btn-outline-primary {

            border-color: var(--primary);

            color: var(--primary);

            border-radius: 10px;

        }

        .btn-outline-primary:hover {

            background: var(--primary);

        }

        /*================ HERO ================*/

        .hero {

            background: white;

            border-radius: 18px;

            padding: 60px;

            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);

        }

        .hero h1 {

            font-size: 2.7rem;

        }

        .hero p {

            font-size: 1.05rem;

            color: #666;

        }

        /*================ FOOTER ================*/

        footer {

            margin-top: 40px;

            background: white;

            border-top: 1px solid #ddd;

            text-align: center;

            padding: 25px;

            color: #666;

        }

        footer i {

            color: var(--secondary);

        }
    </style>

</head>

<body>

    <nav class="navbar navbar-expand-lg">

        <div class="container">

            <a class="navbar-brand" href="/">

                <span class="material-symbols-outlined me-2">
                    local_hospital
                </span>
                Hospital Universitario

            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse justify-content-end" id="menu">

                <div class="navbar-nav">

                    <a class="nav-link" href="/">Inicio</a>

                    <a class="nav-link" href="/servicios">Servicios</a>

                    <a class="nav-link" href="/nosotros">Nosotros</a>

                    <a class="nav-link" href="/contacto">Contacto</a>

                </div>

            </div>

        </div>

    </nav>

    <main>

        <div class="container">

            @yield('contenido')

        </div>

    </main>

    <footer>

        <p class="mb-1">

            <span class="material-symbols-outlined">
                local_hospital
            </span>

            Hospital Universitario

        </p>

        <small>

            Sitio institucional desarrollado con Laravel 12 · 2026

        </small>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
