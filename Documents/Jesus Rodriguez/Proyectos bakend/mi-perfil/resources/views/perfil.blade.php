<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Perfil</title>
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
      font-size: 1.2em;
      line-height: 1.6;
      background: rgba(255,255,255,0.1);
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .profile-img {
      width: 180px;
      height: 180px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid white;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      margin-bottom: 20px;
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
    <h1>Mi Perfil</h1>
    <img src="https://www.vanguardia.com/resizer/v2/tomenotacomfenalcoconcursobigcevl442887mg18653138jpg-ILZENWEL5JBKVFSDZ4JHNHOHSQ.jpg?auth=10ec55a2e1e65fd2c1c3d9a04ba3547f2d3427f34420c730d06efad8e6a1a7af&smart=true&width=1200&height=800&quality=70" alt="Foto de perfil" class="profile-img">
    <p>
      Soy una persona apasionada por el aprendizaje constante y la mejora continua.
      Me gusta asumir retos que me permitan desarrollar mis habilidades tanto técnicas como personales.
      Disfruto trabajar en equipo, compartir ideas y encontrar soluciones creativas a los problemas.
      Mi objetivo es seguir creciendo en el ámbito profesional y contribuir positivamente en cada proyecto en el que participe.
    </p>
  </div>

</body>
</html>
