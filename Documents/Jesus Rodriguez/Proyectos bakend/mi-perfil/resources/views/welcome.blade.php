<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Bienvenido</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      color: #fff;
      text-align: center;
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
      max-width: 900px;
      margin: 60px auto;
      padding: 20px;
    }
    h1 {
      font-size: 3em;
      margin-bottom: 20px;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.4);
    }
    p {
      font-size: 1.3em;
      line-height: 1.6;
      background: rgba(255,255,255,0.1);
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .emoji {
      font-size: 2em;
      display: block;
      margin-top: 20px;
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
    <h1>¡Bienvenido a Mi Página Personal! 🌟</h1>
    <p>
      Aquí podrás conocer más sobre mí: mi perfil personal, mis intereses, las habilidades que he desarrollado y las metas que me impulsan.
      <br><br>
      Explora cada sección para descubrir mi camino, mis logros y mis aspiraciones.
    </p>
    <span class="emoji">🚀</span>
  </div>

</body>
</html>
