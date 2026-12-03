<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Asrul Maali — Portfolio</title>
  <link rel="stylesheet" href="/assets/css/style.css?v=<?= @filemtime(FCPATH . 'assets/css/style.css') ?: time() ?>" />
</head>
<body>

  <header class="topbar">
    <div class="container">
      <div class="nav-row">
        <a href="#home" class="brand">almaali<span class="dot-g">.</span><span>id</span></a>
        <nav class="nav-links">
          <a href="#home">Home</a>
          <a href="#about">About</a>
          <a href="#workflow">Services</a>
          <a href="#projects">Portfolio</a>
          <a href="#skills">Stack</a>
          <a href="#contact">Contact</a>
        </nav>
        <a href="#contact" class="btn-pill btn-red">Hubungi Saya</a>
      </div>
    </div>

    <div class="poly-bar">
      <div class="container poly-inner">
        <div class="switch-groups">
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
        <span>API: <strong id="meta-engine" style="color:#fff">PHP 8.3</strong> (<span id="meta-ms">-</span>)</span>
      </div>
    </div>
  </header>

  <main>
    <!-- Hero -->
    <section class="hero" id="home">
      <div class="container hero-grid">
        <div>
          <h1 class="hero-hello">HELLO I AM</h1>
          <div class="hero-role"><span id="typed-role">ASRUL MAALI</span><span class="cursor"></span></div>
          <p class="hero-desc" id="hero-bio">Full-Stack Web Developer, Infrastructure Engineer, dan pengelola sistem akademik &amp; pesantren berbasis Proxmox Home Cloud.</p>
          <div class="hero-actions">
            <a href="#contact" class="btn-pill btn-red">Start Consulting</a>
            <span class="avail-note">Available for Projects</span>
          </div>
        </div>

        <div class="portrait-wrap">
          <div class="portrait-box">
            <img src="/assets/img/profile.jpg" alt="Asrul Maali" />
          </div>
          <div class="float-card top-right">
            <span class="float-ico">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            </span>
            <span>Proxmox + AI<br><small style="color:#64748b;font-weight:500">Remote Server</small></span>
          </div>
          <div class="float-card bottom-left">
            <div class="big">1.2K+</div>
            <div class="sub">Active Users</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Who Am I -->
    <section class="section-dark" id="about">
      <div class="container about-grid">
        <div class="bento-2x2">
          <div class="bento-tile">
            <div class="num">1.2K+</div>
            <div class="lbl">Pengguna Aktif</div>
          </div>
          <div class="bento-tile accent-red">
            <div class="num">68+</div>
            <div class="lbl">GitHub Repositories</div>
          </div>
          <div class="bento-tile accent-red">
            <div class="num">24/7</div>
            <div class="lbl">Proxmox &amp; Tunnel</div>
          </div>
          <div class="bento-tile">
            <div class="num">AI + Git</div>
            <div class="lbl">Remote Workflow</div>
          </div>
        </div>

        <div>
          <div class="kicker">About Me</div>
          <h2 class="h2-title">WHO AM I ?</h2>
          <p style="color:var(--muted);font-size:0.9rem" id="about-headline">Full-Stack Developer &amp; Self-Hosted Infrastructure Engineer.</p>

          <ul class="info-list">
            <li><strong>Nama</strong> <span id="info-name">Asrul Maali</span></li>
            <li><strong>Lokasi</strong> <span id="info-loc">Indonesia</span></li>
            <li><strong>Server</strong> <span>Proxmox VE 9 • Ubuntu LXC • Tailscale</span></li>
            <li><strong>Email</strong> <span id="info-email">admin@almaali.id</span></li>
            <li><strong>GitHub</strong> <a href="https://github.com/asrulmaaliy26" target="_blank" rel="noopener" id="info-gh" style="color:var(--green)">github.com/asrulmaaliy26</a></li>
            <li><strong>Status</strong> <span>Available for Collaboration</span></li>
          </ul>

          <div class="hero-actions">
            <a href="#projects" class="btn-pill btn-red">Lihat Portfolio</a>
            <a href="https://dokumen.almaali.id" target="_blank" rel="noopener" class="btn-pill btn-outline">Server Docs</a>
          </div>
        </div>
      </div>
    </section>

    <!-- 6-Card Process / Infrastructure (Reference Style) -->
    <section class="section-base" id="workflow">
      <div class="container">
        <div class="section-head">
          <div>
            <div class="kicker">Our Process</div>
            <h2 class="h2-title" style="margin-bottom:0">THE SMART SERVER WORKFLOW</h2>
          </div>
          <a href="#projects" class="btn-pill btn-red">View All Projects</a>
        </div>

        <div class="grid-3-cards">
          <div class="process-card">
            <div class="circle-badge">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
            </div>
            <h3>Proxmox Home Cloud</h3>
            <p>Container LXC terisolasi di ThinkCentre dengan anti-sleep dan failover LAN/Wi-Fi otomatis.</p>
            <a href="#projects" class="btn-pill btn-red" style="padding:7px 16px;font-size:0.74rem">View Detail</a>
          </div>

          <div class="process-card">
            <div class="circle-badge">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
            </div>
            <h3>AI Remote Coding</h3>
            <p>Koding, debugging, dan deployment langsung dari HP lewat Antigravity AI &amp; VS Code Web.</p>
            <a href="https://code.almaali.id" target="_blank" rel="noopener" class="btn-pill btn-red" style="padding:7px 16px;font-size:0.74rem">Open IDE</a>
          </div>

          <div class="process-card">
            <div class="circle-badge">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="18" r="3"/><circle cx="6" cy="6" r="3"/><path d="M13 6h3a2 2 0 0 1 2 2v7"/><line x1="6" y1="9" x2="6" y2="21"/></svg>
            </div>
            <h3>GitHub SSH Sync</h3>
            <p>Sinkronisasi kode dua arah antara laptop, 68+ repository GitHub, dan container server.</p>
            <a href="https://github.com/asrulmaaliy26" target="_blank" rel="noopener" class="btn-pill btn-red" style="padding:7px 16px;font-size:0.74rem">View GitHub</a>
          </div>

          <div class="process-card">
            <div class="circle-badge">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
            </div>
            <h3>Live VPS DB Sync</h3>
            <p>Tarik snapshot database produksi VPS ke staging Proxmox secara aman dengan 1 perintah.</p>
            <a href="#projects" class="btn-pill btn-red" style="padding:7px 16px;font-size:0.74rem">View Detail</a>
          </div>

          <div class="process-card">
            <div class="circle-badge">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
            </div>
            <h3>Auto-Build Systemd</h3>
            <p>Service background Vite Watch otomatis me-rebuild frontend React dalam ~2 detik saat edit.</p>
            <a href="#projects" class="btn-pill btn-red" style="padding:7px 16px;font-size:0.74rem">View Detail</a>
          </div>

          <div class="process-card">
            <div class="circle-badge">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3>Zero Trust Tunnel</h3>
            <p>Cloudflare Tunnel &amp; Tailscale Mesh VPN menjaga seluruh layanan tetap aman tanpa buka port.</p>
            <a href="https://dokumen.almaali.id" target="_blank" rel="noopener" class="btn-pill btn-red" style="padding:7px 16px;font-size:0.74rem">Docs Portal</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Projects -->
    <section class="section-dark" id="projects">
      <div class="container">
        <div class="section-head" style="margin-bottom:26px">
          <div>
            <div class="kicker">Portfolio</div>
            <h2 class="h2-title" style="margin-bottom:4px">PROYEK UNGGULAN</h2>
            <p style="color:var(--muted);font-size:0.86rem">Klik kartu untuk melihat detail lengkap.</p>
          </div>
          <div class="filter-row">
            <button class="filter-btn active" data-filter="all">Semua</button>
            <button class="filter-btn" data-filter="Sistem & Web">Sistem &amp; Web</button>
            <button class="filter-btn" data-filter="Infrastruktur & AI">Infrastruktur &amp; AI</button>
            <button class="filter-btn" data-filter="Arsitektur">Arsitektur</button>
          </div>
        </div>
        <div class="grid-projects" id="projects-grid"></div>
      </div>
    </section>

    <!-- Skills & Experience -->
    <section class="section-base" id="skills">
      <div class="container grid-2">
        <div class="panel">
          <div class="kicker">Capabilities</div>
          <h2 class="h2-title">TECH STACK</h2>
          <div id="skills-list"></div>
        </div>
        <div class="panel">
          <div class="kicker">Experience</div>
          <h2 class="h2-title">PENGALAMAN</h2>
          <div id="exp-list"></div>
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section class="section-dark" id="contact">
      <div class="container">
        <div class="panel">
          <div class="kicker">Contact</div>
          <h2 class="h2-title">KIRIM PESAN</h2>
          <form id="contact-form" class="form-grid">
            <input class="input" type="text" name="name" placeholder="Nama Anda" required />
            <input class="input" type="email" name="email" placeholder="Email Anda" required />
            <input class="input" type="text" name="subject" placeholder="Subjek (opsional)" />
            <textarea class="textarea" name="message" rows="4" placeholder="Tulis pesan..." required></textarea>
            <div><button type="submit" class="btn-pill btn-red">Kirim Pesan</button></div>
          </form>
          <div class="toast" id="contact-toast"></div>
        </div>
      </div>
    </section>
  </main>

  <footer class="container">
    <span>&copy; <?= date('Y') ?> Almaali.id — Asrul Maali</span>
    <span>PHP CI4 • MySQL 8 • Proxmox VE</span>
  </footer>

  <!-- Modal -->
  <div class="modal-backdrop" id="project-modal">
    <div class="modal-box">
      <button class="modal-close" id="modal-close">&times;</button>
      <div class="card-cat" id="m-cat"></div>
      <h2 id="m-title" style="color:#fff;margin:6px 0 10px"></h2>
      <p id="m-desc" style="color:#cbd5e1;font-size:0.9rem;margin-bottom:16px"></p>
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

    const roles = ['ASRUL MAALI', 'FULL-STACK DEV', 'SYSTEM ARCHITECT', 'PROXMOX CLOUD'];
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
      grid.innerHTML = list.map(item => `
        <article class="project-card" data-idx="${allProjects.indexOf(item)}">
          <span class="card-cat">${esc(item.category)}</span>
          <h3>${esc(item.title)}</h3>
          <p>${esc(item.summary)}</p>
          <div class="tags">${(item.tech_stack || []).map(t => `<span class="tag">${esc(t)}</span>`).join('')}</div>
          <div class="card-foot">
            <span style="color:var(--red)">Detail &rarr;</span>
            ${item.live_url ? `<a href="${esc(item.live_url)}" target="_blank" rel="noopener" style="color:var(--green)" onclick="event.stopPropagation()">Live Demo</a>` : ''}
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
      if (item.live_url) links.push(`<a href="${esc(item.live_url)}" target="_blank" rel="noopener" class="btn-pill btn-red">Buka Live</a>`);
      if (item.repo_url) links.push(`<a href="${esc(item.repo_url)}" target="_blank" rel="noopener" class="btn-pill btn-outline">GitHub Repo</a>`);
      document.getElementById('m-links').innerHTML = links.join('');
      document.getElementById('project-modal').classList.add('open');
    }

    document.getElementById('modal-close').addEventListener('click', () => document.getElementById('project-modal').classList.remove('open'));
    document.getElementById('project-modal').addEventListener('click', e => {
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
          <div style="font-size:0.82rem;color:var(--green);margin-bottom:6px">${esc(e.organization)} &bull; ${esc(e.period)}</div>
          <p style="font-size:0.86rem;color:var(--muted);margin-bottom:8px">${esc(e.description)}</p>
          <ul style="padding-left:18px;font-size:0.82rem;color:#cbd5e1">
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
        if (!BACKEND_MAP[key]?.ready) { alert(`Engine ${BACKEND_MAP[key].label} siap disambungkan di port baru.`); return; }
        currentBackend = key;
        localStorage.setItem('almaali_backend', key);
        document.querySelectorAll('[data-backend]').forEach(b => b.classList.toggle('active', b === btn));
        loadPortfolio(key);
      });
    });
    document.querySelectorAll('[data-frontend]').forEach(btn => {
      btn.addEventListener('click', () => {
        const key = btn.dataset.frontend;
        if (!FRONTEND_MAP[key]?.ready) { alert(`UI ${FRONTEND_MAP[key].label} siap ditambahkan ke frontend/${key}.`); return; }
        window.location.href = FRONTEND_MAP[key].path;
      });
    });
    document.getElementById('contact-form').addEventListener('submit', async e => {
      e.preventDefault();
      const form = e.target;
      const toast = document.getElementById('contact-toast');
      toast.className = 'toast';
      const payload = Object.fromEntries(new FormData(form).entries());
      const res = await fetch(BACKEND_MAP[currentBackend].base + '/contact', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload),
      });
      const json = await res.json();
      if (json.status === 'ok') { toast.textContent = `Pesan tersimpan via ${json.meta.engine}.`; toast.classList.add('ok'); form.reset(); }
      else { toast.textContent = json.message || 'Gagal mengirim.'; toast.classList.add('err'); }
    });

    loadPortfolio(currentBackend);
  </script>
</body>
</html>
