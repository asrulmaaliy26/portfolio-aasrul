# Almaali.id â€” Polyglot Portfolio Monorepo

Satu database MySQL dinamis yang bisa dijalankan dan di-switch secara live oleh berbagai bahasa backend dan frontend dalam 1 domain (`almaali.id`).

## Struktur Folder

```text
portfolio-aasrul/
â”œâ”€â”€ backend/
â”‚   â”œâ”€â”€ php-ci4/        # Aktif: CodeIgniter 4 + Unified REST API (/api/php/*)
â”‚   â”œâ”€â”€ go/             # Rencana: Go Fiber/Gin (/api/go/*)
â”‚   â”œâ”€â”€ python/         # Rencana: Python FastAPI (/api/python/*)
â”‚   â””â”€â”€ rust/           # Rencana: Rust Axum (/api/rust/*)
â”œâ”€â”€ frontend/
â”‚   â”œâ”€â”€ vanilla/        # HTML + CSS biasa (saat ini dilayani via backend/php-ci4/app/Views)
â”‚   â”œâ”€â”€ scss/           # Rencana: SCSS compiled UI (/scss)
â”‚   â””â”€â”€ react/          # Rencana: React + Vite UI (/react)
â””â”€â”€ database/
    â””â”€â”€ schema.sql      # Skema MySQL 8.0 tunggal & seed data
```

## Cara Menambah Bahasa Baru
1. Buat folder baru di `backend/<bahasa>` (mis. `backend/go`) yang membaca database MySQL `almaali_portfolio` dan mengeluarkan JSON identik dengan `/api/php/portfolio`.
2. Jalankan service di port lokal baru (mis. `8002`) dan aktifkan `proxy_pass` di Nginx (`/api/go/`).
3. Aktifkan tombol switch di UI dengan `ready: true`.

