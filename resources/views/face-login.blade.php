<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login con Reconocimiento Facial</title>
  <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    body {
      font-family: sans-serif;
      text-align: center;
      padding: 20px;
      background: #e6f0ff;
    }

    h2 {
      color: #003366;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      margin: 20px auto;
      max-width: 400px;
    }

    .step-title {
      font-size: 18px;
      font-weight: bold;
      color: #004080;
      margin-bottom: 10px;
    }

    .step-text {
      color: #333;
      margin-bottom: 15px;
    }

    button {
      padding: 10px 20px;
      font-size: 16px;
      cursor: pointer;
      border-radius: 5px;
      border: none;
      background: #007BFF;
      color: white;
      transition: background 0.3s;
    }

    button:hover {
      background: #0056b3;
    }

    /* Contenedor de cámara y datos */
    #cameraDataContainer {
      display: flex;
      flex-direction: row;
      justify-content: center;
      align-items: flex-start;
      gap: 20px;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    #video {
      border: 3px solid #004080;
      border-radius: 8px;
      width: 400px;
      height: 300px;
      object-fit: cover;
      display: none;
    }

    #statusUserContainer {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      gap: 10px;
    }

    #status {
      font-weight: bold;
      font-size: 18px;
      color: #003366;
    }

    #userData {
      background: white;
      padding: 15px;
      border-radius: 8px;
      text-align: left;
      min-width: 250px;
      line-height: 1.4;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
        const matcher = await cargarReferencias();
        await iniciarCamara(matcher);
      }
    });

    renderStep();

    const labels = ['user0', 'user1', 'user2', 'user3', 'user4', 'user5', 'user6', 'user7',
    'user8', 'user9', 'user11', 'user13', 'user14', 'user15', 'user17', 'user18', 'user19'];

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
        if (!detections) {
          console.error(`No se detectó rostro en ${label}`);
          continue;
        }
        descriptions.push(new faceapi.LabeledFaceDescriptors(label, [detections.descriptor]));
      }
      return new faceapi.FaceMatcher(descriptions, 0.6);
    }

    async function iniciarCamara(faceMatcher) {
      const stream = await navigator.mediaDevices.getUserMedia({ video: true });
      video.srcObject = stream;

      video.addEventListener("play", () => {
        const displaySize = { width: 400, height: 300 };
        const canvas = faceapi.createCanvasFromMedia(video);
        document.body.append(canvas);
        faceapi.matchDimensions(canvas, displaySize);

        const options = new faceapi.TinyFaceDetectorOptions({ inputSize: 416, scoreThreshold: 0.4 });
        let detectionStreak = 0;

        const interval = setInterval(async () => {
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
  fetch(`/api/user/${best.label}`)
    .then(res => res.json())
    .then(data => {
      if (data.error) {
        userDataDiv.innerText = `⚠️ ${data.error}`;
      } else {
        // Mostramos mensaje personalizado
        statusDiv.innerText = `✅ Coincidencia encontrada: ${data.nombre} 💫`;

                      // Mostramos datos + botones
                      userDataDiv.innerHTML = `
                        <strong>Nombre:</strong> ${data.nombre}<br>
                        <strong>Edad:</strong> ${data.edad}<br>
                        <strong>Email:</strong> ${data.email}<br>
                        <strong>DNI:</strong> ${data.dni}<br><br>
                        <button id="btnYes">Sí, soy yo</button>
                        <button id="btnNo">No soy yo</button>
                      `;

                      document.getElementById('btnYes').addEventListener('click', () => {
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
            window.location.href = res.redirect; // Lleva a /inicio
        } else {
            alert(res.message);
        }
    });
});


                      document.getElementById('btnNo').addEventListener('click', () => {
                        statusDiv.innerText = "Intenta nuevamente...";
                        userDataDiv.innerHTML = "";
                        detectionStreak = 0;
                      });
                    }
                  })
                  .catch(err => {
                    console.error(err);
                    userDataDiv.innerText = `⚠️ Error al obtener datos`;
                  });

              } else {
                statusDiv.innerText = `❌ No coincide con ninguna`;
                userDataDiv.innerHTML = '';
              }

              ctx.lineWidth = 3;
              const box = resized[0].detection.box;
              ctx.strokeRect(box.x, box.y, box.width, box.height);

              clearInterval(interval);
            }
          } else {
            detectionStreak = 0;
            statusDiv.innerText = "❌ No se detecta rostro";
            userDataDiv.innerHTML = '';
          }
        }, 500);
      });
    }
  </script>
</body>
</html>
