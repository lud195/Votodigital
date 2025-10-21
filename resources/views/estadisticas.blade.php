<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Estadísticas de Votación</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family: 'Inter', sans-serif; background: #f7f9fc; color: #1c1e21; margin: 0; }
header { background: linear-gradient(90deg, #4e73df, #1cc88a); color: white; padding: 1rem 2rem; text-align: center; }
section { max-width: 1000px; margin: 2rem auto; padding: 1rem; }
h2 { color: #4e73df; margin-bottom: 1rem; text-align: center; }
select { padding: 8px 12px; border-radius: 8px; border: 1px solid #ccc; margin-bottom: 1.5rem; width: 200px; display: block; margin-left: auto; margin-right: auto; }

/* Contenedor de gráficos */
.chart-container {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
    justify-content: center;
}

.card {
    background: #fff;
    border-radius: 16px;
    padding: 1rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    flex: 1 1 400px; /* ancho mínimo 400px, se adapta al contenedor */
}

canvas { max-width: 100%; height: 250px; }
</style>
</head>
<body>

<header>
    <h1>Estadísticas de Votación</h1>
</header>

<section>
    <label for="cursoSelect">Selecciona un curso:</label>
    <select id="cursoSelect">
        @foreach($data as $curso => $info)
            <option value="{{ $curso }}">{{ $curso }}</option>
        @endforeach
    </select>

    <div class="chart-container">
        <div class="card">
            <h2>Usuarios Registrados vs Votaron</h2>
            <canvas id="graficoRegistro"></canvas>
        </div>

        <div class="card">
            <h2>Votos por Candidato</h2>
            <canvas id="graficoCandidatos"></canvas>
        </div>
    </div>
</section>

<script>
const data = @json($data);

const registroCtx = document.getElementById('graficoRegistro').getContext('2d');
const candidatoCtx = document.getElementById('graficoCandidatos').getContext('2d');
let registroChart, candidatoChart;

const coloresPastel = [
    '#FFB3BA', '#BAE1FF', '#BAFFC9', '#FFFFBA', '#FFDFBA', '#D5BAFF', '#FFBAED', '#BAFFC9'
];

function actualizarGraficos(curso) {
    const info = data[curso];

    // Doughnut: Registrados vs Votaron
    if(registroChart) registroChart.destroy();
    registroChart = new Chart(registroCtx, {
        type: 'doughnut',
        data: {
            labels: ['Registrados', 'Votaron'],
            datasets: [{
                data: [info.registrados, info.votaron],
                backgroundColor: ['#4e73df', '#1cc88a'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // Horizontal Bar: Votos por candidato
    if(candidatoChart) candidatoChart.destroy();
    candidatoChart = new Chart(candidatoCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(info.candidatos),
            datasets: [{
                label: 'Votos',
                data: Object.values(info.candidatos),
                backgroundColor: coloresPastel.slice(0, Object.keys(info.candidatos).length)
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, stepSize: 1 } }
        }
    });
}

// Evento select
document.getElementById('cursoSelect').addEventListener('change', (e) => {
    actualizarGraficos(e.target.value);
});

// Inicializamos con primer curso
actualizarGraficos(Object.keys(data)[0]);
</script>

</body>
</html>

