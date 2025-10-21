
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Boleta Única</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f5f5f5; }
    .boleta { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; }
    .candidato {
      background: white;
      border: 2px solid #ccc;
      border-radius: 8px;
      width: 180px;
      padding: 15px;
      text-align: center;
      cursor: pointer;
      transition: 0.2s;
    }
    .candidato:hover { border-color: #007bff; }
    .candidato input { display: none; }
    .candidato.seleccionado { border-color: #007bff; background: #e7f1ff; }
    .candidato.disabled { opacity: 0.6; cursor: not-allowed; }
  </style>
</head>
<body>
  <div class="container mt-4">
    <h2 class="text-center mb-3">Boleta Única</h2>

    @if(session('success'))
      <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger text-center">{{ session('error') }}</div>
    @endif

    @if(isset($yaVoto) && $yaVoto)
      <div class="alert alert-warning text-center">
        ⚠️ Ya has votado. Solo se permite un voto por usuario.<br>
        Serás redirigido automáticamente en <span id="contador">5</span> segundos.
      </div>

      <script>
        let segundos = 5;
        const contadorSpan = document.getElementById('contador');

        const intervalo = setInterval(() => {
          segundos--;
          contadorSpan.textContent = segundos;
          if(segundos <= 0){
            clearInterval(intervalo);
            window.location.href = "{{ route('inicio') }}";
          }
        }, 1000);
      </script>
    @endif

    <form id="formVoto" action="{{ route('votar.guardar') }}" method="POST">
      @csrf

<div class="boleta">
    @php
        $candidatosPorCurso = [
            '1ro' => [
                ['nombre' => 'Partido Aventura', 'numero' => '101', 'color' => '#8a2be2', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/db/Tipos_de_verde.png'],
                ['nombre' => 'Movimiento Joven', 'numero' => '102', 'color' => '#ff7f50', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/db/Shades_of_orange.svg'],
                ['nombre' => 'Frente Futuro', 'numero' => '103', 'color' => '#00bfff', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/52/Tipos_de_azules.png']
            ],
            '2do' => [
                ['nombre' => 'Alianza Saber', 'numero' => '201', 'color' => '#8a2be2', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/db/Tipos_de_verde.png'],
                ['nombre' => 'Partido Avance', 'numero' => '202', 'color' => '#ff7f50', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/db/Shades_of_orange.svg'],
                ['nombre' => 'Nuevo Horizonte', 'numero' => '203', 'color' => '#00bfff', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/52/Tipos_de_azules.png']
            ],
            '3ro' => [
                ['nombre' => 'Frente Unidad', 'numero' => '301', 'color' => '#8a2be2', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/db/Tipos_de_verde.png'],
                ['nombre' => 'Partido Innovación', 'numero' => '302', 'color' => '#ff7f50', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/db/Shades_of_orange.svg'],
                ['nombre' => 'Cultura y Cambio', 'numero' => '303', 'color' => '#00bfff', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/52/Tipos_de_azules.png']
            ],
            '4to' => [
                ['nombre' => 'Revolución Verde', 'numero' => '401', 'color' => '#8a2be2', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/db/Tipos_de_verde.png'],
                ['nombre' => 'Fuerza Estudiantil', 'numero' => '402', 'color' => '#ff7f50', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/db/Shades_of_orange.svg'],
                ['nombre' => 'Progreso', 'numero' => '403', 'color' => '#00bfff', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/52/Tipos_de_azules.png']
            ],
            '5to' => [
                ['nombre' => 'Líderes del Mañana', 'numero' => '501', 'color' => '#8a2be2', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/72/Violet_Purple_Color.svg/1200px-Violet_Purple_Color.svg.png'],
                ['nombre' => 'Alianza Evolución', 'numero' => '502', 'color' => '#ff7f50', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/db/Shades_of_orange.svg'],
                ['nombre' => 'Renovación Total', 'numero' => '503', 'color' => '#00bfff', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/52/Tipos_de_azules.png']
            ],
        ];

        $curso = Auth::user()->curso ?? '1ro';
        $candidatos = $candidatosPorCurso[$curso] ?? $candidatosPorCurso['1ro'];
    @endphp

    @foreach($candidatos as $candidato)
        <label class="candidato @if($yaVoto) disabled @endif" style="border-color: {{ $candidato['color'] }}">
            <input type="radio" name="candidato" value="{{ $candidato['nombre'] }}" required @if($yaVoto) disabled @endif>
            <strong>{{ $candidato['nombre'] }}</strong>
            <p>Número: {{ $candidato['numero'] }}</p>
            <div><img src="{{ $candidato['logo'] }}" alt="Logo {{ $candidato['nombre'] }}" style="max-width:100px;"></div>
        </label>
    @endforeach

    <!-- Voto en blanco -->
    <label class="candidato @if($yaVoto) disabled @endif" style="border-color: #cccccc">
        <input type="radio" name="candidato" value="Voto en blanco" required @if($yaVoto) disabled @endif>
        <strong>Voto en blanco</strong>
        <p>Número: 0</p>
        <div><img src="https://upload.wikimedia.org/wikipedia/commons/5/57/Blancos.png" alt="Voto en blanco" style="max-width:100px;"></div>
    </label>
</div>


      <button type="submit" class="btn btn-primary w-100 mt-4" @if($yaVoto) disabled @endif>
        Confirmar voto
      </button>
    </form>
  </div>

  <script>
    const opciones = document.querySelectorAll('.candidato');
    opciones.forEach(op => {
      op.addEventListener('click', () => {
        opciones.forEach(o => o.classList.remove('seleccionado'));
        op.classList.add('seleccionado');
      });
    });
  </script>
</body>
</html>
