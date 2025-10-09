<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - Sistema de Votación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #f8f9fa, #e9ecef);
            min-height: 100vh;
        }
        header {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 1.5rem 0;
            margin-bottom: 2rem;
            text-align: center;
        }
        .profile-card {
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 2rem;
            max-width: 800px;
            margin: auto;
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
        }
        .profile-photo {
            flex: 1 1 200px;
            max-width: 200px;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .profile-photo img {
            width: 100%;
            display: block;
        }
        .profile-info {
            flex: 2 1 300px;
        }
        .profile-info h3 {
            color: #343a40;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .profile-info p {
            color: #495057;
            font-size: 1rem;
            margin-bottom: 0.6rem;
        }
        .btn-primary-custom {
            background-color: #4c6ef5;
            color: white;
            font-weight: 600;
            border-radius: 0.75rem;
            padding: 0.9rem 1.2rem;
            font-size: 1rem;
            margin-top: 1.5rem;
            display: inline-block;
            transition: all 0.3s;
            text-decoration: none;
        }
        .btn-primary-custom:hover {
            background-color: #3b5bdb;
            transform: translateY(-2px);
        }
        .dni-header {
            background-color: #4c6ef5;
            color: white;
            padding: 0.8rem 1rem;
            border-radius: 0.75rem 0.75rem 0 0;
            font-weight: 600;
            margin-bottom: 1rem;
            text-align: center;
        }
        @media (max-width: 576px){
            .profile-card { flex-direction: column; align-items: center; }
            .profile-info { text-align: center; }
        }
    </style>
</head>
<body>

<header>
    <h2><i class="bi bi-person-circle text-primary"></i> Perfil del Usuario</h2>
</header>

<div class="profile-card">
    <div class="profile-photo">
        <img src="{{ asset('users/' . $userKey . '.jpg') }}" alt="Foto de {{ $usuario['nombre'] }}">
    </div>

    <div class="profile-info">
        <div class="dni-header">Frente de DNI - Virtual</div>
        <h3>{{ $usuario['nombre'] }}</h3>
        <p><strong>Edad:</strong> {{ $usuario['edad'] }}</p>
        <p><strong>DNI:</strong> {{ $usuario['dni'] }}</p>
        <p><strong>Email:</strong> {{ $usuario['email'] }}</p>
        <p><strong>Curso:</strong> {{ $usuario['curso'] ?? 'Sin asignar' }}</p>

        <p><strong>Mesa asignada:</strong> Mesa {{ $usuario['mesa'] ?? 'No asignada' }}</p>


        <a href="{{ url('/inicio') }}" class="btn-primary-custom">
            <i class="bi bi-arrow-left-circle"></i> Volver al inicio
        </a>
    </div>
</div>

<footer class="text-center mt-5 mb-3 text-muted">
    &copy; 2025 Sistema de Votación | Gobierno de Misiones
</footer>

</body>
</html>
