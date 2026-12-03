USE almaali_portfolio;

UPDATE profiles SET
    full_name = 'Asrul Maali',
    headline = 'Full-Stack Developer, AI Workflow & Self-Hosted Infrastructure Engineer',
    bio = 'Membangun aplikasi web skala institusi (Laravel, CodeIgniter 4, React) sekaligus merancang infrastruktur home-cloud berbasis Proxmox VE, Cloudflare Zero Trust, dan AI-Assisted Remote Coding â€” memungkinkan pengembangan, sinkronisasi GitHub & VPS produksi, hingga deployment langsung dari HP maupun laptop.',
    location = 'Indonesia',
    email = 'admin@almaali.id',
    github_url = 'https://github.com/asrulmaaliy26',
    meta_json = JSON_OBJECT(
        'available_for_work', true,
        'active_users', '1,230+',
        'live_systems', 6,
        'active_engines', JSON_ARRAY('php-ci4'),
        'planned_engines', JSON_ARRAY('go', 'python', 'rust'),
        'planned_frontends', JSON_ARRAY('vanilla', 'scss', 'react')
    )
WHERE slug = 'main';

DELETE FROM projects;
INSERT INTO projects (slug, title, category, summary, description, tech_stack, live_url, repo_url, featured, sort_order, meta_json) VALUES
(
    'proxmox-home-cloud',
    'Proxmox Home Cloud & Zero Trust Server',
    'Infrastruktur & AI',
    'Server fisik ThinkCentre M710q dengan Proxmox VE 9.2.2, LXC Container, Wi-Fi Failover, Tailscale & Cloudflare Tunnel.',
    'Menjalankan ekosistem development dan semi-production terisolasi pada LXC Ubuntu 24.04 (CT 100) dengan anti-sleep, failover jaringan LAN/Wi-Fi otomatis, Tailscale Mesh VPN (No Expiry), serta Cloudflare Zero Trust Tunnel (HTTP/2) tanpa perlu IP publik statis.',
    JSON_ARRAY('Proxmox VE 9', 'Ubuntu LXC', 'Cloudflare Tunnel', 'Tailscale VPN', 'Nginx'),
    'https://dokumen.almaali.id',
    '',
    1, 1,
    JSON_OBJECT('host', 'ThinkCentre M710q', 'uptime', '24/7 Ready')
),
(
    'ai-remote-coding-workflow',
    'AI-Assisted Remote Coding & GitHub Sync',
    'Infrastruktur & AI',
    'Workflow coding & deployment jarak jauh dari HP menggunakan Antigravity AI Agent, VS Code Web, dan GitHub SSH.',
    'Integrasi Antigravity Remote Agent (Chat AI) dengan container server CT 100, VS Code Web (code.almaali.id), dan otentikasi SSH GitHub agar seluruh kode di laptop dan server selalu sinkron dua arah serta bisa diedit langsung dari smartphone.',
    JSON_ARRAY('Antigravity AI', 'VS Code Web', 'GitHub SSH', 'Systemd', 'Linux CLI'),
    'https://code.almaali.id',
    'https://github.com/asrulmaaliy26',
    1, 2,
    JSON_OBJECT('remote_ide', 'code.almaali.id', 'mobile_ready', true)
),
(
    'higopondok-pesantren',
    'Higo Pondok â€” Sistem Pesantren, Kantin & AI',
    'Sistem & Web',
    'Platform manajemen santri & kantin (Laravel 13 + React PWA) dengan Chat AI Gemini, Auto-Build Vite, & Live Sync VPS.',
    'Mengelola 912+ akun pengguna, transaksi kantin multi-outlet, cetak struk thermal, penyimpanan Google Drive, asisten Chat AI (Gemini), service background vite build --watch, serta fitur 1-Click Live Database Sync langsung dari VPS produksi (72.61.143.19).',
    JSON_ARRAY('Laravel 13', 'React + Vite PWA', 'MySQL 8', 'Gemini AI', 'VPS DB Sync'),
    'https://higopondok.id',
    'https://github.com/asrulmaaliy26/higopondok',
    1, 3,
    JSON_OBJECT('users', 912, 'auto_watch', true)
),
(
    'siakad-stai-almannan',
    'SIAKAD STAI Al-Mannan',
    'Sistem & Web',
    'Sistem Informasi Akademik terintegrasi (318 akun, 277 mahasiswa, 3 prodi) dengan RBAC, EDOM, & Keuangan SPP.',
    'Aplikasi akademik berbasis CodeIgniter 4 dan MySQL 8 dengan kontrol akses multi-role, cetak surat mahasiswa, dashboard eksekutif, integrasi PDDikti, serta pipeline sinkronisasi database dari VPS produksi ke server staging Proxmox.',
    JSON_ARRAY('PHP 8.3', 'CodeIgniter 4', 'MySQL 8', 'Nginx', 'RBAC'),
    'https://siakad.almaali.id',
    'https://github.com/asrulmaaliy26/siakadci4',
    1, 4,
    JSON_OBJECT('users', 318, 'students', 277)
),
(
    'almaali-polyglot-portfolio',
    'Almaali.id Polyglot Portfolio Monorepo',
    'Arsitektur',
    '1 database MySQL dinamis dengan Unified REST API yang siap di-switch antar backend (PHP/Go/Python/Rust) & UI.',
    'Portfolio ini sendiri dibangun sebagai monorepo polyglot: seluruh backend membaca skema MySQL yang sama dan menghasilkan kontrak JSON identik sehingga frontend dapat berpindah engine secara real-time tanpa migrasi data.',
    JSON_ARRAY('CodeIgniter 4', 'MySQL 8 JSON', 'Unified REST API', 'Vanilla CSS', 'Monorepo'),
    'https://almaali.id',
    'https://github.com/asrulmaaliy26/portfolio-aasrul',
    1, 5,
    JSON_OBJECT('polyglot', true)
),
(
    'mobile-docs-portal',
    'Mobile-First Server Docs Portal',
    'Infrastruktur & AI',
    'Portal dokumentasi pusat server responsif untuk layar HP dengan HTTP Basic Auth, tab filter, dan 1-tap copy.',
    'Menyatukan seluruh URL layanan, kredensial database, topologi jaringan, dan perintah darurat server dalam satu portal ringan yang dioptimalkan khusus untuk layar smartphone.',
    JSON_ARRAY('HTML5', 'Responsive CSS', 'Nginx Basic Auth', 'Cloudflare Tunnel'),
    'https://dokumen.almaali.id',
    '',
    1, 6,
    JSON_OBJECT('protected', true)
);

DELETE FROM skills;
INSERT INTO skills (name, category, level, sort_order) VALUES
('PHP 8.3 (Laravel 13 & CodeIgniter 4)', 'backend', 94, 1),
('Go (Fiber / Gin) â€” Polyglot Ready', 'backend', 75, 2),
('Python (FastAPI) & AI Integration', 'backend', 80, 3),
('Rust (Axum) â€” Planned Engine', 'backend', 65, 4),
('HTML5, Modern CSS & Responsive UI', 'frontend', 92, 5),
('React, Vite PWA & Tailwind CSS', 'frontend', 86, 6),
('MySQL 8.0 (JSON & VPS Sync)', 'database', 92, 7),
('PostgreSQL', 'database', 78, 8),
('Proxmox VE 9, LXC & Linux Systemd', 'devops', 90, 9),
('Cloudflare Zero Trust & Tailscale VPN', 'devops', 92, 10),
('Nginx Reverse Proxy & GitHub SSH', 'devops', 90, 11),
('AI-Assisted Engineering (Antigravity & Gemini)', 'devops', 92, 12);

DELETE FROM experiences;
INSERT INTO experiences (role, organization, period, description, highlights, sort_order) VALUES
(
    'Lead Full-Stack Developer & Infrastructure Engineer',
    'STAI Al-Mannan / Almaali.id',
    '2024 â€“ Sekarang',
    'Merancang, membangun, dan mengelola ekosistem aplikasi akademik & pesantren beserta infrastruktur self-hosted & cloud.',
    JSON_ARRAY(
        'Mengelola SIAKAD (318+ akun) & Higo Pondok (912+ pengguna) dengan sinkronisasi VPS <-> Home Server',
        'Membangun Proxmox Home Cloud (LXC, Wi-Fi Failover, Tailscale, Cloudflare Zero Trust)',
        'Mengintegrasikan AI-Assisted Remote Coding (Antigravity + VS Code Web + GitHub SSH) untuk deployment dari HP'
    ),
    1
);

