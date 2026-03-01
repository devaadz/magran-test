<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi - Sistem Penilaian Karyawan</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --bg-light: #f8fafc;
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
            line-height: 1.6;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Navbar & Header */
        .navbar {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
        }

        .header-title {
            letter-spacing: -0.025em;
        }

        /* Sidebar Styling */
        .sidebar {
            position: sticky;
            top: 100px;
            height: calc(100vh - 120px);
            overflow-y: auto;
            padding-right: 1rem;
        }

        .nav-doc .nav-link {
            color: var(--secondary-color);
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            margin-bottom: 0.2rem;
            transition: all 0.2s;
        }

        .nav-doc .nav-link:hover {
            color: var(--primary-color);
            background-color: #eff6ff;
        }

        .nav-doc .nav-link.active {
            color: var(--primary-color);
            background-color: #dbeafe;
        }

        /* Main Content Cards */
        .doc-section {
            scroll-margin-top: 100px;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        h2 {
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #0f172a;
            display: flex;
            align-items: center;
        }

        h2::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e2e8f0;
            margin-left: 1rem;
        }

        h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 1.5rem;
            color: #334155;
        }

        /* Code Blocks */
        pre {
            background-color: #0f172a;
            color: #f1f5f9;
            padding: 1.25rem;
            border-radius: 8px;
            font-size: 0.875rem;
            margin: 1rem 0;
            border: 1px solid #1e293b;
        }

        code {
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
            color: #ec4899;
            background: #fdf2f8;
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
        }

        pre code {
            color: #94a3b8;
            background: transparent;
            padding: 0;
        }

        /* Component Enhancements */
        .feature-item {
            border-left: 4px solid var(--primary-color);
            padding: 1rem 1.5rem;
            background: #f8fafc;
            border-radius: 0 8px 8px 0;
            margin-bottom: 1rem;
        }

        .alert-custom {
            border: none;
            border-left: 4px solid;
            border-radius: 8px;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                height: auto;
                position: relative;
                top: 0;
                margin-bottom: 2rem;
            }
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#doc-nav">

    <nav class="navbar navbar-expand-lg sticky-top py-3">
        <div class="container">
            <div class="d-flex flex-column">
                <span class="fw-bold text-primary header-title fs-4">Dokumentasi Sistem</span>
                <span class="text-muted small fw-medium">Sistem Penilaian Karyawan</span>
            </div>
            <div class="ms-auto d-flex gap-2">
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm px-4 rounded-pill">Dashboard</a>
                <a href="{{ route('logout') }}" class="btn btn-outline-secondary btn-sm px-4 rounded-pill">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <aside class="col-lg-3">
                <div class="sidebar">
                    <h6 class="text-uppercase fw-bold text-dark mb-3 small tracking-widest">Daftar Isi</h6>
                    <nav id="doc-nav" class="nav flex-column nav-doc">
                        <a href="#ringkasan" class="nav-link active">Ringkasan Proyek</a>
                        <a href="#fitur" class="nav-link">Fitur Utama</a>
                        <a href="#rumus" class="nav-link">Rumus & Formula</a>
                        <a href="#arsitektur" class="nav-link">Arsitektur Sistem</a>
                        <a href="#database" class="nav-link">Database Schema</a>
                        <a href="#instalasi" class="nav-link">Instalasi</a>
                        <a href="#penggunaan" class="nav-link">Panduan Penggunaan</a>
                        <a href="#endpoint" class="nav-link">API Endpoint</a>
                        <a href="#validasi" class="nav-link">Validasi</a>
                    </nav>
                </div>
            </aside>

            <main class="col-lg-9">
                <section id="ringkasan" class="doc-section">
                    <h2>Ringkasan Proyek</h2>
                    <p>
                        <strong>Sistem Penilaian Karyawan</strong> adalah aplikasi web berbasis Laravel yang dirancang untuk mengelola penilaian kinerja karyawan secara sistematis. Sistem ini memungkinkan evaluator untuk memberikan skor berdasarkan kriteria yang telah ditentukan, kemudian menganalisis hasil melalui dashboard informatif dengan grafik dan statistik.
                    </p>
                    
                    <div class="alert alert-info alert-custom bg-blue-50 mt-4">
                        <h3 class="mt-0 fs-6 text-primary fw-bold">Stack Teknologi:</h3>
                        <ul class="mb-0 small text-dark">
                            <li>Backend: Laravel 11</li>
                            <li>Frontend: Blade + CSS</li>
                            <li>Database: MySQL</li>
                            <li>Testing: Pest PHP</li>
                            <li>Package Manager: Composer, NPM</li>
                        </ul>
                    </div>
                </section>

                <section id="fitur" class="doc-section">
                    <h2>Fitur Utama</h2>
                    <div class="feature-item">
                        <h3>1. Manajemen Karyawan</h3>
                        <p class="text-muted small mb-0">Tambah, edit, hapus data karyawan dengan pilihan departemen dari database atau tambah baru.</p>
                    </div>
                    <div class="feature-item" style="border-color: #3b82f6;">
                        <h3>2. Manajemen Kriteria</h3>
                        <p class="text-muted small mb-0">Definisikan kriteria penilaian dengan bobot. Sistem otomatis memastikan total bobot ≤ 100%.</p>
                    </div>
                    <div class="feature-item" style="border-color: #a855f7;">
                        <h3>3. Penilaian & Evaluasi</h3>
                        <p class="text-muted small mb-0">Buat dan edit penilaian karyawan dengan skor 0-100 per kriteria dan total terbobot ≤ 100.</p>
                    </div>
                    <div class="feature-item" style="border-color: #eab308;">
                        <h3>4. Laporan & Analisa</h3>
                        <p class="text-muted small mb-0">Tampilkan data dengan grafik tren, rata-rata per kriteria, dan statistik lengkap.</p>
                    </div>
                    <div class="feature-item" style="border-color: #ef4444;">
                        <h3>5. Manajemen Admin</h3>
                        <p class="text-muted small mb-0">Admin user seed otomatis dengan email: admin@example.com, password: admin123.</p>
                    </div>
                </section>

                <section id="rumus" class="doc-section">
                    <h2>Rumus & Formula</h2>
                    <div class="mb-5">
                        <h3 class="fs-6 fw-bold">Perhitungan Total Skor Penilaian</h3>
                        <pre><code>Total Skor = Σ (Skor Kriteria × Bobot Kriteria ÷ 100)

Constraint: Total Skor ≤ 100</code></pre>
                        <p class="small text-muted mt-2"><strong>Contoh:</strong></p>
                        <pre><code>Kriteria 1: Kecepatan (Skor 80, Bobot 50%) → 80 × 0.5 = 40
Kriteria 2: Kualitas (Skor 90, Bobot 50%) → 90 × 0.5 = 45
Total = 40 + 45 = 85</code></pre>
                    </div>

                    <div class="mb-5">
                        <h3 class="fs-6 fw-bold">Normalisasi Bobot Kriteria</h3>
                        <p class="small text-muted mb-2">Saat menambah kriteria baru dengan bobot W, sistem menyesuaikan bobot lama secara proporsional:</p>
                        <pre><code>Target Sisa = 100 - W
Jika: Σ(Bobot Lama) > Target Sisa
  Faktor = Target Sisa ÷ Σ(Bobot Lama)
  Setiap Kriteria Lama Baru = Kriteria Lama × Faktor</code></pre>
                    </div>

                    <div>
                        <h3 class="fs-6 fw-bold">Recalculation Saat Kriteria Berubah</h3>
                        <p class="small text-muted">Semua evaluasi menggunakan kriteria tersebut di-recalculate otomatis:</p>
                        <pre><code>Untuk setiap evaluation yang punya detail criteria ini:
  total_baru = Σ (score × criteria.weight ÷ 100)
  total_baru = min(total_baru, 100)
  Update evaluation.total_score</code></pre>
                    </div>
                </section>

                <section id="arsitektur" class="doc-section">
                    <h2>Arsitektur Sistem</h2>
                    <pre><code>sistem-penilaian/
├── app/Http/Controllers/
│   ├── EmployeeController.php
│   ├── CriteriaController.php
│   ├── EvaluationController.php
│   ├── ReportController.php
│   └── DocumentationController.php
│
├── app/Models/
│   ├── User.php
│   ├── Employee.php
│   ├── Criteria.php
│   ├── Evaluation.php
│   └── EvaluationDetail.php
...</code></pre>
                </section>

                <section id="database" class="doc-section">
                    <h2>Database Schema</h2>
                    <div class="row g-3">
                        <div class="col-12"><div class="p-3 border rounded"><strong>Tabel: users</strong><br><code class="d-block mt-2">id, name, email, password, created_at, updated_at</code></div></div>
                        <div class="col-12"><div class="p-3 border rounded"><strong>Tabel: employees</strong><br><code class="d-block mt-2">id, name, position, department, created_at, updated_at</code></div></div>
                        <div class="col-12"><div class="p-3 border rounded"><strong>Tabel: criteria</strong><br><code class="d-block mt-2">id, name, weight (1-100), created_at, updated_at | SUM(weight) = 100</code></div></div>
                        <div class="col-12"><div class="p-3 border rounded"><strong>Tabel: evaluations</strong><br><code class="d-block mt-2">id, employee_id, evaluator_id, period, total_score (0-100), created_at, updated_at</code></div></div>
                    </div>
                </section>

                <section id="instalasi" class="doc-section">
                    <h2>Panduan Instalasi</h2>
                    <div class="mb-3">
                        <h3 class="fs-6 fw-bold">Prerequisites</h3>
                        <pre><code>PHP 8.2+, MySQL 8.0+, Composer, Node.js & NPM</code></pre>
                    </div>
                    <div class="mb-3">
                        <h3 class="fs-6 fw-bold">Langkah Instalasi</h3>
                        <pre><code># 1. Install Dependencies
composer install && npm install && npm run build

# 2. Setup Environment
cp .env.example .env && php artisan key:generate

# 3. Database & Run
php artisan migrate --seed
php artisan serve</code></pre>
                    </div>
                </section>

                <section id="penggunaan" class="doc-section">
                    <h2>Panduan Penggunaan</h2>
                    <div class="alert alert-success alert-custom bg-green-50 mb-4 text-dark">
                        <strong>Login Credentials:</strong><br>
                        Email: <code>admin@example.com</code> | Password: <code>admin123</code>
                    </div>
                    <div class="ps-3 border-start">
                        <p>1. <strong>Membuat Kriteria:</strong> Isi nama dan bobot (%), sistem otomatis normalisasi.</p>
                        <p>2. <strong>Menambah Karyawan:</strong> Tambahkan data personal dan departemen.</p>
                        <p>3. <strong>Membuat Penilaian:</strong> Input skor per kriteria, total dihitung otomatis.</p>
                        <p>4. <strong>Lihat Laporan:</strong> Analisis grafik dan tren melalui menu Laporan.</p>
                    </div>
                </section>

                <section id="endpoint" class="doc-section">
                    <h2>API & Endpoint</h2>
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless align-middle small">
                            <tbody>
                                <tr><td><span class="badge bg-primary">GET</span></td><td><code>/employees</code></td><td class="text-muted">Daftar karyawan</td></tr>
                                <tr><td><span class="badge bg-success">POST</span></td><td><code>/criteria</code></td><td class="text-muted">Simpan kriteria (normalisasi)</td></tr>
                                <tr><td><span class="badge bg-warning text-dark">PUT</span></td><td><code>/evaluations/{id}</code></td><td class="text-muted">Update penilaian</td></tr>
                                <tr><td><span class="badge bg-secondary">GET</span></td><td><code>/dokumentasi</code></td><td class="text-muted text-decoration-underline">Akses tanpa login</td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section id="validasi" class="doc-section">
                    <h2>Validasi & Aturan Bisnis</h2>
                    <div class="row g-4 mt-1">
                        <div class="col-md-6">
                            <h3 class="fs-6 fw-bold text-primary">Kriteria</h3>
                            <pre class="m-0"><code>- Bobot: 1-100
- Total Harus: 100
- Auto-normalization</code></pre>
                        </div>
                        <div class="col-md-6">
                            <h3 class="fs-6 fw-bold text-success">Penilaian</h3>
                            <pre class="m-0"><code>- Skor: 0-100
- Total Terbobot: ≤ 100
- Auto-recalc</code></pre>
                        </div>
                    </div>
                </section>

                <footer class="py-5 text-center text-muted border-top mt-5">
                    <p class="mb-1">Sistem Penilaian Karyawan © 2026</p>
                    <p class="small mb-0">Terakhir Diperbarui: Maret 2026</p>
                    <a href="{{ route('dashboard') }}" class="text-primary text-decoration-none small mt-3 d-inline-block">Kembali ke Dashboard</a>
                </footer>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 90,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>