<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Asrul Maali — Polyglot Portfolio & Infrastructure</title>
  <link rel="stylesheet" href="/assets/css/style.css?v=<?= @filemtime(FCPATH . "assets/css/style.css") ?: time() ?>" />
</head>
<body>

  <!-- Sticky Navbar & Polyglot Switcher -->
  <header class="topbar">
    <div class="container">
      <div class="nav-row">
        <a href="#home" class="brand">almaali<span class="g">.</span><span class="r">id</span></a>
        <nav class="nav-links">
          <a href="#home">Home</a>
          <a href="#about">About</a>
          <a href="#arsitektur">Arsitektur</a>
          <a href="#projects">Proyek</a>
          <a href="#skills">Tech Stack</a>
          <a href="#contact">Kontak</a>
        </nav>
        <a href="#contact" class="btn btn-red" style="padding:8px 16px;font-size:0.8rem">Hubungi Saya</a>
      </div>

      <div class="switch-row">
        <div class="switch-group">
          <span class="switch-label">Backend</span>
          <button class="switch-btn active" data-backend="php">PHP CI4</button>
          <button class="switch-btn planned" data-backend="go">Go</button>
          <button class="switch-btn planned" data-backend="python">Python</button>
          <button class="switch-btn planned" data-backend="rust">Rust</button>
        </div>
        <div class="switch-group">
          <span class="switch-label">UI</span>
          <button class="switch-btn active" data-frontend="vanilla">HTML+CSS</button>
          <button class="switch-btn planned" data-frontend="scss">SCSS</button>
          <button class="switch-btn planned" data-frontend="react">React</button>
        </div>
      </div>
    </div>
  </header>

  <main class="container">
    <!-- Hero -->
    <section class="hero" id="home">
      <div class="hero-grid">
        <div>
          <div class="eyebrow">Full-Stack • Proxmox Cloud • AI Remote Dev</div>
          <h1 class="hero-hello">HELLO I AM</h1>
          <div class="hero-role"><span id="typed-role">ASRUL MAALI</span><span class="cursor"></span></div>
          <p class="hero-bio" id="hero-bio">Memuat profil dari MySQL...</p>

          <div class="hero-cta">
            <a href="#projects" class="btn btn-red">Lihat Proyek</a>
            <a href="#arsitektur" class="btn btn-ghost">Arsitektur Server</a>
          </div>

          <div class="telemetry-pill">
            <span class="dot"></span>
            <span>Engine: <strong id="meta-engine">PHP 8.3 CI4</strong></span>
            <span>• DB: <strong id="meta-db">MySQL 8</strong></span>
            <span>• Response: <strong id="meta-ms">-</strong></span>
          </div>
        </div>

        <div class="portrait-wrap">
          <div class="portrait-frame">
            <img src="/assets/img/profile.jpg" alt="Asrul Maali" />
          </div>
          <div class="float-badge top-right">
            <span class="badge-icon">⚡</span>
            <span>AI + Proxmox<br><small style="color:#64748b;font-weight:600">Remote Server</small></span>
          </div>
          <div class="float-badge bottom-left">
            <div class="big">1.2K+</div>
            <div class="sub">Active System Users</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Who Am I -->
    <section id="about">
      <div class="about-grid">
        <div class="bento-grid">
          <div class="bento-card">
            <div class="bento-num">1.2K<span>+</span></div>
            <div class="bento-label">Pengguna SIAKAD & Higo</div>
          </div>
          <div class="bento-card red-tint">
            <div class="bento-num">6<span>+</span></div>
            <div class="bento-label">Sistem & Layanan Aktif</div>
          </div>
          <div class="bento-card red-tint">
            <div class="bento-num">24<span>/7</span></div>
            <div class="bento-label">Proxmox + Cloudflare Tunnel</div>
          </div>
          <div class="bento-card">
            <div class="bento-num">AI <span>+</span> Git</div>
            <div class="bento-label">Remote Coding dari HP</div>
          </div>
        </div>

        <div>
          <div class="eyebrow">About Me</div>
          <h2 class="section-title">WHO AM I ?</h2>
          <p class="section-sub" id="about-headline" style="margin-top:8px"></p>

          <ul class="info-list">
            <li><strong>Nama</strong> <span id="info-name">Asrul Maali</span></li>
            <li><strong>Lokasi</strong> <span id="info-loc">Indonesia</span></li>
            <li><strong>Server</strong> <span>Proxmox VE 9 • Ubuntu LXC • Tailscale</span></li>
            <li><strong>Email</strong> <span id="info-email">admin@almaali.id</span></li>
            <li><strong>GitHub</strong> <a href="https://github.com/asrulmaaliy26" target="_blank" rel="noopener" id="info-gh">github.com/asrulmaaliy26</a></li>
            <li><strong>Status</strong> <span style="color:var(--green);font-weight:700">Available for Collaboration</span></li>
          </ul>

          <div class="hero-cta" style="margin-bottom:0">
            <a href="#contact" class="btn btn-red">Start Consulting</a>
            <a href="https://dokumen.almaali.id" target="_blank" rel="noopener" class="btn btn-ghost">Server Docs</a>
          </div>
        </div>
      </div>
    </section>

    <!-- 6-Card Architecture / Process -->
    <section id="arsitektur">
      <div class="section-head">
        <div>
          <div class="eyebrow">Remote Infrastructure</div>
          <h2 class="section-title">THE SMART SERVER WORKFLOW</h2>
        </div>
        <a href="#projects" class="btn btn-red" style="padding:8px 16px;font-size:0.78rem">Explore Case Studies</a>
      </div>

      <div class="grid-3">
        <div class="service-card">
          <div class="service-icon">🖥️</div>
          <h3>Proxmox Home Cloud</h3>
          <p>Host fisik ThinkCentre dengan LXC terisolasi, anti-sleep, dan failover LAN/Wi-Fi otomatis.</p>
        </div>
        <div class="service-card">
          <div class="service-icon">🤖</div>
          <h3>AI Remote Coding</h3>
          <p>Antigravity Remote Agent (Chat AI) & VS Code Web untuk koding dan debug langsung dari HP.</p>
        </div>
        <div class="service-card">
          <div class="service-icon">🔄</div>
          <h3>GitHub SSH Sync</h3>
          <p>Sinkronisasi 2 arah antara laptop, GitHub, dan container server secara real-time dan aman.</p>
        </div>
        <div class="service-card">
          <div class="service-icon">🗄️</div>
          <h3>Live VPS DB Sync</h3>
          <p>Tarik snapshot database produksi VPS (72.61.143.19) ke staging Proxmox dengan 1 klik/perintah.</p>
        </div>
        <div class="service-card">
          <div class="service-icon">⚡</div>
          <h3>Auto-Build & Systemd</h3>
          <p>Vite watch background service yang otomatis me-rebuild UI React dalam ~2 detik setiap kali edit.</p>
        </div>
        <div class="service-card">
          <div class="service-icon">🛡️</div>
          <h3>Zero Trust Tunnel</h3>
          <p>Cloudflare Tunnel & Tailscale Mesh VPN mengekspos layanan aman tanpa membuka port router.</p>
        </div>
      </div>
    </section>

    <!-- Projects -->
    <section id="projects">
      <div class="section-head">
        <div>
          <div class="eyebrow">Portfolio Showcase</div>
          <h2 class="section-title">PROYEK UNGGULAN</h2>
          <p class="section-sub">Klik kartu proyek untuk melihat detail arsitektur lengkap.</p>
        </div>
        <div class="filter-row" id="filter-row">
          <button class="filter-btn active" data-filter="all">Semua</button>
          <button class="filter-btn" data-filter="Sistem & Web">Sistem & Web</button>
          <button class="filter-btn" data-filter="Infrastruktur & AI">Infrastruktur & AI</button>
          <button class="filter-btn" data-filter="Arsitektur">Arsitektur</button>
        </div>
      </div>
      <div class="grid-3" id="projects-grid"></div>
    </section>

    <!-- Skills & Experience -->
    <section id="skills">
      <div class="grid-2">
        <div class="panel">
          <div class="eyebrow">Capabilities</div>
          <h2 class="section-title" style="margin-bottom:16px">TECH STACK</h2>
          <div id="skills-list"></div>
        </div>
        <div class="panel">
          <div class="eyebrow">Track Record</div>
          <h2 class="section-title" style="margin-bottom:16px">PENGALAMAN</h2>
          <div id="exp-list"></div>
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section id="contact">
      <div class="panel">
        <div class="eyebrow">Get In Touch</div>
        <h2 class="section-title">KIRIM PESAN</h2>
        <p class="section-sub" style="margin-bottom:18px">Tersimpan dinamis ke MySQL beserta engine backend yang sedang aktif.</p>
        <form id="contact-form" class="form-grid">
          <input class="input" type="text" name="name" placeholder="Nama Anda" required />
          <input class="input" type="email" name="email" placeholder="Email Anda" required />
          <input class="input" type="text" name="subject" placeholder="Subjek (opsional)" />
          <textarea class="textarea" name="message" rows="4" placeholder="Ceritakan kebutuhan proyek atau konsultasi Anda..." required></textarea>
          <div><button type="submit" class="btn btn-red">Kirim Pesan</button></div>
        </form>
        <div class="toast" id="contact-toast"></div>
      </div>
    </section>
  </main>

  <footer class="container">
    <span>&copy; <?= date('Y') ?> Almaali.id — Asrul Maali</span>
    <span>Green • Black • Crimson Edition • Polyglot Ready</span>
  </footer>

  <!-- Project Detail Modal -->
  <div class="modal-backdrop" id="project-modal">
    <div class="modal-box">
      <button class="modal-close" id="modal-close">&times;</button>
      <div class="card-cat" id="m-cat"></div>
      <h2 id="m-title" style="color:#fff;margin:6px 0 10px"></h2>
      <p id="m-desc" style="color:#cbd5e1;font-size:0.94rem;margin-bottom:16px"></p>
      <div class="tags" id="m-tags" style="margin-bottom:18px"></div>
      <div style="display:flex;gap:10px;flex-wrap:wrap" id="m-links"></div>
    </div>
  </div>

  <script>
    const BACKEND_MAP = {
      php:    { label: 'PHP CI4', base: '/api/php',    ready: true },
      go:     { label: 'Go',      base: '/api/go',     ready: false },
      python: { label: 'Python',  base: '/api/python', ready: false },
      rust:   { label: 'Rust',    base: '/api/rust',   ready: false },
    };
    const FRONTEND_MAP = {
      vanilla: { label: 'HTML+CSS', path: '/vanilla', ready: true },
      scss:    { label: 'SCSS',     path: '/scss',    ready: false },
      react:   { label: 'React',    path: '/react',   ready: false },
    };

    let currentBackend = localStorage.getItem('almaali_backend') || 'php';
    if (!BACKEND_MAP[currentBackend]?.ready) currentBackend = 'php';

    let allProjects = [];
    let activeFilter = 'all';

    // Typing animation
    const roles = ['ASRUL MAALI', 'FULL-STACK DEV', 'AI WORKFLOW ENG', 'PROXMOX CLOUD'];
    let rIdx = 0, cIdx = 0, del = false;
    function tickType() {
      const el = document.getElementById('typed-role');
      const word = roles[rIdx];
      el.textContent = word.slice(0, cIdx);
      if (!del && cIdx < word.length) { cIdx++; setTimeout(tickType, 90); }
      else if (!del && cIdx === word.length) { del = true; setTimeout(tickType, 1600); }
      else if (del && cIdx > 0) { cIdx--; setTimeout(tickType, 45); }
      else { del = false; rIdx = (rIdx + 1) % roles.length; setTimeout(tickType, 250); }
    }
    tickType();

    function esc(s) {
      return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function renderProjects() {
      const list = activeFilter === 'all' ? allProjects : allProjects.filter(p => p.category === activeFilter);
      const grid = document.getElementById('projects-grid');
      grid.innerHTML = list.map((item, idx) => `
        <article class="project-card" data-idx="${allProjects.indexOf(item)}">
          <span class="card-cat">${esc(item.category)}</span>
          <h3>${esc(item.title)}</h3>
          <p>${esc(item.summary)}</p>
          <div class="tags">${(item.tech_stack || []).map(t => `<span class="tag">${esc(t)}</span>`).join('')}</div>
          <div class="card-actions">
            <span style="color:var(--red-soft)">Lihat Detail &rarr;</span>
            ${item.live_url ? `<a href="${esc(item.live_url)}" target="_blank" rel="noopener" onclick="event.stopPropagation()">Live Demo</a>` : ''}
          </div>
        </article>
      `).join('');

      grid.querySelectorAll('.project-card').forEach(card => {
        card.addEventListener('click', () => openModal(allProjects[Number(card.dataset.idx)]));
      });
    }

    function openModal(item) {
      if (!item) return;
      document.getElementById('m-cat').textContent = item.category;
      document.getElementById('m-title').textContent = item.title;
      document.getElementById('m-desc').textContent = item.description || item.summary;
      document.getElementById('m-tags').innerHTML = (item.tech_stack || []).map(t => `<span class="tag">${esc(t)}</span>`).join('');
      const links = [];
      if (item.live_url) links.push(`<a href="${esc(item.live_url)}" target="_blank" rel="noopener" class="btn btn-red">Buka Live</a>`);
      if (item.repo_url) links.push(`<a href="${esc(item.repo_url)}" target="_blank" rel="noopener" class="btn btn-ghost">GitHub Repo</a>`);
      document.getElementById('m-links').innerHTML = links.join('');
      document.getElementById('project-modal').classList.add('open');
    }

    document.getElementById('modal-close').addEventListener('click', () => {
      document.getElementById('project-modal').classList.remove('open');
    });
    document.getElementById('project-modal').addEventListener('click', (e) => {
      if (e.target.id === 'project-modal') e.target.classList.remove('open');
    });

    async function loadPortfolio(backendKey) {
      const cfg = BACKEND_MAP[backendKey];
      const t0 = performance.now();
      const res = await fetch(cfg.base + '/portfolio');
      const json = await res.json();
      const clientMs = (performance.now() - t0).toFixed(1);
      if (json.status !== 'ok') return;

      const { meta, data } = json;
      document.getElementById('meta-engine').textContent = meta.runtime || meta.engine;
      document.getElementById('meta-db').textContent = meta.database || 'MySQL 8';
      document.getElementById('meta-ms').textContent = `${meta.elapsed_ms} ms / ${clientMs} ms`;

      const p = data.profile || {};
      document.getElementById('hero-bio').textContent = p.bio || '';
      document.getElementById('about-headline').textContent = p.headline || '';
      document.getElementById('info-name').textContent = p.full_name || 'Asrul Maali';
      document.getElementById('info-loc').textContent = p.location || 'Indonesia';
      document.getElementById('info-email').textContent = p.email || 'admin@almaali.id';
      if (p.github_url) document.getElementById('info-gh').href = p.github_url;

      allProjects = data.projects || [];
      renderProjects();

      document.getElementById('skills-list').innerHTML = (data.skills || []).map(s => `
        <div class="skill-row">
          <div class="skill-head"><span>${esc(s.name)}</span><span style="color:var(--muted)">${Number(s.level)}%</span></div>
          <div class="skill-bar"><div class="skill-fill" style="width:${Number(s.level)}%"></div></div>
        </div>
      `).join('');

      document.getElementById('exp-list').innerHTML = (data.experiences || []).map(e => `
        <div style="margin-bottom:16px">
          <h3 style="font-size:1rem;color:#fff">${esc(e.role)}</h3>
          <div style="font-size:0.84rem;color:var(--green);margin-bottom:6px">${esc(e.organization)} &bull; ${esc(e.period)}</div>
          <p style="font-size:0.88rem;color:var(--muted);margin-bottom:8px">${esc(e.description)}</p>
          <ul style="padding-left:18px;font-size:0.84rem;color:#cbd5e1">
            ${(e.highlights || []).map(h => `<li>${esc(h)}</li>`).join('')}
          </ul>
        </div>
      `).join('');
    }

    document.querySelectorAll('[data-filter]').forEach(btn => {
      btn.addEventListener('click', () => {
        activeFilter = btn.dataset.filter;
        document.querySelectorAll('[data-filter]').forEach(b => b.classList.toggle('active', b === btn));
        renderProjects();
      });
    });

    document.querySelectorAll('[data-backend]').forEach(btn => {
      btn.addEventListener('click', () => {
        const key = btn.dataset.backend;
        if (!BACKEND_MAP[key]?.ready) {
          alert(`Engine ${BACKEND_MAP[key].label} siap disambungkan di port baru (saat ini aktif: PHP CI4).`);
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
          alert(`UI ${FRONTEND_MAP[key].label} siap ditambahkan ke folder frontend/${key}.`);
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
