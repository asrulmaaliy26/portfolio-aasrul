CREATE DATABASE IF NOT EXISTS almaali_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'portfolio'@'127.0.0.1' IDENTIFIED BY 'Portfolio2026!';
CREATE USER IF NOT EXISTS 'portfolio'@'localhost' IDENTIFIED BY 'Portfolio2026!';
CREATE USER IF NOT EXISTS 'portfolio'@'172.%' IDENTIFIED BY 'Portfolio2026!';
GRANT ALL PRIVILEGES ON almaali_portfolio.* TO 'portfolio'@'127.0.0.1';
GRANT ALL PRIVILEGES ON almaali_portfolio.* TO 'portfolio'@'localhost';
GRANT ALL PRIVILEGES ON almaali_portfolio.* TO 'portfolio'@'172.%';
FLUSH PRIVILEGES;

USE almaali_portfolio;

CREATE TABLE IF NOT EXISTS profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(64) NOT NULL UNIQUE,
    full_name VARCHAR(150) NOT NULL,
    headline VARCHAR(255) NOT NULL,
    bio TEXT NOT NULL,
    location VARCHAR(120) DEFAULT 'Indonesia',
    email VARCHAR(150) DEFAULT '',
    github_url VARCHAR(255) DEFAULT '',
    whatsapp_url VARCHAR(255) DEFAULT '',
    meta_json JSON NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(80) NOT NULL,
    summary VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    tech_stack JSON NOT NULL,
    live_url VARCHAR(255) DEFAULT '',
    repo_url VARCHAR(255) DEFAULT '',
    featured TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    meta_json JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('backend','frontend','database','devops') NOT NULL,
    level INT DEFAULT 80,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(150) NOT NULL,
    organization VARCHAR(150) NOT NULL,
    period VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    highlights JSON NULL,
    sort_order INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200) DEFAULT '',
    message TEXT NOT NULL,
    source_engine VARCHAR(50) DEFAULT 'php-ci4',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO profiles (slug, full_name, headline, bio, location, email, github_url, whatsapp_url, meta_json)
VALUES (
    'main',
    'Asrul Maali',
    'Full-Stack Developer & Infrastructure Engineer',
    'Membangun sistem informasi akademik, aplikasi web modern, dan infrastruktur server self-hosted berbasis Proxmox, Docker, dan Cloudflare Zero Trust. Portfolio ini dirancang dengan arsitektur polyglot â€” 1 database dinamis yang dapat dijalankan oleh berbagai backend dan frontend.',
    'Indonesia',
    'admin@almaali.id',
    'https://github.com/asrulmaaliy26',
    'https://wa.me/',
    JSON_OBJECT(
        'available_for_work', true,
        'active_engines', JSON_ARRAY('php-ci4'),
        'planned_engines', JSON_ARRAY('go', 'python', 'rust'),
        'planned_frontends', JSON_ARRAY('vanilla', 'scss', 'react')
    )
) ON DUPLICATE KEY UPDATE headline = VALUES(headline), bio = VALUES(bio);

INSERT INTO projects (slug, title, category, summary, description, tech_stack, live_url, repo_url, featured, sort_order, meta_json) VALUES
(
    'siakad-stai-almannan',
    'SIAKAD STAI Al-Mannan',
    'Academic System',
    'Sistem Informasi Akademik terintegrasi untuk manajemen mahasiswa, dosen, KRS/KHS, EDOM, dan keuangan SPP.',
    'Platform akademik kampus berbasis CodeIgniter 4 dan MySQL 8 yang melayani ratusan pengguna dengan kontrol akses multi-role, cetak surat otomatis, analitik dashboard eksekutif, serta integrasi PDDikti.',
    JSON_ARRAY('PHP 8.3', 'CodeIgniter 4', 'MySQL 8', 'Nginx', 'Tailwind/Bootstrap'),
    'https://siakad.almaali.id',
    'https://github.com/asrulmaaliy26/siakadci4',
    1,
    1,
    JSON_OBJECT('users', 318, 'students', 277)
),
(
    'proxmox-homelab-cloud',
    'Proxmox Home Server & Zero Trust Cloud',
    'Infrastructure',
    'Infrastruktur self-hosted menggunakan Proxmox VE, LXC Container, Tailscale Mesh VPN, dan Cloudflare Tunnel.',
    'Menjalankan environment development & staging terisolasi di Lenovo ThinkCentre M710q dengan failover Wi-Fi otomatis, remote IDE (code-server), dan Antigravity remote agent untuk coding dari mana saja termasuk dari HP.',
    JSON_ARRAY('Proxmox VE 9', 'Ubuntu LXC', 'Cloudflare Tunnel', 'Tailscale', 'Docker'),
    'https://dokumen.almaali.id',
    '',
    1,
    2,
    JSON_OBJECT('uptime_ready', true, 'remote_ide', 'code.almaali.id')
),
(
    'almaali-polyglot-portfolio',
    'Almaali Polyglot Portfolio Engine',
    'Web Architecture',
    'Arsitektur portfolio modular dengan 1 database MySQL dinamis yang siap di-switch antar backend (PHP/Go/Python/Rust) dan frontend (HTML/SCSS/React).',
    'Proyek ini sendiri adalah demonstrasi arsitektur API terpadu: setiap bahasa backend mengakses skema database yang sama dan mengeluarkan kontrak JSON yang identik sehingga frontend dapat berpindah engine secara real-time.',
    JSON_ARRAY('CodeIgniter 4', 'MySQL 8 JSON', 'Unified REST API', 'Vanilla CSS', 'Docker Ready'),
    'https://almaali.id',
    '',
    1,
    3,
    JSON_OBJECT('polyglot', true)
)
ON DUPLICATE KEY UPDATE title = VALUES(title), summary = VALUES(summary);

INSERT INTO skills (name, category, level, sort_order) VALUES
('PHP 8.3 / CodeIgniter 4', 'backend', 92, 1),
('Go (Fiber / Gin)', 'backend', 75, 2),
('Python (FastAPI)', 'backend', 78, 3),
('Rust (Axum)', 'backend', 65, 4),
('HTML5 & Modern CSS', 'frontend', 90, 5),
('SCSS / Tailwind CSS', 'frontend', 88, 6),
('React / TypeScript', 'frontend', 80, 7),
('MySQL 8.0 / MariaDB', 'database', 90, 8),
('PostgreSQL', 'database', 78, 9),
('Proxmox VE & Linux LXC', 'devops', 88, 10),
('Nginx & Cloudflare Tunnel', 'devops', 90, 11),
('Docker & Docker Compose', 'devops', 85, 12);

INSERT INTO experiences (role, organization, period, description, highlights, sort_order) VALUES
(
    'Lead Full-Stack Developer & SysAdmin',
    'STAI Al-Mannan / Almaali.id',
    '2024 â€“ Sekarang',
    'Mengembangkan dan memelihara sistem informasi akademik (SIAKAD), portal layanan kampus, serta infrastruktur server produksi & staging.',
    JSON_ARRAY('Membangun SIAKAD CI4 dengan 300+ akun aktif', 'Setup Proxmox VE, LXC, & Cloudflare Zero Trust', 'Otomasi backup & sinkronisasi database VPS <-> Home Server'),
    1
)
ON DUPLICATE KEY UPDATE description = VALUES(description);

