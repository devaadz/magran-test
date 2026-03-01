# Sistem Penilaian Karyawan (Employee Evaluation System)

## 📋 Daftar Isi
- [Ringkasan Proyek](#ringkasan-proyek)
- [Fitur Utama](#fitur-utama)
- [Rumus & Formula](#rumus--formula)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Database Schema](#database-schema)
- [Panduan Instalasi](#panduan-instalasi)
- [Panduan Penggunaan](#panduan-penggunaan)
- [API & Endpoint](#api--endpoint)
- [Validasi & Aturan Bisnis](#validasi--aturan-bisnis)

---

## 🎯 Ringkasan Proyek

**Sistem Penilaian Karyawan** adalah aplikasi web berbasis Laravel yang dirancang untuk mengelola penilaian kinerja karyawan secara sistematis. Sistem ini memungkinkan evaluator untuk memberikan skor berdasarkan kriteria yang telah ditentukan, kemudian menganalisis hasil melalui dashboard informatif dengan grafik dan statistik.

**Stack Teknologi:**
- Backend: Laravel 11
- Frontend: Blade Templates + Tailwind CSS
- Database: MySQL
- Testing: Pest PHP
- Package Manager: Composer, NPM

---

## ✨ Fitur Utama

### 1. **Manajemen Karyawan**
- Tambah, edit, hapus data karyawan
- Pilih departemen dari database atau tambah baru
- Otomatis normalisasi departemen

### 2. **Manajemen Kriteria**
- Definisikan kriteria penilaian (Kecepatan, Kualitas, dll)
- Setiap kriteria memiliki bobot (persentase)
- **Total bobot otomatis tidak boleh melebihi 100%**
- Saat menambah/edit kriteria, sistem otomatis menyesuaikan bobot kriteria lain

### 3. **Penilaian & Evaluasi**
- Buat dan edit penilaian karyawan
- Setiap penilaian terdiri dari detail skor per kriteria
- **Skor individu: 0-100**
- **Total skor terbobot: 0-100**
- Otomatis recalculate total saat kriteria weight berubah

### 4. **Laporan & Analisa**
- Tampilkan data penilaian per karyawan
- Filter berdasarkan tanggal, periode
- Grafik tren penilaian (Line Chart)
- Grafik rata-rata per kriteria (Bar Chart)
- Statistik: total, rata-rata, tertinggi, terendah

### 5. **Manajemen Admin**
- Admin user seed otomatis (email: admin@example.com, password: admin123)
- Autentikasi berbasis Laravel Auth
- Role-based access (semua user authenticated dapat akses full)

---

## 📐 Rumus & Formula

### 1. **Perhitungan Total Skor Penilaian**

```
Total Skor = Σ (Skor Kriteria × Bobot Kriteria ÷ 100)

Dimana:
- Skor Kriteria: nilai 0-100
- Bobot Kriteria: persentase (%)
- Constraint: Total Skor ≤ 100
```

**Contoh:**
```
Kriteria 1: Kecepatan Kerja
  Skor = 80
  Bobot = 50%
  Kontribusi = 80 × (50 ÷ 100) = 40

Kriteria 2: Kualitas Hasil
  Skor = 90
  Bobot = 50%
  Kontribusi = 90 × (50 ÷ 100) = 45

Total Skor = 40 + 45 = 85
```

### 2. **Normalisasi Bobot Kriteria**

Saat menambah kriteria baru dengan bobot W:
```
Target Sisa = 100 - W
Bobot Lama Setelah Normalisasi = Bobot Lama × (Target Sisa ÷ Jumlah Bobot Lama)

Jika: Jumlah Bobot Lama > Target Sisa
  Kemudian: Scale down semua bobot lama secara proporsional
Else:
  Jangan ada perubahan
```

**Contoh:**
```
Status Awal:
  Kriteria A: 30%
  Kriteria B: 70%
  Total = 100%

Tambah Kriteria C: 40%
  Target Sisa = 100 - 40 = 60%
  Jumlah Bobot Lama = 30 + 70 = 100
  100 > 60, jadi normalisasi:
    Faktor = 60 ÷ 100 = 0.6
    Kriteria A Baru = 30 × 0.6 = 18%
    Kriteria B Baru = 70 × 0.6 = 42%
  
Hasil Akhir:
  Kriteria A: 18%
  Kriteria B: 42%
  Kriteria C: 40%
  Total = 100%
```

### 3. **Recalculation Skor Saat Kriteria Berubah**

Saat kriteria weight diubah, semua evaluasi yang menggunakan kriteria tersebut di-recalculate:
```php
Untuk setiap Evaluation yang punya detail untuk criteria ini:
  total_baru = 0
  Untuk setiap EvaluationDetail:
    total_baru += (score × criteria.weight ÷ 100)
  total_baru = min(total_baru, 100)
  Update evaluation.total_score = total_baru
```

---

## 🏗️ Arsitektur Sistem

```
sistem-penilaian/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── EmployeeController.php
│   │   │   ├── CriteriaController.php
│   │   │   ├── EvaluationController.php
│   │   │   ├── ReportController.php
│   │   │   └── DocumentationController.php
│   │   └── Requests/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Employee.php
│   │   ├── Criteria.php
│   │   ├── Evaluation.php
│   │   └── EvaluationDetail.php
│   └── Providers/
│
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│       ├── AdminUserSeeder.php
│       ├── EmployeeSeeder.php
│       ├── CriteriaSeeder.php
│       ├── EvaluationSeeder.php
│       └── ReportSeeder.php
│
├── resources/
│   └── views/
│       ├── documentation.blade.php
│       ├── employees/
│       ├── criteria/
│       ├── evaluations/
│       ├── reports/
│       └── layouts/
│
├── routes/
│   ├── web.php
│   └── auth.php
│
├── tests/
│   ├── Feature/
│   │   ├── CriteriaTest.php
│   │   └── EvaluationTest.php
│   └── Unit/
│
└── README.md
```

---

## 📊 Database Schema

### Tabel `users`
```sql
CREATE TABLE users (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

### Tabel `employees`
```sql
CREATE TABLE employees (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  position VARCHAR(255) NOT NULL,
  department VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

### Tabel `criteria`
```sql
CREATE TABLE criteria (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  weight DECIMAL(5, 2) NOT NULL,  -- 1-100
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
-- Constraint: SUM(weight) = 100
```

### Tabel `evaluations`
```sql
CREATE TABLE evaluations (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  employee_id BIGINT NOT NULL,
  evaluator_id BIGINT NOT NULL,
  period VARCHAR(255),
  total_score DECIMAL(5, 2),  -- 0-100
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
  FOREIGN KEY (evaluator_id) REFERENCES users(id) ON DELETE CASCADE
);
-- Constraint: 0 <= total_score <= 100
```

### Tabel `evaluation_details`
```sql
CREATE TABLE evaluation_details (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  evaluation_id BIGINT NOT NULL,
  criteria_id BIGINT NOT NULL,
  score DECIMAL(5, 2) NOT NULL,  -- 0-100
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (evaluation_id) REFERENCES evaluations(id) ON DELETE CASCADE,
  FOREIGN KEY (criteria_id) REFERENCES criteria(id)
);
```

---

## 🚀 Panduan Instalasi

### Prerequisites
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & NPM

### Step 1: Clone & Setup
```bash
cd xampp/htdocs
git clone <repository-url> magran-penilaian-karyawan
cd sistem-penilaian
```

### Step 2: Install Dependencies
```bash
composer install
npm install
npm run build
```

### Step 3: Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=penilaian_karyawan
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4: Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### Step 5: Run Server
```bash
php artisan serve
# Akses: http://localhost:8000
```

---

## 📖 Panduan Penggunaan

### 1. Login
```
Email: admin@example.com
Password: admin123
```

### 2. Membuat Kriteria
1. Navigasi ke **Kriteria → Tambah Kriteria**
2. Isi nama kriteria (contoh: "Kecepatan Kerja")
3. Isi bobot (persentase)
4. Sistem otomatis akan normalisasi bobot kriteria lain
5. Klik **Simpan**

### 3. Menambah Karyawan
1. Navigasi ke **Karyawan → Tambah Karyawan**
2. Isi nama, posisi
3. Pilih departemen dari dropdown atau ketik departemen baru
4. Klik **Simpan**

### 4. Membuat Penilaian
1. Navigasi ke **Penilaian → Buat Penilaian**
2. Pilih karyawan
3. Isi periode (contoh: "Q1 2026")
4. Input skor untuk setiap kriteria (0-100)
   - Drag slider atau ketik nilai
5. Sistem otomatis hitung total skor terbobot
6. Klik **Simpan**

### 5. Edit Penilaian
1. Navigasi ke **Penilaian → [lihat penilaian]**
2. Klik tombol **Edit Penilaian**
3. Ubah skor atau periode
4. Sistem otomatis recalculate total berdasarkan bobot terbaru
5. Klik **Perbarui**

### 6. Lihat Laporan
1. Navigasi ke **Laporan & Analisa**
2. Pilih karyawan dari dropdown
3. (Opsional) Isi rentang tanggal
4. Klik **Tampilkan Analisa**
5. Lihat:
   - Grafik tren penilaian (line chart)
   - Grafik rata-rata per kriteria (bar chart)
   - Tabel detail penilaian
   - Statistik (total, rata-rata, tertinggi, terendah)

---

## 🔗 API & Endpoint

### Authentication
```
POST   /login              Login user
POST   /register           Register user
POST   /logout             Logout user
```

### Employees
```
GET    /employees          Daftar karyawan
GET    /employees/create   Form tambah
POST   /employees          Simpan karyawan
GET    /employees/{id}/edit   Form edit
PUT    /employees/{id}     Update karyawan
DELETE /employees/{id}     Hapus karyawan
```

### Criteria
```
GET    /criteria           Daftar kriteria
GET    /criteria/create    Form tambah
POST   /criteria           Simpan kriteria (dengan normalisasi bobot)
GET    /criteria/{id}/edit Form edit
PUT    /criteria/{id}      Update kriteria (dengan recalc evaluasi)
DELETE /criteria/{id}      Hapus kriteria (dengan recalc evaluasi)
```

### Evaluations
```
GET    /evaluations        Daftar penilaian
GET    /evaluations/create Form buat
POST   /evaluations        Simpan penilaian
GET    /evaluations/{id}   Detail penilaian
GET    /evaluations/{id}/edit  Form edit
PUT    /evaluations/{id}   Update penilaian
DELETE /evaluations/{id}   Hapus penilaian
```

### Reports
```
GET    /reports            Halaman laporan & analisa
GET    /reports/{emp_id}   Redirect dengan query params
```

### Documentation (Public - Tanpa Login)
```
GET    /dokumentasi        Halaman dokumentasi
```

---

## ✅ Validasi & Aturan Bisnis

### Saat Membuat Kriteria
```php
Validasi:
  - name: required, string
  - weight: required, numeric, min:1, max:100

Aksi:
  1. Hitung target_sisa = 100 - weight_baru
  2. Ambil semua kriteria lama (exclude current)
  3. Jika sum(bobot_lama) > target_sisa:
       Hitung faktor = target_sisa / sum(bobot_lama)
       Untuk setiap kriteria lama:
         bobot_baru = bobot_lama × faktor
         simpan
  4. Simpan kriteria baru
```

### Saat Update/Delete Kriteria
```php
Validasi: sama seperti create

Aksi tambahan:
  1. Recalculate semua evaluations yang memiliki
     detail untuk criteria ini
  2. Untuk setiap evaluation:
       total_baru = 0
       Untuk setiap detail:
         total_baru += (score × criteria.weight ÷ 100)
       total_baru = min(total_baru, 100)
       Update evaluation.total_score
```

### Saat Membuat/Update Penilaian
```php
Validasi:
  - employee_id: required, exists in employees
  - period: required, string
  - scores.*: numeric, min:0, max:100

Kalkulasi Total:
  total = 0
  Untuk setiap criteria_id dan score:
    criteria = Criteria.find(criteria_id)
    total += (score × criteria.weight ÷ 100)
  total = min(total, 100)
  total = round(total, 2)
```

---

## 🧪 Testing

### Jalankan Tests
```bash
php artisan test              # Jalankan semua test
vendor/bin/pest              # Atau gunakan Pest
```

### Test Coverage
- CriteriaTest: Validasi normalisasi bobot, recalc evaluasi
- EvaluationTest: Validasi pembuatan/edit penilaian, capping skor
- AuthTest: Login, register, logout
- ProfileTest: Profile management
- All tests: 31 passing

---

## 🔐 Security

- ✅ Authentication required (kecuali `/dokumentasi`)
- ✅ Input validation pada semua endpoint
- ✅ Mass assignment protection (fillable/guarded)
- ✅ SQL injection protected (parameterized queries)
- ✅ CSRF protection via middleware
- ✅ Password hashing (bcrypt)

---

## 📱 Teknologi Frontend

- **Tailwind CSS**: Styling utility-first
- **Chart.js**: Visualisasi grafik
- **Blade Templates**: Server-side rendering
- **Alpine.js**: Interaktivitas ringan

---

## 🐛 Known Issues & Future Enhancements

### Known Issues
- Tidak ada ✨ (all 31 tests passing)

### Future Enhancements
- [ ] Export report ke PDF
- [ ] Export data ke Excel
- [ ] Dashboard with KPI metrics
- [ ] Email notifications
- [ ] Multi-user roles & permissions
- [ ] Audit log
- [ ] API authentication (Laravel Sanctum)

---

## 👨‍💻 Development

### Environment Variables
```env
APP_NAME="Sistem Penilaian Karyawan"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=penilaian_karyawan
DB_USERNAME=root
DB_PASSWORD=
```

### Code Standards
- PHP CodeSniffer ready
- PSR-12 compliant
- Type hints required
- Eloquent ORM

---

## 📄 License

Closed Source - Development Only

---

**Terima kasih telah menggunakan Sistem Penilaian Karyawan!**
**Created: March 2026 | Last Updated: March 2026**

