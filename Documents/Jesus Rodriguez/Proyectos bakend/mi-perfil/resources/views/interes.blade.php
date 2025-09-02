<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Interés</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #F7971E, #FFD200);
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
      color: #000;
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
    .interest-card {
      background: rgba(255,255,255,0.1);
      padding: 20px;
      margin: 15px 0;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      font-size: 1.2em;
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
    <h1>Mis Intereses</h1>
    <div class="interest-card">La tecnología y el desarrollo de software</div>
    <div class="interest-card">El aprendizaje de nuevos idiomas y culturas</div>
    <div class="interest-card">Resolver problemas complejos de manera creativa</div>
    <div class="interest-card">La lectura de libros sobre ciencia y filosofía</div>
    <div class="interest-card">Explorar nuevas herramientas digitales y tendencias en IT</div>
  </div>

</body>
</html>
