<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Votación</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Íconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #f8f9fa, #e9ecef);
        }

        header {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 1.5rem 0;
            margin-bottom: 2rem;
        }

        .welcome-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 3rem 2rem;
            max-width: 500px;
            margin: auto;
        }

        .welcome-card h3 {
            color: #343a40;
        }

        .welcome-card p {
            color: #6c757d;
        }

        .btn-access {
            padding: 0.9rem 1.2rem;
            font-size: 1.1rem;
            border-radius: 0.75rem;
        }

        .btn-primary { background-color: #4c6ef5; border: none; }
        .btn-primary:hover { background-color: #3b5bdb; }

        footer {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 3rem;
            padding: 1rem 0;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Header -->
    <header class="text-center">
        <h2 class="fw-bold m-0">
            <i class="bi bi-check2-square text-primary"></i> Sistema de Votación
        </h2>
    </header>

    <!-- Contenido principal -->
    <div class="container d-flex justify-content-center align-items-center flex-grow-1">
        <div class="welcome-card text-center">
            <h3 class="fw-bold mb-3">Bienvenido</h3>
            <p class="lead mb-4">Seleccione un método de acceso para comenzar a votar de manera segura y confiable.</p>

            <div class="d-grid gap-3">
                <!-- Botón login facial -->
                <a href="/face-login" class="btn btn-primary btn-access">
                    <i class="bi bi-camera"></i> Ingresar con Reconocimiento Facial
                </a>
            </div>
        </div>
    </div>

    <!-- Toast de confirmación de voto -->
    @if(session('success'))
        <div id="voteToast" class="toast align-items-center text-white bg-primary border-0 position-fixed bottom-0 end-0 m-3" role="alert" aria-live="assertive" aria-atomic="true" style="z-index: 1050;">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var toastEl = document.getElementById('voteToast');
                var toast = new bootstrap.Toast(toastEl, { delay: 2500 });
                toast.show();

                setTimeout(() => {
                    window.location.href = '/'; // redirige después del toast
                }, 2500);
            });
        </script>
    @endif

    <!-- Footer -->
    <footer class="text-center">
        <p>&copy; 2025 Sistema de Votación | Desarrollado por tu equipo</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

