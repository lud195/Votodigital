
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
      @php
      $candidatosPorCurso = [
          '1ro' => ['Partido Aventura', 'Movimiento Joven', 'Frente Futuro'],
          '2do' => ['Alianza Saber', 'Partido Avance', 'Nuevo Horizonte'],
          '3ro' => ['Frente Unidad', 'Partido Innovación', 'Cultura y Cambio'],
          '4to' => ['Revolución Verde', 'Fuerza Estudiantil', 'Progreso'],
          '5to' => ['Líderes del Mañana', 'Alianza Evolución', 'Renovación Total'],
      ];

      $curso = Auth::user()->curso ?? '1ro';
      $candidatos = $candidatosPorCurso[$curso] ?? $candidatosPorCurso['1ro'];
      @endphp

      <div class="boleta">
        @foreach($candidatos as $partido)
          <label class="candidato @if($yaVoto) disabled @endif">
            <input type="radio" name="candidato" value="{{ $partido }}" required @if($yaVoto) disabled @endif>
            <strong>{{ $partido }}</strong>
            <div><img src="https://via.placeholder.com/100x80" alt="Logo"></div>
          </label>
        @endforeach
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
