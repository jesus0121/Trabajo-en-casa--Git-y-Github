<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Habilidades - Portafolio</title>
  <style>
    :root{--bg:#0f1724;--card:#0b1220;--accent:#06b6d4;--muted:#94a3b8}
    *{box-sizing:border-box}
    body{font-family:Inter,system-ui,Segoe UI,Roboto,Arial; margin:0; background:linear-gradient(180deg,#071025 0%, #071727 60%); color:#e6eef6}
    .container{max-width:1000px;margin:40px auto;padding:24px}
    header{display:flex;gap:20px;align-items:center}
    .avatar{width:96px;height:96px;border-radius:14px;background:linear-gradient(135deg,var(--accent),#7c3aed);display:flex;align-items:center;justify-content:center;font-weight:700;color:#022;letter-spacing:1px}
    h1{margin:0;font-size:1.6rem}
    p.lead{color:var(--muted);margin:6px 0 0}
    .grid{display:grid;grid-template-columns:1fr 340px;gap:20px;margin-top:24px}
    .card{background:rgba(255,255,255,0.03);padding:18px;border-radius:12px;box-shadow:0 6px 18px rgba(2,6,23,0.6)}
    h2{margin:0 0 10px;font-size:1.1rem}
    .skill{margin-bottom:12px}
    .skill .meta{display:flex;justify-content:space-between;font-size:0.9rem;color:var(--muted)}
    .bar{height:10px;background:rgba(255,255,255,0.06);border-radius:999px;overflow:hidden;margin-top:6px}
    .bar > i{display:block;height:100%;background:linear-gradient(90deg,var(--accent),#7c3aed);border-radius:999px}
    ul.taglist{display:flex;flex-wrap:wrap;gap:8px;padding:0;margin:0;list-style:none}
    ul.taglist li{background:rgba(255,255,255,0.04);padding:6px 10px;border-radius:999px;font-size:0.85rem;color:var(--muted)}
    .projects .proj{padding:12px;border-radius:10px;background:linear-gradient(180deg, rgba(255,255,255,0.015), transparent);margin-bottom:10px}
    .contact{display:flex;flex-direction:column;gap:8px}
    .small{font-size:0.85rem;color:var(--muted)}
    footer{margin-top:18px;text-align:center;color:var(--muted);font-size:0.85rem}
    @media(max-width:880px){.grid{grid-template-columns:1fr;}.avatar{width:80px;height:80px}}
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="avatar">JD</div>
      <div>
        <h1>Jesús David — Habilidades y Proyectos</h1>
        <p class="lead">Portafolio breve con las principales competencias técnicas y proyectos representativos.</p>
      </div>
    </header>

    <div class="grid">
      <main>
        <section class="card">
          <h2>Habilidades técnicas</h2>
          <div class="skill">
            <div class="meta"><strong>Desarrollo web (Full Stack)</strong><span class="small">PHP, MySQL, HTML, CSS, JS</span></div>
            <div class="bar" aria-hidden><i style="width:88%"></i></div>
          </div>

          <div class="skill">
            <div class="meta"><strong>Front-end y diseño</strong><span class="small">Bootstrap, responsive UI, iconografía</span></div>
            <div class="bar" aria-hidden><i style="width:80%"></i></div>
          </div>

          <div class="skill">
            <div class="meta"><strong>Modelado & Arquitectura</strong><span class="small">ArchiMate, modelado AS-IS/TO-BE, BonitaSoft</span></div>
            <div class="bar" aria-hidden><i style="width:76%"></i></div>
          </div>

          <div class="skill">
            <div class="meta"><strong>Integraciones & autenticación</strong><span class="small">Códigos QR, validación de asistencia, autenticación</span></div>
            <div class="bar" aria-hidden><i style="width:72%"></i></div>
          </div>

          <div class="skill">
            <div class="meta"><strong>Bases de datos</strong><span class="small">MySQL — diseño de tablas, consultas y optimización básica</span></div>
            <div class="bar" aria-hidden><i style="width:78%"></i></div>
          </div>

          <div class="skill">
            <div class="meta"><strong>Auditoría interna (Básico)</strong><span class="small">Plan de auditoría basado en riesgos, matriz de riesgos</span></div>
            <div class="bar" aria-hidden><i style="width:60%"></i></div>
          </div>

          <h2 style="margin-top:18px">Herramientas y tecnologías</h2>
          <ul class="taglist">
            <li>PHP</li><li>MySQL</li><li>Bootstrap</li><li>HTML/CSS</li><li>JavaScript</li>
            <li>ArchiMate</li><li>BonitaSoft</li><li>Git</li><li>Figma (diseño)</li><li>VS Code</li>
          </ul>

          <h2 style="margin-top:18px">Idiomas</h2>
          <ul class="taglist">
            <li>Español — Nativo</li>
            <li>Inglés — Intermedio (práctica en evidencias escolares)</li>
          </ul>
        </section>

        <section class="card projects" style="margin-top:18px">
          <h2>Proyectos representativos</h2>

          <div class="proj">
            <strong>Clickers para Colegios</strong>
            <div class="small">Sistema de evaluaciones interacticas y validación de asistencia mediante códigos QR. Stack: PHP, MySQL, Bootstrap.</div>
          </div>

          <div class="proj">
            <strong>TiendaElMoch (Tienda web)</strong>
            <div class="small">Desarrollo de página de consulta de productos por categoría; mejora de diseño, iconos y funcionalidad para editar productos.</div>
          </div>

          <div class="proj">
            <strong>Arquitectura de Sistemas</strong>
            <div class="small">Modelado AS-IS y TO-BE con ArchiMate; automatización de procesos con BonitaSoft.</div>
          </div>

          <div class="proj">
            <strong>Taller — Auditoría interna</strong>
            <div class="small">Elaboración de un plan global de auditoría basado en riesgos y universo auditable.</div>
          </div>
        </section>

      </main>

      <aside>
        <div class="card">
          <h2>Contacto</h2>
          <div class="contact">
            <div class="small">Email: <em>tu-email@ejemplo.com</em> (reemplaza por tu correo)</div>
            <div class="small">LinkedIn / GitHub: agrega tus enlaces</div>
            <div class="small">Ubicación: Colombia</div>
          </div>

          <h2 style="margin-top:14px">Resumen</h2>
          <p class="small">Desarrollador web y estudiante con experiencia en proyectos educativos y de administración de sistemas. Interés en arquitectura de software, automatización de procesos y diseño de interfaces.</p>
        </div>

        <div class="card" style="margin-top:12px">
          <h2>¿Qué puedes editar?</h2>
          <ul class="small">
            <li>Porcentajes de habilidades (barras)</li>
            <li>Datos de contacto y enlaces</li>
            <li>Agregar más proyectos o tecnologías</li>
          </ul>
        </div>
      </aside>
    </div>

    <footer class="card" style="margin-top:20px">Generado automáticamente — dime si quieres que lo exporte a un archivo .html o lo personalice.</footer>
  </div>
</body>
</html>
