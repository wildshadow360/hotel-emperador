<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hotel El Emperador | Espinar, Cusco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #14111d;
            --bg-card: rgba(255, 255, 255, 0.03);
            --gold: #e2be6f;
            --gold-soft: rgba(226, 190, 111, 0.16);
            --gold-border: rgba(226, 190, 111, 0.25);
        }
        body {
            background-color: var(--bg-dark);
            color: #f5f2eb;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .gold-text {
            color: var(--gold) !important;
        }
        .navbar, footer {
            border-color: rgba(226, 190, 111, 0.16) !important;
        }
        .hero-card, .info-card {
            background-color: var(--bg-card);
            border: 1px solid var(--gold-border);
            border-radius: 1rem;
        }
        .room-badge {
            background-color: var(--gold-soft);
            color: var(--gold);
            font-weight: 600;
        }
        .btn-gold {
            background-color: var(--gold);
            color: #14111d;
            font-weight: 700;
            border: none;
        }
        .btn-gold:hover {
            background-color: #ebd090;
            color: #14111d;
        }
        .btn-outline-gold {
            color: var(--gold);
            border-color: rgba(226, 190, 111, 0.45);
        }
        .btn-outline-gold:hover {
            background-color: rgba(226, 190, 111, 0.12);
            color: var(--gold);
            border-color: var(--gold);
        }
        .brand-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 12px;
            padding: 6px;
            background-color: rgba(226, 190, 111, 0.1);
        }
        .modal-content {
            background-color: #191524;
            color: #f5f2eb;
            border: 1px solid var(--gold-border);
            border-radius: 1rem;
        }
        .form-control, .form-select {
            background-color: #120f1a;
            border-color: rgba(226, 190, 111, 0.25);
            color: #f5f2eb;
        }
        .form-control:focus, .form-select:focus {
            background-color: #120f1a;
            border-color: var(--gold);
            color: #f5f2eb;
            box-shadow: 0 0 0 0.2rem rgba(226, 190, 111, 0.18);
        }
    </style>
</head>
<body>
    <!-- Barra superior -->
    <nav class="navbar navbar-expand-lg py-3 border-bottom sticky-top" style="background-color: rgba(20, 17, 29, 0.95); backdrop-filter: blur(8px);">
        <div class="container">
            <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center gap-2 text-decoration-none m-0">
                <img src="{{ asset('images/logo-emperador.svg') }}" alt="Logo Hotel El Emperador" class="brand-logo" onerror="this.style.display='none'">
                <span class="fw-bold gold-text">♛ Hotel El Emperador</span>
            </a>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="#habitaciones" class="btn btn-sm btn-outline-gold d-none d-md-inline-block">Habitaciones</a>
                <a href="#servicios" class="btn btn-sm btn-outline-gold d-none d-md-inline-block">Servicios</a>
                <button type="button" class="btn btn-sm btn-gold px-3" data-bs-toggle="modal" data-bs-target="#reservaClienteModal">
                    Reservar ahora
                </button>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-gold px-3">Ir al panel</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-gold px-3">Iniciar sesión</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Portada principal -->
    <main class="container py-5">
        @if (session('reserva_ok'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('reserva_ok') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        <div class="hero-card p-4 p-md-5 shadow-lg mb-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge rounded-pill px-3 py-2 mb-3 room-badge">
                        Espinar, Cusco · Descanso, confort y atención personalizada
                    </span>
                    <h1 class="display-5 fw-bold gold-text mb-3">
                        Bienvenido a Hotel El Emperador
                    </h1>
                    <p class="lead mb-4" style="color: #d6d1c4;">
                        Disfruta de habitaciones cómodas, atención las 24 horas y una estadía tranquila en Espinar. Reserva tu habitación en minutos o accede al panel de administración.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <button type="button" class="btn btn-gold btn-lg px-4" data-bs-toggle="modal" data-bs-target="#reservaClienteModal">
                            Reservar habitación
                        </button>
                        <a href="#habitaciones" class="btn btn-outline-gold btn-lg px-4">
                            Ver habitaciones
                        </a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-gold btn-lg px-4">Abrir Panel</a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="info-card p-3 h-100">
                                <div class="fs-5 fw-bold gold-text">24 / 7</div>
                                <div class="fw-semibold mb-1">Recepción</div>
                                <small style="color: #b8b2a6;">Atención continua para check-in y consultas.</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-card p-3 h-100">
                                <div class="fs-5 fw-bold gold-text">Wi-Fi</div>
                                <div class="fw-semibold mb-1">Alta velocidad</div>
                                <small style="color: #b8b2a6;">Conexión estable en habitaciones y áreas comunes.</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-card p-3 h-100">
                                <div class="fs-5 fw-bold gold-text">Limpieza</div>
                                <div class="fw-semibold mb-1">Estándar diario</div>
                                <small style="color: #b8b2a6;">Habitaciones higienizadas antes de cada ingreso.</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-card p-3 h-100">
                                <div class="fs-5 fw-bold gold-text">Céntrico</div>
                                <div class="fw-semibold mb-1">Espinar, Cusco</div>
                                <small style="color: #b8b2a6;">Fácil acceso a comercios y transporte local.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tipos de habitación -->
        <section id="habitaciones" class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <span class="small text-uppercase gold-text fw-semibold">Alojamiento</span>
                    <h2 class="h3 fw-bold mb-0">Nuestras habitaciones</h2>
                </div>
                <small style="color: #b8b2a6;">Tarifas referenciales por noche · Consulta disponibilidad al reservar</small>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="info-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge room-badge mb-2">Individual / Pareja</span>
                            <h3 class="h5 fw-bold gold-text">Habitación Simple</h3>
                            <p class="small mb-3" style="color: #cfc9bc;">
                                Ideal para viajes de trabajo o estadías cortas, con cama confortable, TV y baño privado.
                            </p>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 mb-3">Desde S/ 70.00 <span class="small fw-normal" style="color: #b8b2a6;">/ noche</span></div>
                            <button type="button" class="btn btn-outline-gold w-100 btn-reservar-tipo" data-tipo="Habitación Simple" data-bs-toggle="modal" data-bs-target="#reservaClienteModal">
                                Reservar Simple
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge room-badge mb-2">Más solicitada</span>
                            <h3 class="h5 fw-bold gold-text">Habitación Doble / Matrimonial</h3>
                            <p class="small mb-3" style="color: #cfc9bc;">
                                Mayor amplitud y descanso superior para parejas o compañeros de viaje, con agua caliente y TV.
                            </p>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 mb-3">Desde S/ 120.00 <span class="small fw-normal" style="color: #b8b2a6;">/ noche</span></div>
                            <button type="button" class="btn btn-gold w-100 btn-reservar-tipo" data-tipo="Habitación Doble / Matrimonial" data-bs-toggle="modal" data-bs-target="#reservaClienteModal">
                                Reservar Doble / Matrimonial
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge room-badge mb-2">Grupos / Familia</span>
                            <h3 class="h5 fw-bold gold-text">Suite / Familiar</h3>
                            <p class="small mb-3" style="color: #cfc9bc;">
                                Espacio cómodo pensado para familias o estancias prolongadas con excelente iluminación y confort.
                            </p>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 mb-3">Desde S/ 160.00 <span class="small fw-normal" style="color: #b8b2a6;">/ noche</span></div>
                            <button type="button" class="btn btn-outline-gold w-100 btn-reservar-tipo" data-tipo="Suite / Familiar" data-bs-toggle="modal" data-bs-target="#reservaClienteModal">
                                Reservar Familiar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Servicios y cómo reservar -->
        <section id="servicios" class="row g-4">
            <div class="col-lg-6">
                <div class="info-card p-4 h-100">
                    <h2 class="h4 fw-bold gold-text mb-3">Servicios incluidos</h2>
                    <ul class="list-unstyled mb-0 d-grid gap-2" style="color: #d6d1c4;">
                        <li>• Baño privado con agua caliente las 24 horas.</li>
                        <li>• Wi-Fi disponible para trabajo remoto o entretenimiento.</li>
                        <li>• Limpieza y orden de habitación.</li>
                        <li>• Atención rápida en recepción y apoyo en tu estadía.</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="info-card p-4 h-100">
                    <h2 class="h4 fw-bold gold-text mb-3">Reserva fácil para clientes</h2>
                    <p style="color: #d6d1c4;">
                        Haz clic en <strong>Reservar ahora</strong>, elige el tipo de habitación, tus fechas de ingreso y salida, y deja tus datos de contacto para registrar tu reserva.
                    </p>
                    <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#reservaClienteModal">
                        Completar solicitud de reserva
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="py-3 border-top text-center small mt-auto" style="color: #9f998c;">
        Hotel El Emperador · Espinar, Cusco · Laravel 12 + AdminLTE 4
    </footer>

    <!-- Modal de Reserva para Clientes -->
    <div class="modal fade" id="reservaClienteModal" tabindex="-1" aria-labelledby="reservaClienteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-secondary-subtle">
                    <h5 class="modal-title fw-bold gold-text" id="reservaClienteModalLabel">♛ Solicitar Reserva · Hotel El Emperador</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <form id="formReservaCliente" method="POST" action="{{ route('reservations.public.store') }}">
                    @csrf
                    <div class="modal-body">
                        @if (session('reserva_ok'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('reserva_ok') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label small">Nombre completo</label>
                            <input type="text" name="cliente_nombre" value="{{ old('cliente_nombre') }}" class="form-control" placeholder="Ej. Juan Pérez Quispe" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label small">Teléfono / WhatsApp</label>
                                <input type="text" name="cliente_telefono" value="{{ old('cliente_telefono') }}" class="form-control" placeholder="Ej. 987 654 321" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small">Tipo de habitación</label>
                                <select name="tipo_habitacion" id="tipoHabitacionSelect" class="form-select">
                                    <option value="Habitación Simple" {{ old('tipo_habitacion') == 'Habitación Simple' ? 'selected' : '' }}>Habitación Simple</option>
                                    <option value="Habitación Doble / Matrimonial" {{ old('tipo_habitacion', 'Habitación Doble / Matrimonial') == 'Habitación Doble / Matrimonial' ? 'selected' : '' }}>Habitación Doble / Matrimonial</option>
                                    <option value="Suite / Familiar" {{ old('tipo_habitacion') == 'Suite / Familiar' ? 'selected' : '' }}>Suite / Familiar</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label small">Fecha de ingreso</label>
                                <input type="date" name="fecha_ingreso" value="{{ old('fecha_ingreso') }}" class="form-control" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small">Fecha de salida</label>
                                <input type="date" name="fecha_salida" value="{{ old('fecha_salida') }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label small">Comentarios o preferencia (opcional)</label>
                            <textarea name="notas" rows="2" class="form-control" placeholder="Ej. Llegada por la noche, piso bajo...">{{ old('notas') }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary-subtle">
                        <button type="button" class="btn btn-outline-gold" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-gold">Enviar solicitud de reserva</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.btn-reservar-tipo').forEach(btn => {
            btn.addEventListener('click', () => {
                const tipo = btn.getAttribute('data-tipo');
                const select = document.getElementById('tipoHabitacionSelect');
                if (tipo && select) {
                    select.value = tipo;
                }
            });
        });
    </script>

    @if (session('reserva_ok') || $errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('reservaClienteModal');
            if (modalEl && window.bootstrap) {
                new bootstrap.Modal(modalEl).show();
            }
        });
    </script>
    @endif
</body>

</html>