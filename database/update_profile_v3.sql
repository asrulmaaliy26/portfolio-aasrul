USE almaali_portfolio;

UPDATE profiles SET
    full_name = 'Asrul Ma''aliy',
    headline = 'Full-Stack Developer, Intelligent Systems Specialist & Multi-Server Infrastructure Engineer',
    bio = 'Berpengalaman sebagai IT di berbagai kampus, yayasan, instansi pemerintahan, serta berbagai proyek freelance, dengan spesialisasi penjurusan Intelligent Systems. Mengelola ekosistem server homelab Proxmox, VPS & hosting (Hostinger & Rumahweb), serta membangun rangkaian produk digital (Keuangan, Administrasi, Akademik, Kurir, hingga Chat AI) dengan misi mendigitalisasi daerah, yayasan, kampus, dan pondok pesantren agar semakin melek teknologi.',
    location = 'Surabaya / Jawa Timur, Indonesia',
    email = 'asrulmaaliy26@gmail.com',
    github_url = 'https://github.com/asrulmaaliy26',
    whatsapp_url = 'https://wa.me/6285784777797',
    meta_json = JSON_OBJECT(
        'available_for_work', true,
        'active_users', '1,230+',
        'live_systems', 8,
        'phone_display', '0857-8477-7797',
        'specialization', 'Intelligent Systems',
        'hosting_providers', JSON_ARRAY('Proxmox Homelab', 'Hostinger VPS & Hosting', 'Rumahweb'),
        'active_engines', JSON_ARRAY('php-ci4'),
        'planned_engines', JSON_ARRAY('go', 'python', 'rust'),
        'planned_frontends', JSON_ARRAY('vanilla', 'scss', 'react')
    )
WHERE slug = 'main';

DELETE FROM experiences;
INSERT INTO experiences (role, organization, period, description, highlights, sort_order) VALUES
(
    'Full-Stack Developer, Produk Institusi & Server Engineer',
    'Almaali.id • Yayasan, Kampus & Pondok Pesantren',
    '2024 – Sekarang',
    'Merancang, membangun, dan mengoperasikan berbagai produk digital siap pakai untuk yayasan, kampus, dan pondok pesantren sekaligus mengelola infrastruktur cloud & homelab.',
    JSON_ARRAY(
        'Membangun ekosistem produk: Sistem Keuangan, Administrasi, Akademik (SIAKAD), Kurir/Logistik, serta integrasi Chat AI',
        'Mengelola banyak layanan Hosting & VPS produksi (mayoritas di Hostinger, sebagian di Rumahweb) serta server Homelab Proxmox VE',
        'Mengoperasikan SIAKAD (318+ akun) & Higo Pondok (912+ pengguna) dengan sinkronisasi database VPS <-> Homelab'
    ),
    1
),
(
    'IT & Pengembangan Sistem Informasi',
    'Berbagai Kampus & Yayasan Pendidikan',
    'Pengalaman Institusi',
    'Terlibat langsung sebagai tim IT di sejumlah perguruan tinggi dan yayasan untuk digitalisasi tata kelola, layanan akademik, keuangan, dan administrasi.',
    JSON_ARRAY(
        'Pendampingan transformasi digital lembaga pendidikan & pesantren agar lebih tertib data dan melek teknologi',
        'Pemeliharaan aplikasi web, database, jaringan lokal, serta manajemen domain, hosting, dan VPS institusi',
        'Implementasi sistem berbasis peran (RBAC) untuk pimpinan, staf administrasi, dosen/ustadz, dan mahasiswa/santri'
    ),
    2
),
(
    'Tim IT Pemerintahan & Freelance Developer',
    'Instansi Pemerintahan & Klien Freelance',
    'Pengalaman Instansi & Independen',
    'Berpengalaman berkontribusi di lingkungan instansi pemerintahan daerah dalam mendukung operasional teknologi informasi, sekaligus menangani berbagai proyek pengembangan sistem secara freelance.',
    JSON_ARRAY(
        'Beradaptasi dengan standar kerja, keandalan layanan, dan tata kelola data di lingkungan instansi pemerintahan',
        'Menangani berbagai proyek freelance pengembangan aplikasi web, sistem administrasi, integrasi AI, serta setup VPS & hosting'
    ),
    3
),
(
    'Spesialisasi Penjurusan Intelligent Systems',
    'Sistem Cerdas & Integrasi Chat AI',
    'Latar Belakang Akademik',
    'Menempuh penjurusan Intelligent Systems dengan fokus pada penerapan kecerdasan buatan dan otomasi sistem untuk kebutuhan nyata di masyarakat & institusi.',
    JSON_ARRAY(
        'Mengembangkan asisten Chat AI (Gemini & workflow agent) yang terintegrasi ke aplikasi pondok, kampus, dan layanan informasi',
        'Menerapkan otomasi cerdas untuk mempercepat pelayanan administrasi dan produktivitas tim pengembang'
    ),
    4
);

INSERT INTO projects (slug, title, category, summary, description, tech_stack, live_url, repo_url, featured, sort_order, meta_json)
VALUES (
    'suite-produk-yayasan-kampus',
    'Suite Produk Digital Yayasan, Kampus & Pondok',
    'Sistem & Web',
    'Rangkaian modul siap pakai: Sistem Keuangan, Administrasi, Akademik, Kurir/Logistik, hingga Asisten Chat AI.',
    'Kumpulan produk modular yang dirancang khusus untuk mempercepat digitalisasi daerah, yayasan, kampus, dan pondok pesantren. Mencakup pengelolaan keuangan & SPP, administrasi persuratan, akademik terpadu, operasional kurir/logistik, hingga integrasi Chat AI berbasis Intelligent Systems yang di-deploy di VPS Hostinger, Rumahweb, maupun Homelab Proxmox.',
    JSON_ARRAY('Sistem Keuangan', 'Administrasi', 'Akademik', 'Kurir', 'Chat AI', 'Hostinger VPS'),
    'https://almaali.id/#contact',
    'https://github.com/asrulmaaliy26',
    1, 2,
    JSON_OBJECT('target', 'Yayasan, Kampus & Pondok', 'hosting', 'Hostinger / Rumahweb / Proxmox')
)
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    category = VALUES(category),
    summary = VALUES(summary),
    description = VALUES(description),
    tech_stack = VALUES(tech_stack),
    live_url = VALUES(live_url),
    repo_url = VALUES(repo_url),
    sort_order = VALUES(sort_order),
    meta_json = VALUES(meta_json);
