<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Metas</title>
  <style>
    :root{
      --bg1: #6a11cb;
      --bg2: #2575fc;
      --glass: rgba(255,255,255,0.08);
      --card-bg: rgba(255,255,255,0.06);
      --accent: #ffd166;
      --text: #fff;
    }
    *{box-sizing:border-box}
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, var(--bg1), var(--bg2));
      color: var(--text);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    /* NAV (igual al que me diste) */
    nav {
      background: rgba(0,0,0,0.45);
      padding: 12px 0;
      backdrop-filter: blur(6px);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      gap: 18px;
    }
    nav ul li { margin: 0; }
    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: 700;
      padding: 8px 12px;
      border-radius: 8px;
      transition: background .18s, color .18s, transform .12s;
    }
    nav ul li a:hover {
      background: var(--glass);
      transform: translateY(-2px);
    }

    .container{
      max-width: 1100px;
      margin: 48px auto;
      padding: 20px;
    }

    header.page-head{
      text-align: center;
      margin-bottom: 28px;
    }
    header.page-head h1{
      font-size: 2.6rem;
      margin: 0 0 8px;
      text-shadow: 0 6px 18px rgba(0,0,0,0.25);
    }
    header.page-head p{
      margin: 0;
      color: rgba(255,255,255,0.9);
      max-width: 820px;
      margin-left: auto;
      margin-right: auto;
      line-height: 1.5;
    }

    /* Grid de metas */
    .goals-grid{
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 18px;
      margin-top: 28px;
    }
    .goal-card{
      background: linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.02));
      padding: 18px;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(2,6,23,0.35);
      border: 1px solid rgba(255,255,255,0.04);
      transition: transform .18s, box-shadow .18s;
    }
    .goal-card:hover{
      transform: translateY(-8px);
      box-shadow: 0 18px 40px rgba(2,6,23,0.45);
    }
    .goal-title{
      font-size: 1.15rem;
      margin: 0 0 6px;
      color: var(--accent);
      font-weight: 800;
    }
    .goal-meta{
      margin: 0 0 12px;
      font-size: 0.95rem;
      color: rgba(255,255,255,0.92);
    }
    .goal-desc{
      margin: 0 0 14px;
      color: rgba(255,255,255,0.85);
      line-height: 1.45;
      font-size: 0.96rem;
    }

    /* barra de progreso */
    .progress {
      height: 10px;
      background: rgba(0,0,0,0.18);
      border-radius: 999px;
      overflow: hidden;
      box-shadow: inset 0 -2px 6px rgba(0,0,0,0.25);
    }
    .progress > span {
      display: block;
      height: 100%;
      background: linear-gradient(90deg, #ffd166, #ff8a00);
      width: 0;
      transition: width 900ms cubic-bezier(.2,.9,.3,1);
    }

    /* small note */
    .note{
      margin-top: 26px;
      text-align: center;
      color: rgba(255,255,255,0.85);
      font-size: 0.95rem;
    }

    /* Responsive */
    @media (max-width:480px){
      header.page-head h1{font-size:1.8rem}
      nav ul{gap:10px;padding:0 6px}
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
    <header class="page-head">
      <h1>Metas</h1>
      <p>Objetivos ordenados por prioridad y plazo. Aquí verás lo que estoy trabajando ahora y hacia dónde quiero llegar en el mediano y largo plazo.</p>
    </header>

    <div class="goals-grid">
      <article class="goal-card">
        <h3 class="goal-title">Finalizar "Clickers para Colegios"</h3>
        <p class="goal-meta">Plazo: Corto — En curso</p>
        <p class="goal-desc">Completar la funcionalidad de validación de asistencia por QR, evaluaciones interactivas y panel administrativo. Publicar una versión beta para pruebas en colegios.</p>
        <div class="progress" aria-hidden><span style="width:78%"></span></div>
      </article>

      <article class="goal-card">
        <h3 class="goal-title">Fortalecer arquitectura de sistemas</h3>
        <p class="goal-meta">Plazo: Mediano</p>
        <p class="goal-desc">Profundizar en modelado AS-IS/TO-BE con ArchiMate, documentar patrones arquitectónicos y aplicar buenas prácticas en proyectos reales.</p>
        <div class="progress" aria-hidden><span style="width:62%"></span></div>
      </article>

      <article class="goal-card">
        <h3 class="goal-title">Publicar una app educativa</h3>
        <p class="goal-meta">Plazo: Mediano</p>
        <p class="goal-desc">Diseñar y lanzar una aplicación educativa simple (web o móvil) que facilite actividades en el aula y permita recopilar métricas de aprendizaje.</p>
        <div class="progress" aria-hidden><span style="width:40%"></span></div>
      </article>

      <article class="goal-card">
        <h3 class="goal-title">Mejorar habilidades en DevOps</h3>
        <p class="goal-meta">Plazo: Corto - Mediano</p>
        <p class="goal-desc">Aprender despliegue continuo, pipelines básicos y administración de servidores para automatizar entregas y facilitar pruebas.</p>
        <div class="progress" aria-hidden><span style="width:35%"></span></div>
      </article>

      <article class="goal-card">
        <h3 class="goal-title">Dominar buenas prácticas de bases de datos</h3>
        <p class="goal-meta">Plazo: Mediano</p>
        <p class="goal-desc">Optimizar consultas, diseñar esquemas normalizados y explorar indexación para mejorar performance en aplicaciones con MySQL.</p>
        <div class="progress" aria-hidden><span style="width:55%"></span></div>
      </article>

      <article class="goal-card">
        <h3 class="goal-title">Crecimiento profesional y formación</h3>
        <p class="goal-meta">Plazo: Largo</p>
        <p class="goal-desc">Tomar cursos avanzados, participar en proyectos colaborativos y preparar un portafolio público con los mejores trabajos.</p>
        <div class="progress" aria-hidden><span style="width:25%"></span></div>
      </article>
    </div>

    <p class="note">¿Quieres que agregue fechas exactas o un sistema para marcar metas como completadas? Puedo añadir interactividad (checkboxes, filtros por plazo o progreso) si lo deseas.</p>
  </div>

</body>
</html>
