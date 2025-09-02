<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Habilidades</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      color: #fff;
    }
    nav {
      background: rgba(0, 0, 0, 0.6);
      padding: 10px 0;
      backdrop-filter: blur(6px);
    }
    nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
    }
    nav ul li {
      margin: 0 15px;
    }
    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      transition: color 0.3s;
    }
    nav ul li a:hover {
      color: #ffd700;
    }
    .container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 20px;
    }
    h1 {
      text-align: center;
      font-size: 2.8em;
      margin-bottom: 40px;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.4);
    }
    .habilidades-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .habilidad {
      background: rgba(255, 255, 255, 0.1);
      padding: 20px;
      border-radius: 12px;
      text-align: center;
      transition: transform 0.3s, background 0.3s;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .habilidad:hover {
      transform: translateY(-8px);
      background: rgba(255, 255, 255, 0.2);
    }
    .habilidad-icono {
      font-size: 2.5em;
      margin-bottom: 10px;
    }
    .habilidad-texto {
      font-size: 1.1em;
      line-height: 1.4;
    }
  </style>
</head>
<body>

  <nav>
    <ul>
      <li><a href="/">Welcome</a></li>
      <li><a href="/perfil">Perfil</a></li>
      <li><a href="/perfil/interes">Interés</a></li>
      <li><a href="/perfil/habilidades">Habilidades</a></li>
      <li><a href="/perfil/metas">Metas</a></li>
    </ul>
  </nav>

  <div class="container">
    <h1>Mis Habilidades</h1>
    <div class="habilidades-grid">
      <div class="habilidad">
        <div class="habilidad-icono">💻</div>
        <div class="habilidad-texto">Desarrollo web con HTML, CSS y JavaScript</div>
      </div>
      <div class="habilidad">
        <div class="habilidad-icono">🛠️</div>
        <div class="habilidad-texto">Programación en PHP y manejo de MySQL</div>
      </div>
      <div class="habilidad">
        <div class="habilidad-icono">🎨</div>
        <div class="habilidad-texto">Diseño responsivo con Bootstrap</div>
      </div>
      <div class="habilidad">
        <div class="habilidad-icono">📊</div>
        <div class="habilidad-texto">Modelado de sistemas con ArchiMate</div>
      </div>
      <div class="habilidad">
        <div class="habilidad-icono">⚙️</div>
        <div class="habilidad-texto">Automatización de procesos con BonitaSoft</div>
      </div>
      <div class="habilidad">
        <div class="habilidad-icono">🗂️</div>
        <div class="habilidad-texto">Diseño y gestión de bases de datos</div>
      </div>
      <div class="habilidad">
        <div class="habilidad-icono">🔗</div>
        <div class="habilidad-texto">Control de versiones con Git y GitHub</div>
      </div>
      <div class="habilidad">
        <div class="habilidad-icono">📱</div>
        <div class="habilidad-texto">Desarrollo de aplicaciones educativas</div>
      </div>
      <div class="habilidad">
        <div class="habilidad-icono">✨</div>
        <div class="habilidad-texto">Optimización de interfaces para usabilidad</div>
      </div>
      <div class="habilidad">
        <div class="habilidad-icono">🧠</div>
        <div class="habilidad-texto">Resolución de problemas y pensamiento crítico</div>
      </div>
    </div>
  </div>

</body>
</html>
