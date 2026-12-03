<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Almaali.id — Polyglot Portfolio</title>
  <link rel="stylesheet" href="/assets/css/style.css" />
</head>
<body>

  <!-- Top Polyglot Switcher Bar -->
  <header class="engine-bar">
    <div class="container engine-bar-inner">
      <div class="brand">almaali<span>.id</span></div>

      <div class="switch-groups">
        <div class="switch-group" aria-label="Backend Engine">
          <span class="switch-label">Backend</span>
          <button class="switch-btn active" data-backend="php">PHP CI4</button>
          <button class="switch-btn planned" data-backend="go" title="Segera hadir">Go</button>
          <button class="switch-btn planned" data-backend="python" title="Segera hadir">Python</button>
          <button class="switch-btn planned" data-backend="rust" title="Segera hadir">Rust</button>
        </div>

        <div class="switch-group" aria-label="Frontend Engine">
          <span class="switch-label">UI</span>
          <button class="switch-btn active" data-frontend="vanilla">HTML+CSS</button>
          <button class="switch-btn planned" data-frontend="scss" title="Segera hadir">SCSS</button>
          <button class="switch-btn planned" data-frontend="react" title="Segera hadir">React</button>
        </div>
      </div>
    </div>
  </header>

  <main class="container">
    <!-- Live Engine Telemetry -->
    <div class="telemetry-bar" id="telemetry">
      <span class="dot"></span>
      <span class="telemetry-item">Engine: <strong id="meta-engine">memuat...</strong></span>
      <span class="telemetry-item">Database: <strong id="meta-db">MySQL 8</strong></span>
      <span class="telemetry-item">Response: <strong id="meta-ms">-</strong></span>
      <span class="telemetry-item">Endpoint: <strong id="meta-ep">/api/php/portfolio</strong></span>
    </div>

    <!-- Hero -->
    <section class="hero">
      <div class="hero-badge" id="hero-location">Indonesia • Open to Collaborate</div>
      <h1 id="hero-name">Memuat Profil...</h1>
      <p class="headline" id="hero-headline"></p>
      <p class="bio" id="hero-bio"></p>
      <div class="cta-row">
        <a href="#projects" class="btn btn-primary">Lihat Proyek</a>
        <a href="#contact" class="btn btn-ghost">Hubungi Saya</a>
        <a href="https://github.com/asrulmaaliy26" target="_blank" rel="noopener" class="btn btn-ghost" id="hero-github">GitHub</a>
      </div>
    </section>

    <!-- Projects -->
    <section id="projects">
      <h2 class="section-title">Proyek Unggulan</h2>
      <p class="section-sub">Data dimuat dinamis dari MySQL <code>almaali_portfolio</code> lewat Unified REST API.</p>
      <div class="grid-3" id="projects-grid"></div>
    </section>

    <!-- Skills & Experience -->
    <section id="skills">
      <div class="grid-2">
        <div class="card">
          <h2 class="section-title">Tech Stack</h2>
          <p class="section-sub">Bahasa, framework, dan infrastruktur.</p>
          <div id="skills-list"></div>
        </div>

        <div class="card">
          <h2 class="section-title">Pengalaman</h2>
          <p class="section-sub">Peran dan pencapaian utama.</p>
          <div id="exp-list"></div>
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section id="contact">
      <div class="card">
        <h2 class="section-title">Kirim Pesan</h2>
        <p class="section-sub">Pesan disimpan ke tabel <code>contact_messages</code> beserta catatan engine backend yang aktif.</p>
        <form id="contact-form" class="form-grid">
          <input class="input" type="text" name="name" placeholder="Nama Anda" required />
          <input class="input" type="email" name="email" placeholder="Email Anda" required />
          <input class="input" type="text" name="subject" placeholder="Subjek (opsional)" />
          <textarea class="textarea" name="message" rows="4" placeholder="Tulis pesan..." required></textarea>
          <div>
            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
          </div>
        </form>
        <div class="toast" id="contact-toast"></div>
      </div>
    </section>
  </main>

  <footer class="container">
    <span>&copy; <?= date('Y') ?> Almaali.id — Polyglot Portfolio Architecture</span>
    <span>1 Database Dinamis • Multi-Backend & Multi-Frontend Ready</span>
  </footer>

  <script>
    const BACKEND_MAP = {
      php:    { label: 'PHP CI4',   base: '/api/php',    ready: true },
      go:     { label: 'Go',        base: '/api/go',     ready: false },
      python: { label: 'Python',    base: '/api/python', ready: false },
      rust:   { label: 'Rust',      base: '/api/rust',   ready: false },
    };

    const FRONTEND_MAP = {
      vanilla: { label: 'HTML+CSS', path: '/vanilla', ready: true },
      scss:    { label: 'SCSS',     path: '/scss',    ready: false },
      react:   { label: 'React',    path: '/react',   ready: false },
    };

    let currentBackend = localStorage.getItem('almaali_backend') || 'php';
    if (!BACKEND_MAP[currentBackend]?.ready) currentBackend = 'php';

    function escapeHtml(str) {
      return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    async function loadPortfolio(backendKey) {
      const cfg = BACKEND_MAP[backendKey];
      const endpoint = cfg.base + '/portfolio';
      document.getElementById('meta-ep').textContent = endpoint;

      const t0 = performance.now();
      const res = await fetch(endpoint);
      const json = await res.json();
      const clientMs = (performance.now() - t0).toFixed(1);

      if (json.status !== 'ok') return;

      const { meta, data } = json;
      document.getElementById('meta-engine').textContent = meta.runtime || meta.engine;
      document.getElementById('meta-db').textContent = meta.database || 'MySQL 8';
      document.getElementById('meta-ms').textContent = `${meta.elapsed_ms} ms (server) / ${clientMs} ms (total)`;

      const p = data.profile || {};
      document.getElementById('hero-name').textContent = p.full_name || 'Almaali';
      document.getElementById('hero-headline').textContent = p.headline || '';
      document.getElementById('hero-bio').textContent = p.bio || '';
      document.getElementById('hero-location').textContent = `${p.location || 'Indonesia'} • Polyglot Mode`;
      if (p.github_url) document.getElementById('hero-github').href = p.github_url;

      const grid = document.getElementById('projects-grid');
      grid.innerHTML = (data.projects || []).map(item => `
        <article class="card">
          <span class="card-cat">${escapeHtml(item.category)}</span>
          <h3>${escapeHtml(item.title)}</h3>
          <p>${escapeHtml(item.summary)}</p>
          <div class="tags">
            ${(item.tech_stack || []).map(t => `<span class="tag">${escapeHtml(t)}</span>`).join('')}
          </div>
          <div class="card-links">
            ${item.live_url ? `<a href="${escapeHtml(item.live_url)}" target="_blank" rel="noopener">Live Demo &rarr;</a>` : ''}
            ${item.repo_url ? `<a href="${escapeHtml(item.repo_url)}" target="_blank" rel="noopener">Repository &rarr;</a>` : ''}
          </div>
        </article>
      `).join('');

      const skillsEl = document.getElementById('skills-list');
      skillsEl.innerHTML = (data.skills || []).map(s => `
        <div class="skill-row">
          <div class="skill-head">
            <span>${escapeHtml(s.name)}</span>
            <span style="color:var(--muted)">${Number(s.level)}%</span>
          </div>
          <div class="skill-bar">
            <div class="skill-fill" style="width:${Number(s.level)}%"></div>
          </div>
        </div>
      `).join('');

      const expEl = document.getElementById('exp-list');
      expEl.innerHTML = (data.experiences || []).map(e => `
        <div style="margin-bottom:16px">
          <h3 style="font-size:1rem;color:#fff">${escapeHtml(e.role)}</h3>
          <div style="font-size:0.84rem;color:var(--accent);margin-bottom:6px">${escapeHtml(e.organization)} &bull; ${escapeHtml(e.period)}</div>
          <p style="font-size:0.88rem;color:var(--muted);margin-bottom:8px">${escapeHtml(e.description)}</p>
          <ul style="padding-left:18px;font-size:0.84rem;color:#cbd5e1">
            ${(e.highlights || []).map(h => `<li>${escapeHtml(h)}</li>`).join('')}
          </ul>
        </div>
      `).join('');
    }

    document.querySelectorAll('[data-backend]').forEach(btn => {
      btn.addEventListener('click', () => {
        const key = btn.dataset.backend;
        if (!BACKEND_MAP[key]?.ready) {
          alert(`Engine ${BACKEND_MAP[key].label} belum dipasang. Saat ini aktif: PHP CI4. Nanti tinggal jalankan container ${BACKEND_MAP[key].label} di port baru!`);
          return;
        }
        currentBackend = key;
        localStorage.setItem('almaali_backend', key);
        document.querySelectorAll('[data-backend]').forEach(b => b.classList.toggle('active', b === btn));
        loadPortfolio(key);
      });
    });

    document.querySelectorAll('[data-frontend]').forEach(btn => {
      btn.addEventListener('click', () => {
        const key = btn.dataset.frontend;
        if (!FRONTEND_MAP[key]?.ready) {
          alert(`UI ${FRONTEND_MAP[key].label} belum dipasang. Saat ini aktif: HTML+CSS (Vanilla).`);
          return;
        }
        window.location.href = FRONTEND_MAP[key].path;
      });
    });

    document.getElementById('contact-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      const form = e.target;
      const toast = document.getElementById('contact-toast');
      toast.className = 'toast';

      const payload = Object.fromEntries(new FormData(form).entries());
      const res = await fetch(BACKEND_MAP[currentBackend].base + '/contact', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });
      const json = await res.json();
      if (json.status === 'ok') {
        toast.textContent = `Pesan tersimpan via engine ${json.meta.engine}!`;
        toast.classList.add('ok');
        form.reset();
      } else {
        toast.textContent = json.message || 'Gagal mengirim pesan.';
        toast.classList.add('err');
      }
    });

    loadPortfolio(currentBackend);
  </script>
</body>
</html>
