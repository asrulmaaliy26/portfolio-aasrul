<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Asrul Maali — Almaali.id Polyglot Portfolio</title>
  <link rel="stylesheet" href="/assets/css/style.css" />
</head>
<body>

  <header class="site-header">
    <div class="container">
      <div class="nav-row">
        <a href="#home" class="brand">almaali<span class="dot-red">.</span><span class="dot-green">id</span></a>

        <nav class="nav-links">
          <a href="#home">Home</a>
          <a href="#about">About</a>
          <a href="#architecture">Arsitektur</a>
          <a href="#projects">Projects</a>
          <a href="#skills">Skills</a>
          <a href="#contact">Contact</a>
        </nav>

        <a href="https://github.com/asrulmaaliy26" target="_blank" rel="noopener" class="btn btn-red btn-sm" id="nav-github">GitHub Profile</a>
      </div>

      <div class="switch-row">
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

        <div class="telemetry-mini">
          <span class="pulse-dot"></span>
          <span>Engine: <strong id="meta-engine">PHP CI4</strong></span>
          <span>DB: <strong id="meta-db">MySQL 8</strong></span>
          <span>Resp: <strong id="meta-ms">-</strong></span>
        </div>
      </div>
    </div>
  </header>

  <main class="container">
    <!-- Hero Section -->
    <section class="hero" id="home">
      <div class="hero-grid">
        <div>
          <div class="hero-kicker">HELLO, I AM <span id="hero-name-kicker">ASRUL MAALI</span></div>
          <h1>Building Systems &amp;<br />Self-Hosted AI Cloud</h1>
          <div class="typing-line">
            <span id="typing-role">FULL-STACK DEVELOPER</span><span class="typing-cursor"></span>
          </div>
          <p class="hero-bio" id="hero-bio">Memuat profil dari MySQL...</p>
          <div class="hero-actions">
            <a href="#projects" class="btn btn-red">Lihat Proyek</a>
            <a href="#contact" class="btn btn-green">Hubungi Saya</a>
            <a href="#architecture" class="btn btn-outline">Arsitektur Server</a>
          </div>
        </div>

        <div class="hero-photo-wrap">
          <div class="float-badge top-right">
            <div class="badge-icon red">AI</div>
            <div>
              <strong>Remote + Chat AI</strong>
              <small>Antigravity &amp; VS Code Web</small>
            </div>
          </div>

          <div class="hero-photo-card">
            <img src="/assets/img/profile.jpg" alt="Asrul Maali" />
          </div>

          <div class="float-badge bottom-left">
            <div class="badge-icon green">1.2K+</div>
            <div>
              <strong>Active Users</strong>
              <small>SIAKAD &amp; Higo Pondok</small>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About / WHO AM I -->
    <section id="about">
      <div class="about-grid">
        <div class="bento-grid">
          <div class="bento-card">
            <div class="bento-mini-title">Proxmox VE 9.2 • CT 100</div>
            <div class="bento-mini-desc">Home Cloud Ubuntu 24.04 LXC, anti-sleep, Wi-Fi failover otomatis, &amp; Cloudflare Zero Trust Tunnel.</div>
          </div>
          <div class="bento-card red-tint">
            <div class="bento-stat">1,230<span>+</span></div>
            <div class="bento-label">Pengguna Terlayani (SIAKAD &amp; Higo)</div>
          </div>
          <div class="bento-card red-tint">
            <div class="bento-stat">6<span>+</span></div>
            <div class="bento-label">Sistem &amp; Workflow Terintegrasi</div>
          </div>
          <div class="bento-card">
            <div class="bento-mini-title">GitHub + VPS Live Sync</div>
            <div class="bento-mini-desc">Sinkronisasi kode 2 arah via SSH GitHub &amp; tarik database langsung dari VPS produksi ke staging.</div>
          </div>
        </div>

        <div>
          <div class="section-kicker">ABOUT ME</div>
          <h2 class="section-title">WHO AM I ?</h2>
          <p class="section-sub" id="about-headline" style="margin-bottom:14px">Full-Stack Developer &amp; Infrastructure Engineer</p>
          <p style="color:#cbd5e1;font-size:0.93rem" id="about-bio"></p>

          <ul class="info-list">
            <li><strong>Nama:</strong> <span id="info-name">Asrul Maali</span></li>
            <li><strong>Lokasi:</strong> <span id="info-loc">Indonesia</span></li>
            <li><strong>Server:</strong> <span>Proxmox LXC + Tailscale</span></li>
            <li><strong>Email:</strong> <span id="info-email">admin@almaali.id</span></li>
            <li><strong>Arsitektur:</strong> <span>Polyglot Monorepo</span></li>
            <li><strong>Status:</strong> <span style="color:var(--green-bright)">Open to Collaborate</span></li>
          </ul>

          <div class="hero-actions">
            <a href="#projects" class="btn btn-red btn-sm">Explore Projects</a>
            <a href="#contact" class="btn btn-outline btn-sm">Kirim Pesan</a>
          </div>
        </div>
      </div>
    </section>

    <!-- 6-Card Architecture Showcase -->
    <section id="architecture">
      <div class="section-kicker">SERVER &amp; WORKFLOW ENGINE</div>
      <h2 class="section-title">KECANGGIHAN INFRASTRUKTUR REMOTE</h2>
      <p class="section-sub">Seluruh ekosistem development, AI coding dari HP, hingga sinkronisasi VPS berjalan terpadu.</p>

      <div class="grid-3">
        <div class="card">
          <div class="card-icon">01</div>
          <h3>Proxmox Home Cloud</h3>
          <p>ThinkCentre M710q menjalankan Proxmox VE 9.2.2 &amp; LXC CT 100 dengan failover LAN/Wi-Fi otomatis dan anti-sleep 24/7.</p>
        </div>
        <div class="card">
          <div class="card-icon">02</div>
          <h3>Antigravity AI &amp; Chat AI</h3>
          <p>Coding, debugging, dan deployment langsung dari HP lewat Antigravity Remote Agent, VS Code Web, serta integrasi Gemini AI.</p>
        </div>
        <div class="card">
          <div class="card-icon">03</div>
          <h3>GitHub SSH Auto-Sync</h3>
          <p>Sinkronisasi bersih antara laptop Windows, GitHub, dan container server melalui SSH key serta Vite auto-watch systemd.</p>
        </div>
        <div class="card">
          <div class="card-icon">04</div>
          <h3>1-Click VPS DB Sync</h3>
          <p>Pipeline tarik database live dari VPS produksi (Higo Pondok &amp; SIAKAD) ke MySQL 8 staging secara aman dan terotomasi.</p>
        </div>
        <div class="card">
          <div class="card-icon">05</div>
          <h3>Zero Trust &amp; Tailscale</h3>
          <p>Akses publik aman via Cloudflare Tunnel (HTTP/2) tanpa IP statis, ditambah Tailscale Mesh VPN untuk kontrol privat.</p>
        </div>
        <div class="card">
          <div class="card-icon">06</div>
          <h3>Polyglot 1-DB Ready</h3>
          <p>Satu database MySQL dinamis dengan kontrak Unified REST API yang siap di-switch ke PHP CI4, Go, Python, Rust, atau React.</p>
        </div>
      </div>
    </section>

    <!-- Projects Showcase -->
    <section id="projects">
      <div class="section-kicker">PORTFOLIO SHOWCASE</div>
      <h2 class="section-title">PROYEK &amp; SISTEM TERBANGUN</h2>
      <p class="section-sub">Klik kartu proyek untuk melihat detail arsitektur, metrik, dan tautannya.</p>

      <div class="filter-tabs" id="project-filters">
        <button class="filter-tab active" data-cat="all">Semua</button>
        <button class="filter-tab" data-cat="Sistem & Web">Sistem &amp; Web</button>
        <button class="filter-tab" data-cat="Infrastruktur & AI">Infrastruktur &amp; AI</button>
        <button class="filter-tab" data-cat="Arsitektur">Arsitektur</button>
      </div>

      <div class="grid-3" id="projects-grid"></div>
    </section>

    <!-- Skills & Experience -->
    <section id="skills">
      <div class="grid-2">
        <div class="card">
          <div class="section-kicker">CAPABILITIES</div>
          <h2 class="section-title" style="font-size:1.4rem">TECH STACK</h2>
          <div id="skills-list"></div>
        </div>

        <div class="card">
          <div class="section-kicker">TRACK RECORD</div>
          <h2 class="section-title" style="font-size:1.4rem">PENGALAMAN UTAMA</h2>
          <div id="exp-list"></div>
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section id="contact">
      <div class="card">
        <div class="section-kicker">GET IN TOUCH</div>
        <h2 class="section-title" style="font-size:1.5rem">HUBUNGI SAYA</h2>
        <p class="section-sub" style="margin-bottom:14px">Pesan disimpan langsung ke MySQL <code>almaali_portfolio</code> beserta engine aktif yang Anda pilih.</p>
        <form id="contact-form" class="form-grid">
          <input class="input" type="text" name="name" placeholder="Nama Anda" required />
          <input class="input" type="email" name="email" placeholder="Email Anda" required />
          <input class="input" type="text" name="subject" placeholder="Subjek (opsional)" />
          <textarea class="textarea" name="message" rows="4" placeholder="Tulis pesan..." required></textarea>
          <div>
            <button type="submit" class="btn btn-red">Kirim Pesan</button>
          </div>
        </form>
        <div class="toast" id="contact-toast"></div>
      </div>
    </section>
  </main>

  <footer class="container">
    <span>&copy; <?= date('Y') ?> Asrul Maali — Almaali.id Polyglot Portfolio</span>
    <span>1 Database Dinamis • Proxmox Home Cloud &amp; AI Workflow</span>
  </footer>

  <!-- Project Detail Modal -->
  <div class="modal-backdrop" id="project-modal">
    <div class="modal-box">
      <button class="modal-close" id="modal-close" aria-label="Tutup">&times;</button>
      <div class="card-cat" id="modal-cat"></div>
      <h3 id="modal-title" style="font-size:1.35rem;color:#fff;margin:6px 0 12px"></h3>
      <p id="modal-desc" style="color:#cbd5e1;font-size:0.94rem;margin-bottom:16px"></p>
      <div class="tags" id="modal-tags" style="margin-bottom:18px"></div>
      <div class="card-actions" id="modal-links"></div>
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
    let currentCategory = 'all';

    // Typing Effect
    const roles = ['FULL-STACK DEVELOPER', 'INFRASTRUCTURE ENGINEER', 'AI WORKFLOW ARCHITECT'];
    let rIdx = 0, cIdx = 0, deleting = false;
    function tickRole() {
      const el = document.getElementById('typing-role');
      const word = roles[rIdx];
      if (!deleting) {
        cIdx++;
        el.textContent = word.slice(0, cIdx);
        if (cIdx === word.length) { deleting = true; setTimeout(tickRole, 1800); return; }
      } else {
        cIdx--;
        el.textContent = word.slice(0, cIdx);
        if (cIdx === 0) { deleting = false; rIdx = (rIdx + 1) % roles.length; }
      }
      setTimeout(tickRole, deleting ? 45 : 75);
    }
    tickRole();

    function escapeHtml(str) {
      return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function renderProjects() {
      const grid = document.getElementById('projects-grid');
      const filtered = currentCategory === 'all'
        ? allProjects
        : allProjects.filter(p => p.category === currentCategory);

      grid.innerHTML = filtered.map((item, idx) => `
        <article class="card">
          <span class="card-cat">${escapeHtml(item.category)}</span>
          <h3>${escapeHtml(item.title)}</h3>
          <p>${escapeHtml(item.summary)}</p>
          <div class="tags">
            ${(item.tech_stack || []).map(t => `<span class="tag">${escapeHtml(t)}</span>`).join('')}
          </div>
          <div class="card-actions">
            <button type="button" class="btn btn-red btn-sm" onclick="openModal('${escapeHtml(item.slug)}')">Detail</button>
            ${item.live_url ? `<a href="${escapeHtml(item.live_url)}" target="_blank" rel="noopener" style="font-size:0.84rem;font-weight:600">Live &rarr;</a>` : ''}
            ${item.repo_url ? `<a href="${escapeHtml(item.repo_url)}" target="_blank" rel="noopener" style="font-size:0.84rem;font-weight:600;color:var(--muted)">GitHub</a>` : ''}
          </div>
        </article>
      `).join('');
    }

    window.openModal = function(slug) {
      const item = allProjects.find(p => p.slug === slug);
      if (!item) return;
      document.getElementById('modal-cat').textContent = item.category;
      document.getElementById('modal-title').textContent = item.title;
      document.getElementById('modal-desc').textContent = item.description;
      document.getElementById('modal-tags').innerHTML = (item.tech_stack || []).map(t => `<span class="tag">${escapeHtml(t)}</span>`).join('');
      let links = '';
      if (item.live_url) links += `<a class="btn btn-green btn-sm" href="${escapeHtml(item.live_url)}" target="_blank" rel="noopener">Buka Live</a>`;
      if (item.repo_url) links += `<a class="btn btn-outline btn-sm" href="${escapeHtml(item.repo_url)}" target="_blank" rel="noopener">Lihat GitHub</a>`;
      document.getElementById('modal-links').innerHTML = links;
      document.getElementById('project-modal').classList.add('open');
    };

    document.getElementById('modal-close').addEventListener('click', () => {
      document.getElementById('project-modal').classList.remove('open');
    });
    document.getElementById('project-modal').addEventListener('click', (e) => {
      if (e.target.id === 'project-modal') e.target.classList.remove('open');
    });

    async function loadPortfolio(backendKey) {
      const cfg = BACKEND_MAP[backendKey];
      const endpoint = cfg.base + '/portfolio';
      const t0 = performance.now();
      const res = await fetch(endpoint);
      const json = await res.json();
      const clientMs = (performance.now() - t0).toFixed(1);
      if (json.status !== 'ok') return;

      const { meta, data } = json;
      document.getElementById('meta-engine').textContent = meta.runtime || meta.engine;
      document.getElementById('meta-db').textContent = meta.database || 'MySQL 8';
      document.getElementById('meta-ms').textContent = `${meta.elapsed_ms} ms`;

      const p = data.profile || {};
      document.getElementById('hero-name-kicker').textContent = (p.full_name || 'ASRUL MAALI').toUpperCase();
      document.getElementById('hero-bio').textContent = p.bio || '';
      document.getElementById('about-headline').textContent = p.headline || '';
      document.getElementById('about-bio').textContent = p.bio || '';
      document.getElementById('info-name').textContent = p.full_name || 'Asrul Maali';
      document.getElementById('info-loc').textContent = p.location || 'Indonesia';
      document.getElementById('info-email').textContent = p.email || 'admin@almaali.id';
      if (p.github_url) document.getElementById('nav-github').href = p.github_url;

      allProjects = data.projects || [];
      renderProjects();

      document.getElementById('skills-list').innerHTML = (data.skills || []).map(s => `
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

      document.getElementById('exp-list').innerHTML = (data.experiences || []).map(e => `
        <div style="margin-bottom:14px">
          <h3 style="font-size:1rem;color:#fff">${escapeHtml(e.role)}</h3>
          <div style="font-size:0.84rem;color:var(--green-bright);margin-bottom:6px">${escapeHtml(e.organization)} &bull; ${escapeHtml(e.period)}</div>
          <p style="font-size:0.88rem;color:var(--muted);margin-bottom:8px">${escapeHtml(e.description)}</p>
          <ul style="padding-left:18px;font-size:0.84rem;color:#cbd5e1">
            ${(e.highlights || []).map(h => `<li style="margin-bottom:4px">${escapeHtml(h)}</li>`).join('')}
          </ul>
        </div>
      `).join('');
    }

    document.querySelectorAll('.filter-tab').forEach(tab => {
      tab.addEventListener('click', () => {
        currentCategory = tab.dataset.cat;
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.toggle('active', t === tab));
        renderProjects();
      });
    });

    document.querySelectorAll('[data-backend]').forEach(btn => {
      btn.addEventListener('click', () => {
        const key = btn.dataset.backend;
        if (!BACKEND_MAP[key]?.ready) {
          alert(`Engine ${BACKEND_MAP[key].label} belum dipasang. Saat ini aktif: PHP CI4.`);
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
          alert(`UI ${FRONTEND_MAP[key].label} belum dipasang. Saat ini aktif: HTML+CSS.`);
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
