<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema de Votación - Misiones</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: #f7f9fc;
      color: #1c1e21;
      margin: 0;
    }

    /* HEADER */
    .header {
      background: linear-gradient(90deg, #0d6efd, #3399ff);
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .header h2 {
      font-weight: 700;
      font-size: 1.8rem;
      margin: 0;
    }

    #user-btn {
      background: white;
      border: none;
      width: 45px;
      height: 45px;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      cursor: pointer;
      transition: transform 0.3s;
    }
    #user-btn:hover { transform: scale(1.15); }

    #user-menu {
      position: absolute;
      top: 55px;
      right: 0;
      background: white;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      border-radius: 12px;
      display: none;
      overflow: hidden;
      z-index: 100;
    }
    #user-menu a,
    #user-menu button {
      display: block;
      padding: 14px 20px;
      font-weight: 500;
      color: #1c1e21;
      text-decoration: none;
      background: transparent;
      border: none;
      width: 100%;
      text-align: left;
      cursor: pointer;
      transition: background 0.2s;
    }
    #user-menu a:hover,
    #user-menu button:hover { background: #f0f4f8; }

    /* HERO */
    .hero {
      text-align: center;
      padding: 3rem 1rem;
      background: #e6f0ff;
      border-bottom: 1px solid #d0e0ff;
    }
    .hero h1 {
      font-size: 2rem;
      font-weight: 700;
      color: #0d6efd;
      margin-bottom: 1rem;
    }
    .hero p {
      font-size: 1.1rem;
      color: #333;
      margin-bottom: 2rem;
    }
    .hero .btn-hero {
      background: #0d6efd;
      color: white;
      padding: 12px 25px;
      font-weight: 600;
      border-radius: 10px;
      font-size: 1rem;
      transition: all 0.3s;
      text-transform: uppercase;
      letter-spacing: 0.7px;
    }
    .hero .btn-hero:hover { background: #0056b3; transform: translateY(-3px); }

    /* SECCIONES PRINCIPALES */
    .section {
      max-width: 1100px;
      margin: 2rem auto;
      padding: 0 1rem;
    }

    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.8rem;
    }

    .info-card {
      background: #ffffff;
      border-radius: 16px;
      padding: 1.8rem;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .info-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }
    .info-card h5 {
      color: #0d6efd;
      font-weight: 700;
      font-size: 1.2rem;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .info-card p { color: #3b3b3b; font-size: 1rem; line-height: 1.5; }

    /* PASOS VOTACIÓN */
    .steps {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1.5rem;
      margin-top: 1rem;
    }
    .step-card {
      background: #f0f6ff;
      border-radius: 12px;
      padding: 1rem;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      transition: transform 0.3s;
    }
    .step-card:hover { transform: translateY(-3px); }
    .step-card i {
      font-size: 2rem;
      color: #0d6efd;
      margin-bottom: 0.5rem;
    }

    /* BOTONES */
    .btn-primary-custom {
      background: #0d6efd;
      color: white;
      font-weight: 600;
      border-radius: 12px;
      padding: 14px;
      width: 100%;
      transition: all 0.3s;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      font-size: 1rem;
      margin-top: 1rem;
    }
    .btn-primary-custom:hover { transform: translateY(-3px); background: #0056b3; }

    /* CHATBOT */
    #chatbot-btn {
      position: fixed;
      bottom: 25px;
      right: 25px;
      background: #0d6efd;
      color: white;
      border: none;
      border-radius: 50%;
      width: 65px;
      height: 65px;
      font-size: 1.7rem;
      box-shadow: 0 6px 20px rgba(0,0,0,0.25);
      cursor: pointer;
      z-index: 1000;
      transition: transform 0.2s;
    }
    #chatbot-btn:hover { transform: scale(1.1); }

    #chatbot-card {
      position: fixed;
      bottom: 95px;
      right: 25px;
      width: 350px;
      max-height: 500px;
      display: none;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 35px rgba(0,0,0,0.25);
      background: white;
      z-index: 1000;
    }
    #chatbot-card .card-body { display: flex; flex-direction: column; height: 100%; }
    #chatbot-card .chat-window {
      flex: 1;
      overflow-y: auto;
      padding: 12px;
      border-bottom: 1px solid #dee2e6;
      background: #f8f9ff;
      font-size: 0.95rem;
    }

    /* FOOTER */
    footer {
      margin-top: 50px;
      text-align: center;
      color: #6c757d;
      padding: 25px;
      font-size: 0.9rem;
      background: #ffffff;
      border-top: 1px solid #e9ecef;
    }
    footer a { color: #0d6efd; text-decoration: none; }
    footer a:hover { text-decoration: underline; }
  </style>
</head>
<body>

  <!-- HEADER -->
  <div class="header">
    <h2>Sistema de Votación - Misiones</h2>
    <div class="position-relative">
      <button id="user-btn"><i class="bi bi-person-fill"></i></button>
      <div id="user-menu">
        <a href="{{ route('perfil') }}">Perfil</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit">Cerrar sesión</button>
        </form>
      </div>
    </div>
  </div>

  <!-- HERO -->
  <div class="hero">
    <h1>Bienvenido al Sistema de Votación Digital</h1>
    <p>Vota de manera segura, rápida y confiable desde cualquier dispositivo. Este sistema es oficial del Estado de Misiones.</p>
    
    <!-- Botón de votar habilitado según fecha/hora -->
    <a id="btn-votar" href="/votar" class="btn-hero">Empezar a Votar</a>
    <p id="mensaje-votar" style="margin-top: 10px; color: #dc3545;"></p>
  </div>

  <!-- SECCIÓN DE USUARIO -->
  <div class="section">
    <div class="cards-grid">
      <div class="info-card">
        <h5><i class="bi bi-person-circle"></i> Tus Datos</h5>
        <p><strong>Nombre:</strong> {{ $usuario['nombre'] }}</p>
        <p><strong>Email:</strong> {{ $usuario['email'] }}</p>
        <p><strong>Curso:</strong> {{ $usuario['curso'] ?? 'Sin asignar' }}</p>
        <p><strong>Mesa asignada:</strong> Mesa {{ $usuario['mesa'] ?? 'No asignada' }}</p>
      </div>

      <div class="info-card">
        <h5><i class="bi bi-shield-lock-fill"></i> Seguridad</h5>
        <p>Todos tus datos y votos están protegidos con cifrado de nivel gubernamental. Garantizamos privacidad y transparencia.</p>
      </div>

      <div class="info-card">
        <h5><i class="bi bi-info-circle-fill"></i> Soporte</h5>
        <p>ChatBot disponible para asistencia inmediata y FAQs. También puedes contactar la línea oficial de soporte.</p>
      </div>
    </div>
  </div>

  <!-- SECCIÓN DE CÓMO VOTAR -->
  <div class="section">
    <h3 style="color:#0d6efd; margin-bottom:1rem;">Cómo Votar</h3>
    <div class="steps">
      <div class="step-card">
        <i class="bi bi-card-checklist"></i>
        <p>Revisa tus datos personales y mesa asignada.</p>
      </div>
      <div class="step-card">
        <i class="bi bi-hand-index-thumb"></i>
        <p>Selecciona tu candidato o propuesta.</p>
      </div>
      <div class="step-card">
        <i class="bi bi-check-circle-fill"></i>
        <p>Confirma tu voto y genera un comprobante digital.</p>
      </div>
      <div class="step-card">
        <i class="bi bi-shield-fill-check"></i>
        <p>Tu voto queda registrado de manera segura y anónima.</p>
      </div>
    </div>
  </div>

  <!-- BOTÓN CHATBOT -->
  <button id="chatbot-btn"><i class="bi bi-chat-dots-fill"></i></button>

  <!-- CARD CHATBOT -->
  <div id="chatbot-card">
    <div class="card-body d-flex flex-column">
      <div class="chat-window mb-2">
        <p><strong>Bot:</strong> Hola {{ $usuario['nombre'] }}, ¿en qué puedo ayudarte?</p>
      </div>
      <form class="d-flex">
        <input type="text" class="form-control me-2" placeholder="Escribe tu mensaje...">
        <button class="btn btn-primary" type="button">Enviar</button>
      </form>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <p>Soporte: <a href="mailto:soporte@votacionapp.com">soporte@votacionapp.com</a> | Tel: 0800-123-4567</p>
    <p>© 2025 Sistema de Votación Digital. Gobierno de Misiones. Todos los derechos reservados.</p>
    <p><a href="#">Política de privacidad</a> | <a href="#">Términos y condiciones</a></p>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Menú usuario
    const userBtn = document.getElementById('user-btn');
    const userMenu = document.getElementById('user-menu');
    userBtn.addEventListener('click', () =>
      userMenu.style.display = userMenu.style.display === 'block' ? 'none' : 'block'
    );

    // ChatBot
    const chatbotBtn = document.getElementById('chatbot-btn');
    const chatbotCard = document.getElementById('chatbot-card');
    chatbotBtn.addEventListener('click', () =>
      chatbotCard.style.display = chatbotCard.style.display === 'block' ? 'none' : 'block'
    );

    // Botón votar habilitado según fecha/hora
    const inicio = new Date("2025-10-18T09:00:00"); // fecha y hora de inicio
    const fin = new Date("2025-10-20T20:00:00");    // fecha y hora de fin
    const btn = document.getElementById("btn-votar");
    const mensaje = document.getElementById("mensaje-votar");

    function actualizarBoton() {
        const ahora = new Date();
        if (ahora < inicio) {
            btn.style.pointerEvents = "none";
            btn.style.opacity = 0.5;
            btn.textContent = "Votación cerrada";
            mensaje.textContent = "La votación se habilitará el " + inicio.toLocaleString();
        } else if (ahora > fin) {
            btn.style.pointerEvents = "none";
            btn.style.opacity = 0.5;
            btn.textContent = "Votación cerrada";
            mensaje.textContent = "La votación finalizó el " + fin.toLocaleString();
        } else {
            btn.style.pointerEvents = "auto";
            btn.style.opacity = 1;
            btn.textContent = "Empezar a Votar";
            mensaje.textContent = "";
        }
    }

    actualizarBoton();
    setInterval(actualizarBoton, 60000); // chequea cada minuto
  </script>

</body>
</body>
</html>
