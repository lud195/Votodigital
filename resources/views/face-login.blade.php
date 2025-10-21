<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login con Reconocimiento Facial</title>
  <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
  body {
    font-family: 'Inter', sans-serif;
    background: #f7f9fc;
    color: #1c1e21;
    margin: 0;
    text-align: center;
    padding: 20px;
  }

  h2 {
    color: #0d6efd;
    font-weight: 700;
  }

  .card {
    background: #ffffff;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    margin: 20px auto;
    max-width: 450px;
    transition: transform 0.3s, box-shadow 0.3s;
  }

  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.12);
  }

  .step-title {
    font-size: 18px;
    font-weight: 700;
    color: #0d6efd;
    margin-bottom: 10px;
  }

  .step-text {
    color: #3b3b3b;
    margin-bottom: 15px;
  }

  button {
    padding: 10px 20px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 10px;
    border: none;
    background: linear-gradient(90deg, #0d6efd, #3399ff);
    color: white;
    transition: all 0.3s;
    font-weight: 600;
    letter-spacing: 0.5px;
  }

  button:hover {
    background: #0056b3;
    transform: translateY(-3px);
  }

  /* Contenedor cámara + datos */
  #cameraDataContainer {
    display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: flex-start;
    gap: 25px;
    margin-top: 25px;
    flex-wrap: wrap;
  }

  #video {
    border: 3px solid #0d6efd;
    border-radius: 12px;
    width: 400px;
    height: 300px;
    object-fit: cover;
    display: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }

  #statusUserContainer {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
  }

  #status {
    font-weight: bold;
    font-size: 18px;
    color: #003366;
  }

  #userData {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    text-align: left;
    min-width: 250px;
    line-height: 1.5;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
  }

  canvas {
    position: absolute;
    top: 0;
    left: 0;
  }
</style>

</head>
<body>
  <h2>Inicio de Sesión con Reconocimiento Facial</h2>

  <!-- Contenedor de pasos -->
  <div id="steps" class="card">
    <div id="stepContent"></div>
    <button id="nextStep">Siguiente</button>
  </div>

  <!-- Contenedor de cámara y datos -->
  <div id="cameraDataContainer">
    <video id="video" autoplay muted width="400" height="300"></video>
    <div id="statusUserContainer">
      <div id="status"></div>
      <div id="userData"></div>
    </div>
  </div>

  <script>
const statusDiv = document.getElementById("status");
const userDataDiv = document.getElementById("userData");
const video = document.getElementById("video");

const steps = [
  "Busca un lugar con buena iluminación, preferentemente luz de frente.",
  "Colócate centrado frente a la cámara, sin objetos que tapen tu rostro.",
  "Mantén una distancia de 40-60 cm de la cámara.",
  "Cuando estés listo, inicia el reconocimiento."
];
let currentStep = 0;

const stepContent = document.getElementById("stepContent");
const nextBtn = document.getElementById("nextStep");

let detectionStreak = 0;
let canvas, interval;
let faceMatcher;
let escaneoActivo = false; // Controla si la cámara está escaneando

function renderStep() {
  stepContent.innerHTML = `
    <div class="step-title">Paso ${currentStep + 1}</div>
    <div class="step-text">${steps[currentStep]}</div>
  `;
  nextBtn.innerText = currentStep === steps.length - 1 ? "Iniciar Reconocimiento" : "Siguiente";
}

nextBtn.addEventListener("click", async () => {
  if (currentStep < steps.length - 1) {
    currentStep++;
    renderStep();
  } else {
    document.getElementById("steps").style.display = "none";
    video.style.display = "block";
    statusDiv.innerText = "Solicitando cámara...";
    userDataDiv.innerHTML = "";

    await cargarModelos();
    faceMatcher = await cargarReferencias();
    iniciarCamara();
  }
});

renderStep();

const labels = ['user0','user1','user2','user3','user4','user5','user6','user7',
'user8','user9','user11','user13','user14','user15','user17','user18','user19'];

async function cargarModelos() {
  statusDiv.innerText = "Cargando modelos...";
  await Promise.all([
    faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
    faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
    faceapi.nets.faceRecognitionNet.loadFromUri('/models')
  ]);
  statusDiv.innerText = "✅ Modelos cargados.";
}

async function cargarReferencias() {
  const descriptions = [];
  for (const label of labels) {
    const img = await faceapi.fetchImage(`/users/${label}.jpg`);
    const detections = await faceapi
      .detectSingleFace(img, new faceapi.TinyFaceDetectorOptions())
      .withFaceLandmarks()
      .withFaceDescriptor();
    if (!detections) continue;
    descriptions.push(new faceapi.LabeledFaceDescriptors(label, [detections.descriptor]));
  }
  return new faceapi.FaceMatcher(descriptions, 0.6);
}

async function iniciarCamara() {
  const stream = await navigator.mediaDevices.getUserMedia({ video: true });
  video.srcObject = stream;
  escaneoActivo = true;

  video.addEventListener("play", () => {
    const displaySize = { width: 400, height: 300 };
    canvas = faceapi.createCanvasFromMedia(video);
    document.body.append(canvas);
    faceapi.matchDimensions(canvas, displaySize);

    const options = new faceapi.TinyFaceDetectorOptions({ inputSize: 416, scoreThreshold: 0.4 });
    detectionStreak = 0;

    interval = setInterval(async () => {
      if(!escaneoActivo) return; // Si no está activo, no escanea

      const detections = await faceapi
        .detectAllFaces(video, options)
        .withFaceLandmarks()
        .withFaceDescriptors();

      const resized = faceapi.resizeResults(detections, displaySize);
      const ctx = canvas.getContext("2d");
      ctx.clearRect(0, 0, canvas.width, canvas.height);

      if (detections.length > 0) {
        detectionStreak++;
        faceapi.draw.drawDetections(canvas, resized);

        if (detectionStreak >= 3) {
          const matches = labels.map((label, i) => {
            return {
              label,
              distance: faceapi.euclideanDistance(
                detections[0].descriptor,
                faceMatcher.labeledDescriptors[i].descriptors[0]
              )
            };
          });
          matches.sort((a,b) => a.distance - b.distance);
          const best = matches[0];

          if (best.distance < 0.6) {
            escaneoActivo = false; // Detenemos escaneo al detectar coincidencia
            fetch(`/api/user/${best.label}`)
              .then(res => res.json())
              .then(data => {
                if (data.error) {
                  userDataDiv.innerText = `⚠️ ${data.error}`;
                } else {
                  statusDiv.innerText = `✅ Coincidencia encontrada: ${data.nombre} 💫`;

                  userDataDiv.innerHTML = `
                    <div style="background:white; padding:10px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                      <strong>Nombre:</strong> ${data.nombre}<br>
                      <strong>Edad:</strong> ${data.edad}<br>
                      <strong>Email:</strong> ${data.email}<br>
                      <br>
                      <button id="btnYes">Sí, soy yo</button>
                      <button id="btnNo">No soy yo</button>
                      <div id="dniContainer" style="margin-top:10px;"></div>
                    </div>
                  `;

                  // Sí, soy yo
                  document.getElementById('btnYes').addEventListener('click', () => {
                    const dniContainer = document.getElementById('dniContainer');
                    dniContainer.innerHTML = `
                      <label>Últimos 3 dígitos DNI:</label><br>
                      <input type="text" id="dniInput" maxlength="3" style="width:80px; padding:5px; margin-top:5px;">
                      <button id="verificarDNI" style="margin-left:5px;">Verificar</button>
                    `;
                    document.getElementById('verificarDNI').addEventListener('click', () => {
                        const dniInput = document.getElementById('dniInput').value;
                        if(dniInput === data.dni.slice(-3)){
                            fetch('/face-login/confirm', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({ email: data.email, nombre: data.nombre })
                            })
                            .then(res => res.json())
                            .then(res => {
                                if(res.success){
                                    statusDiv.innerText = "✅ DNI verificado correctamente.";
                                    clearInterval(interval);
                                    window.location.href = res.redirect;
                                } else {
                                    statusDiv.innerText = "❌ " + res.message;
                                    reiniciarDeteccion();
                                }
                            });
                        } else {
                            statusDiv.innerText = "❌ DNI incorrecto. Intenta nuevamente.";
                            document.getElementById('dniInput').value = "";
                        }
                    });
                  });

                  // No soy yo
                  document.getElementById('btnNo').addEventListener('click', () => {
                      reiniciarDeteccion();
                  });
                }
              }).catch(err => {
                console.error(err);
                userDataDiv.innerText = `⚠️ Error al obtener datos`;
              });
          } else {
            statusDiv.innerText = "❌ No coincide con ninguna";
            reiniciarDeteccion();
          }

          ctx.lineWidth = 3;
          if(resized[0]){
            const box = resized[0].detection.box;
            ctx.strokeRect(box.x, box.y, box.width, box.height);
          }
        }
      } else {
        detectionStreak = 0;
        if(escaneoActivo){
          statusDiv.innerText = "❌ No se detecta rostro";
          userDataDiv.innerHTML = '';
        }
      }
    }, 500);
  });
}

function reiniciarDeteccion(){
  detectionStreak = 0;
  escaneoActivo = true; // Reactiva escaneo
  statusDiv.innerText = "Buscando otra coincidencia...";
  userDataDiv.innerHTML = '';
}
</script>

</body>
</html>
