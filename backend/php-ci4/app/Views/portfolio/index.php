<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Asrul Ma'aliy — Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <script>
    (function () {
      var t = localStorage.getItem('almaali_theme');
      if (t === 'light' || t === 'dark') {
        document.documentElement.setAttribute('data-theme', t);
      } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
        document.documentElement.setAttribute('data-theme', 'light');
      }
    })();
  </script>
  <link rel="stylesheet" href="/assets/css/style.css?v=<?= @filemtime(FCPATH . 'assets/css/style.css') ?: time() ?>" />
</head>
<body>

  <header class="topbar">
    <div class="container">
      <div class="nav-row">
        <a href="#home" class="brand">almaali<span class="dot-g">.</span><span>id</span></a>
        <nav class="nav-links" id="nav-links">
          <a href="#home">Home</a>
          <a href="#about">About</a>
          <a href="#products">Produk</a>
          <a href="#workflow">Services</a>
          <a href="#projects">Portfolio</a>
          <a href="#skills">Stack</a>
          <a href="#contact">Contact</a>
          <a href="#contact" class="btn-pill btn-red nav-cta-mobile">Hubungi Saya</a>
        </nav>
        <div class="nav-actions">
          <button class="theme-toggle" id="theme-toggle" type="button" aria-label="Ganti tema Light/Dark" title="Ganti tema">
            <svg class="icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
            <svg class="icon-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
          </button>
          <a href="#contact" class="btn-pill btn-red nav-cta">Hubungi Saya</a>
          <button class="nav-toggle" id="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="nav-links">
            <span></span><span></span><span></span>
          </button>
        </div>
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
        <span class="api-meta">API: <strong id="meta-engine" style="color:var(--text-strong)">PHP 8.3</strong> (<span id="meta-ms">-</span>)</span>
      </div>
    </div>
  </header>

  <main>
    <!-- Hero -->
    <section class="hero" id="home">
      <div class="container hero-grid">
        <div>
          <h1 class="hero-hello">HELLO I AM</h1>
          <div class="hero-role"><span id="typed-role">ASRUL MA'ALIY</span><span class="cursor"></span></div>
          <p class="hero-desc" id="hero-bio">Full-Stack Developer &amp; spesialis Intelligent Systems dengan pengalaman IT di berbagai kampus, yayasan, instansi pemerintahan, serta proyek freelance — mengelola server homelab, VPS &amp; hosting (Hostinger &amp; Rumahweb) dengan misi mendigitalisasi daerah, yayasan, kampus, dan pondok pesantren agar lebih melek teknologi.</p>
          <div class="hero-actions">
            <a href="https://wa.me/6285784777797" target="_blank" rel="noopener" class="btn-pill btn-red">Hubungi via WhatsApp</a>
            <a href="#products" class="btn-pill btn-outline">Produk Institusi</a>
            <span class="avail-note">Available for Digitalisasi &amp; Konsultasi</span>
          </div>
        </div>

        <div class="portrait-wrap">
          <div class="portrait-box">
            <img src="/assets/img/profile.jpg" alt="Asrul Ma'aliy" />
          </div>
          <div class="float-card top-right">
            <span class="float-ico">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            </span>
            <span>Proxmox + AI<br><small style="color:var(--float-sub);font-weight:500">Remote Server</small></span>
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
            <div class="num">Multi</div>
            <div class="lbl">Homelab • Hostinger • Rumahweb</div>
          </div>
          <div class="bento-tile">
            <div class="num">AI &amp; IS</div>
            <div class="lbl">Intelligent Systems</div>
          </div>
        </div>

        <div>
          <div class="kicker">Profil</div>
          <h2 class="h2-title">Tentang Saya</h2>
          <p class="about-lead" id="about-headline">Full-Stack Developer, spesialis Intelligent Systems, dan pengelola infrastruktur server.</p>
          <p class="about-prose">Berpengalaman menangani kebutuhan IT di berbagai kampus, yayasan pendidikan, lingkungan instansi pemerintahan, serta beragam proyek freelance. Selain mengelola server homelab, VPS, dan hosting di Hostinger maupun Rumahweb, tujuan utama saya adalah mendorong digitalisasi daerah, yayasan, kampus, dan pondok pesantren agar lebih melek teknologi lewat sistem yang nyata dan mudah digunakan.</p>

          <dl class="spec-list">
            <div class="spec-row"><dt>Nama</dt><dd id="info-name">Asrul Ma'aliy</dd></div>
            <div class="spec-row"><dt>Pengalaman</dt><dd>IT Kampus &amp; Yayasan • Pemerintahan • Freelance</dd></div>
            <div class="spec-row"><dt>Penjurusan</dt><dd>Intelligent Systems &amp; Integrasi Chat AI</dd></div>
            <div class="spec-row"><dt>Server &amp; VPS</dt><dd>Homelab Proxmox • Hostinger (Utama) • Rumahweb</dd></div>
            <div class="spec-row"><dt>Email</dt><dd><a href="mailto:asrulmaaliy26@gmail.com" id="info-email">asrulmaaliy26@gmail.com</a></dd></div>
            <div class="spec-row"><dt>WhatsApp</dt><dd><a href="https://wa.me/6285784777797" target="_blank" rel="noopener" id="info-wa">0857-8477-7797</a></dd></div>
            <div class="spec-row"><dt>GitHub</dt><dd><a href="https://github.com/asrulmaaliy26" target="_blank" rel="noopener" id="info-gh">github.com/asrulmaaliy26</a></dd></div>
          </dl>

          <div class="hero-actions">
            <a href="#projects" class="btn-pill btn-red">Lihat Portfolio</a>
            <a href="https://wa.me/6285784777797" target="_blank" rel="noopener" class="btn-pill btn-outline">Chat WhatsApp</a>
          </div>
        </div>
      </div>

      <!-- Produk & Solusi Institusi -->
      <div class="container products-wrap" id="products">
        <div class="section-head" style="margin-bottom:20px">
          <div>
            <div class="kicker">Ekosistem Produk</div>
            <h2 class="h2-title" style="margin-bottom:4px">SOLUSI DIGITAL YAYASAN, KAMPUS &amp; PONDOK</h2>
            <p style="color:var(--muted);font-size:0.86rem">Rangkaian produk siap pakai dan dapat dikustomisasi sesuai kebutuhan lembaga maupun daerah.</p>
          </div>
          <a href="https://wa.me/6285784777797" target="_blank" rel="noopener" class="btn-pill btn-outline">Konsultasi Produk</a>
        </div>

        <div class="product-grid">
          <div class="product-item">
            <div class="product-ico">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            </div>
            <div>
              <h3>Sistem Keuangan</h3>
              <p>Pembayaran SPP/syahriah, kas yayasan, rekap tagihan, kantin cashless, dan laporan keuangan real-time.</p>
            </div>
          </div>

          <div class="product-item">
            <div class="product-ico">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </div>
            <div>
              <h3>Sistem Administrasi</h3>
              <p>Tata kelola persuratan, arsip digital, manajemen SDM/staf, dan alur birokrasi lembaga yang tertib.</p>
            </div>
          </div>

          <div class="product-item">
            <div class="product-ico">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <div>
              <h3>Sistem Akademik</h3>
              <p>SIAKAD kampus &amp; pondok: KRS, nilai, presensi, EDOM, surat mahasiswa/santri, hingga integrasi PDDikti.</p>
            </div>
          </div>

          <div class="product-item">
            <div class="product-ico">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <div>
              <h3>Sistem Kurir &amp; Logistik</h3>
              <p>Manajemen pengiriman barang/paket, penugasan kurir, pelacakan status, dan pencatatan distribusi operasional.</p>
            </div>
          </div>

          <div class="product-item">
            <div class="product-ico">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 10h.01"/><path d="M12 10h.01"/><path d="M16 10h.01"/></svg>
            </div>
            <div>
              <h3>Chat AI &amp; Intelligent Systems</h3>
              <p>Asisten Chat AI berbasis penjurusan Intelligent Systems untuk layanan informasi, otomasi, dan bantu kerja harian.</p>
            </div>
          </div>

          <div class="product-item">
            <div class="product-ico">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
            </div>
            <div>
              <h3>Hosting, VPS &amp; Homelab</h3>
              <p>Pengelolaan server produksi &amp; staging di Hostinger (utama), Rumahweb, serta server Homelab Proxmox VE.</p>
            </div>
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
            <p>Container LXC terisolasi di server homelab dengan anti-sleep dan failover LAN/Wi-Fi otomatis.</p>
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
            <h3>Zero Trust &amp; IP Publik ISP</h3>
            <p>Akses fleksibel lewat IP Publik ISP, Cloudflare Zero Trust Tunnel, &amp; Tailscale Mesh VPN sesuai kebutuhan jaringan.</p>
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
        <div class="contact-grid">
          <div class="panel contact-info-panel">
            <div class="kicker">Hubungi Langsung</div>
            <h2 class="h2-title">MARI BERKOLABORASI</h2>
            <p style="color:var(--muted);font-size:0.88rem;margin-bottom:20px">Siap membantu digitalisasi daerah, yayasan, kampus, pondok pesantren, pengembangan produk sistem &amp; Chat AI, maupun pengelolaan VPS/Hosting.</p>

            <div class="contact-cards">
              <a href="https://wa.me/6285784777797" target="_blank" rel="noopener" class="contact-card">
                <span class="contact-ico">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </span>
                <div>
                  <div class="contact-lbl">WhatsApp / Telepon</div>
                  <div class="contact-val">0857-8477-7797</div>
                </div>
              </a>

              <a href="mailto:asrulmaaliy26@gmail.com" class="contact-card">
                <span class="contact-ico">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </span>
                <div>
                  <div class="contact-lbl">Email</div>
                  <div class="contact-val" id="contact-email">asrulmaaliy26@gmail.com</div>
                </div>
              </a>

              <div class="contact-card">
                <span class="contact-ico">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
                </span>
                <div>
                  <div class="contact-lbl">Infrastruktur &amp; Cloud</div>
                  <div class="contact-val">Homelab Proxmox • Hostinger • Rumahweb</div>
                </div>
              </div>
            </div>
          </div>

          <div class="panel">
            <div class="kicker">Kirim via WhatsApp</div>
            <h2 class="h2-title">KIRIM PESAN</h2>
            <form id="contact-form" class="form-grid">
              <input class="input" type="text" name="name" placeholder="Nama / Instansi Anda" required />
              <input class="input" type="email" name="email" placeholder="Email Anda (opsional)" />
              <input class="input" type="text" name="subject" placeholder="Kebutuhan (Sistem Yayasan/Kampus, AI, VPS, dll)" />
              <textarea class="textarea" name="message" rows="4" placeholder="Ceritakan kebutuhan digitalisasi Anda..." required></textarea>
              <div><button type="submit" class="btn-pill btn-red">Kirim ke WhatsApp</button></div>
            </form>
            <div class="toast" id="contact-toast"></div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="container">
    <span>&copy; <?= date('Y') ?> Almaali.id — Asrul Ma'aliy • Digitalisasi Daerah, Yayasan, Kampus &amp; Pondok</span>
    <span>Proxmox Homelab • Hostinger • Rumahweb</span>
  </footer>

  <!-- Modal -->
  <div class="modal-backdrop" id="project-modal">
    <div class="modal-box">
      <button class="modal-close" id="modal-close">&times;</button>
      <div class="card-cat" id="m-cat"></div>
      <h2 id="m-title" style="color:var(--text-strong);margin:6px 0 10px"></h2>
      <p id="m-desc" style="color:var(--text-soft);font-size:0.9rem;margin-bottom:16px"></p>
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

    // Theme toggle (Light / Dark)
    (function () {
      const btn = document.getElementById('theme-toggle');
      const root = document.documentElement;
      const syncLabel = () => {
        const isLight = root.getAttribute('data-theme') === 'light';
        btn.setAttribute('aria-label', isLight ? 'Aktifkan mode gelap' : 'Aktifkan mode terang');
        btn.setAttribute('title', isLight ? 'Mode Gelap' : 'Mode Terang');
      };
      syncLabel();
      btn.addEventListener('click', () => {
        const next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
        root.setAttribute('data-theme', next);
        localStorage.setItem('almaali_theme', next);
        syncLabel();
      });
    })();

    // Mobile nav toggle
    (function () {
      const toggle = document.getElementById('nav-toggle');
      const nav = document.getElementById('nav-links');
      const setOpen = (open) => {
        nav.classList.toggle('open', open);
        toggle.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
      };
      toggle.addEventListener('click', () => setOpen(!nav.classList.contains('open')));
      nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setOpen(false)));
      document.addEventListener('click', e => {
        if (!nav.contains(e.target) && !toggle.contains(e.target)) setOpen(false);
      });
      window.addEventListener('resize', () => { if (window.innerWidth > 900) setOpen(false); });
    })();

    const roles = ["ASRUL MA'ALIY", 'INTELLIGENT SYSTEMS', 'FULL-STACK DEV', 'SERVER & VPS CLOUD'];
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
      document.body.classList.add('no-scroll');
    }

    function closeModal() {
      document.getElementById('project-modal').classList.remove('open');
      document.body.classList.remove('no-scroll');
    }
    document.getElementById('modal-close').addEventListener('click', closeModal);
    document.getElementById('project-modal').addEventListener('click', e => {
      if (e.target.id === 'project-modal') closeModal();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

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
      if (p.bio) document.getElementById('hero-bio').textContent = p.bio;
      if (p.headline) document.getElementById('about-headline').textContent = p.headline;
      document.getElementById('info-name').textContent = p.full_name || "Asrul Ma'aliy";
      const email = p.email || 'asrulmaaliy26@gmail.com';
      const emailEl = document.getElementById('info-email');
      if (emailEl) { emailEl.textContent = email; emailEl.href = 'mailto:' + email; }
      const cEmailEl = document.getElementById('contact-email');
      if (cEmailEl) cEmailEl.textContent = email;
      if (p.github_url) document.getElementById('info-gh').href = p.github_url;
      if (p.whatsapp_url) {
        const waEl = document.getElementById('info-wa');
        if (waEl) waEl.href = p.whatsapp_url;
      }

      allProjects = data.projects || [];
      renderProjects();

      document.getElementById('skills-list').innerHTML = (data.skills || []).map(s => `
        <div class="skill-row">
          <div class="skill-head"><span>${esc(s.name)}</span><span style="color:var(--muted)">${Number(s.level)}%</span></div>
          <div class="skill-bar"><div class="skill-fill" style="width:${Number(s.level)}%"></div></div>
        </div>
      `).join('');

      document.getElementById('exp-list').innerHTML = (data.experiences || []).map(e => `
        <div class="exp-item">
          <h3>${esc(e.role)}</h3>
          <div class="exp-meta">${esc(e.organization)} &bull; ${esc(e.period)}</div>
          <p class="exp-desc">${esc(e.description)}</p>
          <ul class="exp-highlights">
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
    document.getElementById('contact-form').addEventListener('submit', e => {
      e.preventDefault();
      const form = e.target;
      const toast = document.getElementById('contact-toast');
      toast.className = 'toast';

      const data = Object.fromEntries(new FormData(form).entries());
      const name = (data.name || '').trim();
      const email = (data.email || '').trim();
      const subject = (data.subject || '').trim();
      const message = (data.message || '').trim();

      const lines = [`Halo Mas Asrul, saya *${name}*`];
      if (email) lines.push(`Email: ${email}`);
      if (subject) lines.push(`Kebutuhan: ${subject}`);
      lines.push('', 'Pesan:', message);

      const waUrl = `https://wa.me/6285784777797?text=${encodeURIComponent(lines.join('\n'))}`;
      const win = window.open(waUrl, '_blank', 'noopener');
      if (!win) window.location.href = waUrl;

      toast.textContent = 'Mengarahkan ke WhatsApp (0857-8477-7797)...';
      toast.classList.add('ok');
      form.reset();
    });

    loadPortfolio(currentBackend);
  </script>
</body>
</html>
